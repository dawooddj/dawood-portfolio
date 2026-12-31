"""
Build neobrutalist device mock-ups from the raw screenshots (capture.mjs).

    python scripts/mockups/compose.py

For each site in sites.json writes to scripts/seed/mockups/:
  {slug}-cover.webp  1600x1000 browser + phone on a dotted tile background (featured image)
  {slug}-page.webp   the long desktop page inside a browser frame (case study body)
A site without a usable desktop shot ("mobile_only": true in sites.json) gets a phone-led cover.
An app with no phone layout ("desktop_only": true) gets one large window; "bar" sets the URL-pill text.
Pass slugs to rebuild only those: python scripts/mockups/compose.py siteops hr-cod
"""
import json
from pathlib import Path
from PIL import Image, ImageDraw, ImageFont

HERE = Path(__file__).parent
RAW = HERE / "raw"
OUT = HERE.parent / "seed" / "mockups"
OUT.mkdir(parents=True, exist_ok=True)

INK = (18, 18, 18)
PAPER = (255, 251, 242)
WHITE = (255, 255, 255)
TILES = {
    "sun": (255, 210, 63), "coral": (255, 122, 89), "mint": (142, 227, 200),
    "lilac": (200, 182, 255), "sky": (154, 208, 255), "lime": (198, 244, 50),
}
ORDER = ["sun", "mint", "lilac", "sky", "coral", "lime"]
FONT_MONO = "C:/Windows/Fonts/consola.ttf"
FONT_BOLD = "C:/Windows/Fonts/segoeuib.ttf"


def canvas(w, h, bg):
    im = Image.new("RGB", (w, h), bg)
    d = ImageDraw.Draw(im, "RGBA")
    for x in range(20, w, 40):
        for y in range(20, h, 40):
            d.ellipse((x - 2.5, y - 2.5, x + 2.5, y + 2.5), fill=(18, 18, 18, 40))
    return im


def browser(shot, inner_w, domain, max_h=None):
    """A browser window (ink frame, title bar, URL pill) around a screenshot."""
    s = shot.convert("RGB")
    s = s.resize((inner_w, round(s.height * inner_w / s.width)), Image.LANCZOS)
    if max_h and s.height > max_h:
        s = s.crop((0, 0, inner_w, max_h))
    b, bar = 6, 58
    w, h = inner_w + 2 * b, s.height + bar + 2 * b
    win = Image.new("RGB", (w, h), INK)
    d = ImageDraw.Draw(win)
    d.rectangle((b, b, w - b - 1, b + bar - 1), fill=PAPER)
    for i, c in enumerate(["coral", "sun", "mint"]):
        cx = b + 30 + i * 32
        d.ellipse((cx - 10, b + 19, cx + 10, b + 39), fill=TILES[c], outline=INK, width=3)
    pill = (b + 140, b + 12, min(w - b - 40, b + 140 + 620), b + 46)
    d.rounded_rectangle(pill, radius=8, fill=WHITE, outline=INK, width=3)
    d.text((pill[0] + 16, pill[1] + 6), domain, font=ImageFont.truetype(FONT_MONO, 20), fill=INK)
    d.rectangle((b, b + bar - 4, w - b - 1, b + bar - 1), fill=INK)
    win.paste(s, (b, b + bar))
    return win


