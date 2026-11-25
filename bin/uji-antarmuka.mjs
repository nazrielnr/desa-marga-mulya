// Uji interaksi antarmuka publik lewat CDP: peta, galeri, menu, akordeon.
// Pemakaian: node bin/uji-antarmuka.mjs http://127.0.0.1:8123
import { spawn } from 'node:child_process';

const basis = process.argv[2] || 'http://127.0.0.1:8123';
const port = 9500 + Math.floor(Math.random() * 300);
const chrome = spawn('google-chrome', [
  '--headless=new', '--no-sandbox', '--disable-gpu', '--hide-scrollbars',
  `--remote-debugging-port=${port}`, '--window-size=1440,1000',
  `--user-data-dir=/tmp/cdp-uji-${port}`, 'about:blank',
], { stdio: 'ignore' });

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
let gagal = 0;
const cek = (nama, kondisi, tambahan = '') => {
  console.log(`${kondisi ? 'OK  ' : 'GAGAL'} ${nama}${tambahan ? ' — ' + tambahan : ''}`);
  if (!kondisi) gagal++;
};

async function sambung() {
  for (let i = 0; i < 60; i++) {
    try {
      const list = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json();
      const page = list.find((t) => t.type === 'page');
      if (page) return page.webSocketDebuggerUrl;
    } catch {}
    await sleep(200);
  }
  throw new Error('Chrome tidak siap');
}

const ws = new WebSocket(await sambung());
await new Promise((r) => ws.addEventListener('open', r, { once: true }));
let id = 0;
const tunggu = new Map();
ws.addEventListener('message', (e) => {
  const m = JSON.parse(e.data);
  if (m.id && tunggu.has(m.id)) { tunggu.get(m.id)(m.result ?? {}); tunggu.delete(m.id); }
});
const send = (method, params = {}) => new Promise((res) => {
  const n = ++id; tunggu.set(n, res); ws.send(JSON.stringify({ id: n, method, params }));
});
const eval_ = async (expr) => {
  const r = await send('Runtime.evaluate', { expression: expr, returnByValue: true, awaitPromise: true });
  return r.result?.value;
};
const buka = async (jalur, lebar = 1440) => {
  await send('Emulation.setDeviceMetricsOverride', { width: lebar, height: 900, deviceScaleFactor: 1, mobile: lebar < 700 });
  await send('Page.navigate', { url: basis + jalur });
  await sleep(1400);
};

await send('Page.enable');
await send('Runtime.enable');

// ---------------------------------------------------------------- peta lahan
await buka('/');
cek('peta punya petak', await eval_("document.querySelectorAll('.petak').length") >= 5,
  String(await eval_("document.querySelectorAll('.petak').length")));
const labelAwal = await eval_("document.querySelector('[data-peta-ket]').textContent.trim().slice(0, 20)");
// Fokus keyboard nyata: SVG tidak memicu peristiwa focus lewat focus() programatik.
await eval_("document.querySelector('.pembuka__aksi a').focus()");
for (let i = 0; i < 3; i++) {
  await send('Input.dispatchKeyEvent', { type: 'rawKeyDown', key: 'Tab', code: 'Tab', windowsVirtualKeyCode: 9, nativeVirtualKeyCode: 9 });
  await send('Input.dispatchKeyEvent', { type: 'keyUp', key: 'Tab', code: 'Tab', windowsVirtualKeyCode: 9, nativeVirtualKeyCode: 9 });
  await sleep(150);
}
const labelFokus = await eval_("document.querySelector('[data-peta-ket]').textContent");
cek('Tab masuk ke petak peta', (await eval_("document.activeElement.getAttribute('class') || ''")).includes('petak'));
cek('fokus petak mengubah keterangan', labelFokus !== labelAwal && /km²/.test(labelFokus) && /Marga Mulya|Mauk Barat|Ketapang/.test(labelFokus), labelFokus.slice(0, 60));

// --------------------------------------------------------------- menu ponsel
await buka('/', 390);
cek('menu tersembunyi di ponsel', await eval_("getComputedStyle(document.querySelector('[data-menu]')).display") === 'none');
await eval_("document.querySelector('[data-menu-tombol]').click()");
await sleep(200);
cek('menu terbuka setelah tombol', await eval_("document.querySelector('[data-kepala]').dataset.terbuka") === 'true');
cek('aria-expanded benar', await eval_("document.querySelector('[data-menu-tombol]').getAttribute('aria-expanded')") === 'true');
cek('menu terlihat', await eval_("getComputedStyle(document.querySelector('[data-menu]')).display") !== 'none');
await eval_("document.dispatchEvent(new KeyboardEvent('keydown',{key:'Escape'}))");
await sleep(150);
cek('Escape menutup menu', await eval_("document.querySelector('[data-kepala]').dataset.terbuka") === 'false');

// ------------------------------------------------------------------- galeri
await buka('/galeri');
cek('bingkai tersembunyi awal', await eval_("document.querySelector('[data-bingkai]').hidden") === true);
await eval_("document.querySelector('[data-galeri]').click()");
await sleep(250);
cek('bingkai terbuka', await eval_("document.querySelector('[data-bingkai]').hidden") === false);
cek('gambar terisi', (await eval_("document.querySelector('[data-bingkai-gambar]').getAttribute('src')"))?.startsWith('/assets/'));
cek('keterangan terisi', (await eval_("document.querySelector('[data-bingkai-ket]').textContent.length")) > 5);
await eval_("document.dispatchEvent(new KeyboardEvent('keydown',{key:'Escape'}))");
await sleep(200);
cek('Escape menutup bingkai', await eval_("document.querySelector('[data-bingkai]').hidden") === true);

// ---------------------------------------------------------------- akordeon
await buka('/layanan');
const awalTertutup = await eval_("document.querySelectorAll('.layanan-butir__isi[hidden]').length");
await eval_("document.querySelectorAll('[data-akordeon]')[1].click()");
await sleep(200);
const kiniTerbuka = await eval_("document.querySelectorAll('.layanan-butir__isi[hidden]').length");
cek('akordeon membuka isi', kiniTerbuka === awalTertutup - 1, `${awalTertutup} → ${kiniTerbuka}`);

// ---------------------------------------------------------- validasi kontak
await buka('/kontak');
cek('formulir kontak ada', await eval_("!!document.querySelector('form.formulir')"));
cek('atribut wajib terpasang', await eval_("document.querySelector('#nama').required && document.querySelector('#isi').required"));
cek('jebakan tersembunyi', await eval_("getComputedStyle(document.querySelector('.formulir__jebakan')).position") === 'absolute');

// -------------------------------------------------------------- tanpa skrip
await send('Emulation.setScriptExecutionDisabled', { value: true });
await buka('/');
cek('peta tetap tampil tanpa JS', await eval_("document.querySelectorAll('.petak').length") >= 5);
cek('legenda tersedia', await eval_("document.querySelectorAll('.legenda__butir').length") >= 2);
await send('Emulation.setScriptExecutionDisabled', { value: false });

ws.close();
chrome.kill('SIGKILL');
console.log(gagal === 0 ? '\nSemua uji lulus.' : `\n${gagal} uji gagal.`);
process.exit(gagal === 0 ? 0 : 1);
