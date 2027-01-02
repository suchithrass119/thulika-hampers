/**
 * Local homepage verification. Uses the installed Chrome. No extra packages.
 *
 *   node scripts/verify-homepage.mjs
 */
import { spawn } from 'node:child_process';
import { mkdir, writeFile } from 'node:fs/promises';
import { createServer } from 'node:net';
import { setTimeout as delay } from 'node:timers/promises';

const origin = process.env.APP_URL?.replace(/\/$/, '') || 'http://thulika.localhost';
const outDir = new URL('../docs/m003-homepage/', import.meta.url);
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

const port = await freePort();
const userData = `/tmp/thulika-homepage-chrome-${port}`;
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
    widths: {},
    interactions: {},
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
    await cdp.send('Console.enable').catch(() => {});

    await cdp.send('Emulation.setDeviceMetricsOverride', {
        width: 1440,
        height: 900,
        deviceScaleFactor: 1,
        mobile: false,
    });
    await cdp.send('Page.navigate', { url: `${origin}/` });
    await delay(1500);

    const loaded = await evaluate(cdp, `document.readyState`);
    if (loaded !== 'complete') {
        await delay(1500);
    }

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

    report.performance = await evaluate(cdp, `(() => {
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
            layoutShift: performance.getEntriesByType('layout-shift').filter((entry) => !entry.hadRecentInput).reduce((sum, entry) => sum + entry.value, 0),
        };
    })()`);

    for (const width of widths) {
        const mobile = width < 1024;
        await cdp.send('Emulation.setDeviceMetricsOverride', {
            width,
            height: width < 768 ? 720 : 900,
            deviceScaleFactor: 1,
            mobile,
        });
        await evaluate(cdp, `window.scrollTo(0, 0)`);
        await delay(1600);

        const metrics = await evaluate(cdp, `(() => {
            const doc = document.documentElement;
            const overflowing = [...document.querySelectorAll('body *')].filter((element) => {
                const box = element.getBoundingClientRect();
                return box.width > 0 && (box.right > doc.clientWidth + 2 || box.left < -2);
            }).slice(0, 8).map((element) => element.className || element.tagName);
            const broken = [...document.images].filter((image) => image.complete && image.naturalWidth === 0).map((image) => image.currentSrc || image.src);
            const menu = document.querySelector('.site-header__menu');
            const nav = document.querySelector('.site-header__nav');
            const footer = document.querySelector('.site-footer');
            const cards = document.querySelectorAll('.product-card').length;
            return {
                clientWidth: doc.clientWidth,
                scrollWidth: doc.scrollWidth,
                overflow: doc.scrollWidth > doc.clientWidth + 1,
                overflowing,
                broken,
                menuDisplay: menu ? getComputedStyle(menu).display : null,
                navDisplay: nav ? getComputedStyle(nav).display : null,
                footerVisible: Boolean(footer && footer.getBoundingClientRect().height > 0),
                cards,
                buttons: document.querySelectorAll('a.btn, button.btn').length,
            };
        })()`);

        const navNeeded = metrics.navDisplay === 'none';
        if (navNeeded) {
            await evaluate(cdp, `document.querySelector('[data-open="mobile-nav"]')?.click()`);
            await delay(250);
            metrics.mobileNavOpen = await evaluate(cdp, `document.getElementById('mobile-nav')?.open || false`);
            await screenshot(cdp, `mobile-nav-${width}.png`, false);
            await evaluate(cdp, `document.getElementById('mobile-nav')?.close()`);
        } else {
            metrics.navLinkWrap = await evaluate(cdp, `[...document.querySelectorAll('.site-header__nav .nav-link')].some((link) => link.getBoundingClientRect().height > 48)`);
        }

        const size = await screenshot(cdp, `home-${width}-full.png`, true);
        await screenshot(cdp, `home-${width}-viewport.png`, false);
        await evaluate(cdp, `document.getElementById('featured')?.scrollIntoView()`);
        await delay(1200);
        await screenshot(cdp, `home-${width}-products.png`, false);
        await evaluate(cdp, `document.querySelector('.site-footer')?.scrollIntoView({ block: 'end' })`);
        await delay(1200);
        await screenshot(cdp, `home-${width}-footer.png`, false);
        report.widths[width] = { ...metrics, fullPage: size };
    }

    await cdp.send('Emulation.setDeviceMetricsOverride', {
        width: 1440,
        height: 900,
        deviceScaleFactor: 1,
        mobile: false,
    });
    await cdp.send('Page.navigate', { url: `${origin}/` });
    await delay(1200);

    report.interactions = await evaluate(cdp, `(() => {
        const ids = [...document.querySelectorAll('[id]')].map((element) => element.id);
        const missing = [...document.querySelectorAll('a[href^="#"]')]
            .map((link) => link.getAttribute('href').slice(1))
            .filter((id) => id && !ids.includes(id));
        return {
            title: document.title,
            h1: document.querySelectorAll('h1').length,
            sample: document.body.innerText.includes('Sample data'),
            missingAnchors: [...new Set(missing)],
            noindex: document.querySelector('meta[name="robots"]')?.content || '',
        };
    })()`);

    await evaluate(cdp, `document.querySelector('.product-card__action [data-slug="midnight-keepsake"]')?.click()`);
    await delay(400);
    report.interactions.addToBag = await evaluate(cdp, `({
        bagOpen: document.getElementById('bag')?.open || false,
        bagText: document.getElementById('bag')?.innerText || '',
    })`);
    await evaluate(cdp, `document.getElementById('bag')?.close()`);

    await evaluate(cdp, `document.getElementById('c-name')?.focus()`);
    await cdp.send('Input.insertText', { text: 'Meera' });
    await delay(200);
    report.interactions.personalise = await evaluate(cdp, `document.querySelector('.gift-note')?.textContent.replace(/\\s+/g, ' ').trim()`);

    await evaluate(cdp, `[...document.querySelectorAll('button')].find((node) => node.textContent.includes('Enquiries are not open yet'))?.click()`);
    await delay(300);
    report.interactions.enquiry = await evaluate(cdp, `document.body.innerText.includes('Nothing was sent.')`);

    await evaluate(cdp, `document.querySelector('[data-open="search"]')?.click()`);
    await delay(200);
    report.interactions.searchOpen = await evaluate(cdp, `document.getElementById('search')?.open || false`);
    await evaluate(cdp, `document.getElementById('search')?.close()`);

    report.interactions.reducedMotionCss = await evaluate(cdp, `getComputedStyle(document.documentElement).scrollBehavior`);

    await cdp.send('Emulation.setDeviceMetricsOverride', {
        width: 1440,
        height: 900,
        deviceScaleFactor: 1,
        mobile: false,
    });
    await cdp.send('Page.navigate', { url: `${origin}/dev/design-system/preview/timeless?view=clean` });
    await delay(1200);
    await screenshot(cdp, 'before-design-a-1440-full.png', true);
    await screenshot(cdp, 'before-design-a-1440-viewport.png', false);

    await writeFile(new URL('report.json', outDir), JSON.stringify(report, null, 2));
    console.log(JSON.stringify(report, null, 2));
} finally {
    chrome.kill('SIGTERM');
}
