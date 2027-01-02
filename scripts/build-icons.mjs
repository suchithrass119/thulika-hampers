// Collects the few Lucide icons we use into one sprite: npm run icons
import { readFileSync, writeFileSync } from 'node:fs';

const names = [
    'arrow-left', 'arrow-right', 'arrow-up-right', 'archive', 'badge-percent', 'bell', 'boxes', 'calendar-heart',
    'chart-column', 'check', 'chevron-down', 'chevron-right', 'circle-alert', 'circle-dollar-sign',
    'clipboard-list', 'credit-card', 'eye', 'eye-off', 'folder-tree', 'gift', 'heart', 'house', 'image', 'layers',
    'layout-dashboard', 'lock', 'log-out', 'mail', 'menu', 'message-square', 'minus', 'package', 'panel-left',
    'pencil', 'plus', 'rotate-ccw', 'scroll-text', 'search', 'settings', 'shield', 'shield-lock', 'shopping-bag',
    'shopping-cart', 'trash-2', 'truck', 'user', 'users', 'x',
];

const symbols = names.map((name) => {
    const svg = readFileSync(`node_modules/lucide-static/icons/${name}.svg`, 'utf8');
    const body = svg.slice(svg.indexOf('>', svg.indexOf('<svg')) + 1, svg.lastIndexOf('</svg>')).replace(/\s+/g, ' ').trim();

    return `<symbol id="${name}" viewBox="0 0 24 24">${body}</symbol>`;
});

writeFileSync(
    'public/images/icons.svg',
    `<!-- Lucide, ISC license, https://lucide.dev/license -->\n<svg xmlns="http://www.w3.org/2000/svg">\n${symbols.join('\n')}\n</svg>\n`,
);
