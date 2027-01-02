/**
 * Capture M004.1 approval screenshots and run live contrast plus catalogue checks.
 * Credentials stay in a private environment file and are never written to reports.
 */
import { spawn } from 'node:child_process';
import { mkdir, writeFile, readFile } from 'node:fs/promises';
import { createServer } from 'node:net';
import { setTimeout as delay } from 'node:timers/promises';

const origin = process.env.APP_URL?.replace(/\/$/, '') || 'http://thulika.localhost';
const outDir = new URL('../docs/m004-1-admin/', import.meta.url);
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
        if (!field) throw new Error('Missing field ${selector}');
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
    const text = await readFile('/tmp/thulika-m0041-browser.env', 'utf8');
    return Object.fromEntries(text.split('\n').filter(Boolean).map((line) => {
        const index = line.indexOf('=');
        return [line.slice(0, index), line.slice(index + 1)];
    }));
}

async function runAxe(cdp) {
    await evaluate(cdp, axeSource);
    return evaluate(cdp, `axe.run(document, { runOnly: { type: 'rule', values: ['color-contrast'] } }).then((result) => ({
        violations: result.violations.map((item) => ({
            id: item.id,
            impact: item.impact,
            nodes: item.nodes.slice(0, 8).map((node) => ({
                target: node.target,
                summary: node.failureSummary,
            })),
        })),
        incomplete: result.incomplete.map((item) => ({
            id: item.id,
            nodes: item.nodes.length,
        })),
        passes: result.passes.reduce((count, item) => count + item.nodes.length, 0),
    }))`);
}

const port = await freePort();
const chrome = spawn(chromePath, [
    '--headless=new',
    '--disable-gpu',
    '--no-first-run',
    '--no-default-browser-check',
    `--remote-debugging-port=${port}`,
    `--user-data-dir=/tmp/thulika-approval-chrome-${port}`,
    '--window-size=1440,900',
    'about:blank',
], { stdio: 'ignore' });

const report = {
    origin,
    screenshots: [],
    contrast: {},
    workflows: {},
};

