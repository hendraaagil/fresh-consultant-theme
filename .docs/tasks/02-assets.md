---
id: "02"
title: Image assets from mockups
status: done
agent: executor
depends_on: []
---

## Goal

All raster assets the theme needs, cropped from `.design/*.png` with baked-in text removed (architecture §9).

## Scope

- `assets/img/` (generated files only, the script is not committed)

## Requirements

- Run the script below with Python 3 + Pillow + numpy + opencv-python. Save it to the session scratchpad (not the repo), then from the repo root:
  `python <scratchpad>/extract.py .design assets/img`
- Expected output: `logo.png`, `logo-white.png`, `hero-pelatihan.jpg`, `training.jpg`, `kontak-panel.jpg`, `badge-alpk3.png`, `badge-iso-9001.png`, `badge-iso-45001.png`, `icon-{phone,mail,linkedin,instagram,facebook,youtube,tiktok}.png` (white glyphs on transparent; circles are drawn in CSS).
- Inspect every output visually. Fix crop boxes if anything is clipped or text/UI remnants remain (hero must have no nav, CTA pill or heading; Kontak panel must have no heading text). Known OK: faint smudges on the hero behind where the heading is re-rendered.

```python
"""Extract theme image assets from design mockups. Usage: python extract.py <design_dir> <out_dir>"""
import sys, os
import numpy as np, cv2
from PIL import Image

d, out = sys.argv[1], sys.argv[2]
os.makedirs(out, exist_ok=True)
A = np.array(Image.open(os.path.join(d, 'Design1.1.png')).convert('RGB'))
B = np.array(Image.open(os.path.join(d, 'Design1.2.png')).convert('RGB'))
C = np.array(Image.open(os.path.join(d, 'Design1.3.png')).convert('RGB'))

def crop(img, x1, y1, x2, y2):
    return img[y1:y2, x1:x2].astype(np.float32)

def save_rgba(rgb, alpha, name):
    rgba = np.dstack([np.clip(rgb, 0, 255), np.clip(alpha, 0, 1) * 255]).astype(np.uint8)
    # trim fully transparent border
    ys, xs = np.where(rgba[:, :, 3] > 8)
    rgba = rgba[ys.min():ys.max() + 1, xs.min():xs.max() + 1]
    Image.fromarray(rgba).save(os.path.join(out, name), optimize=True)

# Blue logo on #f8fafc: unblend against known bg.
p = crop(C, 140, 10, 430, 165)
bg = np.array([248, 250, 252], np.float32)
a = (bg[0] - p[:, :, 0]) / (bg[0] - p[:, :, 0].min())
a = np.clip(a, 0, 1)
fg = (p - (1 - a[..., None]) * bg) / np.maximum(a[..., None], 1e-3)
save_rgba(fg, a, 'logo.png')

# White logo on #000d27 footer: alpha from luminance.
p = crop(A, 140, 5870, 430, 6050)
a = (p.mean(axis=2) - 10) / 245
save_rgba(np.full_like(p, 255), a, 'logo-white.png')

# White glyph icons on blue circles -> white glyph only (circle drawn in CSS).
def glyph(img, cx, cy, r, name):
    p = crop(img, cx - r, cy - r, cx + r, cy + r)
    a = (p[:, :, 0] - 29) / (255 - 29)
    yy, xx = np.mgrid[-r:r, -r:r]
    a[(xx ** 2 + yy ** 2) > (r - 2) ** 2] = 0
    save_rgba(np.full_like(p, 255), a, name)

for name, cx, cy in [('phone', 2242, 2237), ('mail', 2242, 2387), ('linkedin', 2242, 2894),
                     ('instagram', 2346, 2894), ('facebook', 2450, 2894), ('youtube', 2554, 2894),
                     ('tiktok', 2658, 2894)]:
    glyph(C, cx, cy, 30, f'icon-{name}.png')

# Badges.
Image.fromarray(C[2415:2485, 185:410]).save(os.path.join(out, 'badge-alpk3.png'), optimize=True)
for name, cx in [('badge-iso-9001.png', 554), ('badge-iso-45001.png', 686)]:
    r = 44
    p = crop(C, cx - r, 2452 - r, cx + r, 2452 + r)
    yy, xx = np.mgrid[-r:r, -r:r]
    a = np.clip(r - np.sqrt(xx ** 2 + yy ** 2), 0, 1)
    save_rgba(p, a, name)

# Training photo (card thumbnail + detail hero).
Image.fromarray(B[395:1095, 1748:2708]).save(os.path.join(out, 'training.jpg'), quality=85)

def inpaint(img, boxes, thresh):
    img = img.copy()
    mask = np.zeros(img.shape[:2], np.uint8)
    for x1, y1, x2, y2 in boxes:
        region = img[y1:y2, x1:x2].max(axis=2) > thresh
        mask[y1:y2, x1:x2][region] = 255
    mask = cv2.dilate(mask, np.ones((9, 9), np.uint8))
    return cv2.inpaint(img, mask, 9, cv2.INPAINT_TELEA)

# Hero photo: remove baked-in nav + heading text.
h = A[0:1300].copy()
h = inpaint(h, [(140, 0, 2800, 170), (140, 640, 1600, 900)], 170)
h = inpaint(h, [(2420, 30, 2750, 145)], -1)  # whole CTA pill
# accent bar left of heading
h[720:890, 150:185] = cv2.inpaint(h, np.pad(np.ones((170, 35), np.uint8) * 255, ((720, 1300 - 890), (150, 2880 - 185))), 9, cv2.INPAINT_TELEA)[720:890, 150:185]
Image.fromarray(h).save(os.path.join(out, 'hero-pelatihan.jpg'), quality=82)

# Kontak side panel photo: remove heading text.
k = C[397:1457, 163:918].copy()
k[0:330] = np.repeat(k[0:330, 6:7], k.shape[1], axis=1)  # text sits on a plain vertical gradient
Image.fromarray(k).save(os.path.join(out, 'kontak-panel.jpg'), quality=85)
print('ok')
```

## Acceptance criteria

- [x] All 15 files exist; total size < 600 KB.
- [x] Logos have clean transparent edges on white and on navy.
- [x] No leftover text/UI in `hero-pelatihan.jpg` and `kontak-panel.jpg`.

## Log
- 2026-12-08 dispatcher: started
- 2026-12-08 dispatcher: done. 15 assets generated (355 KB); crop boxes fixed for ISO badges, white logo, Kontak panel (now 753x1059, round corners in CSS) and hero accent bar. Hero keeps inpaint smudges (overlay helps; replace with original photo). badge-alpk3 is opaque white, needs white pill; icons display at ~half pixel size.
