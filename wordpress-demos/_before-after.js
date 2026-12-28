// Makes the picture for a before and after example, always on the same light backdrop.
// node _before-after.js before.png after.png out.png ["Before label"] ["After label"]
// The two inputs are phone screenshots. Needs Playwright.
const { chromium } = require('playwright');
const fs = require('fs');
const [before, after, out, a = 'Before', b = 'After'] = process.argv.slice(2);
const phone = (file, label) => `<figure><figcaption>${label}</figcaption><img src="data:image/png;base64,${fs.readFileSync(file, 'base64')}"></figure>`;
(async () => {
  const browser = await chromium.launch();
  const page = await browser.newPage({ viewport: { width: 1200, height: 675 } });
  await page.setContent(`<style>
    * { margin: 0; box-sizing: border-box; }
    body { background: #e8dcc0; color: #1f1b14; display: flex; justify-content: center; gap: 72px; padding-top: 32px; height: 675px; overflow: hidden; }
    figcaption { font: 600 36px/1 system-ui, sans-serif; margin-bottom: 20px; }
    img { display: block; width: 420px; border-radius: 14px 14px 0 0; outline: 2px solid #1f1b1440; box-shadow: 0 10px 30px #5a451a40; }
  </style>${phone(before, a)}${phone(after, b)}`);
  await page.screenshot({ path: out });
  await browser.close();
})();
