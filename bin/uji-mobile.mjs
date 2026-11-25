import { spawn } from 'node:child_process';

const basis = process.argv[2] || 'http://127.0.0.1:8123';
const port = 9700 + Math.floor(Math.random() * 300);
const chrome = spawn('google-chrome', [
  '--headless=new', '--no-sandbox', '--disable-gpu', '--hide-scrollbars',
  `--remote-debugging-port=${port}`, '--window-size=375,812',
  `--user-data-dir=/tmp/cdp-uji-mob-${port}`, 'about:blank',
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
const buka = async (jalur, lebar = 375) => {
  await send('Emulation.setDeviceMetricsOverride', { width: lebar, height: 812, deviceScaleFactor: 2, mobile: true });
  await send('Page.navigate', { url: basis + jalur });
  await sleep(1400);
};

try {
  // 1. Test Beranda on 375px Mobile Viewport
  await buka('/');
  
  // Test A: Top announcement bar hidden on mobile
  const pengumumanHidden = await eval_(`
    (() => {
      const el = document.getElementById("pengumuman-bar");
      if (!el) return true;
      const style = window.getComputedStyle(el);
      return style.display === "none";
    })()
  `);
  cek('banner pengumuman tersembunyi di ponsel', pengumumanHidden);

  // Test B: Hero cover story metadata doesn't wrap awkwardly
  const heroMeta = await eval_(`
    (() => {
      const slide = document.querySelector("#hero-slides-track > div");
      if (!slide) return null;
      const dateEl = slide.querySelector("div.flex-wrap span.whitespace-nowrap.font-medium");
      if (!dateEl) return null;
      const rect = dateEl.getBoundingClientRect();
      const style = window.getComputedStyle(dateEl);
      return {
        text: dateEl.textContent.trim(),
        whiteSpace: style.whiteSpace,
        height: rect.height,
        width: rect.width
      };
    })()
  `);
  cek('tanggal hero tidak terpotong per kata', heroMeta && heroMeta.whiteSpace === 'nowrap' && heroMeta.height < 30, `${heroMeta?.text} (tinggi: ${heroMeta?.height}px)`);

  // 2. Test Profil on 375px Mobile Viewport (Image 2)
  await buka('/profil');
  const statProfil = await eval_(`
    (() => {
      const statContainer = document.querySelector("header div.shrink-0");
      if (!statContainer) return null;
      const style = window.getComputedStyle(statContainer);
      const items = Array.from(statContainer.children).map(c => c.getBoundingClientRect());
      return {
        flexDirection: style.flexDirection,
        firstTop: items[0]?.top,
        secondTop: items[1]?.top
      };
    })()
  `);
  const isStackedVertically = statProfil && statProfil.flexDirection === 'column' && (statProfil.secondTop > statProfil.firstTop);
  cek('angka statistik profil tersusun vertikal di ponsel', isStackedVertically, `flex-direction=${statProfil?.flexDirection}`);

  // 3. Test Layanan on 375px Mobile Viewport (Image 3)
  await buka('/layanan');
  const akordeonMobile = await eval_(`
    (() => {
      const btn = document.querySelector(".layanan-butir__tombol");
      if (!btn) return null;
      const nama = btn.querySelector(".layanan-butir__nama");
      const badges = btn.querySelector(".layanan-butir__durasi");
      const namaRect = nama ? nama.getBoundingClientRect() : null;
      const badgesRect = badges ? badges.getBoundingClientRect() : null;
      return {
        namaWidth: namaRect ? namaRect.width : 0,
        namaTop: namaRect ? namaRect.top : 0,
        badgesTop: badgesRect ? badgesRect.top : 0
      };
    })()
  `);
  // On mobile, title should have generous width (> 200px) and badges should sit below it
  const akordeonRapi = akordeonMobile && akordeonMobile.namaWidth > 200 && akordeonMobile.badgesTop > akordeonMobile.namaTop;
  cek('judul layanan leluasa & lencana rapi di baris bawah', akordeonRapi, `lebar judul=${Math.round(akordeonMobile?.namaWidth || 0)}px`);

} catch (e) {
  console.error('Galat eksekusi uji mobile:', e);
  gagal++;
} finally {
  ws.close();
  chrome.kill('SIGTERM');
  if (gagal > 0) {
    console.log(`\n${gagal} uji mobile GAGAL.`);
    process.exit(1);
  } else {
    console.log('\nSemua uji mobile lulus.');
    process.exit(0);
  }
}
