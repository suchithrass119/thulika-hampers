"""Draws the three PROVISIONAL Thulika Hampers logo concepts as outlined SVG files.

Run from the project root:  .tools/fonts/bin/python scripts/brand/build-logos.py
Lettering comes from the self-hosted OFL fonts in node_modules, converted to
outlines so the files never depend on an installed font. Every part is a named
group, so the SVGs stay easy to edit in Inkscape or Illustrator.
"""
import math
import pathlib

from fontTools.misc.transform import Transform
from fontTools.pens.boundsPen import BoundsPen
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen
from fontTools.ttLib import TTFont
from fontTools.varLib.instancer import instantiateVariableFont

ROOT = pathlib.Path(__file__).resolve().parents[2]
OUT = ROOT / 'public/brand'
FONTS = ROOT / 'node_modules'
THEMES = {
    'light': {'ink': '#632D3C', 'accent': '#B08D50', 'soft': '#632D3C'},   # for light backgrounds
    'dark': {'ink': '#FAF3E8', 'accent': '#D9BD8B', 'soft': '#FAF3E8'},    # for dark backgrounds
    'mono': {'ink': '#292524', 'accent': '#292524', 'soft': '#292524'},
}


def font(path, **axes):
    f = TTFont(FONTS / path)
    return instantiateVariableFont(f, axes) if axes else f


PLAYFAIR = font('@fontsource-variable/playfair-display/files/playfair-display-latin-wght-normal.woff2', wght=440)
CORMORANT = font('@fontsource-variable/cormorant-garamond/files/cormorant-garamond-latin-wght-normal.woff2', wght=560)
MANROPE = font('@fontsource-variable/manrope/files/manrope-latin-wght-normal.woff2', wght=560)
ALLURA = font('@fontsource/allura/files/allura-latin-400-normal.woff2')


def text(f, string, size, x, y, tracking=0.0, anchor='start'):
    """Outlined text. Returns (path data, left edge, right edge)."""
    glyphs, cmap, scale = f.getGlyphSet(), f.getBestCmap(), size / f['head'].unitsPerEm
    advance = sum(glyphs[cmap[ord(c)]].width * scale + tracking for c in string) - tracking
    if anchor == 'middle':
        x -= advance / 2
    pen, left, right = SVGPathPen(glyphs, lambda v: f'{v:.2f}'.rstrip('0').rstrip('.')), None, x
    for c in string:
        g = glyphs[cmap[ord(c)]]
        t = Transform(scale, 0, 0, -scale, x, y)
        g.draw(TransformPen(pen, t))
        b = BoundsPen(glyphs)
        g.draw(TransformPen(b, t))
        if b.bounds:
            left = b.bounds[0] if left is None else left
            right = b.bounds[2]
        x += g.width * scale + tracking
    return pen.getCommands(), left, right


def bezier(p, n=26):
    pts = []
    for i in range(0, len(p) - 1, 3):
        a, b, c, d = p[i:i + 4]
        for k in range(n + (i + 3 >= len(p) - 1)):
            t = k / n
            u = 1 - t
            pts.append(tuple(u**3 * a[j] + 3 * u * u * t * b[j] + 3 * u * t * t * c[j] + t**3 * d[j] for j in (0, 1)))
    return pts


def smooth(points):
    """Closed Catmull-Rom curve through the points, as cubic Béziers."""
    n = len(points)
    d = f'M{points[0][0]:.2f} {points[0][1]:.2f}'
    for i in range(n):
        p0, p1, p2, p3 = (points[(i + k) % n] for k in (-1, 0, 1, 2))
        d += 'C' + ' '.join(f'{v:.2f}' for v in (
            p1[0] + (p2[0] - p0[0]) / 6, p1[1] + (p2[1] - p0[1]) / 6,
            p2[0] - (p3[0] - p1[0]) / 6, p2[1] - (p3[1] - p1[1]) / 6, p2[0], p2[1]))
    return d + 'Z'


def stroke(curve, width, step=2):
    """A brush stroke: a centre line whose width changes along its length."""
    pts = bezier(curve)[::step]
    left, right = [], []
    for i, (x, y) in enumerate(pts):
        (x0, y0), (x1, y1) = pts[max(i - 1, 0)], pts[min(i + 1, len(pts) - 1)]
        length = math.hypot(x1 - x0, y1 - y0) or 1
        nx, ny, w = -(y1 - y0) / length, (x1 - x0) / length, width(i / (len(pts) - 1)) / 2
        left.append((x + nx * w, y + ny * w))
        right.append((x - nx * w, y - ny * w))
    return smooth(left + right[::-1])


