/**
 * Capture Login A+ authentication screens.
 * Screenshots never include passwords, QR codes or recovery codes.
 */
import { spawn } from 'node:child_process';
import { mkdir, writeFile, readFile, copyFile } from 'node:fs/promises';
import { createServer } from 'node:net';
import { setTimeout as delay } from 'node:timers/promises';

const origin = process.env.APP_URL?.replace(/\/$/, '') || 'http://thulika.localhost';
const outDir = new URL('../docs/m004-2c-login/', import.meta.url);
const chromePath = process.env.CHROME_PATH || 'google-chrome';
const axeSource = await readFile(new URL('../node_modules/axe-core/axe.min.js', import.meta.url), 'utf8');
const referencePath = '/tmp/thulika-m0042c/login-reference.jpg';
const docsReference = new URL('login-reference.jpg', outDir);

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
        rememberChecked: document.querySelector('input[name="remember"]')?.checked ?? null,
    })`);
}

async function runAxe(cdp) {
    await evaluate(cdp, axeSource);
    return evaluate(cdp, `axe.run(document).then((result) => ({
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
try {
    await copyFile(referencePath, docsReference);
} catch {
    // Keep the committed reference if the temporary copy is gone.
}

const port = await freePort();
const chrome = spawn(chromePath, [
    '--headless=new',
    '--disable-gpu',
    '--no-first-run',
    '--no-default-browser-check',
    `--remote-debugging-port=${port}`,
    `--user-data-dir=/tmp/thulika-m0042c-chrome-${port}`,
    '--window-size=1440,900',
    'about:blank',
], { stdio: 'ignore' });

const report = { origin, screenshots: [], overflow: {}, contrast: {}, keyboard: {}, reducedMotion: {}, performance: {} };

try {
    const cdp = await connect(port);
    await cdp.send('Page.enable');
    await cdp.send('Runtime.enable');
    await cdp.send('Performance.enable');

    for (const width of [1440, 1024, 768, 390, 375, 320, 1920]) {
        await setViewport(cdp, width, width < 768 ? 812 : 900);
        await visit(cdp, '/login');
        await screenshot(cdp, `login-${width}.png`, true);
        report.screenshots.push(`login-${width}.png`);
        report.overflow[`login-${width}`] = await overflow(cdp);
    }

    await setViewport(cdp, 1440, 900);
    await visit(cdp, '/login');
    report.contrast.login = await runAxe(cdp);
    report.keyboard.login = await evaluate(cdp, `(() => {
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
    await visit(cdp, '/login');
    report.reducedMotion.login = await evaluate(cdp, `window.matchMedia('(prefers-reduced-motion: reduce)').matches`);
    await cdp.send('Emulation.setEmulatedMedia', { features: [] });

    await setViewport(cdp, 1440, 900);
    await visit(cdp, '/forgot-password');
    await screenshot(cdp, 'forgot-password-1440.png', true);
    report.screenshots.push('forgot-password-1440.png');
    report.overflow['forgot-password-1440'] = await overflow(cdp);

    await visit(cdp, '/login');
    await evaluate(cdp, `(() => {
        document.querySelector('#email').value = 'missing@example.test';
        document.querySelector('#password').value = 'wrong-password';
        document.querySelector('form').submit();
    })()`);
    await delay(1400);
    await screenshot(cdp, 'login-error-1440.png', true);
    report.screenshots.push('login-error-1440.png');
    report.overflow['login-error-1440'] = await overflow(cdp);

    const metrics = await cdp.send('Performance.getMetrics');
    report.performance.metrics = Object.fromEntries(metrics.metrics.map((item) => [item.name, item.value]));
    report.performance.resources = await evaluate(cdp, `performance.getEntriesByType('resource').map((item) => ({
        name: item.name.replace(location.origin, ''),
        duration: Math.round(item.duration),
        transferSize: item.transferSize,
    }))`);
    report.performance.navigation = await evaluate(cdp, `(() => {
        const nav = performance.getEntriesByType('navigation')[0];
        return nav ? {
            duration: Math.round(nav.duration),
            domContentLoaded: Math.round(nav.domContentLoadedEventEnd),
            load: Math.round(nav.loadEventEnd),
        } : null;
    })()`);

    await writeFile(new URL('report.json', outDir), JSON.stringify(report, null, 2));
    console.log(JSON.stringify({
        screenshots: report.screenshots.length,
        overflowFailures: Object.values(report.overflow).filter((item) => item.overflow).length,
        axeViolations: report.contrast.login?.violations?.length || 0,
    }, null, 2));
} finally {
    chrome.kill('SIGTERM');
}
