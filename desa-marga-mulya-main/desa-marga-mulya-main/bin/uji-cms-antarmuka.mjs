import { spawn } from 'node:child_process';

const basis = process.argv[2] || 'http://127.0.0.1:8123';
const port = 9600 + Math.floor(Math.random() * 300);
const chrome = spawn('google-chrome', [
  '--headless=new', '--no-sandbox', '--disable-gpu', '--hide-scrollbars',
  `--remote-debugging-port=${port}`, '--window-size=1440,1000',
  `--user-data-dir=/tmp/cdp-uji-cms-${port}`, 'about:blank',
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

try {
  // 1. Login to CMS
  await buka('/admin/masuk');
  await eval_(`
    document.querySelector('input[name="email"]').value = "admin@margamulya.desa.id";
    document.querySelector('input[name="sandi"]').value = "margamulya2026";
    document.querySelector('button[type="submit"]').click();
  `);
  await sleep(1500);

  // 2. Verify we are on dashboard
  const judul = await eval_('document.title');
  cek('masuk ke dasbor CMS', judul.includes('Dasbor'));

  // 3. Test left sidebar sticky positioning on desktop
  const sidebarPos = await eval_(`
    const s = document.getElementById("cms-sidebar");
    const style = window.getComputedStyle(s);
    ({ position: style.position, top: style.top, height: style.height })
  `);
  cek('sidebar kiri sticky', sidebarPos.position === 'sticky', `position=${sidebarPos.position}, top=${sidebarPos.top}`);

  // 4. Test "Tulis Kabar" opening center modal
  await eval_(`
    const btn = document.querySelector('a[data-cms-modal*="/admin/berita/baru"]');
    btn.click();
  `);
  await sleep(600);

  const modalTerbuka = await eval_(`
    (() => {
      const backdrop = document.getElementById("cms-modal-backdrop");
      const modal = document.getElementById("cms-center-modal");
      const form = modal.querySelector("form");
      return {
        backdropVisible: !backdrop.classList.contains("hidden"),
        hasForm: !!form,
        title: document.getElementById("cms-modal-title").textContent
      };
    })()
  `);
  cek('modal tulis baru terbuka', modalTerbuka.backdropVisible && modalTerbuka.hasForm, modalTerbuka.title);

  // 5. Test closing modal via Escape
  await send('Input.dispatchKeyEvent', { type: 'keyDown', key: 'Escape', code: 'Escape' });
  await send('Input.dispatchKeyEvent', { type: 'keyUp', key: 'Escape', code: 'Escape' });
  await sleep(350);

  const modalTertutup = await eval_(`
    document.getElementById("cms-modal-backdrop").classList.contains("hidden")
  `);
  cek('Escape menutup modal', modalTertutup);

  // 6. Test Right Slide-Over Drawer on "Ubah Tulisan"
  await eval_(`
    const ubahBtn = document.querySelector('a[data-cms-drawer*="/admin/berita/"]');
    if (ubahBtn) ubahBtn.click();
  `);
  await sleep(600);

  const drawerTerbuka = await eval_(`
    (() => {
      const drawer = document.getElementById("cms-right-drawer");
      const form = drawer.querySelector("form");
      return {
        drawerSlidIn: !drawer.classList.contains("translate-x-full"),
        hasForm: !!form,
        title: document.getElementById("cms-drawer-title").textContent
      };
    })()
  `);
  cek('sidebar kanan ubah nilai terbuka', drawerTerbuka.drawerSlidIn && drawerTerbuka.hasForm, drawerTerbuka.title);

  // 7. Test closing drawer via Escape
  await send('Input.dispatchKeyEvent', { type: 'keyDown', key: 'Escape', code: 'Escape' });
  await send('Input.dispatchKeyEvent', { type: 'keyUp', key: 'Escape', code: 'Escape' });
  await sleep(350);

  const drawerTertutup = await eval_(`
    document.getElementById("cms-right-drawer").classList.contains("translate-x-full")
  `);
  cek('Escape menutup sidebar kanan', drawerTertutup);

  // 8. Test list view \`/admin/statistik\` (changing values)
  await buka('/admin/statistik');
  const statJudul = await eval_('document.title');
  cek('masuk ke halaman statistik', statJudul.toLowerCase().includes('statistik'));

  // Test opening right drawer from table row in \`/admin/statistik\`
  await eval_(`
    const firstUbah = document.querySelector('table a[data-cms-drawer]');
    if (firstUbah) firstUbah.click();
  `);
  await sleep(600);

  const statDrawerTerbuka = await eval_(`
    (() => {
      const drawer = document.getElementById("cms-right-drawer");
      const inputNilai = drawer.querySelector('input[name="nilai"]');
      return {
        slidIn: !drawer.classList.contains("translate-x-full"),
        hasInputNilai: !!inputNilai,
        nilaiValue: inputNilai ? inputNilai.value : null
      };
    })()
  `);
  cek('sidebar kanan ubah nilai statistik terbuka', statDrawerTerbuka.slidIn && statDrawerTerbuka.hasInputNilai, `nilai=${statDrawerTerbuka.nilaiValue}`);

  // Test closing drawer via Batal button inside form
  await eval_(`
    const batalBtn = document.querySelector('#cms-right-drawer button[type="button"]');
    if (batalBtn) batalBtn.click();
  `);
  await sleep(350);

  const statDrawerTertutup = await eval_(`
    document.getElementById("cms-right-drawer").classList.contains("translate-x-full")
  `);
  cek('tombol batal / close menutup sidebar kanan', statDrawerTertutup);

  // 9. Test "+ Tambah Data Baru" in \`/admin/statistik\` opens modal
  await eval_(`
    const tambahBtn = document.querySelector('a[data-cms-modal*="/admin/statistik/baru"]');
    if (tambahBtn) tambahBtn.click();
  `);
  await sleep(600);

  const statModalTerbuka = await eval_(`
    (() => {
      const modal = document.getElementById("cms-center-modal");
      const inputNilai = modal.querySelector('input[name="nilai"]');
      return {
        visible: !document.getElementById("cms-modal-backdrop").classList.contains("hidden"),
        hasInputNilai: !!inputNilai
      };
    })()
  `);
  cek('modal tambah data baru statistik terbuka', statModalTerbuka.visible && statModalTerbuka.hasInputNilai);

} catch (e) {
  console.error('Galat eksekusi uji:', e);
  gagal++;
} finally {
  ws.close();
  chrome.kill('SIGTERM');
  if (gagal > 0) {
    console.log(`\n${gagal} uji GAGAL.`);
    process.exit(1);
  } else {
    console.log('\nSemua uji CMS lulus.');
    process.exit(0);
  }
}
