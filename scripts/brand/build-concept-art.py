"""Draws original botanical artwork for concepts D and F.

Run from the project root:  .tools/fonts/bin/python scripts/brand/build-concept-art.py
Needs Pillow and NumPy. The site itself only serves the finished files.
"""
import math
import pathlib
import random

import numpy as np
from PIL import Image, ImageChops, ImageDraw, ImageFilter

OUT = pathlib.Path(__file__).resolve().parents[2] / 'resources/images/art'
OUT.mkdir(parents=True, exist_ok=True)
rnd = random.Random(11)


def curve(p, n=40):
    a, b, c, d = p
    return [tuple((1 - t)**3 * a[j] + 3 * (1 - t)**2 * t * b[j] + 3 * (1 - t) * t * t * c[j] + t**3 * d[j] for j in (0, 1))
            for t in (i / n for i in range(n + 1))]


def heading(pts, i):
    (x0, y0), (x1, y1) = pts[max(i - 1, 0)], pts[min(i + 1, len(pts) - 1)]
    return math.atan2(y1 - y0, x1 - x0)


# ------------------------------------------------------------ D: engraved gold botanicals
def svg(name, w, h, body, colour='#B89A65', width=1.3):
    (OUT / f'{name}.svg').write_text(
        f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {w} {h}" fill="none" stroke="{colour}" '
        f'stroke-width="{width}" stroke-linecap="round" stroke-linejoin="round">{body}</svg>\n')


def path(pts):
    return '<path d="M' + 'L'.join(f'{x:.1f} {y:.1f}' for x, y in pts) + '"/>'


def gleaf(x, y, a, L, W=.3):
    ca, sa = math.cos(a), math.sin(a)
    P = lambda u, v: (x + (u * ca - v * sa) * L, y + (u * sa + v * ca) * L)
    side = lambda s: [P(t, s * W * math.sin(math.pi * t) ** .9 * (1 - .3 * t)) for t in (i / 14 for i in range(15))]
    out = path(side(1) + side(-1)[::-1]) + path([P(0, 0), P(.5, .02), P(.95, 0)])
    for t in (.2, .35, .5, .65, .78):
        w = W * math.sin(math.pi * (t + .12)) ** .9 * (1 - .3 * t) * .8
        out += f'<path stroke-width=".7" d="M{P(t, 0)[0]:.1f} {P(t, 0)[1]:.1f}L{P(t + .12, w)[0]:.1f} {P(t + .12, w)[1]:.1f}M{P(t, 0)[0]:.1f} {P(t, 0)[1]:.1f}L{P(t + .12, -w)[0]:.1f} {P(t + .12, -w)[1]:.1f}"/>'
    return out


def gflower(x, y, r):
    out = ''
    for ring, (n, s) in enumerate(((9, 1), (7, .68), (5, .4))):
        for k in range(n):
            a = 2 * math.pi * k / n + ring * .4
            pts = []
            for i in range(17):
                t = i / 16
                ang = a + (t - .5) * 2 * math.pi / n * 1.5
                rr = r * s * (.45 + .55 * math.sin(math.pi * t) ** .6)
                pts.append((x + rr * math.cos(ang), y + rr * math.sin(ang)))
            out += path(pts)
            out += f'<path stroke-width=".6" d="M{x + r * s * .6 * math.cos(a):.1f} {y + r * s * .6 * math.sin(a):.1f}L{x + r * s * .85 * math.cos(a):.1f} {y + r * s * .85 * math.sin(a):.1f}"/>'
    return out + f'<circle cx="{x}" cy="{y}" r="{r * .1:.1f}"/>'


def branch(p, n, L, flower=None):
    pts = curve(p)
    out = path(pts)
    for k in range(n):
        i = int(6 + k * (32 / n))
        s = 1 if k % 2 else -1
        out += gleaf(*pts[i], heading(pts, i) + s * rnd.uniform(.55, .85), L * (1 - k / n * .45))
    if flower:
        out += gflower(*pts[-1], flower)
    else:
        out += gleaf(*pts[-1], heading(pts, 40), L * .6)
    return out


svg('royal-spray', 520, 760, branch(((60, 760), (80, 520), (260, 420), (250, 190)), 11, 120, 78)
    + branch(((120, 560), (220, 560), (330, 520), (400, 420)), 6, 80, 44)
    + branch(((200, 400), (150, 330), (110, 300), (90, 230)), 5, 64)
    + branch(((90, 660), (200, 680), (300, 660), (380, 610)), 6, 70))
svg('royal-corner', 300, 300, '<path d="M8 292V8h284M18 240V18h222"/>'
    + branch(((24, 24), (90, 40), (150, 30), (230, 48)), 6, 40)
    + branch(((24, 24), (40, 90), (30, 150), (48, 230)), 6, 40) + gflower(52, 52, 26))
