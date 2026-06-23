require('module').Module._initPaths();

const path = require('path');
const { chromium } = require('playwright');

(async () => {
  const browser = await chromium.launch({
    headless: true,
    executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe',
  });
  const page = await browser.newPage({ viewport: { width: 1366, height: 768 }, deviceScaleFactor: 1 });
  await page.goto('http://127.0.0.1:4202/', { waitUntil: 'networkidle', timeout: 30000 });
  await page.screenshot({ path: path.resolve('.codex/ui-preview.png'), fullPage: true });
  await browser.close();
})();