def group(name, fill, *paths, transform=None):
    t = f' transform="{transform}"' if transform else ''
    return f'<g id="{name}" fill="{fill}"{t}>' + ''.join(f'<path d="{p}"/>' for p in paths) + '</g>'


def save(name, w, h, title, *body):
    OUT.mkdir(parents=True, exist_ok=True)
    (OUT / f'{name}.svg').write_text(
        f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {w:g} {h:g}" width="{w:g}" height="{h:g}" role="img">'
        f'<title>{title}</title>{"".join(body)}</svg>\n')


# ---------------------------------------------------------------- the marks (100 x 100)

def brush_mark(c, name='mark'):
    bar = stroke([(7, 31), (26, 17), (50, 20), (66, 23), (78, 25), (88, 22), (95, 14)],
                 lambda t: 1.2 + 12.5 * math.sin(math.pi * min(1, t * 1.02 + .06)) ** .75 * (1 - .45 * t))
    dry = stroke([(60, 31.5), (74, 34), (86, 31), (93, 25)], lambda t: .3 + 1.7 * math.sin(math.pi * t))
    dry2 = stroke([(13, 36.5), (24, 28.5), (34, 28), (43, 28.5)], lambda t: .3 + 1.4 * math.sin(math.pi * t))
    stem = stroke([(53, 24), (50, 45), (51, 66), (45, 91)],
                  lambda t: 10.5 * (1 - t) ** .55 * (.72 + .28 * math.cos(t * 5)) + .5)
    return group(name + '-letter', c['ink'], bar, stem) + group(name + '-dry-brush', c['accent'], dry, dry2)


def bow_mark(c, name='mark'):
    def ribbon(lo, hi):
        return lambda t: lo + (hi - lo) * math.sin(math.pi * t) ** 1.4
    left = stroke([(50, 31), (36, 14), (10, 6), (8, 23), (7, 39), (34, 39), (50, 31)], ribbon(2.2, 8.5))
    right = stroke([(50, 31), (64, 14), (90, 6), (92, 23), (93, 39), (66, 39), (50, 31)], ribbon(2.2, 8.5))
    tail = stroke([(50, 32), (45, 50), (57, 66), (49, 93)], lambda t: 5 + 5.5 * math.sin(math.pi * (t * .8 + .1)))
    curl = stroke([(50, 32), (60, 44), (66, 50), (77, 51)], lambda t: 3.6 * (1 - t) ** .7 + .5)
    curl2 = stroke([(50, 32), (40, 44), (34, 50), (23, 51)], lambda t: 3.6 * (1 - t) ** .7 + .5)
    knot = 'M50 24.5C54.6 24.5 56.6 27.6 56.6 31.2S54.6 38 50 38 43.4 34.8 43.4 31.2 45.4 24.5 50 24.5Z'
    return (group(name + '-bow', c['ink'], left, right, tail)
            + group(name + '-curls', c['accent'], curl, curl2) + group(name + '-knot', c['accent'], knot))


def leaf(x, y, angle, size):
    a = math.radians(angle)
    def p(u, v):
        return f'{x + (u * math.cos(a) - v * math.sin(a)) * size:.2f} {y + (u * math.sin(a) + v * math.cos(a)) * size:.2f}'
    return f'M{p(0, 0)}C{p(.3, -.34)} {p(.75, -.3)} {p(1, 0)}C{p(.75, .22)} {p(.3, .24)} {p(0, 0)}Z'


def seal_mark(c, name='mark', small=False):
    def ring(r, w):
        o, i = r, r - w
        return (f'M50 {50 - o}A{o} {o} 0 1 1 50 {50 + o}A{o} {o} 0 1 1 50 {50 - o}Z'
                f'M50 {50 - i}A{i} {i} 0 1 0 50 {50 + i}A{i} {i} 0 1 0 50 {50 - i}Z')
    letter, l, r = text(ALLURA, 'T', 74 if not small else 88, 0, 0)
    shift = f'translate({50 - (l + r) / 2:.2f} {70 if not small else 75})'
    if small:
        return group(name + '-ring', c['accent'], ring(48, 3.2)) + group(name + '-letter', c['ink'], letter, transform=shift)
    leaves, radius = [], 38.5
    for side in (-1, 1):
        for k in range(8):
            deg = 90 + side * (14 + k * 11.5)
            a = math.radians(deg)
            x, y = 50 + radius * math.cos(a), 50 + radius * math.sin(a)
            along = deg + side * 90
            leaves += [leaf(x, y, along - 32, 7.4 - k * .35), leaf(x, y, along + 32, 7.4 - k * .35)]
    arcs = []
    for side in (-1, 1):
        pts = [(50 + radius * math.cos(math.radians(90 + side * d)), 50 + radius * math.sin(math.radians(90 + side * d))) for d in range(6, 104, 4)]
        arcs.append(smooth([(x, y) for x, y in pts] + [(50 + (x - 50) * .982, 50 + (y - 50) * .982) for x, y in pts[::-1]]))
    return (group(name + '-ring', c['accent'], ring(48.5, 1.1)) + group(name + '-sprig', c['accent'], *arcs, *leaves)
            + group(name + '-letter', c['ink'], letter, transform=shift))


