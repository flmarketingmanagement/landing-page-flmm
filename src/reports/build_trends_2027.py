"""Genera los PDF del informe Tendencias 2027 (EN y ES) y la portada para la landing.

Uso: python3 src/reports/build_trends_2027.py
Salida:
  theme/flmm-studio/inc/migrate/media/flmm-marketing-trends-2027-en.pdf
  theme/flmm-studio/inc/migrate/media/flmm-tendencias-marketing-2027-es.pdf
  theme/flmm-studio/inc/migrate/media/trends-2027-cover-illustration.webp (vía node build_trends_2027.js)
Valida que no haya raya larga.
"""
import html
import json
import pathlib
import re
import sys

ROOT = pathlib.Path(__file__).resolve().parents[2]
sys.path.insert(0, str(ROOT / "src" / "reports"))
from trends_2027_content import CONTENT, SOURCES  # noqa: E402

THEME = ROOT / "theme" / "flmm-studio"
OUT = ROOT / "src" / "reports" / "build"
OUT.mkdir(exist_ok=True)


def esc(s):
    return html.escape(s, quote=False)


def cite(s):
    """[1] -> superíndice con la cita."""
    return re.sub(r"\[(\d+)\]", r'<sup class="c">[\1]</sup>', esc(s))


def check(lang, data):
    text = json.dumps(data, ensure_ascii=False)
    if "\u2014" in text:
        raise SystemExit(f"{lang}: hay raya larga (—)")
    used = set(int(n) for n in re.findall(r"\[(\d+)\]", text))
    known = {s[0] for s in SOURCES}
    if used - known:
        raise SystemExit(f"{lang}: citas sin fuente {sorted(used - known)}")