def phone(shot, width):
    """A phone with a thick ink bezel around the mobile screenshot."""
    s = shot.convert("RGB")
    sw = width - 28
    s = s.resize((sw, round(s.height * sw / s.width)), Image.LANCZOS)
    s = s.crop((0, 0, sw, min(s.height, round(sw * 2.05))))
    # Status bar strip in the page's top colour, so the notch doesn't cover a sticky header.
    framed = Image.new("RGB", s.size, s.getpixel((2, 2)))
    framed.paste(s, (0, 40))
    s = framed
    h = s.height + 28
    ph = Image.new("RGBA", (width, h), (0, 0, 0, 0))
    d = ImageDraw.Draw(ph)
    d.rounded_rectangle((0, 0, width - 1, h - 1), radius=44, fill=INK)
    mask = Image.new("L", s.size, 0)
    ImageDraw.Draw(mask).rounded_rectangle((0, 0, s.width - 1, s.height - 1), radius=32, fill=255)
    ph.paste(s, (14, 14), mask)
    d.rounded_rectangle((width // 2 - 46, 24, width // 2 + 46, 46), radius=11, fill=INK)
    return ph


def drop(base, item, x, y, offset=16):
    """Paste with a hard (offset, unblurred) ink shadow."""
    sh = Image.new("RGBA", item.size, INK + (255,))
    if item.mode == "RGBA":
        sh.putalpha(item.split()[3])
    base.paste(sh, (x + offset, y + offset), sh)
    base.paste(item, (x, y), item if item.mode == "RGBA" else None)


def chip(base, text, x, y, fill):
    d = ImageDraw.Draw(base)
    f = ImageFont.truetype(FONT_BOLD, 26)
    tw = d.textlength(text, font=f)
    box = (x, y, x + tw + 40, y + 54)
    d.rectangle((box[0] + 6, box[1] + 6, box[2] + 6, box[3] + 6), fill=INK)
    d.rectangle(box, fill=fill, outline=INK, width=4)
    d.text((x + 20, y + 8), text, font=f, fill=INK)


def build(i, site):
    slug = site["slug"]
    domain = site.get("bar") or site["url"].split("//")[1].rstrip("/")
    color = TILES[site.get("color") or ORDER[i % len(ORDER)]]

    cover = canvas(1600, 1000, color)
    if site.get("desktop_only"):
        # Apps with no phone layout: one large window, centred.
        win = browser(Image.open(RAW / f"{slug}-desktop.png"), 1380, domain, max_h=820)
        drop(cover, win, (1600 - win.width) // 2 - 8, (1000 - win.height) // 2 - 8)
    elif site.get("mobile_only"):
        mob = Image.open(RAW / f"{slug}-mobile.png")
        p = phone(mob, 380)
        drop(cover, p, 1080, (1000 - p.height) // 2)
        d = ImageDraw.Draw(cover)
        d.text((130, 330), domain, font=ImageFont.truetype(FONT_BOLD, 76), fill=INK)
        chip(cover, site.get("label", "Live site"), 130, 250, PAPER)
    else:
        win = browser(Image.open(RAW / f"{slug}-desktop.png"), 1180, domain)
        drop(cover, win, 90, 90)
        p = phone(Image.open(RAW / f"{slug}-mobile.png"), 300)
        drop(cover, p, 1220, 300)
    cover.save(OUT / f"{slug}-cover.webp", "WEBP", quality=82, method=6)

    if not site.get("mobile_only"):
        page = browser(Image.open(RAW / f"{slug}-full.png"), 1200, domain, max_h=3000)
        bg = canvas(page.width + 120, page.height + 120, color)
        drop(bg, page, 50, 50, 14)
        bg.save(OUT / f"{slug}-page.webp", "WEBP", quality=78, method=6)

    # Extra app screens for the case study: raw/{slug}-{name}.png → {slug}-screen-{n}.webp
    for n, name in enumerate(site.get("screens", []), 1):
        win = browser(Image.open(RAW / f"{slug}-{name}.png"), 1200, domain, max_h=900)
        bg = canvas(win.width + 120, win.height + 120, color)
        drop(bg, win, 50, 50, 14)
        bg.save(OUT / f"{slug}-screen-{n}.webp", "WEBP", quality=80, method=6)
    print(slug, "ok")


if __name__ == "__main__":
    import sys

    only = sys.argv[1:]  # optional slugs: rebuild just these
    for i, s in enumerate(json.loads((HERE / "sites.json").read_text(encoding="utf-8"))):
        if not only or s["slug"] in only:
            build(i, s)
