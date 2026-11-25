// Menjalankan Chrome lewat CDP untuk tangkapan layar dengan cookie sesi.
// Pemakaian: node bin/tangkap.mjs <url> <keluaran.png> [lebar] [tinggi] [cookie]
import { spawn } from 'node:child_process';
import { writeFileSync } from 'node:fs';

const [, , url, out, w = '1440', h = '1000', cookie = ''] = process.argv;
const port = 9333 + Math.floor(Math.random() * 200);

const chrome = spawn('google-chrome', [
  '--headless=new', '--no-sandbox', '--disable-gpu', '--hide-scrollbars',
  `--remote-debugging-port=${port}`, '--window-size=' + w + ',' + h,
  `--user-data-dir=/tmp/cdp-${port}`, 'about:blank',
], { stdio: 'ignore' });

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

async function target() {
  for (let i = 0; i < 60; i++) {
    try {
      const r = await fetch(`http://127.0.0.1:${port}/json/list`);
      const list = await r.json();
      const page = list.find((t) => t.type === 'page');
      if (page) return page.webSocketDebuggerUrl;
    } catch {}
    await sleep(200);
  }
  throw new Error('Chrome tidak siap');
}

const ws = new WebSocket(await target());
await new Promise((r) => ws.addEventListener('open', r, { once: true }));

let id = 0;
const pending = new Map();
ws.addEventListener('message', (e) => {
  const msg = JSON.parse(e.data);
  if (msg.id && pending.has(msg.id)) {
    pending.get(msg.id)(msg.result ?? {});
    pending.delete(msg.id);
  }
});
const send = (method, params = {}) => new Promise((resolve) => {
  const n = ++id;
  pending.set(n, resolve);
  ws.send(JSON.stringify({ id: n, method, params }));
});

await send('Page.enable');
await send('Emulation.setDeviceMetricsOverride', {
  width: Number(w), height: Number(h), deviceScaleFactor: 1, mobile: Number(w) < 700,
});

if (cookie) {
  const [name, ...rest] = cookie.split('=');
  await send('Network.setCookie', {
    name, value: rest.join('='), domain: '127.0.0.1', path: '/',
  });
}

await send('Page.navigate', { url });
await sleep(2600);

// Tinggi halaman penuh agar semua bagian tertangkap.
const { result } = await send('Runtime.evaluate', {
  expression: 'JSON.stringify({h: document.body.scrollHeight, w: document.documentElement.clientWidth})',
  returnByValue: true,
});
const ukuran = JSON.parse(result.value);
await send('Emulation.setDeviceMetricsOverride', {
  width: Number(w),
  height: Math.min(ukuran.h || Number(h), 6000),
  deviceScaleFactor: 1,
  mobile: Number(w) < 700,
});
await sleep(700);

const shot = await send('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true });
writeFileSync(out, Buffer.from(shot.data, 'base64'));
console.log(out, ukuran);
ws.close();
chrome.kill('SIGKILL');
process.exit(0);