CSS = """
@font-face { font-family: Geist; src: url('%(fonts)s/Geist-Variable.woff2') format('woff2'); font-weight: 100 900; }
@font-face { font-family: GeistMono; src: url('%(fonts)s/GeistMono-Variable.woff2') format('woff2'); font-weight: 100 900; }
@page { size: Letter; margin: 0; }
* { box-sizing: border-box; }
html, body { margin: 0; padding: 0; }
body { font-family: Geist, sans-serif; color: #303030; background: #F4F2EE; font-size: 11.5pt; line-height: 1.55; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
.page { width: 8.5in; height: 11in; padding: .75in .8in .7in; position: relative; overflow: hidden; page-break-after: always; background: #F4F2EE; }
.page:last-child { page-break-after: auto; }
.mono { font-family: GeistMono, monospace; }
.label { font-family: GeistMono, monospace; font-size: 8pt; letter-spacing: .12em; text-transform: uppercase; color: #7a7672; }
.foot { position: absolute; left: .8in; right: .8in; bottom: .4in; display: flex; justify-content: space-between; font-family: GeistMono, monospace; font-size: 7.5pt; letter-spacing: .08em; text-transform: uppercase; color: #9a9591; }
.sig { width: 64px; height: 64px; border-radius: 50%%; border: 1.5px solid #303030; display: grid; place-items: center; }
.sig img { width: 46px; filter: grayscale(1) brightness(.2); }
/* Portada */
.cover { background: #303030; color: #F4F2EE; display: flex; flex-direction: column; justify-content: space-between; }
.cover .label { color: #c3beb9; }
.cover h1 { font-size: 64pt; line-height: .98; letter-spacing: -.02em; margin: .25in 0 0; font-weight: 650; max-width: 6.2in; }
.cover .sub { font-size: 14pt; line-height: 1.45; color: #d8d3cd; max-width: 5.6in; margin-top: .3in; }
.cover .line { height: 3px; width: 1.4in; background: #ff78a8; margin-top: .45in; position: relative; }
.cover .line:after { content: ""; position: absolute; right: -6px; top: -4.5px; width: 12px; height: 12px; border-radius: 50%%; background: #ff78a8; }
.cover .bottom { display: flex; justify-content: space-between; align-items: flex-end; }
.cover .by { font-size: 10pt; color: #c3beb9; line-height: 1.6; }
.cover .sig { border-color: #F4F2EE; }
.cover .sig img { filter: invert(1) brightness(1.2); }
.cover .year { font-family: GeistMono, monospace; font-size: 150pt; line-height: 1; color: #3a3939; position: absolute; right: .5in; bottom: 1.6in; letter-spacing: -.05em; }
/* Interiores */
h2 { font-size: 26pt; line-height: 1.12; letter-spacing: -.01em; margin: .1in 0 .12in; font-weight: 640; }
h3 { font-size: 12pt; margin: .25in 0 .08in; font-weight: 640; }
p { margin: 0 0 .1in; }
.lead { font-size: 13.5pt; color: #555; margin-bottom: .2in; }
.keys { list-style: none; padding: 0; margin: .15in 0 0; counter-reset: k; }
.keys li { counter-increment: k; display: grid; grid-template-columns: .45in 1fr; padding: .15in 0; border-top: 1px solid #dcd8d2; font-size: 12.5pt; }
.keys li:before { content: counter(k, decimal-leading-zero); font-family: GeistMono, monospace; color: #ff78a8; font-size: 10pt; padding-top: 1px; }
.stats { display: grid; grid-template-columns: 1fr 1fr; gap: .16in; margin: .25in 0 .3in; }
.stat { background: #fff; border: 1px solid #e3dfd9; border-radius: 12px; padding: .22in .24in; }
.stat b { display: block; font-family: GeistMono, monospace; font-weight: 600; font-size: 26pt; line-height: 1.1; letter-spacing: -.02em; color: #303030; }
.stat span { display: block; margin-top: .1in; font-size: 11pt; line-height: 1.45; color: #555; }
.doing { background: #303030; color: #F4F2EE; border-radius: 14px; padding: .28in .3in; }
.doing .label { color: #ff78a8; }
.doing ul { margin: .08in 0 0; padding-left: .18in; }
.doing li { margin: .09in 0; font-size: 11.5pt; line-height: 1.5; }
sup.c { font-family: GeistMono, monospace; font-size: 6.5pt; color: #9a9591; vertical-align: super; line-height: 0; }
.doing sup.c { color: #b7b2ad; }
.toc { list-style: none; padding: 0; margin: .2in 0 0; }
.toc li { display: flex; justify-content: space-between; padding: .16in 0; border-top: 1px solid #dcd8d2; font-size: 13.5pt; }
.toc li span { font-family: GeistMono, monospace; color: #9a9591; font-size: 9pt; }
.cal { margin-top: .15in; }
.cal div { display: grid; grid-template-columns: 1.5in 1fr; gap: .2in; padding: .16in 0; font-size: 12pt; border-top: 1px solid #dcd8d2; }
.cal b { font-family: GeistMono, monospace; font-size: 10pt; font-weight: 600; }
.check { list-style: none; padding: 0; margin: .12in 0 0; columns: 2; column-gap: .35in; }
.check li { break-inside: avoid; padding: .1in 0 .1in .3in; position: relative; font-size: 11.5pt; }
.check li:before { content: ""; position: absolute; left: 0; top: .1in; width: 12px; height: 12px; border: 1.5px solid #303030; border-radius: 3px; }
.src { list-style: none; padding: 0; margin: .1in 0 0; font-size: 8.6pt; line-height: 1.45; }
.src li { display: grid; grid-template-columns: .32in 1fr; padding: .05in 0; border-top: 1px solid #e3dfd9; }
.src li b { font-family: GeistMono, monospace; font-weight: 500; color: #9a9591; }
.src a { color: #555; word-break: break-all; text-decoration: none; }
.about { height: 100%%; display: flex; flex-direction: column; justify-content: center; }
.about .label { color: #c3beb9; }
.about .line { height: 3px; width: 1in; background: #ff78a8; margin: .2in 0 .3in; }
.about .big { font-size: 20pt; line-height: 1.35; max-width: 6.2in; }
.about .ctaq { font-size: 13pt; color: #d8d3cd; margin-top: .3in; max-width: 6in; }
.about .sig { margin-top: .6in; border-color: #F4F2EE; }
.about .sig img { filter: invert(1) brightness(1.2); }
.cta { margin-top: .25in; background: #fff; border: 1px solid #e3dfd9; border-radius: 14px; padding: .2in .24in; }
.cta .line { height: 2px; width: .8in; background: #ff78a8; margin: .1in 0 .12in; }
"""


def page(inner, n, lang, cover=False):
    foot = "" if cover else f'<div class="foot"><span>FL Marketing Management</span><span>{esc(CONTENT[lang]["title"])} · {n:02d}</span></div>'
    cls = "page cover" if cover else "page"
    return f'<section class="{cls}">{inner}{foot}</section>'


