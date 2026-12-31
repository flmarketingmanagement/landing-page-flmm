// Convierte el HTML del informe a PDF y saca la portada en WebP para la landing.
// Uso: python3 src/reports/build_trends_2027.py && node src/reports/build_trends_2027.js
const path = require('path');
const { chromium } = require('playwright');

const root = path.resolve(__dirname, '..', '..');
const media = path.join(root, 'theme', 'flmm-studio', 'inc', 'migrate', 'media');
const files = {
  en: 'flmm-marketing-trends-2027-en-v2.pdf',
  es: 'flmm-tendencias-marketing-2027-es-v2.pdf',
};

(async () => {
  const browser = await chromium.launch();
  for (const lang of ['en', 'es']) {
    const page = await browser.newPage();
    await page.goto('file://' + path.join(__dirname, 'build', `trends-2027-${lang}.html`), { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);
    await page.pdf({ path: path.join(media, files[lang]), format: 'Letter', printBackground: true, preferCSSPageSize: true });
    // Portada para la landing (solo una, en inglés; la misma imagen sirve para ES con su texto alternativo).
    await page.setViewportSize({ width: 816, height: 1056 });
    const cover = page.locator('section.cover').first();
    await cover.screenshot({ path: path.join(__dirname, 'build', `cover-${lang}.png`) });
    await page.close();
    console.log(lang, 'ok');
  }
  await browser.close();
})();
