/**
 * Capture M004.2 login and dashboard design previews.
 * Credentials stay in a private environment file and are never written to reports.
 */
import { spawn } from 'node:child_process';
import { mkdir, writeFile, readFile } from 'node:fs/promises';
import { createServer } from 'node:net';
import { setTimeout as delay } from 'node:timers/promises';

const origin = process.env.APP_URL?.replace(/\/$/, '') || 'http://thulika.localhost';
const outDir = new URL('../docs/m004-2-designs/', import.meta.url);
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
}

async function visit(cdp, path) {
    await cdp.send('Page.navigate', { url: path.startsWith('http') ? path : `${origin}${path}` });
    await delay(1400);
}

async function fill(cdp, selector, value) {
    await evaluate(cdp, `(() => {
        const field = document.querySelector(${JSON.stringify(selector)});
        if (!field) throw new Error('Missing field');
        field.value = ${JSON.stringify(value)};
        field.dispatchEvent(new Event('input', { bubbles: true }));
        field.dispatchEvent(new Event('change', { bubbles: true }));
    })()`);
}

async function submit(cdp, selector = 'form') {
    await evaluate(cdp, `document.querySelector(${JSON.stringify(selector)})?.submit()`);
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

const port = await freePort();
const chrome = spawn(chromePath, [
    '--headless=new',
    '--disable-gpu',
    '--no-first-run',
    '--no-default-browser-check',
    `--remote-debugging-port=${port}`,
    `--user-data-dir=/tmp/thulika-m0042-chrome-${port}`,
    '--window-size=1440,900',
    'about:blank',
], { stdio: 'ignore' });

const report = { origin, screenshots: [], overflow: {}, contrast: {}, keyboard: {}, reducedMotion: {} };

try {
    const cdp = await connect(port);
    await cdp.send('Page.enable');
    await cdp.send('Runtime.enable');

    const pages = [
        ['compare', '/dev/m004-2'],
        ['login-a', '/dev/m004-2/login/login-a'],
        ['login-b', '/dev/m004-2/login/login-b'],
        ['login-c', '/dev/m004-2/login/login-c'],
        ['official-login', '/login'],
        ['official-home', '/'],
    ];

    for (const [name, path] of pages) {
        await setViewport(cdp, 1440, 900);
        await visit(cdp, path);
        await screenshot(cdp, `${name}-1440.png`, true);
        report.screenshots.push(`${name}-1440.png`);
        report.contrast[name] = await runAxe(cdp);
    }

    for (const width of [320, 375, 390, 768, 1024, 1440, 1920]) {
        for (const [name, path] of pages.filter(([label]) => label !== 'official-home')) {
            await setViewport(cdp, width, width < 768 ? 812 : 900);
            await visit(cdp, path);
            report.overflow[`${name}-${width}`] = await overflow(cdp);
            if ([375, 768].includes(width) && name !== 'official-login') {
                await screenshot(cdp, `${name}-${width}.png`, true);
                report.screenshots.push(`${name}-${width}.png`);
            }
        }
    }

    await setViewport(cdp, 1440, 900);
    await visit(cdp, '/dev/m004-2/login/login-a');
    report.keyboard.loginA = await evaluate(cdp, `(() => {
        const toggle = document.querySelector('[data-password-toggle]');
        const password = document.querySelector('#password');
        toggle?.focus();
        toggle?.click();
        return {
            toggleFocused: document.activeElement === toggle,
            passwordType: password?.type || null,
            pressed: toggle?.getAttribute('aria-pressed'),
        };
    })()`);

    await cdp.send('Emulation.setEmulatedMedia', { features: [{ name: 'prefers-reduced-motion', value: 'reduce' }] });
    await visit(cdp, '/dev/m004-2/login/login-b');
    report.reducedMotion.loginB = await evaluate(cdp, `window.matchMedia('(prefers-reduced-motion: reduce)').matches`);

    const admin = await loadAdminEnv();
    await cdp.send('Emulation.setEmulatedMedia', { features: [] });
    await setViewport(cdp, 1440, 900);
    await visit(cdp, '/login');
    await fill(cdp, '#email', admin.ADMIN_EMAIL);
    await fill(cdp, '#password', admin.ADMIN_PASSWORD);
    await submit(cdp, 'form');
    await fill(cdp, '#recovery_code', admin.ADMIN_RECOVERY);
    await submit(cdp, 'form');

    const dashboards = [
        ['dashboard-a', '/dev/m004-2/dashboard/dashboard-a'],
        ['dashboard-b', '/dev/m004-2/dashboard/dashboard-b'],
        ['dashboard-c', '/dev/m004-2/dashboard/dashboard-c'],
        ['official-dashboard', '/admin'],
    ];

    for (const [name, path] of dashboards) {
        await setViewport(cdp, 1440, 900);
        await visit(cdp, path);
        await screenshot(cdp, `${name}-1440.png`, true);
        report.screenshots.push(`${name}-1440.png`);
        report.contrast[name] = await runAxe(cdp);
    }

    for (const width of [320, 375, 390, 768, 1024, 1440, 1920]) {
        for (const [name, path] of dashboards) {
            await setViewport(cdp, width, width < 768 ? 812 : 900);
            await visit(cdp, path);
            report.overflow[`${name}-${width}`] = await overflow(cdp);
            if ([375, 768].includes(width) && name !== 'official-dashboard') {
                await screenshot(cdp, `${name}-${width}.png`, true);
                report.screenshots.push(`${name}-${width}.png`);
            }
        }
    }

    await writeFile(new URL('report.json', outDir), JSON.stringify(report, null, 2));
    console.log(JSON.stringify({ screenshots: report.screenshots.length, overflowFailures: Object.values(report.overflow).filter((item) => item.overflow).length }, null, 2));
} finally {
    chrome.kill('SIGTERM');
}