def build(lang):
    c = CONTENT[lang]
    check(lang, c)
    fonts = (THEME / "assets" / "fonts").as_uri()
    sig = (THEME / "assets" / "brand" / "sig.png").as_uri()
    pages = []
    n = 1

    # Portada
    pages.append(page(
        f'<div><div class="label">{esc(c["edition"])}</div><h1>{esc(c["title"])}</h1>'
        f'<div class="sub">{esc(c["subtitle"])}</div><div class="line"></div></div>'
        f'<div class="year">2027</div>'
        f'<div class="bottom"><div class="by">{esc(c["by"])}<br>flmarketingmanagement.com</div>'
        f'<div class="sig"><img src="{sig}" alt=""></div></div>', n, lang, cover=True))

    # Intro + 7 puntos + índice
    n += 1
    toc = "".join(f'<li>{esc(s["title"])}<span>{i + 4:02d}</span></li>' for i, s in enumerate(c["sections"]))
    pages.append(page(
        f'<div class="label">{esc(c["intro_title"])}</div><h2>{esc(c["keys_title"])}</h2>'
        + "".join(f'<p class="lead">{esc(p)}</p>' for p in c["intro"])
        + '<ol class="keys">' + "".join(f"<li><span>{cite(k)}</span></li>" for k in c["keys"]) + "</ol>",
        n, lang))
    n += 1
    pages.append(page(f'<div class="label">{esc(c["toc"])}</div><h2>{esc(c["title"])}</h2><ul class="toc">{toc}'
                      f'<li>{esc(c["calendar_title"])}<span>{len(c["sections"]) + 4:02d}</span></li>'
                      f'<li>{esc(c["checklist_title"])}<span>{len(c["sections"]) + 4:02d}</span></li>'
                      f'<li>{esc(c["sources_title"])}<span>{len(c["sections"]) + 5:02d}</span></li></ul>', n, lang))

    # Secciones: una por página
    for s in c["sections"]:
        n += 1
        stats = "".join(f'<div class="stat"><b>{esc(v)}</b><span>{cite(t)}</span></div>' for v, t in s["stats"])
        doing = "".join(f"<li>{cite(d)}</li>" for d in s["doing"])
        pages.append(page(
            f'<div class="label">{esc(c["title"])}</div><h2>{esc(s["title"])}</h2>'
            f'<p class="lead">{cite(s["intro"])}</p><div class="stats">{stats}</div>'
            f'<div class="doing"><div class="label">{esc(c["doing"])}</div><ul>{doing}</ul></div>', n, lang))

    # Calendario + checklist
    n += 1
    cal = "".join(f"<div><b>{esc(d)}</b><span>{cite(t)}</span></div>" for d, t in c["calendar"])
    chk = "".join(f"<li>{esc(i)}</li>" for i in c["checklist"])
    pages.append(page(
        f'<div class="label">2027</div><h2>{esc(c["calendar_title"])}</h2><div class="cal">{cal}</div>'
        f'<h2 style="margin-top:.4in">{esc(c["checklist_title"])}</h2><ul class="check">{chk}</ul>', n, lang))

    # Fuentes
    n += 1
    src = "".join(f'<li><b>[{num}]</b><span>{esc(name)} ({esc(date)}). <a href="{esc(url)}">{esc(url)}</a></span></li>'
                  for num, name, date, url, _ in SOURCES)
    pages.append(page(
        f'<div class="label">{esc(c["sources_note"])}</div><h2>{esc(c["sources_title"])}</h2><ul class="src">{src}</ul>', n, lang))

    # Cierre
    n += 1
    pages.append(page(
        f'<div class="about"><div class="label">{esc(c["about_title"])}</div><div class="line"></div>'
        f'<p class="big">{esc(c["about"])}</p><p class="ctaq">{esc(c["cta"])}</p>'
        f'<div class="sig"><img src="{sig}" alt=""></div></div>', n, lang, cover=True))

    doc = f'<!doctype html><html lang="{lang}"><head><meta charset="utf-8"><title>{esc(c["title"])}</title><style>{CSS % {"fonts": fonts}}</style></head><body>{"".join(pages)}</body></html>'
    out = OUT / f"trends-2027-{lang}.html"
    out.write_text(doc, encoding="utf-8")
    return out


if __name__ == "__main__":
    for lang in ("en", "es"):
        print(build(lang))
