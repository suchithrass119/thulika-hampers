/*
 * Opens the local design showcase in Chrome and checks every direction at every
 * agreed width: overflow, small text, console errors, CSP violations, axe-core
 * accessibility rules and working interactions. Local addresses only.
 *
 *   node scripts/verify-design.mjs [base URL] [output folder]
 */
import { spawn } from 'node:child_process';
import { mkdirSync, mkdtempSync, readFileSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const base = new URL(process.argv[2] ?? process.env.THULIKA_URL ?? 'http://thulika.localhost');
const out = process.argv[3] ?? '.tools/design-review';
const directions = ['timeless', 'romantic', 'artisan'];
const widths = [320, 375, 390, 768, 1024, 1440, 1920];

if (!isLocalHost(base.hostname)) {
    throw new Error('This script only checks a local site.');
}

function isLocalHost(hostname) {
    return hostname === '127.0.0.1' || hostname === 'localhost' || hostname.endsWith('.localhost');
}

mkdirSync(out, { recursive: true });
const axe = readFileSync('node_modules/axe-core/axe.min.js', 'utf8');
const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

const chrome = spawn('google-chrome', ['--headless=new', '--no-first-run', '--hide-scrollbars', '--remote-debugging-port=0', `--user-data-dir=${mkdtempSync(join(tmpdir(), 'thulika-chrome-'))}`, 'about:blank'], { stdio: ['ignore', 'ignore', 'pipe'] });
const endpoint = await new Promise((resolve, reject) => {
    let text = '';
    chrome.stderr.on('data', (chunk) => {
        text += chunk;
        const match = text.match(/ws:\/\/\S+/);
        if (match) resolve(new URL(match[0]));
    });
    setTimeout(() => reject(new Error('Chrome did not start')), 15000).unref();
});
const target = (await (await fetch(`http://${endpoint.host}/json`)).json()).find((item) => item.type === 'page');
const socket = new WebSocket(target.webSocketDebuggerUrl);
await new Promise((resolve) => socket.addEventListener('open', resolve, { once: true }));

let id = 0;
const waiting = new Map();
let messages = [];
let requests = [];
let loaded = () => {};
socket.addEventListener('message', ({ data }) => {
    const { id: reply, result, error, method, params } = JSON.parse(data);
    if (reply) {
        const { resolve, reject } = waiting.get(reply);
        waiting.delete(reply);
        return error ? reject(new Error(error.message)) : resolve(result);
    }
    if (method === 'Page.loadEventFired') loaded();
    if (method === 'Runtime.exceptionThrown') messages.push(params.exceptionDetails.exception?.description ?? params.exceptionDetails.text);
    if (method === 'Runtime.consoleAPICalled' && ['error', 'warning'].includes(params.type)) messages.push(params.args.map((a) => a.value ?? a.description).join(' '));
    if (method === 'Log.entryAdded' && ['error', 'warning'].includes(params.entry.level)) messages.push(`${params.entry.text} ${params.entry.url ?? ''}`);
    if (method === 'Network.requestWillBeSent') requests.push(params.request.url);
});
const send = (method, params = {}) => new Promise((resolve, reject) => {
    waiting.set(++id, { resolve, reject });
    socket.send(JSON.stringify({ id, method, params }));
});
const run = async (expression) => {
    const { result, exceptionDetails } = await send('Runtime.evaluate', { expression, awaitPromise: true, returnByValue: true });
    if (exceptionDetails) throw new Error(exceptionDetails.exception?.description ?? exceptionDetails.text);
    return result.value;
};
const open = async (direction, width, { motion = false, height = width < 700 ? 844 : 1000 } = {}) => {
    messages = [];
    requests = [];
    await send('Emulation.setDeviceMetricsOverride', { width, height, deviceScaleFactor: 1, mobile: width < 700 });
    await send('Emulation.setEmulatedMedia', { features: [{ name: 'prefers-reduced-motion', value: motion ? 'no-preference' : 'reduce' }] });
    const ready = new Promise((resolve) => { loaded = resolve; });
    await send('Page.navigate', { url: new URL(`/dev/design-system?direction=${direction}`, base).href });
    await ready;
    await run('document.fonts.ready.then(() => true)');
    await sleep(250);
};
const shot = async (name, width = null) => {
    if (width) {
        // A tall window, because capturing beyond the viewport miscalculates container units.
        const height = Math.min(await run('document.documentElement.scrollHeight'), 16000);
        await send('Emulation.setDeviceMetricsOverride', { width, height, deviceScaleFactor: 1, mobile: width < 700 });
        await sleep(400);
    }
    writeFileSync(join(out, `${name}.png`), Buffer.from((await send('Page.captureScreenshot', { format: 'png' })).data, 'base64'));
};
const press = async (key, code, keyCode) => {
    for (const type of ['keyDown', 'keyUp']) await send('Input.dispatchKeyEvent', { type, key, code, windowsVirtualKeyCode: keyCode });
};

for (const domain of ['Page', 'Runtime', 'Log', 'Network']) await send(`${domain}.enable`);

const failures = [];
let checks = 0;
const check = (name, passed, detail = '') => {
    checks++;
    if (!passed) failures.push(`${name}${detail ? `: ${detail}` : ''}`);
};
const loadImages = `(async () => { document.querySelectorAll('img[loading=lazy]').forEach((i) => { i.loading = 'eager'; }); await Promise.all([...document.images].filter((i) => i.currentSrc || i.src).map((i) => i.decode().catch(() => {}))); return [...document.images].filter((i) => i.src && !i.naturalWidth).map((i) => i.src); })()`;

for (const direction of directions) {
    for (const width of widths) {
        const label = `${direction} ${width}px`;
        await open(direction, width);
        const broken = await run(loadImages);
        check(`${label} images`, broken.length === 0, broken.join(', '));

        const layout = await run(`(() => {
            const page = document.documentElement;
            const name = (e) => e.tagName.toLowerCase() + '.' + String(e.className.baseVal ?? e.className).split(' ')[0] + ' "' + e.textContent.trim().slice(0, 25) + '"';
            const visible = [...document.querySelectorAll('main *, footer *')].filter((e) => e.checkVisibility({ visibilityProperty: true }) && !e.closest('svg, .sr-only'));
            return {
                overflow: page.scrollWidth - page.clientWidth,
                wide: visible.filter((e) => !e.closest('.phones, .hero, .ornament-box') && e.getBoundingClientRect().right > page.clientWidth + 1).map(name).slice(0, 4),
                clipped: visible.filter((e) => {
                    // Text that is wider than the block holding it.
                    const text = [...e.childNodes].filter((n) => n.nodeType === 3 && n.data.trim());
                    let block = e;
                    while (getComputedStyle(block).display.startsWith('inline') && block.parentElement) block = block.parentElement;
                    const { left, right } = block.getBoundingClientRect();
                    return text.some((n) => { const r = document.createRange(); r.selectNodeContents(n); const b = r.getBoundingClientRect(); return b.right > right + 2 || b.left < left - 2; });
                }).map(name).slice(0, 4),
                small: visible.filter((e) => [...e.childNodes].some((n) => n.nodeType === 3 && n.data.trim()) && parseFloat(getComputedStyle(e).fontSize) < 12).map(name).slice(0, 4),
                targets: visible.filter((e) => e.matches('button, .btn, .icon-btn, .control') && (e.offsetHeight < 44 || e.offsetWidth < 44)).map(name).slice(0, 4),
            };
        })()`);
        check(`${label} phone previews have a real width`, await run(`[...document.querySelectorAll('.phone')].every((e) => e.offsetWidth >= 240)`));
        check(`${label} ribbon clear of the hero buttons`, await run(`(() => {
            const ribbon = document.querySelector('.hero .ribbon');
            if (!ribbon) return true;
            return [...document.querySelectorAll('main > .hero .hero__actions > *')].every((e) => {
                const b = e.getBoundingClientRect();
                return [...ribbon.querySelectorAll('.ribbon__front, .ribbon__back')].every((path) => {
                    const inverse = path.getScreenCTM().inverse();
                    return [[b.left, b.bottom], [(b.left + b.right) / 2, b.bottom], [b.right, b.bottom], [b.left, b.top], [b.right, b.top]].every(([x, y]) => !path.isPointInFill(new DOMPoint(x, y + 4).matrixTransform(inverse)));
                });
            });
        })()`));
        check(`${label} page overflow`, layout.overflow <= 0, `${layout.overflow}px`);
        check(`${label} elements past the edge`, layout.wide.length === 0, layout.wide.join(' | '));
        check(`${label} clipped text`, layout.clipped.length === 0, layout.clipped.join(' | '));
        check(`${label} text under 12px`, layout.small.length === 0, layout.small.join(' | '));
        check(`${label} targets under 44px`, layout.targets.length === 0, layout.targets.join(' | '));

        await run(`${axe}; true`);
        const problems = await run(`axe.run(document, { runOnly: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa', 'best-practice'] }).then((r) => r.violations.map((v) => v.id + ' (' + v.nodes.length + ') ' + v.nodes.slice(0, 3).map((n) => n.target.join(' ') + ' ' + (n.any[0]?.message ?? '')).join(' ; ')))`);
        check(`${label} axe`, problems.length === 0, problems.join('\n      '));
        check(`${label} console and CSP`, messages.length === 0, messages.join(' | '));
        const foreign = requests.filter((url) => !url.startsWith('data:') && new URL(url).origin !== base.origin);
        check(`${label} external requests`, foreign.length === 0, foreign.join(', '));
        await shot(`${direction}-${width}`);
        if ([390, 1440].includes(width)) await shot(`${direction}-${width}-full`, width);
    }

    // Interactions, with motion allowed.
    await open(direction, 1440, { motion: true });
    check(`${direction} nothing hidden above the fold`, await run(`[...document.querySelectorAll('.hero h1, .hero p, .hero .btn')].every((e) => getComputedStyle(e).opacity === '1')`));
    await run(`document.querySelector('.product-card__action .btn').focus(); document.querySelector('.product-card__action .btn').click()`);
    await sleep(900);
    check(`${direction} bag opens with one gift`, await run(`document.querySelector('#bag').open && document.querySelectorAll('.bag-line').length === 1`));
    await run(`document.querySelector('.bag-line [aria-label="One more"]').click()`);
    await sleep(100);
    check(`${direction} subtotal follows quantity`, (await run(`document.querySelector('.drawer__foot .price').textContent`)) === '₹6,900');
    check(`${direction} focus stays in the bag`, await run(`document.querySelector('#bag').contains(document.activeElement)`));
    await shot(`${direction}-bag`);
    await press('Escape', 'Escape', 27);
    await sleep(700);
    check(`${direction} Escape closes the bag and returns focus`, await run(`!document.querySelector('#bag').open && document.activeElement.matches('.product-card__action .btn')`));
    await run(`document.querySelector('.product-card__wish').click()`);
    await sleep(150);
    check(`${direction} wishlist saves and announces`, await run(`document.querySelector('.product-card__wish').getAttribute('aria-pressed') === 'true' && document.querySelector('.toast').textContent.includes('saved to your wishlist')`));
    await run(`document.querySelector('.gift-box').scrollIntoView({ block: 'center', behavior: 'instant' }); document.querySelector('.gift-box').parentElement.querySelector('button').click()`);
    await sleep(2600);
    check(`${direction} gift opens`, await run(`document.querySelector('[data-gift=lid]').hasAttribute('transform') && document.querySelector('.gift-box').parentElement.querySelector('button').textContent.includes('Wrap it again')`));
    await shot(`${direction}-gift-open`);
    // Scroll through the page, then nothing may be left hidden.
    await run(`(async () => { for (let y = 0; y < document.body.scrollHeight; y += 400) { window.scrollTo({ top: y, behavior: 'instant' }); await new Promise((r) => setTimeout(r, 60)); } })()`);
    await sleep(2800);
    check(`${direction} all content visible after scrolling`, await run(`[...document.querySelectorAll('[data-rise], [data-reveal]')].every((e) => { const s = getComputedStyle(e); return s.opacity === '1' && s.clipPath === 'none'; })`));
    check(`${direction} console and CSP while interacting`, messages.length === 0, messages.join(' | '));

    await open(direction, 390, { motion: true });
    await run(`document.querySelector('.site-header__menu').click()`);
    await sleep(900);
    check(`${direction} mobile menu opens`, await run(`document.querySelector('#mobile-nav').open`));
    await shot(`${direction}-menu`);

    await open(direction, 1440);
    check(`${direction} reduced motion never loads the animation file at start`, !requests.some((url) => url.includes('/motion-')));

    await send('Emulation.setScriptExecutionDisabled', { value: true });
    await open(direction, 390).catch(() => {});
    await shot(`${direction}-no-js`);
    await send('Emulation.setScriptExecutionDisabled', { value: false });
}

// The policy itself: a harmless inline script and inline style must both be refused.
await open('timeless', 1440);
const policy = await run(`(async () => {
    const blocked = [];
    document.addEventListener('securitypolicyviolation', (e) => blocked.push(e.effectiveDirective));
    const script = document.createElement('script'); script.textContent = 'window.inlineRan = true'; document.body.append(script);
    const style = document.createElement('style'); style.textContent = 'body { --inline-ran: 1 }'; document.body.append(style);
    await new Promise((r) => setTimeout(r, 200));
    return { ran: window.inlineRan === true, styled: getComputedStyle(document.body).getPropertyValue('--inline-ran') !== '', blocked };
})()`);
check('CSP blocks inline scripts', !policy.ran && policy.blocked.some((d) => d.startsWith('script-src')), JSON.stringify(policy));
check('CSP blocks inline styles', !policy.styled && policy.blocked.some((d) => d.startsWith('style-src')), JSON.stringify(policy));

socket.close();
chrome.kill();
console.log(`${checks - failures.length} of ${checks} browser checks passed. Screenshots: ${out}`);
failures.forEach((failure) => console.log(`  FAIL ${failure}`));
process.exit(failures.length ? 1 : 0);
