/**
 * Local M004.1 administration verification. Uses installed Chrome.
 * Credentials are read from a private environment file and never written to the report.
 */
import { spawn } from 'node:child_process';
import { mkdir, writeFile, readFile } from 'node:fs/promises';
import { createServer } from 'node:net';
import { setTimeout as delay } from 'node:timers/promises';

const origin = process.env.APP_URL?.replace(/\/$/, '') || 'http://thulika.localhost';
const outDir = new URL('../docs/m004-1-admin/', import.meta.url);
const widths = [320, 375, 390, 768, 1024, 1440, 1920];
const chromePath = process.env.CHROME_PATH || 'google-chrome';
const photo = new URL('../resources/images/storefront/product-midnight.jpg', import.meta.url).pathname;
const photoTwo = new URL('../resources/images/storefront/product-rose.jpg', import.meta.url).pathname;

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
        return {
            clientWidth: doc.clientWidth,
            scrollWidth: doc.scrollWidth,
            overflow: doc.scrollWidth > doc.clientWidth + 1,
            overflowing,
            title: document.title,
        };
    })()`);
}

async function loadAdminEnv() {
    const text = await readFile('/tmp/thulika-m0041-browser.env', 'utf8');
    return Object.fromEntries(text.split('\n').filter(Boolean).map((line) => {
        const index = line.indexOf('=');
        return [line.slice(0, index), line.slice(index + 1)];
    }));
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

async function setFiles(cdp, selector, files) {
    await cdp.send('DOM.enable');
    const documentNode = await cdp.send('DOM.getDocument');
    const found = await cdp.send('DOM.querySelector', { nodeId: documentNode.root.nodeId, selector });
    if (!found.nodeId) {
        throw new Error(`File input ${selector} was not found`);
    }
    await cdp.send('DOM.setFileInputFiles', { nodeId: found.nodeId, files });
}

const port = await freePort();
const userData = `/tmp/thulika-admin-chrome-${port}`;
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
    workflows: {},
    widths: {},
    admin: {},
    public: {},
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

    const admin = await loadAdminEnv();

    await visit(cdp, '/login');
    report.workflows.loginPage = await evaluate(cdp, `document.body.innerText.includes('Administrator sign in')`);
    await screenshot(cdp, 'admin-login-1440.png', false);

    await fill(cdp, '#email', admin.EMAIL);
    await fill(cdp, '#password', admin.PASSWORD);
    await submit(cdp, 'form.admin-form');
    report.workflows.afterPassword = await evaluate(cdp, `location.pathname`);

    if ((await evaluate(cdp, `location.pathname`)).includes('two-factor')) {
        await fill(cdp, '#recovery_code', admin.RECOVERY);
        await submit(cdp, 'form.admin-form');
    }
    report.workflows.afterTwoFactor = await evaluate(cdp, `location.pathname`);
    if (report.workflows.afterTwoFactor !== '/admin') {
        throw new Error('Two-factor sign-in did not reach the administration dashboard');
    }

    await visit(cdp, '/admin');
    report.admin.dashboard = await evaluate(cdp, `document.body.innerText.includes('Total products') && document.title.includes('Dashboard')`);
    report.performance.dashboard = await evaluate(cdp, `(() => {
        const nav = performance.getEntriesByType('navigation')[0];
        return { loadMs: Math.round(nav.loadEventEnd), title: document.title };
    })()`);
    await screenshot(cdp, 'admin-dashboard-1440.png', true);
    await screenshot(cdp, 'admin-sidebar-expanded-1440.png', false);

    await evaluate(cdp, `document.querySelector('[data-admin-nav-toggle]')?.click()`);
    await delay(300);
    await screenshot(cdp, 'admin-sidebar-collapsed-1440.png', false);
    await evaluate(cdp, `document.querySelector('[data-admin-nav-toggle]')?.click()`);

    await visit(cdp, '/admin/categories/create');
    await fill(cdp, '#name', 'M0041 Browser Gifts');
    await fill(cdp, '#slug', 'm0041-browser-gifts');
    await fill(cdp, '#description', 'Disposable parent category for verification.');
    await submit(cdp, 'form.admin-form');
    report.workflows.category = await evaluate(cdp, `document.body.innerText.includes('Category saved') || document.body.innerText.includes('M0041 Browser Gifts')`);

    await visit(cdp, '/admin/categories/create');
    await fill(cdp, '#name', 'M0041 Browser Boxes');
    await fill(cdp, '#slug', 'm0041-browser-boxes');
    await fill(cdp, '#description', 'Disposable subcategory for verification.');
    await evaluate(cdp, `document.getElementById('parent_id').value = [...document.getElementById('parent_id').options].find((option) => option.textContent.includes('M0041 Browser Gifts'))?.value || ''`);
    await submit(cdp, 'form.admin-form');
    report.workflows.subcategory = await evaluate(cdp, `Boolean(document.getElementById('parent_id')?.selectedOptions[0]?.textContent.includes('M0041 Browser Gifts'))`);

    await visit(cdp, '/admin/occasions/create');
    await fill(cdp, '#name', 'M0041 Housewarming');
    await fill(cdp, '#slug', 'm0041-housewarming');
    await fill(cdp, '#tagline', 'Disposable occasion');
    await submit(cdp, 'form.admin-form');
    report.workflows.occasion = await evaluate(cdp, `document.body.innerText.includes('Occasion saved') || document.body.innerText.includes('M0041 Housewarming')`);

    await visit(cdp, '/admin/collections/create');
    await fill(cdp, '#name', 'M0041 Curated Gifts');
    await fill(cdp, '#slug', 'm0041-curated-gifts');
    await fill(cdp, '#tagline', 'Disposable curated collection');
    await evaluate(cdp, `document.getElementById('is_demo') && (document.getElementById('is_demo').checked = true)`);
    await submit(cdp, 'form.admin-form');
    report.workflows.collection = await evaluate(cdp, `document.body.innerText.includes('Collection saved') || document.body.innerText.includes('M0041 Curated Gifts')`);

    await visit(cdp, '/admin/products/create');
    await screenshot(cdp, 'admin-product-create-1440.png', true);
    await fill(cdp, '#name', 'M0041 Browser Hamper');
    await fill(cdp, '#slug', 'm0041-browser-hamper');
    await fill(cdp, '#sku', 'TH-M41-001');
    await fill(cdp, '#summary', 'Disposable verification hamper.');
    await fill(cdp, '#description', 'Created only for M004.1 browser verification.');
    await fill(cdp, '#regular_price', '1800');
    await fill(cdp, '#discounted_price', '1500');
    await fill(cdp, '#stock', '6');
    await evaluate(cdp, `document.getElementById('status').value = 'draft'`);
    await evaluate(cdp, `document.querySelector('input[name="is_featured"]').checked = true`);
    await evaluate(cdp, `document.querySelector('input[name="is_demo"]').checked = true`);
    await evaluate(cdp, `[...document.querySelectorAll('input[name="categories[]"]')].forEach((box) => { if (box.parentElement.textContent.includes('M0041 Browser')) box.checked = true; })`);
    await evaluate(cdp, `[...document.querySelectorAll('input[name="occasions[]"]')].forEach((box) => { if (box.parentElement.textContent.includes('M0041 Housewarming')) box.checked = true; })`);
    await evaluate(cdp, `[...document.querySelectorAll('input[name="collections[]"]')].forEach((box) => { if (box.parentElement.textContent.includes('M0041 Curated Gifts')) box.checked = true; })`);
    await submit(cdp, 'form.admin-form');
    report.workflows.productCreate = await evaluate(cdp, `location.pathname.includes('/edit') && document.body.innerText.includes('Product saved')`);
    const editPath = await evaluate(cdp, `location.pathname`);

    try {
        await setFiles(cdp, '#images', [photo, photoTwo]);
        await fill(cdp, '#alt_text', 'Disposable verification photograph');
        await submit(cdp, 'form[enctype="multipart/form-data"]');
        report.workflows.images = await evaluate(cdp, `document.body.innerText.includes('Image') && document.querySelectorAll('.admin-images img').length >= 1`);
    } catch (error) {
        report.workflows.images = `UNTESTED: ${error.message}`;
    }

    await visit(cdp, editPath);
    await screenshot(cdp, 'admin-product-edit-1440.png', true);
    await fill(cdp, '#regular_price', '1900');
    await fill(cdp, '#discounted_price', '1600');
    await fill(cdp, '#stock', '7');
    await evaluate(cdp, `document.getElementById('status').value = 'active'`);
    await submit(cdp, 'form.admin-form');
    report.workflows.productPublish = await evaluate(cdp, `document.body.innerText.includes('Product saved')`);

    await visit(cdp, '/shop/m0041-browser-hamper');
    report.public.productVisible = await evaluate(cdp, `document.body.innerText.includes('M0041 Browser Hamper') && document.body.innerText.includes('₹1,600')`);
    await visit(cdp, '/');
    report.public.homepageFeatured = await evaluate(cdp, `document.body.innerText.includes('M0041 Browser Hamper')`);
    await visit(cdp, '/shop?q=M0041');
    report.public.search = await evaluate(cdp, `document.body.innerText.includes('M0041 Browser Hamper')`);

    await visit(cdp, '/admin/inventory');
    report.admin.inventory = await evaluate(cdp, `document.body.innerText.includes('TH-M41-001')`);
    await evaluate(cdp, `[...document.querySelectorAll('a')].find((link) => link.textContent.includes('Adjust / history') && link.closest('tr')?.innerText.includes('TH-M41-001'))?.click()`);
    await delay(1400);
    await screenshot(cdp, 'admin-inventory-history-1440.png', true);
    await fill(cdp, '#stock', '5');
    await evaluate(cdp, `document.getElementById('reason').value = 'recount'`);
    await fill(cdp, '#note', 'Disposable recount');
    await submit(cdp, 'form.admin-form');
    report.workflows.stock = await evaluate(cdp, `document.body.innerText.includes('Stock updated') && document.body.innerText.includes('5')`);

    await visit(cdp, '/admin/products?q=M0041');
    report.admin.productSearch = await evaluate(cdp, `document.body.innerText.includes('M0041 Browser Hamper')`);
    await screenshot(cdp, 'admin-products-1440.png', true);
    await screenshot(cdp, 'admin-products-filters-1440.png', false);
    await evaluate(cdp, `document.querySelector('[data-confirm]')?.click()`);
    await delay(300);
    await screenshot(cdp, 'admin-confirm-dialog-1440.png', false);
    await evaluate(cdp, `document.querySelector('dialog[open] [data-close]')?.click()`);

    await visit(cdp, '/admin/categories');
    await screenshot(cdp, 'admin-categories-1440.png', true);
    await visit(cdp, '/admin/occasions');
    await screenshot(cdp, 'admin-occasions-1440.png', true);
    await visit(cdp, '/admin/collections');
    await screenshot(cdp, 'admin-collections-1440.png', true);
    await visit(cdp, '/admin/inventory');
    await screenshot(cdp, 'admin-inventory-1440.png', true);

    await visit(cdp, editPath);
    await evaluate(cdp, `document.querySelector('[data-confirm="archive-product"]')?.click()`);
    await delay(200);
    await evaluate(cdp, `document.querySelector('#archive-product button[type="submit"]')?.click()`);
    await delay(1400);
    report.workflows.archive = await evaluate(cdp, `document.body.innerText.includes('Product archived')`);
    await visit(cdp, '/shop/m0041-browser-hamper');
    report.public.archivedHidden = await evaluate(cdp, `document.title.includes('Not Found') || !document.body.innerText.includes('M0041 Browser Hamper')`);

    for (const width of widths) {
        await cdp.send('Emulation.setDeviceMetricsOverride', {
            width,
            height: width < 768 ? 720 : 900,
            deviceScaleFactor: 1,
            mobile: width < 1024,
        });
        await visit(cdp, '/admin');
        report.widths[`dashboard-${width}`] = await pageMetrics(cdp);
        await screenshot(cdp, `admin-dashboard-${width}.png`, false);
        if (width < 1024) {
            await evaluate(cdp, `document.querySelector('[data-admin-nav-toggle]')?.click()`);
            await delay(250);
            await screenshot(cdp, `admin-nav-${width}.png`, false);
            await evaluate(cdp, `document.querySelector('[data-admin-backdrop]')?.click()`);
        }
        await visit(cdp, '/admin/products');
        report.widths[`products-${width}`] = await pageMetrics(cdp);
        await screenshot(cdp, `admin-products-${width}.png`, false);
    }

    await cdp.send('Emulation.setDeviceMetricsOverride', {
        width: 768,
        height: 900,
        deviceScaleFactor: 1,
        mobile: true,
    });
    await visit(cdp, '/admin/products');
    await screenshot(cdp, 'admin-products-768-tablet.png', true);

    await evaluate(cdp, `document.querySelector('[data-admin-profile-toggle]')?.click()`);
    await evaluate(cdp, `[...document.querySelectorAll('button')].find((button) => button.textContent.includes('Sign out'))?.closest('form')?.submit()`);
    await delay(1200);
    report.workflows.logout = await evaluate(cdp, `location.pathname === '/login' || location.pathname === '/'`);
    await visit(cdp, '/admin');
    report.workflows.protectedAfterLogout = await evaluate(cdp, `location.pathname === '/login'`);
    await visit(cdp, '/admin/products');
    report.workflows.productsProtectedAfterLogout = await evaluate(cdp, `location.pathname === '/login'`);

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
    console.log(JSON.stringify({
        workflows: report.workflows,
        admin: report.admin,
        public: report.public,
        overflow: Object.fromEntries(Object.entries(report.widths).map(([key, value]) => [key, value.overflow])),
        consoleErrors: report.console.length,
        networkErrors: report.network.length,
        performance: report.performance,
    }, null, 2));
} finally {
    chrome.kill('SIGTERM');
}
