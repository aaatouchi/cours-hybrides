require('module').Module._initPaths();

const path = require('path');
const { pathToFileURL } = require('url');
const { chromium } = require('playwright');

(async () => {
  const browser = await chromium.launch({
    headless: true,
    executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe',
  });
  const page = await browser.newPage({ viewport: { width: 390, height: 844 } });
  page.on('console', (message) => console.log('console:', message.text()));
  page.on('pageerror', (error) => console.log('pageerror:', error.message));

  const video = pathToFileURL(path.resolve('.codex/video-reference/reference.mp4')).href;
  await page.setContent(`<video id="v" src="${video}" controls muted style="width:390px;height:844px"></video>`);
  await page.waitForTimeout(5000);

  const state = await page.$eval('#v', (v) => ({
    currentSrc: v.currentSrc,
    readyState: v.readyState,
    networkState: v.networkState,
    error: v.error ? { code: v.error.code, message: v.error.message } : null,
    canMp4: v.canPlayType('video/mp4'),
    duration: v.duration,
  }));

  await page.screenshot({ path: path.resolve('.codex/video-reference/probe.png') });
  await browser.close();
  console.log(JSON.stringify(state, null, 2));
})();
