/**
 * Capture Dashboard K screenshots and responsive checks.
 * Credentials stay in a private environment file and are never written to reports.
 */
import { spawn } from 'node:child_process';
import { mkdir, writeFile, readFile, copyFile } from 'node:fs/promises';
import { createServer } from 'node:net';
import { setTimeout as delay } from 'node:timers/promises';

const origin = process.env.APP_URL?.replace(/\/$/, '') || 'http://thulika.localhost';
const outDir = new URL('../docs/m004-2d-dashboard/', import.meta.url);
const chromePath = process.env.CHROME_PATH || 'google-chrome';
const axeSource = await readFile(new URL('../node_modules/axe-core/axe.min.js', import.meta.url), 'utf8');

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
    for (let attempt = 0; attempt < 40; attempt += 1) {
        try {
            const response = await fetch(`http://127.0.0.1:${port}/json/list`);
            const targets = await response.json();
            const page = targets.find((target) => target.type === 'page' && target.webSocketDebuggerUrl);
            if (page) {
                const ws = new WebSocket(page.webSocketDebuggerUrl);
                await new Promise((resolve, reject) => {
                    ws.addEventListener('open', resolve);
                    ws.addEventListener('error', reject);
                });
                return new Cdp(ws);
            }
        } catch {
            await delay(150);
        }
    }

    throw new Error('Chrome DevTools did not start');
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
    return result.result?.value;
}

async function screenshot(cdp, name, fullPage) {
    const metrics = await cdp.send('Page.getLayoutMetrics');
    const width = Math.ceil(metrics.cssContentSize?.width || metrics.contentSize.width);
    const height = Math.ceil(metrics.cssContentSize?.height || metrics.contentSize.height);
    if (fullPage) {
        await cdp.send('Emulation.setDeviceMetricsOverride', {
            width,
            height,
            deviceScaleFactor: 1,
            mobile: width < 768,
        });
    }
    const image = await cdp.send('Page.captureScreenshot', { format: 'png', fromSurface: true });
    await writeFile(new URL(name, outDir), Buffer.from(image.data, 'base64'));
}

async function visit(cdp, path) {
    await cdp.send('Page.navigate', { url: path.startsWith('http') ? path : `${origin}${path}` });
    await delay(1400);
}

async function loadAdminEnv() {
    const text = await readFile('/tmp/thulika-m0042-browser.env', 'utf8');
    return Object.fromEntries(text.split('\n').filter(Boolean).map((line) => {
        const index = line.indexOf('=');
        return [line.slice(0, index), line.slice(index + 1)];
    }));
}

async function setViewport(cdp, width, height) {
    await cdp.send('Emulation.setDeviceMetricsOverride', {
        width,
        height,
        deviceScaleFactor: 1,
        mobile: width < 768,
    });
}

async function overflow(cdp) {
    return evaluate(cdp, `({
        clientWidth: document.documentElement.clientWidth,
        scrollWidth: document.documentElement.scrollWidth,
        overflow: document.documentElement.scrollWidth > document.documentElement.clientWidth + 1,
        title: document.title,
        height: document.documentElement.scrollHeight,
    })`);
}

async function runAxe(cdp) {
    await evaluate(cdp, axeSource);
    return evaluate(cdp, `axe.run(document, { runOnly: { type: 'rule', values: ['color-contrast'] } }).then((result) => ({
        violations: result.violations.map((item) => ({
            id: item.id,
            nodes: item.nodes.length,
        })),
        incomplete: result.incomplete.map((item) => ({
            id: item.id,
            nodes: item.nodes.length,
        })),
        passes: result.passes.reduce((count, item) => count + item.nodes.length, 0),
    }))`);
}

await mkdir(outDir, { recursive: true });
await copyFile(new URL('dashboard-k-reference.jpg', outDir), new URL('dashboard-k-reference.jpg', outDir)).catch(() => {});

const port = await freePort();
const chrome = spawn(chromePath, [
    '--headless=new',
    '--disable-gpu',
    '--no-first-run',
    '--no-default-browser-check',
    `--remote-debugging-port=${port}`,
    `--user-data-dir=/tmp/thulika-m0042d-chrome-${port}`,
    '--window-size=1440,900',
    'about:blank',
], { stdio: 'ignore' });

const report = { origin, screenshots: [], overflow: {}, contrast: {}, keyboard: {}, reducedMotion: {}, performance: {}, functional: {} };

