/**
 * Local M004 catalogue verification. Uses installed Chrome. No extra packages.
 *
 *   node scripts/verify-catalogue.mjs
 *
 * Administrator credentials, if used, are read from the environment and never written
 * into the report.
 */
import { spawn } from 'node:child_process';
import { mkdir, writeFile, readFile } from 'node:fs/promises';
import { createServer } from 'node:net';
import { setTimeout as delay } from 'node:timers/promises';

const origin = process.env.APP_URL?.replace(/\/$/, '') || 'http://thulika.localhost';
const outDir = new URL('../docs/m004-catalogue/', import.meta.url);
const widths = [320, 375, 390, 768, 1024, 1440, 1920];
const chromePath = process.env.CHROME_PATH || 'google-chrome';

function freePort() {
    return new Promise((resolve, reject) => {
        const server = createServer();
        server.listen(0, '127.0.0.1', () => {
            const address = server.address();
            server.close(() => resolve(address.port));
        });
        server.on('error', reject);
    });
}

class Cdp {
    constructor(ws) {
        this.ws = ws;
        this.nextId = 1;
        this.pending = new Map();
        this.events = [];
        ws.addEventListener('message', (event) => {
            const message = JSON.parse(event.data);
            if (message.id && this.pending.has(message.id)) {
                const { resolve, reject } = this.pending.get(message.id);
                this.pending.delete(message.id);
                if (message.error) {
                    reject(new Error(message.error.message));
                } else {
                    resolve(message.result);
                }
            } else if (message.method) {
                this.events.push(message);
            }
        });
    }

    send(method, params = {}) {
        const id = this.nextId++;
        this.ws.send(JSON.stringify({ id, method, params }));
        return new Promise((resolve, reject) => {
            this.pending.set(id, { resolve, reject });
        });
    }
}

async function connect(port) {
    for (let attempt = 0; attempt < 40; attempt++) {
        try {
            const pages = await fetch(`http://127.0.0.1:${port}/json/list`).then((response) => response.json());
            const page = pages.find((entry) => entry.type === 'page') || pages[0];
            if (page?.webSocketDebuggerUrl) {
                const ws = new WebSocket(page.webSocketDebuggerUrl);
                await new Promise((resolve, reject) => {
                    ws.addEventListener('open', resolve, { once: true });
                    ws.addEventListener('error', reject, { once: true });
                });
                return new Cdp(ws);
            }
        } catch {
            await delay(150);
        }
    }
    throw new Error('Chrome debugging port did not become ready');
}

async function evaluate(cdp, expression) {
    const result = await cdp.send('Runtime.evaluate', {
        expression,
        awaitPromise: true,
        returnByValue: true,
    });
    if (result.exceptionDetails) {
        throw new Error(result.exceptionDetails.text || 'Evaluation failed');
    }
    return result.result.value;
}

async function screenshot(cdp, filename, fullPage) {
    const metrics = await cdp.send('Page.getLayoutMetrics');
    const width = Math.ceil(metrics.cssContentSize?.width || metrics.contentSize.width);
    const height = Math.ceil(metrics.cssContentSize?.height || metrics.contentSize.height);
    const clip = fullPage
        ? { x: 0, y: 0, width, height: Math.min(height, 16000), scale: 1 }
        : undefined;
    const shot = await cdp.send('Page.captureScreenshot', {
        format: 'png',
        captureBeyondViewport: fullPage,
        clip,
        fromSurface: true,
    });
    await writeFile(new URL(filename, outDir), Buffer.from(shot.data, 'base64'));
    return { width, height };
}

async function visit(cdp, path) {
    await cdp.send('Page.navigate', { url: path.startsWith('http') ? path : `${origin}${path}` });
    await delay(1400);
}

async function pageMetrics(cdp) {
    return evaluate(cdp, `(() => {
        const doc = document.documentElement;
        const overflowing = [...document.querySelectorAll('body *')].filter((element) => {
            const box = element.getBoundingClientRect();
            return box.width > 0 && (box.right > doc.clientWidth + 2 || box.left < -2);
        }).slice(0, 8).map((element) => element.className || element.tagName);
        const broken = [...document.images].filter((image) => image.complete && image.naturalWidth === 0).map((image) => image.currentSrc || image.src);
        return {
            clientWidth: doc.clientWidth,
            scrollWidth: doc.scrollWidth,
            overflow: doc.scrollWidth > doc.clientWidth + 1,
            overflowing,
            broken,
            cards: document.querySelectorAll('.product-card').length,
            title: document.title,
            sample: document.body.innerText.includes('Sample data'),
        };
    })()`);
}