# ---------------------------------------------------------------- the files

for theme, c in THEMES.items():
    # 1. Brushstroke: the painted T starts the word
    word, l, r = text(PLAYFAIR, 'hulika', 92, 96, 98, tracking=1.0)
    sub, sl, sr = text(MANROPE, 'HAMPERS', 15.5, 0, 0, tracking=10.5)
    under = stroke([(sl, 0), (sl + 20, -5), (sl + 40, 3), (sl + 62, -1)], lambda t: .4 + 2.2 * math.sin(math.pi * t))
    save(f'brush-wordmark-{theme}', r + 8, 142, 'Thulika Hampers',
         '<g id="painted-t" transform="translate(4 4) scale(1.06)">' + brush_mark(c) + '</g>', group('word', c['ink'], word),
         group('descriptor', c['soft'], sub, transform=f'translate({r - sr:.2f} 133)'),
         group('flourish', c['accent'], under, transform=f'translate({r - sr - 78:.2f} 129)'))
    save(f'brush-monogram-{theme}', 100, 100, 'Thulika Hampers', brush_mark(c))

    # 2. Ribbon bow: centred above generous capitals
    word, l, r = text(CORMORANT, 'THULIKA', 66, 0, 0, tracking=11)
    width = r - l + 16
    sub, sl, sr = text(MANROPE, 'HAMPERS', 12.5, 0, 0, tracking=9)
    mid = width / 2
    half = (sr - sl) / 2 + 14
    rules = [f'M8 163.6H{mid - half:.2f}V164.6H8Z', f'M{mid + half:.2f} 163.6H{width - 8:.2f}V164.6H{mid + half:.2f}Z']
    save(f'ribbon-wordmark-{theme}', width, 174, 'Thulika Hampers',
         f'<g id="bow" transform="translate({mid - 42:.2f} 0) scale(.84)">' + bow_mark(c) + '</g>',
         group('word', c['ink'], word, transform=f'translate({8 - l:.2f} 141)'),
         group('descriptor', c['soft'], sub, transform=f'translate({mid - (sl + sr) / 2:.2f} 168.5)'), group('rules', c['accent'], *rules))
    save(f'ribbon-monogram-{theme}', 100, 100, 'Thulika Hampers', bow_mark(c))

    # 3. Gift note: a seal with handwriting beside it
    word, l, r = text(ALLURA, 'Thulika', 104, 0, 0)
    sub, sl, sr = text(MANROPE, 'HAMPERS', 12.5, 0, 0, tracking=9.5)
    width = 140 + (r - l) + 10
    save(f'note-wordmark-{theme}', width, 124, 'Thulika Hampers',
         '<g id="seal" transform="translate(4 5) scale(1.14)">' + seal_mark(c) + '</g>',
         group('word', c['ink'], word, transform=f'translate({138 - l:.2f} 82)'),
         group('descriptor', c['soft'], sub, transform=f'translate({138 + (r - l) / 2 - (sl + sr) / 2:.2f} 112)'))
    save(f'note-monogram-{theme}', 100, 100, 'Thulika Hampers', seal_mark(c))

    # Compact icons on a solid tile
    if theme != 'mono':
        tile, on = ('#632D3C', THEMES['dark']) if theme == 'light' else ('#FAF3E8', THEMES['light'])
        for key, mark in (('brush', brush_mark), ('ribbon', bow_mark), ('note', lambda k: seal_mark(k, small=True))):
            save(f'{key}-icon-{theme}', 100, 100, 'Thulika Hampers', f'<rect id="tile" width="100" height="100" rx="22" fill="{tile}"/>',
                 '<g id="symbol" transform="translate(16 16) scale(.68)">' + mark(on) + '</g>')

# Favicons: one simplified, larger symbol per concept
for key, mark in (('brush', brush_mark), ('ribbon', bow_mark), ('note', lambda k: seal_mark(k, small=True))):
    save(f'{key}-favicon', 100, 100, 'Thulika Hampers', '<rect id="tile" width="100" height="100" rx="18" fill="#632D3C"/>',
         '<g id="symbol" transform="translate(9 9) scale(.82)">' + mark(THEMES['dark']) + '</g>')
print(len(list(OUT.glob('*.svg'))), 'SVG files written to', OUT.relative_to(ROOT))