try {
    const cdp = await connect(port);
    await cdp.send('Page.enable');
    await cdp.send('Runtime.enable');

    const admin = await loadAdminEnv();
    await setViewport(cdp, 1440, 900);
    await visit(cdp, '/login');
    await evaluate(cdp, `(() => {
        document.querySelector('#email').value = ${JSON.stringify(admin.ADMIN_EMAIL)};
        document.querySelector('#password').value = ${JSON.stringify(admin.ADMIN_PASSWORD)};
        document.querySelector('form').submit();
    })()`);
    await delay(1400);
    await evaluate(cdp, `(() => {
        const field = document.querySelector('#recovery_code');
        if (!field) throw new Error('two-factor challenge missing');
        field.value = ${JSON.stringify(admin.ADMIN_RECOVERY)};
        field.form.submit();
    })()`);
    await delay(1400);

    await visit(cdp, '/admin');
    report.functional.dashboard = await evaluate(cdp, `({
        title: document.title,
        greeting: document.body.innerText.includes('Thulika Hampers today'),
        products: document.body.innerText.includes('Total products'),
        featured: document.body.innerText.includes('Featured hampers'),
        alerts: document.body.innerText.includes('Low-stock alerts'),
        actions: document.body.innerText.includes('Add product') && document.body.innerText.includes('Manage inventory'),
        revenue: document.body.innerText.includes('Revenue') || document.body.innerText.includes('Best-selling'),
        search: Boolean(document.querySelector('#admin-global-search')),
        notify: Boolean(document.querySelector('[data-admin-notify-toggle]')),
    })`);

    await evaluate(cdp, `document.querySelector('[data-admin-notify-toggle]')?.click()`);
    await delay(200);
    report.functional.notifyOpen = await evaluate(cdp, `document.querySelector('[data-admin-notify]')?.classList.contains('is-open')`);
    await evaluate(cdp, `document.querySelector('[data-admin-profile-toggle]')?.click()`);
    await delay(200);
    report.functional.profileOpen = await evaluate(cdp, `document.querySelector('[data-admin-profile]')?.classList.contains('is-open')`);

    await evaluate(cdp, `(() => {
        const field = document.querySelector('#admin-global-search');
        field.value = 'Rose';
        field.form.submit();
    })()`);
    await delay(1200);
    report.functional.search = await evaluate(cdp, `location.pathname === '/admin/search' && document.body.innerText.includes('Rose Reverie')`);

    await visit(cdp, '/admin');
    await evaluate(cdp, `document.querySelector('a[href*="/admin/products/create"]')?.focus()`);
    report.keyboard.addProductFocused = await evaluate(cdp, `document.activeElement?.textContent?.includes('Add product') || document.activeElement?.getAttribute('href')?.includes('/admin/products/create')`);

    await cdp.send('Emulation.setEmulatedMedia', { features: [{ name: 'prefers-reduced-motion', value: 'reduce' }] });
    await visit(cdp, '/admin');
    report.reducedMotion.dashboard = await evaluate(cdp, `getComputedStyle(document.querySelector('.suite-kpi')).transitionDuration`);
    await cdp.send('Emulation.setEmulatedMedia', { features: [] });

    for (const width of [320, 375, 390, 768, 1024, 1440, 1920]) {
        await setViewport(cdp, width, width < 768 ? 812 : 900);
        await visit(cdp, '/admin');
        report.overflow[`dashboard-${width}`] = await overflow(cdp);
        if ([320, 375, 390, 768, 1024, 1440, 1920].includes(width)) {
            await screenshot(cdp, `dashboard-${width}.png`, width < 1024);
            report.screenshots.push(`dashboard-${width}.png`);
        }
        if (width === 1440) {
            await screenshot(cdp, 'dashboard-1440-viewport.png', false);
            report.screenshots.push('dashboard-1440-viewport.png');
            report.contrast.dashboard = await runAxe(cdp);
            report.performance.dashboard = await evaluate(cdp, `(() => {
                const nav = performance.getEntriesByType('navigation')[0];
                const paint = Object.fromEntries(performance.getEntriesByType('paint').map((entry) => [entry.name, Math.round(entry.startTime)]));
                return {
                    loadMs: Math.round(nav.loadEventEnd),
                    domContentLoadedMs: Math.round(nav.domContentLoadedEventEnd),
                    firstPaint: paint['first-paint'] ?? null,
                    firstContentfulPaint: paint['first-contentful-paint'] ?? null,
                };
            })()`);
        }
    }

    await setViewport(cdp, 1440, 900);
    await visit(cdp, '/admin/products');
    report.overflow['products-1440'] = await overflow(cdp);
    await screenshot(cdp, 'admin-products-1440.png', false);
    report.screenshots.push('admin-products-1440.png');

    await writeFile(new URL('report.json', outDir), JSON.stringify(report, null, 2));
    console.log(JSON.stringify({
        screenshots: report.screenshots.length,
        overflowFailures: Object.values(report.overflow).filter((item) => item.overflow).length,
        functional: report.functional,
        contrast: report.contrast.dashboard,
        performance: report.performance.dashboard,
    }, null, 2));
} finally {
    chrome.kill('SIGTERM');
}