async function loadAdminEnv() {
    if (process.env.CATALOGUE_ADMIN_EMAIL && process.env.CATALOGUE_ADMIN_PASSWORD) {
        return {
            email: process.env.CATALOGUE_ADMIN_EMAIL,
            password: process.env.CATALOGUE_ADMIN_PASSWORD,
        };
    }
    try {
        const text = await readFile('/tmp/thulika-m004-admin.env', 'utf8');
        const values = Object.fromEntries(text.split('\n').filter(Boolean).map((line) => line.split('=')));
        return { email: values.EMAIL, password: values.PASSWORD };
    } catch {
        return null;
    }
}

async function totp(secret) {
    const php = spawn('php', ['-r', 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap(); echo app(PragmaRX\\Google2FA\\Google2FA::class)->getCurrentOtp(getenv("THULIKA_TOTP_SECRET"));'], {
        cwd: new URL('..', import.meta.url).pathname,
        env: { ...process.env, THULIKA_TOTP_SECRET: secret },
        stdio: ['ignore', 'pipe', 'pipe'],
    });
    const chunks = [];
    php.stdout.on('data', (chunk) => chunks.push(chunk));
    const code = await new Promise((resolve, reject) => {
        php.on('close', (status) => status === 0 ? resolve(Buffer.concat(chunks).toString().trim()) : reject(new Error('TOTP generation failed')));
    });
    return code;
}

const port = await freePort();
const userData = `/tmp/thulika-catalogue-chrome-${port}`;
const chrome = spawn(chromePath, [
    '--headless=new',
    '--disable-gpu',
    '--no-first-run',
    '--no-default-browser-check',
    `--remote-debugging-port=${port}`,
    `--user-data-dir=${userData}`,
    '--window-size=1440,900',
    'about:blank',
], { stdio: 'ignore' });

const report = {
    origin,
    startedAt: new Date().toISOString(),
    shopWidths: {},
    interactions: {},
    admin: {},
    console: [],
    network: [],
    performance: {},
};

