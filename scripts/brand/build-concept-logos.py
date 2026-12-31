"""Draws the PROVISIONAL logo concepts for designs D, E and F as outlined SVG files.

Run from the project root:  .tools/fonts/bin/python scripts/brand/build-concept-logos.py
Shares its drawing helpers with build-logos.py and never touches the A, B and C files.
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


def font(path, **axes):
    f = TTFont(FONTS / path)
    return instantiateVariableFont(f, axes) if axes else f


def variable(name, style='normal', **axes):
    return font(f'@fontsource-variable/{name}/files/{name}-latin-wght-{style}.woff2', **axes)


BODONI = variable('bodoni-moda', wght=500)
BODONI_I = variable('bodoni-moda', 'italic', wght=560)
JOST = variable('jost', wght=450)
INSTRUMENT = variable('instrument-sans', wght=520)
NEWS = variable('newsreader', 'italic', wght=380)
FIG = variable('figtree', wght=520)


def text(f, string, size, x, y, tracking=0.0):
    glyphs, cmap, scale = f.getGlyphSet(), f.getBestCmap(), size / f['head'].unitsPerEm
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


def centred(f, string, size, cx, y, tracking=0.0):
    d, l, r = text(f, string, size, 0, 0, tracking)
    return d, f'translate({cx - (l + r) / 2:.2f} {y})', r - l


def bezier(p, n=24):
    pts = []
    for i in range(0, len(p) - 1, 3):
        a, b, c, d = p[i:i + 4]
        for k in range(n + (i + 3 >= len(p) - 1)):
            t = k / n
            u = 1 - t
            pts.append(tuple(u**3 * a[j] + 3 * u * u * t * b[j] + 3 * u * t * t * c[j] + t**3 * d[j] for j in (0, 1)))
    return pts


def smooth(points):
    n = len(points)
    d = f'M{points[0][0]:.2f} {points[0][1]:.2f}'
    for i in range(n):
        p0, p1, p2, p3 = (points[(i + k) % n] for k in (-1, 0, 1, 2))
        d += 'C' + ' '.join(f'{v:.2f}' for v in (
            p1[0] + (p2[0] - p0[0]) / 6, p1[1] + (p2[1] - p0[1]) / 6,
            p2[0] - (p3[0] - p1[0]) / 6, p2[1] - (p3[1] - p1[1]) / 6, p2[0], p2[1]))
    return d + 'Z'


def stroke(curve, width, step=2):
    pts = bezier(curve)[::step]
    left, right = [], []
    for i, (x, y) in enumerate(pts):
        (x0, y0), (x1, y1) = pts[max(i - 1, 0)], pts[min(i + 1, len(pts) - 1)]
        length = math.hypot(x1 - x0, y1 - y0) or 1
        nx, ny, w = -(y1 - y0) / length, (x1 - x0) / length, width(i / (len(pts) - 1)) / 2
        left.append((x + nx * w, y + ny * w))
        right.append((x - nx * w, y - ny * w))
    return smooth(left + right[::-1])


def leaf(x, y, angle, size, wide=.3):
    a = math.radians(angle)
    def p(u, v):
        return f'{x + (u * math.cos(a) - v * math.sin(a)) * size:.2f} {y + (u * math.sin(a) + v * math.cos(a)) * size:.2f}'
    return f'M{p(0, 0)}C{p(.25, -wide)} {p(.7, -wide)} {p(1, 0)}C{p(.7, wide)} {p(.25, wide)} {p(0, 0)}Z'


def group(name, fill, *paths, transform=None):
    t = f' transform="{transform}"' if transform else ''
    return f'<g id="{name}" fill="{fill}"{t}>' + ''.join(f'<path d="{p}"/>' for p in paths) + '</g>'


def lines(name, colour, width, *paths):
    return (f'<g id="{name}" fill="none" stroke="{colour}" stroke-width="{width}" stroke-linecap="round" stroke-linejoin="round">'
            + ''.join(f'<path d="{p}"/>' for p in paths) + '</g>')


def save(name, w, h, *body):
    (OUT / f'{name}.svg').write_text(
        f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {w:.0f} {h:.0f}" width="{w:.0f}" height="{h:.0f}" role="img">'
        f'<title>Thulika Hampers</title>{"".join(body)}</svg>\n')


def at(name, x, y, s, body):
    return f'<g id="{name}" transform="translate({x:.2f} {y:.2f}) scale({s})">{body}</g>'


# ---------------------------------------------------------------- D. Laurel Crest
def royal_mark(c, small=False):
    w = 4 if small else 1.6
    shield = 'M50 6C62 13 74 14 86 13V50C86 72 70 86 50 95C30 86 14 72 14 50V13C26 14 38 13 50 6Z'
    inner = 'M50 12C61 18 71 19.500 80.500 19V50C80.500 69 67 81 50 89C33 81 19.500 69 19.500 50V19C29 19.500 39 18 50 12Z'
    d, t, _ = centred(BODONI_I, 'T', 62 if small else 50, 50, 74 if small else 66)
    out = lines('crest', c['gold'], w, shield) + group('letter', c['gold'], d, transform=t)
    if small:
        return out
    leaves = []
    for side in (-1, 1):
        for k in range(5):
            x, y = 50 + side * (8 + k * 4.2), 80 - k * 6.2 - k * k * .5
            ang = -90 + side * (70 - k * 9)
            leaves.append(leaf(x, y, ang - side * 38, 8.5 - k * .6))
            leaves.append(leaf(x, y, ang + side * 30, 7.5 - k * .6))
    crown = 'M42 27L44 20L47.500 24L50 18L52.500 24L56 20L58 27Z'
    return out + lines('inner-crest', c['gold'], .7, inner) + group('laurel', c['gold'], *leaves) + group('crown', c['gold'], crown)


def royal_word(c):
    word, l, r = text(BODONI, 'THULIKA', 54, 0, 0, 9)
    width = r - l
    sub, t, sw = centred(JOST, 'HAMPERS', 13, 118 + width / 2, 88, 10)
    y, a, b = 83, 118, 118 + width
    gap = sw / 2 + 12
    mid = 118 + width / 2
    rules = f'M{a} {y}H{mid - gap:.2f}V{y + 1}H{a}ZM{mid + gap:.2f} {y}H{b:.2f}V{y + 1}H{mid + gap:.2f}Z'
    return b + 4, 104, (at('mark', 0, 2, 1, royal_mark(c)) + group('word', c['ink'], word, transform=f'translate({118 - l:.2f} 62)')
                        + group('descriptor', c['ink'], sub, transform=t) + group('rules', c['gold'], rules))


# ---------------------------------------------------------------- E. Folded Corner
def minimal_mark(c, small=False):
    return (group('sheet', c['ink'], 'M14 14H62V38H86V86H14Z')
            + group('fold', c['gold'], 'M66 14L86 34H66Z')
            + group('letter', c['paper'], 'M31 44H69V50H53V76H47V50H31Z'))


def minimal_word(c):
    word, l, r = text(INSTRUMENT, 'thulika', 72, 0, 0, -2.5)
    sub, sl, sr = text(INSTRUMENT, 'hampers', 20, 0, 0, -.3)
    x = 84 + (r - l) + 10
    return x + (sr - sl) + 4, 80, (at('mark', -8, 2, .76, minimal_mark(c)) + group('word', c['ink'], word, transform=f'translate({84 - l:.2f} 62)')
                                   + group('descriptor', c['gold'], sub, transform=f'translate({x - sl:.2f} 62)'))


# ---------------------------------------------------------------- F. Rose Signature
def rose(colour, width):
    # A garden rose seen from the side, drawn in a few open pen lines.
    return lines('rose', colour, width,
                 'M50 52C36 52 28 42 27 28C35 30 44 36 50 46C56 36 65 30 73 28C72 42 64 52 50 52Z',
                 'M33 30C31 20 38 12 47 11C52 14 55 20 54 27',
                 'M67 30C69 20 62 12 53 11',
                 'M40 34C39 25 44 19 50 18C56 19 61 25 60 34',
                 'M45 38C45 31 47 26 50 25C53 26 55 31 55 38',
                 'M27 28C22 27 19 29 18 33C22 44 34 52 46 52',
                 'M73 28C78 27 81 29 82 33C78 44 66 52 54 52')


def enchanted_mark(c, small=False):
    if small:
        return at('bloom', -12, 8, 1.24, rose(c['ink'], 4))
    stem = stroke([(50, 52), (44, 66), (57, 78), (49, 95)], lambda t: 2.2 - t * 1.2)
    return (rose(c['ink'], 1.9) + group('stem', c['gold'], stem, leaf(49, 76, -155, 24, .3), leaf(50, 68, -25, 25, .3))
            + group('petals', c['soft'], 'M16 60c5-6 11-5 12-1 0 5-7 7-12 1z', 'M80 68c4-5 10-4 10 0-1 4-7 5-10 0z'))


def enchanted_word(c):
    word, l, r = text(NEWS, 'Thulika', 78, 0, 0, -1)
    width = r - l
    sub, t, _ = centred(FIG, 'HAMPERS', 12.5, 112 + width / 2, 100, 9)
    swash = stroke([(112, 80), (112 + width * .3, 70), (112 + width * .7, 88), (116 + width, 74)], lambda t: .4 + 2.4 * math.sin(math.pi * t))
    return 124 + width, 108, (at('mark', 0, 4, 1, enchanted_mark(c)) + group('word', c['ink'], word, transform=f'translate({112 - l:.2f} 64)')
                              + group('swash', c['soft'], swash) + group('descriptor', c['ink'], sub, transform=t))


SETS = {
    'royal': (royal_mark, royal_word, {
        'light': {'ink': '#163D32', 'gold': '#9C7C45'},
        'dark': {'ink': '#F8F3E9', 'gold': '#CDB07A'},
    }, '#163D32'),
    'minimal': (minimal_mark, minimal_word, {
        'light': {'ink': '#252525', 'gold': '#8C7B68', 'paper': '#FCFAF7'},
        'dark': {'ink': '#FCFAF7', 'gold': '#C5AE87', 'paper': '#252525'},
    }, '#E7DED2'),
    'enchanted': (enchanted_mark, enchanted_word, {
        'light': {'ink': '#58374F', 'gold': '#A88A58', 'soft': '#D9A8B5'},
        'dark': {'ink': '#FFF9F2', 'gold': '#D2B98C', 'soft': '#C6B6D8'},
    }, '#58374F'),
}
for key, (mark, word, themes, tile) in SETS.items():
    on = themes['light'] if key == 'minimal' else themes['dark']
    for theme, c in themes.items():
        w, h, body = word(c)
        save(f'{key}-wordmark-{theme}', w, h, body)
        save(f'{key}-monogram-{theme}', 100, 100, mark(c))
    radius = 0 if key == 'minimal' else 50 if key == 'enchanted' else 12
    save(f'{key}-favicon', 100, 100, f'<rect id="tile" width="100" height="100" rx="{radius}" fill="{tile}"/>', at('symbol', 10, 10, .8, mark(on, small=True)))
print('15 SVG files written')
