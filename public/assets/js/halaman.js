/**
 * Desa Marga Mulya — halaman.js
 * Interaksi untuk halaman Potensi (direktori UMKM) dan Galeri:
 *  1. Saring + cari direktori UMKM, saring galeri
 *  2. Jendela detail usaha (bisa dibuka lewat #usaha-ID)
 *  3. Tombol "hubungi" yang mengisi otomatis formulir kantor desa
 *  4. Etalase potensi: gambar berganti mengikuti bagian yang dibaca
 *  5. Elemen yang membesar saat digulir ([data-skala])
 *  6. Lightbox galeri dengan panah dan keyboard
 *  7. Profil: diagram banding desa (luas/penduduk)
 *  8. Profil: garis waktu yang menyala mengikuti gulir
 * Mesin gerak umum (split teks, hitung angka, dsb.) ada di situs.js.
 */
(function () {
  'use strict';

  var root = document.documentElement;
  var hemat = root.classList.contains('hd-hemat');
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };

  function toast(pesan) { if (typeof window.showToast === 'function') window.showToast(pesan); }
  function salin(teks, pesan) {
    var selesai = function () { toast(pesan); };
    if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(teks).then(selesai, selesai);
    else selesai();
  }
  function buka(dlg) {
    if (!dlg) return;
    if (typeof dlg.showModal === 'function') { if (!dlg.open) dlg.showModal(); } else dlg.setAttribute('open', '');
    root.style.overflow = 'hidden';
  }
  function tutup(dlg) {
    if (!dlg) return;
    if (typeof dlg.close === 'function') dlg.close(); else dlg.removeAttribute('open');
  }
  function pasangDialog(dlg, saatTutup) {
    dlg.addEventListener('close', function () { root.style.overflow = ''; if (saatTutup) saatTutup(); });
    dlg.addEventListener('click', function (e) { if (e.target === dlg) tutup(dlg); });
  }

  /* ---------------------------------------------------------------- 3. isi otomatis formulir kantor desa */
  function hubungi(subjek, isi) {
    if (typeof window.openContactModal === 'function') window.openContactModal();
    var modal = document.getElementById('contact-modal');
    if (!modal) return;
    var s = $('input[name="subjek"]', modal), t = $('textarea[name="isi"]', modal);
    if (s) s.value = subjek || '';
    if (t) t.value = isi || '';
  }
  document.addEventListener('click', function (e) {
    var b = e.target.closest ? e.target.closest('[data-hl-kontak]') : null;
    if (!b) return;
    e.preventDefault();
    var dlg = document.getElementById('hl-detail');
    if (dlg && dlg.open) tutup(dlg);
    hubungi(b.getAttribute('data-subjek'), b.getAttribute('data-isi'));
  });

  /* ---------------------------------------------------------------- 1. saring + cari */
  function siapkanSaring(wadah, kartuSel, opsi) {
    var kartu = $$(kartuSel, wadah);
    if (!kartu.length) return null;
    var chips = $$('[data-hl-chip]', opsi.alat || document);
    var cari = opsi.cari || null, unggul = opsi.unggul || null;
    var state = { kat: '', q: '', unggul: false };

    function terapkan() {
      var n = 0;
      kartu.forEach(function (k) {
        var cocok = true;
        if (state.kat && k.getAttribute('data-kat') !== state.kat) cocok = false;
        if (cocok && state.q && (k.getAttribute('data-teks') || '').indexOf(state.q) < 0) cocok = false;
        if (cocok && state.unggul && k.getAttribute('data-unggul') !== '1') cocok = false;
        k.hidden = !cocok;
        if (cocok) n++;
      });
      if (opsi.jumlah) opsi.jumlah.textContent = n;
      if (opsi.kosong) opsi.kosong.hidden = n > 0;
      if (opsi.slot) opsi.slot.hidden = !!(state.kat || state.q || state.unggul);
      chips.forEach(function (c) {
        var on = (c.getAttribute('data-hl-chip') || '') === state.kat;
        c.classList.toggle('is-aktif', on);
        c.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
    }
    chips.forEach(function (c) {
      c.addEventListener('click', function () { state.kat = c.getAttribute('data-hl-chip') || ''; terapkan(); });
    });
    if (cari) cari.addEventListener('input', function () { state.q = cari.value.trim().toLowerCase(); terapkan(); });
    if (unggul) unggul.addEventListener('change', function () { state.unggul = unggul.checked; terapkan(); });
    if (opsi.reset) opsi.reset.addEventListener('click', function () {
      state.kat = ''; state.q = ''; state.unggul = false;
      if (cari) cari.value = ''; if (unggul) unggul.checked = false; terapkan();
    });
    return { set: function (kat) { state.kat = kat || ''; terapkan(); } };
  }

  /* ---------------------------------------------------------------- 2. detail usaha */
  function initDirektori() {
    var grid = $('[data-hl-grid]');
    if (!grid) return;
    var saring = siapkanSaring(grid, '[data-hl-card]', {
      alat: grid.parentNode,
      cari: $('[data-hl-cari]'),
      unggul: $('[data-hl-unggul]'),
      jumlah: $('[data-hl-jumlah]'),
      kosong: $('[data-hl-kosong]'),
      slot: $('[data-hl-slot]', grid),
      reset: $('[data-hl-reset]')
    });

    $$('[data-hl-saring]').forEach(function (b) {
      b.addEventListener('click', function () {
        if (saring) saring.set(b.getAttribute('data-hl-saring'));
        var t = document.getElementById('direktori');
        if (t) t.scrollIntoView({ behavior: hemat ? 'auto' : 'smooth', block: 'start' });
      });
    });

    var dlg = document.getElementById('hl-detail');
    var data = window.HL_UMKM || {};
    if (!dlg) return;
    var kotak = $('.hl-dlg__kotak', dlg);
    if (kotak) kotak.setAttribute('data-lenis-prevent', '');
    var terakhir = null;
    pasangDialog(dlg, function () {
      if (location.hash.indexOf('#usaha-') === 0 && history.replaceState) history.replaceState(null, '', location.pathname + location.search);
      if (terakhir && terakhir.focus) terakhir.focus();
    });
    $('[data-hl-tutup]', dlg).addEventListener('click', function () { tutup(dlg); });

    function isi(sel, teks) { var el = $(sel, dlg); if (el) el.textContent = teks || ''; }
    function tampil(id, pemicu) {
      var d = data[String(id)];
      if (!d) return;
      terakhir = pemicu || null;
      isi('[data-hl-d-kat]', d.kategori);
      isi('[data-hl-d-nama]', d.nama);
      isi('[data-hl-d-meta]', d.pemilik);
      isi('[data-hl-d-desk]', d.deskripsi);
      isi('[data-hl-d-harga]', d.harga);
      isi('[data-hl-d-alamat]', d.alamat);

      var media = $('[data-hl-d-media]', dlg);
      media.textContent = '';
      var asal = document.querySelector('#usaha-' + d.id + ' .hl-umkm__media');
      if (asal) {
        var salinan = asal.cloneNode(true);
        $$('.hl-lencana', salinan).forEach(function (x) { x.remove(); });
        while (salinan.firstChild) media.appendChild(salinan.firstChild);
      }

      var kredit = $('[data-hl-d-kredit]', dlg);
      kredit.textContent = '';
      if (d.gambar && d.kredit) {
        kredit.appendChild(document.createTextNode((d.asli ? 'Foto asli desa' : 'Foto ilustrasi') + ': ' + d.kredit + (d.lisensi ? ', ' + d.lisensi : '') + '. '));
        if (d.tautan) {
          var a = document.createElement('a');
          a.href = d.tautan; a.target = '_blank'; a.rel = 'noopener noreferrer'; a.textContent = 'Lihat sumber';
          kredit.appendChild(a);
        }
      } else if (!d.gambar) {
        kredit.textContent = 'Gambar adalah ilustrasi buatan, bukan foto usaha.';
      }

      var aksi = $('[data-hl-d-aksi]', dlg);
      aksi.textContent = '';
      function tombol(teks, kelas, fn) {
        var b = document.createElement('button');
        b.type = 'button'; b.className = 'hl-btn hl-btn--kecil ' + kelas; b.textContent = teks;
        b.addEventListener('click', fn); aksi.appendChild(b); return b;
      }
      if (d.wa) {
        var w = document.createElement('a');
        w.className = 'hl-btn hl-btn--kecil hl-btn--isi'; w.href = d.wa; w.target = '_blank'; w.rel = 'noopener noreferrer';
        w.textContent = 'Pesan lewat WhatsApp'; aksi.appendChild(w);
        if (d.nomor) tombol('Salin nomor', 'hl-btn--garis', function () { salin(d.nomor, 'Nomor disalin'); });
      } else {
        tombol('Tanya lewat kantor desa', 'hl-btn--isi', function () {
          tutup(dlg);
          hubungi('Tanya usaha: ' + d.nama, 'Halo kantor desa, saya tertarik dengan usaha "' + d.nama + '" (' + d.pemilik + '). Mohon dihubungkan dengan pemiliknya.');
        });
      }
      tombol('Salin tautan', 'hl-btn--garis', function () { salin(location.origin + location.pathname + '#usaha-' + d.id, 'Tautan disalin'); });

      buka(dlg);
    }

    grid.addEventListener('click', function (e) {
      var b = e.target.closest ? e.target.closest('[data-hl-buka]') : null;
      if (b) tampil(b.getAttribute('data-hl-buka'), b);
    });
    function dariHash() {
      var m = /^#usaha-(\d+)$/.exec(location.hash);
      if (m && data[m[1]]) { var c = document.getElementById('usaha-' + m[1]); if (c) c.scrollIntoView({ block: 'center' }); tampil(m[1], null); }
    }
    dariHash();
    window.addEventListener('hashchange', dariHash);
  }

  /* ---------------------------------------------------------------- 4. etalase potensi */
  function initSorot() {
    var wadah = $('[data-hl-sorot]');
    if (!wadah) return;
    var item = $$('[data-hl-item]', wadah), fig = $$('[data-hl-fig]', wadah), titik = $$('[data-hl-titik]', wadah);
    function aktif(i) {
      item.forEach(function (x, n) { x.classList.toggle('is-aktif', n === i); });
      fig.forEach(function (x, n) { x.classList.toggle('is-aktif', n === i); });
      titik.forEach(function (x, n) { x.classList.toggle('is-aktif', n === i); });
    }
    if (!('IntersectionObserver' in window)) return;
    var io = new IntersectionObserver(function (list) {
      list.forEach(function (en) {
        if (en.isIntersecting) aktif(parseInt(en.target.getAttribute('data-hl-item'), 10) || 0);
      });
    }, { rootMargin: '-42% 0px -42% 0px', threshold: 0 });
    item.forEach(function (x) { io.observe(x); });
  }

  /* ---------------------------------------------------------------- 5. membesar saat digulir */
  function initSkala() {
    var els = $$('[data-skala]');
    if (!els.length || hemat) return;
    var tunggu = false;
    function hitung() {
      tunggu = false;
      var vh = window.innerHeight;
      els.forEach(function (el) {
        var r = el.getBoundingClientRect();
        if (r.bottom < -60 || r.top > vh + 60) return;
        var p = clamp((vh - r.top) / (vh * 0.8), 0, 1);
        var e = 1 - Math.pow(1 - p, 3);
        el.style.setProperty('--s', (0.88 + 0.12 * e).toFixed(4));
      });
    }
    function jadwal() { if (!tunggu) { tunggu = true; requestAnimationFrame(hitung); } }
    window.addEventListener('scroll', jadwal, { passive: true });
    window.addEventListener('resize', jadwal);
    hitung();
  }

  /* ---------------------------------------------------------------- 6. lightbox galeri */
  function initLightbox() {
    var dlg = document.getElementById('hl-lb');
    if (!dlg) return;
    var img = $('[data-lb-img]', dlg), tag = $('[data-lb-tag]', dlg), judul = $('[data-lb-judul]', dlg), ket = $('[data-lb-ket]', dlg), kredit = $('[data-lb-kredit]', dlg);
    var daftar = [], idx = 0, pemicu = null;
    pasangDialog(dlg, function () { if (pemicu && pemicu.focus) pemicu.focus(); });

    var kolom = $('[data-hl-kolom]');
    if (kolom) {
      siapkanSaring(kolom, '[data-hl-foto]', { alat: kolom.parentNode });
    }

    function tampil(i) {
      idx = (i + daftar.length) % daftar.length;
      var b = daftar[idx];
      img.src = b.getAttribute('data-lb-src');
      img.alt = b.getAttribute('data-lb-judul') + '. ' + b.getAttribute('data-lb-ket');
      var asli = b.getAttribute('data-lb-asli') === '1';
      tag.textContent = asli ? 'Foto asli desa' : 'Foto ilustrasi';
      tag.classList.toggle('hl-tag--asli', asli);
      judul.textContent = b.getAttribute('data-lb-judul');
      ket.textContent = b.getAttribute('data-lb-ket');
      kredit.textContent = '';
      var k = b.getAttribute('data-lb-kredit');
      if (k) kredit.appendChild(document.createTextNode(k + ' '));
      var t = b.getAttribute('data-lb-tautan');
      if (t) { var a = document.createElement('a'); a.href = t; a.target = '_blank'; a.rel = 'noopener noreferrer'; a.textContent = 'Lihat sumber'; kredit.appendChild(a); }
    }
    document.addEventListener('click', function (e) {
      var b = e.target.closest ? e.target.closest('.hl-foto__buka') : null;
      if (!b) return;
      daftar = $$('[data-hl-foto]:not([hidden]) .hl-foto__buka');
      var i = daftar.indexOf(b);
      if (i < 0) return;
      pemicu = b;
      tampil(i);
      buka(dlg);
    });
    $('[data-lb-tutup]', dlg).addEventListener('click', function () { tutup(dlg); });
    $('[data-lb-prev]', dlg).addEventListener('click', function () { tampil(idx - 1); });
    $('[data-lb-next]', dlg).addEventListener('click', function () { tampil(idx + 1); });
    dlg.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') tampil(idx - 1);
      else if (e.key === 'ArrowRight') tampil(idx + 1);
    });
  }

  /* ---------------------------------------------------------------- navigasi: ikut sembunyi/muncul */
  function initAtas() {
    var nav = $('[data-nav]');
    if (!nav || !('MutationObserver' in window) || !$('.hl-alat')) return;
    function sinkron() { root.style.setProperty('--hl-atas', nav.classList.contains('is-sembunyi') ? '12px' : '84px'); }
    new MutationObserver(sinkron).observe(nav, { attributes: true, attributeFilter: ['class'] });
    sinkron();
  }


  /* ---------------------------------------------------------------- 7. profil: diagram banding desa */
  function initBanding() {
    var wadah = $('[data-hl-banding]');
    if (!wadah) return;
    var baris = $$('.hl-batang li', wadah), tombol = $$('[data-hl-ukuran]', wadah), lencana = $('[data-hl-persen]', wadah);
    var fmt = function (n, d) { return n.toLocaleString('id-ID', { minimumFractionDigits: d, maximumFractionDigits: d }); };
    function pasang(ukuran) {
      var kunci = ukuran === 'jiwa' ? 'jiwa' : 'luas';
      var maks = Math.max.apply(null, baris.map(function (b) { return parseFloat(b.getAttribute('data-' + kunci)) || 0; })) || 1;
      baris.forEach(function (b) {
        var v = parseFloat(b.getAttribute('data-' + kunci)) || 0;
        b.style.setProperty('--w', (v / maks * 100).toFixed(2) + '%');
        $('[data-hl-nilai]', b).textContent = kunci === 'jiwa' ? fmt(v, 0) + ' jiwa' : fmt(v, 2) + ' km²';
      });
      if (lencana) {
        var teks = lencana.getAttribute('data-teks-' + kunci);
        if (teks) lencana.textContent = teks;
      }
      tombol.forEach(function (t) {
        var on = t.getAttribute('data-hl-ukuran') === ukuran;
        t.classList.toggle('is-aktif', on); t.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
    }
    tombol.forEach(function (t) { t.addEventListener('click', function () { pasang(t.getAttribute('data-hl-ukuran')); }); });
  }

  /* ---------------------------------------------------------------- 8. profil: garis waktu menyala saat digulir */
  function initGaris() {
    var ol = $('[data-hl-garis]');
    if (!ol || hemat) return;
    var item = $$('.hl-garis__item', ol), tunggu = false;
    ol.classList.add('is-siap');
    function hitung() {
      tunggu = false;
      var vh = window.innerHeight, garis = vh * 0.62;
      var r = ol.getBoundingClientRect();
      ol.style.setProperty('--p', clamp((garis - r.top) / Math.max(1, r.height), 0, 1).toFixed(4));
      item.forEach(function (it) { it.classList.toggle('is-lewat', it.getBoundingClientRect().top < garis); });
    }
    function jadwal() { if (!tunggu) { tunggu = true; requestAnimationFrame(hitung); } }
    window.addEventListener('scroll', jadwal, { passive: true });
    window.addEventListener('resize', jadwal);
    hitung();
  }

  function mulai() {
    initBanding();
    initGaris();
    initDirektori();
    initSorot();
    initSkala();
    initLightbox();
    initAtas();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mulai); else mulai();
})();