try {
    await mkdir(outDir, { recursive: true });
    const cdp = await connect(port);
    await cdp.send('Page.enable');
    await cdp.send('Runtime.enable');
    await cdp.send('Network.enable');
    await cdp.send('Log.enable');

    await cdp.send('Emulation.setDeviceMetricsOverride', {
        width: 1440,
        height: 900,
        deviceScaleFactor: 1,
        mobile: false,
    });
    await visit(cdp, '/shop');

    report.console = cdp.events
        .filter((event) => event.method === 'Runtime.consoleAPICalled' || event.method === 'Runtime.exceptionThrown' || event.method === 'Log.entryAdded')
        .map((event) => ({
            method: event.method,
            type: event.params?.type || event.params?.entry?.level,
            text: event.params?.args?.map((arg) => arg.value || arg.description).join(' ')
                || event.params?.exceptionDetails?.text
                || event.params?.entry?.text,
        }));

    report.network = cdp.events
        .filter((event) => event.method === 'Network.responseReceived')
        .map((event) => ({
            url: event.params.response.url,
            status: event.params.response.status,
            mime: event.params.response.mimeType,
        }))
        .filter((entry) => entry.status >= 400);

    report.performance.shop = await evaluate(cdp, `(() => {
        const nav = performance.getEntriesByType('navigation')[0];
        const paint = Object.fromEntries(performance.getEntriesByType('paint').map((entry) => [entry.name, Math.round(entry.startTime)]));
        const resources = performance.getEntriesByType('resource');
        const bytes = resources.reduce((sum, entry) => sum + (entry.transferSize || 0), 0);
        return {
            domContentLoadedMs: Math.round(nav.domContentLoadedEventEnd),
            loadMs: Math.round(nav.loadEventEnd),
            transferBytes: bytes,
            resourceCount: resources.length,
            paint,
        };
    })()`);

    for (const width of widths) {
        await cdp.send('Emulation.setDeviceMetricsOverride', {
            width,
            height: width < 768 ? 720 : 900,
            deviceScaleFactor: 1,
            mobile: width < 1024,
        });
        await visit(cdp, '/shop');
        await evaluate(cdp, `window.scrollTo(0, 0)`);
        await delay(400);
        const metrics = await pageMetrics(cdp);
        if (width < 1024) {
            await evaluate(cdp, `document.querySelector('[data-open="shop-filters"]')?.click()`);
            await delay(250);
            metrics.filterDrawerOpen = await evaluate(cdp, `document.getElementById('shop-filters')?.open || false`);
            await screenshot(cdp, `shop-${width}-filters.png`, false);
            await evaluate(cdp, `document.getElementById('shop-filters')?.close()`);
        }
        await screenshot(cdp, `shop-${width}-full.png`, true);
        await screenshot(cdp, `shop-${width}-viewport.png`, false);
        report.shopWidths[width] = metrics;
    }

    await cdp.send('Emulation.setDeviceMetricsOverride', {
        width: 1440,
        height: 900,
        deviceScaleFactor: 1,
        mobile: false,
    });
    await visit(cdp, '/shop?q=Midnight');
    report.interactions.search = await evaluate(cdp, `({
        midnight: document.body.innerText.includes('The Midnight Keepsake'),
        rose: document.body.innerText.includes('Rose Reverie'),
        sample: document.body.innerText.includes('Sample data'),
    })`);
    await screenshot(cdp, 'shop-search-midnight-1440.png', false);

    await visit(cdp, '/shop?sort=price_asc');
    report.interactions.sortPrice = await evaluate(cdp, `[...document.querySelectorAll('.product-card__name')].map((node) => node.textContent.trim())`);
    await screenshot(cdp, 'shop-sort-price-1440.png', false);

    await visit(cdp, '/shop?availability=sold_out');
    report.interactions.soldOut = await evaluate(cdp, `document.body.innerText.includes('The Blush Parcel') && !document.body.innerText.includes('The Midnight Keepsake')`);
    await screenshot(cdp, 'shop-sold-out-1440.png', false);

    await visit(cdp, '/shop?occasion=birthday');
    report.interactions.occasion = await evaluate(cdp, `document.body.innerText.includes('The Midnight Keepsake')`);
    await screenshot(cdp, 'shop-occasion-birthday-1440.png', false);

    await visit(cdp, '/shop?min=3000&max=4000');
    report.interactions.price = await evaluate(cdp, `({
        midnight: document.body.innerText.includes('The Midnight Keepsake'),
        blush: document.body.innerText.includes('The Blush Parcel'),
    })`);

    await visit(cdp, '/shop/midnight-keepsake');
    report.interactions.product = await pageMetrics(cdp);
    await screenshot(cdp, 'product-midnight-1440.png', true);
    await screenshot(cdp, 'product-midnight-1440-viewport.png', false);

    await cdp.send('Emulation.setDeviceMetricsOverride', {
        width: 375,
        height: 720,
        deviceScaleFactor: 1,
        mobile: true,
    });
    await visit(cdp, '/shop/midnight-keepsake');
    await screenshot(cdp, 'product-midnight-375.png', true);

    await cdp.send('Emulation.setDeviceMetricsOverride', {
        width: 1440,
        height: 900,
        deviceScaleFactor: 1,
        mobile: false,
    });
    await visit(cdp, '/');
    report.interactions.home = await evaluate(cdp, `({
        featured: document.body.innerText.includes('The Midnight Keepsake'),
        sample: document.body.innerText.includes('Sample data'),
        bestsellers: document.body.innerText.includes('not sales figures'),
        cards: document.querySelectorAll('.product-card').length,
    })`);
    report.performance.home = await evaluate(cdp, `(() => {
        const nav = performance.getEntriesByType('navigation')[0];
        return {
            loadMs: Math.round(nav.loadEventEnd),
            cards: document.querySelectorAll('.product-card').length,
        };
    })()`);
    await screenshot(cdp, 'home-1440-viewport.png', false);
    await evaluate(cdp, `document.getElementById('featured')?.scrollIntoView()`);
    await delay(800);
    await screenshot(cdp, 'home-1440-products.png', false);

    await visit(cdp, '/login');
    report.interactions.login = await evaluate(cdp, `document.body.innerText.includes('Administrator sign in')`);
    await screenshot(cdp, 'admin-login-1440.png', false);

    const admin = await loadAdminEnv();
    if (admin?.email && admin?.password) {
        await evaluate(cdp, `document.getElementById('email').value = ${JSON.stringify(admin.email)}`);
        await evaluate(cdp, `document.getElementById('password').value = ${JSON.stringify(admin.password)}`);
        await evaluate(cdp, `document.querySelector('form.admin-form')?.submit()`);
        await delay(1200);

        const afterLogin = await evaluate(cdp, `location.pathname`);
        report.admin.afterLogin = afterLogin;

        if (afterLogin.includes('two-factor') || afterLogin.includes('confirm-password')) {
            if ((await evaluate(cdp, `location.pathname`)).includes('confirm-password') || await evaluate(cdp, `Boolean(document.getElementById('password'))`)) {
                const needsConfirm = await evaluate(cdp, `document.body.innerText.includes('Confirm password')`);
                if (needsConfirm) {
                    await evaluate(cdp, `document.getElementById('password').value = ${JSON.stringify(admin.password)}`);
                    await evaluate(cdp, `document.querySelector('form.admin-form')?.submit()`);
                    await delay(1000);
                }
            }

            const startVisible = await evaluate(cdp, `[...document.querySelectorAll('button')].some((button) => button.textContent.includes('Start two-factor setup'))`);
            if (startVisible) {
                await evaluate(cdp, `[...document.querySelectorAll('button')].find((button) => button.textContent.includes('Start two-factor setup'))?.click()`);
                await delay(1000);
                if (await evaluate(cdp, `document.body.innerText.includes('Confirm password')`)) {
                    await evaluate(cdp, `document.getElementById('password').value = ${JSON.stringify(admin.password)}`);
                    await evaluate(cdp, `document.querySelector('form.admin-form')?.submit()`);
                    await delay(800);
                    await evaluate(cdp, `[...document.querySelectorAll('button')].find((button) => button.textContent.includes('Start two-factor setup'))?.click()`);
                    await delay(1000);
                }
            }

            const secret = await evaluate(cdp, `fetch('/user/two-factor-secret-key', { credentials: 'same-origin', headers: { Accept: 'application/json' } }).then((response) => response.json()).then((body) => body.secretKey || '')`);
            const code = secret ? await totp(secret) : '';
            if (code) {
                await evaluate(cdp, `document.getElementById('code').value = ${JSON.stringify(code)}`);
                await evaluate(cdp, `document.querySelector('form.admin-form')?.submit()`);
                await delay(1200);
            }
        }

        report.admin.afterTwoFactor = await evaluate(cdp, `location.pathname`);
        await visit(cdp, '/admin');
        report.admin.dashboard = await evaluate(cdp, `document.body.innerText.includes('Catalogue admin')`);
        await screenshot(cdp, 'admin-dashboard-1440.png', true);

        await visit(cdp, '/admin/products');
        report.admin.products = await evaluate(cdp, `document.body.innerText.includes('The Midnight Keepsake')`);
        await screenshot(cdp, 'admin-products-1440.png', true);

        await visit(cdp, '/admin/products/create');
        report.admin.createForm = await evaluate(cdp, `document.body.innerText.includes('Add product')`);
        await screenshot(cdp, 'admin-product-create-1440.png', true);

        await visit(cdp, '/admin/categories');
        report.admin.categories = await evaluate(cdp, `document.body.innerText.includes('Birthday')`);
        await screenshot(cdp, 'admin-categories-1440.png', true);

        await visit(cdp, '/admin/categories/create');
        await screenshot(cdp, 'admin-category-create-1440.png', true);
    } else {
        report.admin.skipped = 'No local administrator credentials were available for screenshots.';
    }

    report.console = cdp.events
        .filter((event) => event.method === 'Runtime.consoleAPICalled' || event.method === 'Runtime.exceptionThrown' || event.method === 'Log.entryAdded')
        .map((event) => ({
            method: event.method,
            type: event.params?.type || event.params?.entry?.level,
            text: event.params?.args?.map((arg) => arg.value || arg.description).join(' ')
                || event.params?.exceptionDetails?.text
                || event.params?.entry?.text,
        }))
        .filter((entry) => entry.type === 'error' || entry.method === 'Runtime.exceptionThrown');

    report.network = cdp.events
        .filter((event) => event.method === 'Network.responseReceived')
        .map((event) => ({
            url: event.params.response.url,
            status: event.params.response.status,
            mime: event.params.response.mimeType,
        }))
        .filter((entry) => entry.status >= 400);

    await writeFile(new URL('report.json', outDir), JSON.stringify(report, null, 2));
    console.log(JSON.stringify(report, null, 2));
} finally {
    chrome.kill('SIGTERM');
}
