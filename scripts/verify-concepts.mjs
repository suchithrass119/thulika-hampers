/*
 * Checks the six homepage previews and the comparison page in Chrome.
 * Local addresses only.
 *
 *   node scripts/verify-concepts.mjs [base URL] [output folder] [--quick] [--only=royal,minimal]
 */
import { spawn } from 'node:child_process';
import { mkdirSync, mkdtempSync, readFileSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const base = new URL(process.argv[2] ?? process.env.THULIKA_URL ?? 'http://thulika.localhost');
const out = process.argv[3] ?? '.tools/concepts';
const quick = process.argv.includes('--quick');
const only = process.argv.find((a) => a.startsWith('--only='))?.slice(7).split(',');
const concepts = only ?? ['royal', 'minimal', 'enchanted', 'timeless', 'romantic', 'artisan'];
const widths = quick ? [390, 1440] : [320, 375, 390, 768, 1024, 1440, 1920];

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
let bytes = 0;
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
    if (method === 'Network.loadingFinished') bytes += params.encodedDataLength;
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
const open = async (path, width, { motion = false, height = width < 700 ? 844 : 960 } = {}) => {
    messages = [];
    requests = [];
    bytes = 0;
    await send('Emulation.setDeviceMetricsOverride', { width, height, deviceScaleFactor: 1, mobile: width < 700 });
    await send('Emulation.setEmulatedMedia', { features: [{ name: 'prefers-reduced-motion', value: motion ? 'no-preference' : 'reduce' }] });
    const ready = new Promise((resolve) => { loaded = resolve; });
    await send('Page.navigate', { url: new URL(path, base).href });
    await ready;
    await run('document.fonts.ready.then(() => true)');
    await sleep(250);
};
const shot = async (name, width = null) => {
    const options = { format: 'jpeg', quality: 82 };
    if (width) {
        const height = Math.min(await run('document.documentElement.scrollHeight'), 16000);
        Object.assign(options, { captureBeyondViewport: true, clip: { x: 0, y: 0, width, height, scale: 1 } });
    }
    writeFileSync(join(out, `${name}.jpg`), Buffer.from((await send('Page.captureScreenshot', options)).data, 'base64'));
};
const press = async (key, code, keyCode) => {
    for (const type of ['keyDown', 'keyUp']) await send('Input.dispatchKeyEvent', { type, key, code, windowsVirtualKeyCode: keyCode });
};

for (const domain of ['Page', 'Runtime', 'Log', 'Network']) await send(`${domain}.enable`);
await send('Network.setCacheDisabled', { cacheDisabled: true });

const failures = [];
let checks = 0;
const check = (name, passed, detail = '') => {
    checks++;
    if (!passed) failures.push(`${name}${detail ? `: ${detail}` : ''}`);
};
const loadImages = `(async () => { document.querySelectorAll('img[loading=lazy]').forEach((i) => { i.loading = 'eager'; }); await Promise.all([...document.images].filter((i) => i.currentSrc || i.src).map((i) => i.decode().catch(() => {}))); return [...document.images].filter((i) => i.src && !i.naturalWidth).map((i) => i.src); })()`;


const audit = async () => {
    await run(`${axe}; true`);
    return run(`axe.run(document, { runOnly: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa', 'best-practice'] }).then((r) => r.violations.map((v) => v.id + ' (' + v.nodes.length + ') ' + v.nodes.slice(0, 3).map((n) => n.target.join(' ') + ' ' + (n.any[0]?.message ?? '')).join(' ; ')))`);
};
const layout = `(() => {
    const page = document.documentElement;
    const name = (e) => e.tagName.toLowerCase() + '.' + String(e.className.baseVal ?? e.className).split(' ')[0] + ' "' + e.textContent.trim().slice(0, 25) + '"';
    const visible = [...document.querySelectorAll('body > *:not(dialog, .switcher, .skip-link) *, body > header, body > footer')].filter((e) => e.checkVisibility({ visibilityProperty: true, opacityProperty: true }) && !e.closest('svg, .sr-only, [aria-hidden=true]'));
    const scrolls = (e) => { for (let p = e.parentElement; p && p !== document.body; p = p.parentElement) { if (['auto', 'scroll'].includes(getComputedStyle(p).overflowX)) return true; } return false; };
    const hasText = (e) => [...e.childNodes].some((n) => n.nodeType === 3 && n.data.trim());
    return {
        overflow: page.scrollWidth - page.clientWidth,
        wide: visible.filter((e) => (hasText(e) || e.matches('a, button, input')) && !scrolls(e) && (e.getBoundingClientRect().right > page.clientWidth + 1 || e.getBoundingClientRect().left < -1)).map(name).slice(0, 4),
        clipped: visible.filter((e) => {
            const text = [...e.childNodes].filter((n) => n.nodeType === 3 && n.data.trim());
            let block = e;
            while (getComputedStyle(block).display.startsWith('inline') && block.parentElement) block = block.parentElement;
            const { left, right } = block.getBoundingClientRect();
            return text.some((n) => { const r = document.createRange(); r.selectNodeContents(n); const b = r.getBoundingClientRect(); return b.width && (b.right > right + 3 || b.left < left - 3); });
        }).map(name).slice(0, 4),
        small: visible.filter((e) => hasText(e) && parseFloat(getComputedStyle(e).fontSize) < 12).map(name).slice(0, 4),
        targets: visible.filter((e) => e.matches('button, input') && (e.offsetHeight < 44 || e.offsetWidth < 44)).map(name).slice(0, 4),
    };
})()`;
const tally = { responsive: [0, 0], accessibility: [0, 0], interaction: [0, 0], security: [0, 0] };
const expect = (kind, name, passed, detail = '') => { tally[kind][1]++; if (passed) tally[kind][0]++; check(name, passed, detail); };
const weights = {};

for (const concept of concepts) {
    const url = `/dev/design-system/preview/${concept}`;
    const isNew = ['royal', 'minimal', 'enchanted'].includes(concept);
    for (const width of isNew ? widths : [390, 1440]) {
        const label = `${concept} ${width}px`;
        await open(`${url}?view=clean`, width);
        if (width === 390 || width === 1440) weights[label] = { kb: Math.round(bytes / 1024), requests: requests.length };
        const broken = await run(loadImages);
        expect('responsive', `${label} images`, broken.length === 0, broken.join(', '));
        const l = await run(layout);
        expect('responsive', `${label} page overflow`, l.overflow <= 0, `${l.overflow}px`);
        expect('responsive', `${label} past the edge`, l.wide.length === 0, l.wide.join(' | '));
        expect('responsive', `${label} clipped text`, l.clipped.length === 0, l.clipped.join(' | '));
        expect('responsive', `${label} text under 12px`, l.small.length === 0, l.small.join(' | '));
        expect('responsive', `${label} targets under 44px`, l.targets.length === 0, l.targets.join(' | '));
        expect('security', `${label} console and CSP`, messages.length === 0, messages.join(' | '));
        const foreign = requests.filter((u) => !u.startsWith('data:') && new URL(u).origin !== base.origin);
        expect('security', `${label} external requests`, foreign.length === 0, foreign.join(', '));
        expect('responsive', `${label} no switcher in clean view`, await run(`!document.querySelector('.switcher')`));
        if ([320, 390, 768, 1440].includes(width)) {
            const problems = await audit();
            expect('accessibility', `${label} axe`, problems.length === 0, problems.join('\n      '));
        }
        await shot(`${concept}-${width}`);
        if ([390, 1440].includes(width) || (quick && width)) await shot(`${concept}-${width}-full`, width);
        if (width === 1440) {
            const box = await run(`(() => { document.querySelector('[data-sticky]')?.style.setProperty('visibility', 'hidden'); const c = document.querySelector('[data-card]'); c.scrollIntoView({ block: 'center', behavior: 'instant' }); const b = c.getBoundingClientRect(); return { x: b.left + scrollX - 12, y: b.top + scrollY - 12, width: b.width + 24, height: b.height + 72 }; })()`);
            await sleep(200);
            writeFileSync(join(out, `${concept}-card.jpg`), Buffer.from((await send('Page.captureScreenshot', { format: 'jpeg', quality: 85, captureBeyondViewport: true, clip: { ...box, scale: 1 } })).data, 'base64'));
        }
    }
    if (quick) continue;

    await open(url, 1440, { motion: true });
    await sleep(600);
    await run(`document.querySelector('[data-card] [x-data=addToBag]').focus(); document.querySelector('[data-card] [x-data=addToBag]').click()`);
    await sleep(800);
    expect('interaction', `${concept} bag opens`, await run(`document.querySelector('#bag').open && document.querySelectorAll('.bag-line').length === 1`));
    await press('Escape', 'Escape', 27);
    await sleep(700);
    expect('interaction', `${concept} Escape closes the bag`, await run(`!document.querySelector('#bag').open`));
    await run(`document.querySelector('[data-card] .wish').click()`);
    await sleep(150);
    expect('interaction', `${concept} wishlist`, await run(`document.querySelector('[data-card] .wish').getAttribute('aria-pressed') === 'true'`));
    expect('interaction', `${concept} personalisation`, await run(`(async () => { const i = document.querySelector('[x-data=monogram] input'); i.value = 'Zoya'; i.dispatchEvent(new Event('input')); await new Promise((r) => setTimeout(r, 100)); return document.querySelector('[x-data=monogram] [x-text=shown]').textContent === 'Zoya'; })()`));
    if (isNew) {
        expect('interaction', `${concept} choices respond`, await run(`(async () => { const b = [...document.querySelectorAll('[aria-pressed]:not(.wish)')].find((x) => x.getAttribute('aria-pressed') === 'false'); b.click(); await new Promise((r) => setTimeout(r, 100)); return b.getAttribute('aria-pressed') === 'true'; })()`));
    }
    await run(`document.querySelector('.switcher summary').click()`);
    expect('interaction', `${concept} switcher lists six designs`, await run(`document.querySelector('.switcher details').open && document.querySelectorAll('.switcher__body > a').length === 6`));
    await run(`document.querySelector('.switcher summary').click()`);
    await run(`(async () => { for (let y = 0; y < document.body.scrollHeight; y += 400) { window.scrollTo({ top: y, behavior: 'instant' }); await new Promise((r) => setTimeout(r, 50)); } })()`);
    await sleep(1800);
    expect('interaction', `${concept} content visible after scrolling`, await run(`[...document.querySelectorAll('[data-enter]')].filter((e) => e.getBoundingClientRect().left < innerWidth && e.checkVisibility()).every((e) => getComputedStyle(e).opacity === '1')`));
    expect('security', `${concept} console and CSP while interacting`, messages.length === 0, messages.join(' | '));

    await open(url, 390);
    expect('interaction', `${concept} reduced motion stops animation`, await run(`document.getAnimations().filter((a) => a.playState === 'running' && a.effect.getTiming().iterations === Infinity).length === 0`));
    await run(`document.querySelector('[data-open=menu], [data-open=mobile-nav]').click()`);
    await sleep(400);
    expect('interaction', `${concept} mobile menu opens`, await run(`!!document.querySelector('#menu[open], #mobile-nav[open]')`));
    await shot(`${concept}-menu`);
    const menuProblems = await audit();
    expect('accessibility', `${concept} menu axe`, menuProblems.length === 0, menuProblems.join('\n      '));
    await run(`document.querySelector('dialog[open] nav a').click()`);
    await sleep(300);
    expect('interaction', `${concept} menu link closes the menu`, await run(`!document.querySelector('dialog[open]')`));
}

if (!quick && !only) {
    for (const width of [390, 1440]) {
        await open('/dev/design-system/compare', width);
        const broken = await run(loadImages);
        expect('responsive', `compare ${width} images`, broken.length === 0, broken.join(', '));
        expect('responsive', `compare ${width} overflow`, await run('document.documentElement.scrollWidth <= innerWidth'));
        const problems = await audit();
        expect('accessibility', `compare ${width} axe`, problems.length === 0, problems.join('\n      '));
        await shot(`compare-${width}-full`, width);
    }
    await open('/dev/design-system/preview/royal', 1440);
    const policy = await run(`(async () => {
        const blocked = [];
        document.addEventListener('securitypolicyviolation', (e) => blocked.push(e.effectiveDirective));
        const script = document.createElement('script'); script.textContent = 'window.inlineRan = true'; document.body.append(script);
        const style = document.createElement('style'); style.textContent = 'body { --inline-ran: 1 }'; document.body.append(style);
        await new Promise((r) => setTimeout(r, 200));
        return { ran: window.inlineRan === true, styled: getComputedStyle(document.body).getPropertyValue('--inline-ran') !== '', blocked };
    })()`);
    expect('security', 'CSP blocks inline scripts', !policy.ran && policy.blocked.some((d) => d.startsWith('script-src')));
    expect('security', 'CSP blocks inline styles', !policy.styled && policy.blocked.some((d) => d.startsWith('style-src')));
}

socket.close();
chrome.kill();
writeFileSync(join(out, 'results.json'), JSON.stringify({ tally, weights, failures }, null, 2));
console.log(`${checks - failures.length} of ${checks} browser checks passed. Screenshots: ${out}`);
for (const [kind, [ok, all]] of Object.entries(tally)) console.log(`  ${kind}: ${ok}/${all}`);
console.log(JSON.stringify(weights));
failures.forEach((failure) => console.log(`  FAIL ${failure}`));
process.exit(failures.length ? 1 : 0);