try {
    await mkdir(outDir, { recursive: true });
    const cdp = await connect(port);
    await cdp.send('Page.enable');
    await cdp.send('Runtime.enable');
    await cdp.send('Emulation.setDeviceMetricsOverride', {
        width: 1440,
        height: 900,
        deviceScaleFactor: 1,
        mobile: false,
    });

    await visit(cdp, '/');
    await screenshot(cdp, 'customer-home-1440.png', true);
    report.screenshots.push('customer-home-1440.png');
    report.contrast.home = await runAxe(cdp);

    await visit(cdp, '/shop');
    await screenshot(cdp, 'customer-shop-1440.png', true);
    report.screenshots.push('customer-shop-1440.png');
    report.contrast.shop = await runAxe(cdp);

    const admin = await loadAdminEnv();
    await visit(cdp, '/login');
    await fill(cdp, '#email', admin.EMAIL);
    await fill(cdp, '#password', admin.PASSWORD);
    await submit(cdp, 'form.admin-form');
    if ((await evaluate(cdp, 'location.pathname')).includes('two-factor')) {
        await fill(cdp, '#recovery_code', admin.RECOVERY);
        await submit(cdp, 'form.admin-form');
    }
    if ((await evaluate(cdp, 'location.pathname')) !== '/admin') {
        throw new Error('Two-factor sign-in did not reach the dashboard');
    }

    await visit(cdp, '/admin');
    await screenshot(cdp, 'admin-dashboard-1440.png', true);
    report.screenshots.push('admin-dashboard-1440.png');
    report.contrast.dashboard = await runAxe(cdp);

    await visit(cdp, '/admin/products');
    await screenshot(cdp, 'admin-products-1440.png', true);
    report.screenshots.push('admin-products-1440.png');
    report.contrast.products = await runAxe(cdp);

    await visit(cdp, '/admin/products/create');
    await screenshot(cdp, 'admin-product-create-1440.png', true);
    report.screenshots.push('admin-product-create-1440.png');
    report.contrast.productCreate = await runAxe(cdp);

    await visit(cdp, '/admin/products');
    const editHref = await evaluate(cdp, `[...document.querySelectorAll('a')].find((link) => link.textContent.trim() === 'Edit' && link.closest('tr')?.innerText.includes('The Midnight Keepsake'))?.href`);
    if (!editHref) {
        throw new Error('Edit link for The Midnight Keepsake was not found');
    }
    await visit(cdp, editHref);
    await screenshot(cdp, 'admin-product-edit-1440.png', true);
    report.screenshots.push('admin-product-edit-1440.png');
    report.contrast.productEdit = await runAxe(cdp);

    await visit(cdp, '/admin/categories');
    await screenshot(cdp, 'admin-categories-1440.png', true);
    report.screenshots.push('admin-categories-1440.png');
    report.contrast.categories = await runAxe(cdp);

    await visit(cdp, '/admin/occasions');
    await screenshot(cdp, 'admin-occasions-1440.png', true);
    report.screenshots.push('admin-occasions-1440.png');
    report.contrast.occasions = await runAxe(cdp);

    await visit(cdp, '/admin/collections');
    await screenshot(cdp, 'admin-collections-1440.png', true);
    report.screenshots.push('admin-collections-1440.png');
    report.contrast.collections = await runAxe(cdp);

    await visit(cdp, '/admin/inventory');
    await screenshot(cdp, 'admin-inventory-1440.png', true);
    report.screenshots.push('admin-inventory-1440.png');
    report.contrast.inventory = await runAxe(cdp);

    await evaluate(cdp, `[...document.querySelectorAll('a')].find((link) => link.textContent.includes('Adjust / history') && link.closest('tr')?.innerText.includes('TH-MID-001'))?.click()`);
    await delay(1400);
    await screenshot(cdp, 'admin-inventory-history-1440.png', true);
    report.screenshots.push('admin-inventory-history-1440.png');
    report.contrast.inventoryHistory = await runAxe(cdp);

    await visit(cdp, '/admin');
    await evaluate(cdp, `document.querySelector('[data-admin-nav-toggle]')?.click()`);
    await delay(300);
    await screenshot(cdp, 'admin-sidebar-collapsed-1440.png', false);
    report.screenshots.push('admin-sidebar-collapsed-1440.png');
    report.workflows.collapsedSidebar = await evaluate(cdp, `document.documentElement.classList.contains('admin-collapsed')`);
    await evaluate(cdp, `document.querySelector('[data-admin-nav-toggle]')?.click()`);

    await cdp.send('Emulation.setDeviceMetricsOverride', {
        width: 375,
        height: 812,
        deviceScaleFactor: 1,
        mobile: true,
    });
    await visit(cdp, '/admin');
    await screenshot(cdp, 'admin-dashboard-375.png', true);
    report.screenshots.push('admin-dashboard-375.png');
    report.contrast.dashboardMobile = await runAxe(cdp);
    await visit(cdp, '/admin/products');
    await screenshot(cdp, 'admin-products-375.png', true);
    report.screenshots.push('admin-products-375.png');
    report.contrast.productsMobile = await runAxe(cdp);

    await cdp.send('Emulation.setDeviceMetricsOverride', {
        width: 1440,
        height: 900,
        deviceScaleFactor: 1,
        mobile: false,
    });

    await visit(cdp, '/admin/occasions/create');
    await fill(cdp, '#name', 'Approval Housewarming');
    await fill(cdp, '#slug', 'approval-housewarming');
    await fill(cdp, '#tagline', 'Disposable approval occasion');
    await evaluate(cdp, `[...document.querySelectorAll('input[name="products[]"]')].forEach((box) => { if (box.parentElement.textContent.includes('The Midnight Keepsake')) box.checked = true; })`);
    await submit(cdp, 'form.admin-form');
    report.workflows.occasionCreate = await evaluate(cdp, `document.body.innerText.includes('Occasion saved') && document.getElementById('name')?.value === 'Approval Housewarming'`);
    await visit(cdp, '/');
    report.workflows.occasionPublic = await evaluate(cdp, `document.body.innerText.includes('Approval Housewarming')`);
    await visit(cdp, '/shop?occasion=approval-housewarming');
    report.workflows.occasionAssigned = await evaluate(cdp, `document.body.innerText.includes('The Midnight Keepsake')`);

    await visit(cdp, '/admin/occasions');
    const occasionEdit = await evaluate(cdp, `[...document.querySelectorAll('a')].find((link) => link.textContent.trim() === 'Edit' && link.closest('tr')?.innerText.includes('Approval Housewarming'))?.href`);
    await visit(cdp, occasionEdit);
    await fill(cdp, '#name', 'Approval Housewarming Edited');
    await submit(cdp, 'form.admin-form');
    report.workflows.occasionEdit = await evaluate(cdp, `document.getElementById('name')?.value === 'Approval Housewarming Edited'`);

    await evaluate(cdp, `document.getElementById('status').value = 'disabled'`);
    await submit(cdp, 'form.admin-form');
    await visit(cdp, '/');
    report.workflows.occasionDeactivated = await evaluate(cdp, `!document.body.innerText.includes('Approval Housewarming Edited')`);

    await visit(cdp, occasionEdit);
    await evaluate(cdp, `document.getElementById('status').value = 'active'`);
    await submit(cdp, 'form.admin-form');
    await visit(cdp, '/');
    report.workflows.occasionActivated = await evaluate(cdp, `document.body.innerText.includes('Approval Housewarming Edited')`);

    await visit(cdp, '/admin/occasions');
    await evaluate(cdp, `[...document.querySelectorAll('tr')].find((row) => row.innerText.includes('Approval Housewarming Edited'))?.querySelector('[data-confirm]')?.click()`);
    await delay(300);
    await evaluate(cdp, `document.querySelector('dialog[open] button[type="submit"]')?.click()`);
    await delay(1400);
    await visit(cdp, '/');
    report.workflows.occasionArchived = await evaluate(cdp, `!document.body.innerText.includes('Approval Housewarming Edited')`);

    await visit(cdp, '/admin/collections/create');
    await fill(cdp, '#name', 'Approval Curated Gifts');
    await fill(cdp, '#slug', 'approval-curated-gifts');
    await fill(cdp, '#tagline', 'Disposable approval collection');
    await evaluate(cdp, `document.getElementById('is_demo') && (document.getElementById('is_demo').checked = true)`);
    await evaluate(cdp, `[...document.querySelectorAll('input[name="products[]"]')].forEach((box) => { if (box.parentElement.textContent.includes('The Midnight Keepsake')) box.checked = true; })`);
    await submit(cdp, 'form.admin-form');
    report.workflows.collectionCreate = await evaluate(cdp, `document.body.innerText.includes('Collection saved') && document.getElementById('name')?.value === 'Approval Curated Gifts'`);
    await visit(cdp, '/shop?collection=approval-curated-gifts');
    report.workflows.collectionPublic = await evaluate(cdp, `document.body.innerText.includes('The Midnight Keepsake') && !document.body.innerText.includes('Rose Reverie')`);
    report.workflows.collectionAssigned = report.workflows.collectionPublic;

    await visit(cdp, '/admin/collections');
    const collectionEdit = await evaluate(cdp, `[...document.querySelectorAll('a')].find((link) => link.textContent.trim() === 'Edit' && link.closest('tr')?.innerText.includes('Approval Curated Gifts'))?.href`);
    await visit(cdp, collectionEdit);
    await fill(cdp, '#name', 'Approval Curated Gifts Edited');
    await submit(cdp, 'form.admin-form');
    report.workflows.collectionEdit = await evaluate(cdp, `document.getElementById('name')?.value === 'Approval Curated Gifts Edited'`);

    await evaluate(cdp, `document.getElementById('status').value = 'disabled'`);
    await submit(cdp, 'form.admin-form');
    await visit(cdp, '/shop?collection=approval-curated-gifts');
    report.workflows.collectionDeactivated = await evaluate(cdp, `!document.body.innerText.includes('The Midnight Keepsake')`);

    await visit(cdp, collectionEdit);
    await evaluate(cdp, `document.getElementById('status').value = 'active'`);
    await submit(cdp, 'form.admin-form');
    await visit(cdp, '/shop?collection=approval-curated-gifts');
    report.workflows.collectionActivated = await evaluate(cdp, `document.body.innerText.includes('The Midnight Keepsake')`);

    await visit(cdp, '/admin/collections');
    await evaluate(cdp, `[...document.querySelectorAll('tr')].find((row) => row.innerText.includes('Approval Curated Gifts Edited'))?.querySelector('[data-confirm]')?.click()`);
    await delay(300);
    await evaluate(cdp, `document.querySelector('dialog[open] button[type="submit"]')?.click()`);
    await delay(1400);
    await visit(cdp, '/shop?collection=approval-curated-gifts');
    report.workflows.collectionArchived = await evaluate(cdp, `!document.body.innerText.includes('The Midnight Keepsake')`);

    await writeFile(new URL('approval-report.json', outDir), JSON.stringify(report, null, 2));
    const contrastSummary = Object.fromEntries(Object.entries(report.contrast).map(([page, result]) => [page, {
        violations: result.violations.length,
        incomplete: result.incomplete.reduce((count, item) => count + item.nodes, 0),
        passes: result.passes,
    }]));
    console.log(JSON.stringify({
        screenshots: report.screenshots,
        workflows: report.workflows,
        contrast: contrastSummary,
        contrastViolations: Object.fromEntries(Object.entries(report.contrast).map(([page, result]) => [page, result.violations])),
    }, null, 2));
} finally {
    chrome.kill('SIGTERM');
}