half = branch(((300, 40), (240, 10), (160, 70), (20, 40)), 8, 34)
svg('royal-crest', 600, 80, half + f'<g transform="translate(600 0) scale(-1 1)">{half}</g>' + gflower(300, 40, 24))

# ------------------------------------------------------------ F: watercolour
S = 2


def noise(w, h, scale, seed):
    g = np.random.default_rng(seed).random((max(2, h // scale), max(2, w // scale)))
    return np.asarray(Image.fromarray((g * 255).astype('uint8')).resize((w, h), Image.BICUBIC)).astype(float) / 255


class Paper:
    def __init__(self, w, h):
        self.w, self.h = w * S, h * S
        self.rgb = np.ones((self.h, self.w, 3))
        self.n1, self.n2 = noise(self.w, self.h, 90, 1), noise(self.w, self.h, 14, 2)

    def wash(self, pts, colour, alpha=.5, edge=.5, blur=1.6):
        xs, ys = [p[0] * S for p in pts], [p[1] * S for p in pts]
        x0, y0 = max(int(min(xs)) - 20, 0), max(int(min(ys)) - 20, 0)
        x1, y1 = min(int(max(xs)) + 20, self.w), min(int(max(ys)) + 20, self.h)
        if x1 <= x0 or y1 <= y0:
            return
        m = Image.new('L', (x1 - x0, y1 - y0), 0)
        ImageDraw.Draw(m).polygon([(x - x0, y - y0) for x, y in zip(xs, ys)], fill=255)
        a = np.asarray(m.filter(ImageFilter.GaussianBlur(blur))).astype(float) / 255
        inner = np.asarray(m.filter(ImageFilter.GaussianBlur(14))).astype(float) / 255
        rim = np.clip(a - inner, 0, 1) * 2.2
        tex = .55 + .6 * self.n1[y0:y1, x0:x1] + .25 * (self.n2[y0:y1, x0:x1] - .5)
        k = np.clip(a * alpha * tex + rim * edge * alpha, 0, 1)[..., None]
        c = np.array(colour) / 255
        self.rgb[y0:y1, x0:x1] *= 1 - k * (1 - c)

    def save(self, name):
        # Unmix from white paper so the painting sits on any pale background.
        alpha = np.clip(1 - self.rgb.min(2), 0, 1)
        alpha = np.clip(alpha * 1.25, 0, 1)
        col = 1 - (1 - self.rgb) / np.maximum(alpha, 1e-3)[..., None]
        im = Image.fromarray((np.dstack([np.clip(col, 0, 1), alpha]) * 255).astype('uint8'), 'RGBA')
        im.resize((self.w // S, self.h // S), Image.LANCZOS).save(OUT / f'{name}.webp', quality=74, method=6)


def blob(x, y, rx, ry, a=0, wob=.08, n=48):
    ph = [rnd.uniform(0, 6.3) for _ in range(3)]
    out = []
    for i in range(n):
        t = 2 * math.pi * i / n
        k = 1 + wob * (math.sin(3 * t + ph[0]) + .6 * math.sin(5 * t + ph[1]) + .4 * math.sin(9 * t + ph[2]))
        u, v = rx * k * math.cos(t), ry * k * math.sin(t)
        out.append((x + u * math.cos(a) - v * math.sin(a), y + u * math.sin(a) + v * math.cos(a)))
    return out


def wleaf(p, x, y, a, L, colour, W=.24, alpha=.5):
    ca, sa = math.cos(a), math.sin(a)
    P = lambda u, v: (x + (u * ca - v * sa) * L, y + (u * sa + v * ca) * L)
    side = lambda s, k=1: [P(t, s * W * k * math.sin(math.pi * t) + .05 * math.sin(math.pi * t)) for t in (i / 16 for i in range(17))]
    p.wash(side(1) + side(-1)[::-1], colour, alpha)
    p.wash(side(1, .9) + side(-1, .1)[::-1], colour, alpha * .6)


def stem(p, pts, colour=(120, 135, 110), w=2.2):
    left, right = [], []
    for i, (x, y) in enumerate(pts):
        a = heading(pts, i) + math.pi / 2
        k = w * (1 - .6 * i / len(pts))
        left.append((x + k * math.cos(a), y + k * math.sin(a)))
        right.append((x - k * math.cos(a), y - k * math.sin(a)))
    p.wash(left + right[::-1], colour, .7, .2)


def petal(x, y, a, d, w, depth):
    """A cupped petal: wide ruffled lip outside, narrowing to the heart."""
    ph = rnd.uniform(0, 6)
    pts = []
    for t in np.linspace(-1, 1, 22):
        ang = a + t * w
        rr = d * (1 - .38 * t * t) * (1 + .05 * math.sin(t * 7 + ph))
        pts.append((x + rr * math.cos(ang), y + rr * math.sin(ang)))
    for t in np.linspace(1, -1, 12):
        ang = a + t * w * .8
        rr = d * depth * (1 + .3 * t * t)
        pts.append((x + rr * math.cos(ang), y + rr * math.sin(ang)))
    return pts


def wrose(p, x, y, r, light, deep):
    p.wash(blob(x, y, r * 1.1, r * 1.02, wob=.12), light, .22, .3, 8)
    p.wash(blob(x, y, r * .92, r * .86, wob=.1), light, .4, .5, 3)
    hx, hy = x + r * .06, y - r * .05
    for ring, (n, d, w, depth, al) in enumerate(((6, 1, .75, .45, .32), (6, .78, .8, .5, .36), (5, .58, .9, .55, .4), (5, .4, 1.1, .55, .42), (4, .24, 1.3, .5, .45))):
        for k in range(n):
            a = 2 * math.pi * k / n + ring * 1.3 + rnd.uniform(-.3, .3)
            mix = min(1, ring / 4 + rnd.uniform(-.1, .15))
            col = tuple(l * (1 - mix) + q * mix for l, q in zip(light, deep))
            dd = r * d * rnd.uniform(.88, 1.08)
            p.wash(petal(hx, hy, a, dd, w, depth), col, al, .9, 2.2)
            p.wash(petal(hx, hy, a + .1, dd * .82, w * .7, .8), deep, al * .45, .6, 3)


def sprig(p, c, n, L, colour=(128, 146, 122)):
    pts = curve(c)
    stem(p, pts)
    for k in range(n):
        i = int(5 + k * 33 / n)
        wleaf(p, *pts[i], heading(pts, i) + (1 if k % 2 else -1) * rnd.uniform(.5, .9), L * rnd.uniform(.75, 1.1) * (1 - k / n * .4), colour)


def lavender(p, c, colour=(150, 128, 190)):
    pts = curve(c)
    stem(p, pts, w=1.6)
    for i in range(18, 41, 2):
        for s in (-1, 1):
            a = heading(pts, i) + s * .6
            p.wash(blob(pts[i][0] + 7 * math.cos(a), pts[i][1] + 7 * math.sin(a), 9, 5, a), colour, .55)


def blossom(p, x, y, r, colour):
    for k in range(5):
        a = k * 1.2566
        p.wash(blob(x + r * .55 * math.cos(a), y + r * .55 * math.sin(a), r * .55, r * .4, a), colour, .5, .8)
    p.wash(blob(x, y, r * .2, r * .2), (188, 150, 90), .8)


PINK, ROSE, LILAC, PLUM = (232, 170, 186), (176, 92, 122), (200, 182, 226), (128, 98, 168)
p = Paper(700, 700)
for c in (((40, 700), (80, 480), (200, 380), (420, 300)), ((60, 700), (200, 600), (380, 560), (600, 470)),
          ((40, 700), (60, 450), (90, 300), (170, 110)), ((100, 700), (250, 640), (450, 660), (640, 640))):
    sprig(p, c, 12, 110)
lavender(p, ((120, 640), (200, 420), (300, 260), (330, 90)))
lavender(p, ((160, 640), (330, 520), (480, 420), (620, 330)))
lavender(p, ((100, 640), (60, 480), (50, 380), (60, 250)))
wrose(p, 210, 500, 130, PINK, ROSE)
wrose(p, 390, 590, 88, LILAC, PLUM)
wrose(p, 120, 330, 74, (240, 196, 190), (196, 120, 120))
for x, y in ((300, 380), (500, 520), (230, 230), (560, 610), (270, 660)):
    blossom(p, x, y, 24, (214, 170, 210))
p.save('garden-bouquet')

p = Paper(360, 900)
sprig(p, ((180, 900), (120, 650), (240, 420), (180, 160)), 14, 100)
lavender(p, ((180, 880), (240, 640), (280, 500), (300, 300)))
lavender(p, ((170, 880), (100, 700), (70, 560), (60, 420)))
wrose(p, 180, 190, 92, PINK, ROSE)
wrose(p, 150, 560, 62, LILAC, PLUM)
blossom(p, 250, 380, 22, (226, 176, 190))
blossom(p, 100, 360, 18, (200, 180, 226))
p.save('garden-stem')

p = Paper(900, 260)
for s in (-1, 1):
    sprig(p, ((450, 130), (450 + s * 120, 90), (450 + s * 260, 170), (450 + s * 420, 120)), 9, 70)
    wrose(p, 450 + s * 120, 140, 48, LILAC, PLUM)
    blossom(p, 450 + s * 230, 120, 20, (226, 176, 190))
wrose(p, 450, 128, 76, PINK, ROSE)
p.save('garden-garland')

p = Paper(120, 120)
wleaf(p, 20, 90, -.8, 100, (214, 140, 164), .42, .8)
p.save('garden-petal')
print('artwork written to', OUT.name)
