require('module').Module._initPaths();

const path = require('path');
const fs = require('fs');
const http = require('http');
const { chromium } = require('playwright');

const outputDir = path.resolve('.codex/video-reference');
const videoPath = path.join(outputDir, 'reference.mp4');

function startServer() {
  return new Promise((resolve) => {
    const server = http.createServer((request, response) => {
      if (request.url === '/reference.mp4') {
        const stat = fs.statSync(videoPath);
        response.writeHead(200, {
          'Content-Type': 'video/mp4',
          'Content-Length': stat.size,
          'Accept-Ranges': 'bytes',
        });
        fs.createReadStream(videoPath).pipe(response);
        return;
      }

      response.writeHead(200, { 'Content-Type': 'text/html' });
      response.end(`
        <!doctype html>
        <html>
          <body style="margin:0;background:#111;display:grid;place-items:center;min-height:100vh">
            <video id="v" src="/reference.mp4" style="width:390px;height:844px;object-fit:contain;background:#000" muted playsinline></video>
          </body>
        </html>
      `);
    });

    server.listen(0, '127.0.0.1', () => resolve(server));
  });
}

(async () => {
  const server = await startServer();
  const { port } = server.address();
  const browser = await chromium.launch({
    headless: true,
    executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe',
  });
  const page = await browser.newPage({ viewport: { width: 390, height: 844 }, deviceScaleFactor: 1 });

  await page.goto(`http://127.0.0.1:${port}`);

  await page.waitForFunction(() => document.getElementById('v').readyState >= 1, null, { timeout: 30000 });
  const duration = await page.$eval('#v', (v) => v.duration);
  const times = [0.5, duration * 0.25, duration * 0.5, duration * 0.75, Math.max(duration - 0.5, 0)];

  for (let i = 0; i < times.length; i += 1) {
    await page.$eval('#v', (v, time) => new Promise((resolve) => {
      const done = () => {
        v.removeEventListener('seeked', done);
        resolve();
      };
      v.addEventListener('seeked', done);
      v.currentTime = time;
    }), times[i]);

    await page.screenshot({ path: path.join(outputDir, `frame-${i}.png`) });
  }

  await browser.close();
  server.close();
  console.log(JSON.stringify({ duration, times }));
})();
