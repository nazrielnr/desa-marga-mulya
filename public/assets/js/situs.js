/**
 * Desa Marga Mulya — mesin gerak situs
 *
 *  1. Gulir halus (Lenis, opsional: situs tetap jalan tanpanya)
 *  2. Hero berbingkai yang membesar sampai memenuhi layar saat digulir
 *  3. Peta bercerita: kamera peta berpindah mengikuti langkah yang dibaca
 *  4. Bagian "Jelajahi" yang tersemat dan bergeser menyamping
 *  5. Teks per kata, teks yang menyala mengikuti gulir, tirai gambar, parallax
 *  6. Penghitung angka, tombol magnet, navigasi (penanda geser, sembunyi saat turun)
 *  7. Menu layar penuh, pencarian, dan modal
 *
 * Tanpa GSAP dan tanpa Three.js. Menghormati tombol "matikan animasi" (kelas hd-hemat).
 */
(function () {
  'use strict';

  var root = document.documentElement;
  var hemat = root.classList.contains('hd-hemat');
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };
  var lerp = function (a, b, t) { return a + (b - a) * t; };
  var inOut = function (t) { return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2; };
  var esc = function (s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
  var halus = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  var vw = window.innerWidth, vh = window.innerHeight;
  var lenis = null;

  /* ------------------------------------------------------------------ 1. gulir halus */
  function initLenis() {
    if (hemat || typeof window.Lenis !== 'function') return;
    try {
      lenis = new window.Lenis({
        duration: 1.15,
        easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
        smoothWheel: true,
        wheelMultiplier: 0.95
      });
      (function raf(t) { lenis.raf(t); requestAnimationFrame(raf); })(performance.now());
    } catch (e) { lenis = null; }
  }

  function gulirKe(target, offset) {
    if (!target) return;
    offset = offset || 0;
    if (lenis) { lenis.scrollTo(target, { offset: offset, duration: 1.5 }); return; }
    var y = target.getBoundingClientRect().top + window.pageYOffset + offset;
    window.scrollTo({ top: y, behavior: hemat ? 'auto' : 'smooth' });
  }

  function kunciGulir(on) {
    document.body.style.overflow = on ? 'hidden' : '';
    if (lenis) { if (on) lenis.stop(); else lenis.start(); }
  }

  function initTautanJangkar() {
    document.addEventListener('click', function (e) {
      var a = e.target.closest && e.target.closest('a[data-gulir-ke], a[href^="#"]');
      if (!a) return;
      var h = a.getAttribute('data-gulir-ke') || a.getAttribute('href');
      if (!h || h.length < 2 || h.charAt(0) !== '#') return;
      var el = document.getElementById(h.slice(1));
      if (!el) return;
      e.preventDefault();
      gulirKe(el, 0);
    });
  }

  /* ------------------------------------------------------------------ 5a. teks per kata */
  function pecahKata() {
    if (hemat) return;
    $$('[data-split]').forEach(function (el) {
      var teks = el.textContent.replace(/\s+/g, ' ').trim();
      if (!teks) return;
      el.setAttribute('aria-label', teks);
      el.innerHTML = teks.split(' ').map(function (w, i) {
        return '<span class="mm-w" aria-hidden="true"><span class="mm-wi" style="--d:' + i + '">' + esc(w) + '</span></span>';
      }).join(' ');
    });
  }

  var scrubList = [];
  function siapkanScrub() {
    $$('[data-scrub]').forEach(function (el) {
      var teks = el.textContent.replace(/\s+/g, ' ').trim();
      el.setAttribute('aria-label', teks);
      el.innerHTML = teks.split(' ').map(function (w) { return '<span class="k" aria-hidden="true">' + esc(w) + '</span>'; }).join(' ');
      var ks = $$('.k', el);
      if (hemat) { ks.forEach(function (k) { k.classList.add('on'); }); return; }
      scrubList.push({ el: el, ks: ks, n: 0 });
    });
  }
  function scrubUpdate() {
    scrubList.forEach(function (s) {
      var r = s.el.getBoundingClientRect();
      if (r.bottom < -50 || r.top > vh) return;
      var p = clamp((vh * 0.86 - r.top) / (r.height + vh * 0.32), 0, 1);
      var n = Math.round(p * s.ks.length);
      if (n === s.n) return;
      s.ks.forEach(function (k, i) { k.classList.toggle('on', i < n); });
      s.n = n;
    });
  }

  /* ------------------------------------------------------------------ 5b. muncul saat terlihat */
  function formatAngka(n, d) { return n.toLocaleString('id-ID', { minimumFractionDigits: d, maximumFractionDigits: d }); }
  function hitung(el) {
    var target = parseFloat(el.getAttribute('data-count'));
    var d = parseInt(el.getAttribute('data-des') || '0', 10);
    if (isNaN(target)) return;
    if (hemat) { el.textContent = formatAngka(target, d); return; }
    var t0 = null, dur = 1700;
    (function langkah(t) {
      if (t0 === null) t0 = t;
      var k = clamp((t - t0) / dur, 0, 1), e = 1 - Math.pow(1 - k, 4);
      el.textContent = formatAngka(target * e, d);
      if (k < 1) requestAnimationFrame(langkah); else el.textContent = formatAngka(target, d);
    })(performance.now());
  }

  function initMuncul() {
    var els = $$('[data-split], [data-naik], [data-tirai], [data-peta], [data-in]');
    var angka = $$('[data-count]');
    var lama = $$('.reveal');

    if (hemat || !('IntersectionObserver' in window)) {
      els.forEach(function (e) { e.classList.add('is-in'); });
      lama.forEach(function (e) { e.classList.add('is-visible'); });
      angka.forEach(hitung);
      return;
    }
    var io = new IntersectionObserver(function (list) {
      list.forEach(function (en) {
        if (!en.isIntersecting) return;
        en.target.classList.add('is-in');
        io.unobserve(en.target);
      });
    }, { threshold: 0.01, rootMargin: '0px 0px 60px 0px' });
    els.forEach(function (e) { io.observe(e); });
    tiraiCek();

    var ioLama = new IntersectionObserver(function (list) {
      list.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-visible'); ioLama.unobserve(en.target); } });
    }, { threshold: 0.08 });
    lama.forEach(function (e) { ioLama.observe(e); });

    var ioAngka = new IntersectionObserver(function (list) {
      list.forEach(function (en) { if (en.isIntersecting) { hitung(en.target); ioAngka.unobserve(en.target); } });
    }, { threshold: 0.6 });
    angka.forEach(function (e) { ioAngka.observe(e); });

    // Penghitung lama (halaman lain memakai .js-counter)
    var ioCounter = new IntersectionObserver(function (list) {
      list.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target, target = +el.getAttribute('data-target') || 0, n = 0, step = Math.ceil(target / 56) || 1;
        var timer = setInterval(function () {
          n += step;
          if (n >= target) { el.textContent = target.toLocaleString('id-ID'); clearInterval(timer); } else el.textContent = n.toLocaleString('id-ID');
        }, 25);
        ioCounter.unobserve(el);
      });
    }, { threshold: 0.3 });
    $$('.js-counter').forEach(function (e) { ioCounter.observe(e); });
  }

  /* ------------------------------------------------------------------ 2. hero */
  var hero = { el: $('[data-hero]'), top: 0, h: 0 };
  var heroFrame = $('[data-hero-frame]');
  var heroImg = $('[data-hero-img]');
  var heroIsi = $('[data-hero-isi]');

  function heroUpdate(y) {
    if (!hero.el || !heroFrame || hemat) return;
    var p = clamp((y - hero.top) / Math.max(1, hero.h - vh), 0, 1);
    var e = inOut(clamp(p / 0.78, 0, 1));
    var kecil = vw < 700;
    var t = kecil ? 84 : 96, s = kecil ? 12 : Math.round(vw * 0.022), b = kecil ? 14 : 28, r = kecil ? 28 : 40;
    heroFrame.style.setProperty('--t', lerp(t, 0, e).toFixed(1) + 'px');
    heroFrame.style.setProperty('--s', lerp(s, 0, e).toFixed(1) + 'px');
    heroFrame.style.setProperty('--b', lerp(b, 0, e).toFixed(1) + 'px');
    heroFrame.style.setProperty('--r', lerp(r, 0, e).toFixed(1) + 'px');
    if (heroImg) heroImg.style.transform = 'scale(' + (1.04 + e * 0.1).toFixed(4) + ')';
    if (heroIsi) heroIsi.style.transform = 'translate3d(0,' + (-e * 26).toFixed(1) + 'px,0) scale(' + (1 + e * 0.05).toFixed(4) + ')';
  }

  /* ------------------------------------------------------------------ 4. jelajah menyamping */
  var hs = { el: $('[data-hs]'), lintasan: $('[data-hs-lintasan]'), bar: $('[data-hs-bar]'), top: 0, maks: 0, aktif: false };
  var hsImgs = [];

  function hsPinned() { return !hemat && window.innerWidth >= 1000; }

  function hsUkur() {
    if (!hs.el || !hs.lintasan) return;
    hsImgs = $$('[data-hs-img]', hs.el);
    if (!hsPinned()) {
      hs.aktif = false;
      hs.el.style.removeProperty('--tinggi');
      hs.lintasan.style.transform = '';
      hsImgs.forEach(function (i) { i.style.transform = ''; });
      return;
    }
    hs.aktif = true;
    hs.lintasan.style.transform = 'translate3d(0,0,0)';
    hs.maks = Math.max(0, hs.lintasan.scrollWidth - vw);
    hs.el.style.setProperty('--tinggi', (hs.maks + vh) + 'px');
    hs.top = hs.el.getBoundingClientRect().top + window.pageYOffset;
  }

  function hsUpdate(y) {
    if (!hs.el || !hs.aktif) return;
    var p = clamp((y - hs.top) / Math.max(1, hs.maks), 0, 1);
    hs.lintasan.style.transform = 'translate3d(' + (-p * hs.maks).toFixed(1) + 'px,0,0)';
    if (hs.bar) hs.bar.style.transform = 'scaleX(' + p.toFixed(4) + ')';
    hsImgs.forEach(function (img) {
      var r = img.parentNode.getBoundingClientRect();
      if (r.right < -100 || r.left > vw + 100) return;
      var geser = ((r.left + r.width / 2) - vw / 2) * -0.09;
      img.style.transform = 'translate3d(' + geser.toFixed(1) + 'px,0,0)';
    });
  }

  function hsGulirNatif() {
    var jendela = hs.el && $('.mm-jelajah__jendela', hs.el);
    if (!jendela || !hs.bar) return;
    jendela.addEventListener('scroll', function () {
      if (hs.aktif) return;
      var maks = jendela.scrollWidth - jendela.clientWidth;
      hs.bar.style.transform = 'scaleX(' + (maks > 0 ? jendela.scrollLeft / maks : 0).toFixed(4) + ')';
    }, { passive: true });
  }

  /* ------------------------------------------------------------------ 3. peta bercerita */
  var peta = (function () {
    var wadah = $('[data-peta]');
    if (!wadah) return null;
    var svg = $('#mm-peta-svg', wadah);
    var pins = $$('[data-pin]', wadah);
    var chips = $$('[data-chip]', wadah);
    var langkah = $$('[data-fokus]');
    var tombolSemua = $('[data-fokus-semua]', wadah);
    if (!svg) return null;

    var VW = 640, VH = 760;
    var data = {};
    pins.forEach(function (p) { data[p.getAttribute('data-pin')] = { x: +p.getAttribute('data-x'), y: +p.getAttribute('data-y'), w: +p.getAttribute('data-w') }; });

    var cur = { cx: VW / 2, cy: VH / 2, w: VW };
    var tg = { cx: VW / 2, cy: VH / 2, w: VW };
    var fokus = 'semua';
    var raf = 0;

    function gambar() {
      var w = cur.w, h = w * VH / VW;
      var x = clamp(cur.cx - w / 2, 0, VW - w), y = clamp(cur.cy - h / 2, 0, VH - h);
      svg.setAttribute('viewBox', x.toFixed(2) + ' ' + y.toFixed(2) + ' ' + w.toFixed(2) + ' ' + h.toFixed(2));
      pins.forEach(function (p) {
        var d = data[p.getAttribute('data-pin')];
        var l = (d.x - x) / w * 100, t = (d.y - y) / h * 100;
        p.style.left = l.toFixed(2) + '%';
        p.style.top = t.toFixed(2) + '%';
        var luar = l < -4 || l > 104 || t < 2 || t > 106;
        p.style.opacity = luar ? '0' : '';
        p.style.pointerEvents = luar ? 'none' : '';
      });
    }
    function putar() {
      var k = hemat ? 1 : 0.085;
      cur.cx = lerp(cur.cx, tg.cx, k); cur.cy = lerp(cur.cy, tg.cy, k); cur.w = lerp(cur.w, tg.w, k);
      gambar();
      var selisih = Math.abs(cur.cx - tg.cx) + Math.abs(cur.cy - tg.cy) + Math.abs(cur.w - tg.w);
      if (selisih > 0.08) raf = requestAnimationFrame(putar); else { cur.cx = tg.cx; cur.cy = tg.cy; cur.w = tg.w; gambar(); raf = 0; }
    }

    function setFokus(id) {
      if (id === fokus) return;
      fokus = id;
      if (id === 'semua' || !data[id]) { tg = { cx: VW / 2, cy: VH / 2, w: VW }; }
      else { var d = data[id]; tg = { cx: d.x, cy: d.y + d.w * 0.06, w: d.w }; }
      pins.forEach(function (p) { p.classList.toggle('is-aktif', p.getAttribute('data-pin') === id); });
      chips.forEach(function (c) { c.classList.toggle('is-aktif', c.getAttribute('data-chip') === id); });
      langkah.forEach(function (l) { l.classList.toggle('is-aktif', l.getAttribute('data-fokus') === id); });
      wadah.classList.toggle('is-zoom', id !== 'semua');
      if (!raf) raf = requestAnimationFrame(putar);
    }

    function ke(id) {
      if (window.innerWidth >= 1024) {
        if (id === 'semua') { gulirKe($('[data-kisah]'), 0); return; }
        var el = langkah.filter(function (l) { return l.getAttribute('data-fokus') === id; })[0];
        if (el) gulirKe(el, -(vh - el.offsetHeight) / 2);
      } else {
        setFokus(id);
      }
    }

    pins.forEach(function (p) { p.addEventListener('click', function () { ke(p.getAttribute('data-pin')); }); });
    chips.forEach(function (c) { c.addEventListener('click', function () { ke(c.getAttribute('data-chip')); }); });
    if (tombolSemua) tombolSemua.addEventListener('click', function () { ke('semua'); });
    langkah.forEach(function (l) {
      l.addEventListener('click', function (e) {
        if (window.innerWidth < 1024 && !(e.target.closest && e.target.closest('a'))) setFokus(l.getAttribute('data-fokus'));
      });
    });

    function dariGulir() {
      if (window.innerWidth < 1024 || !langkah.length) return;
      var garis = vh * 0.5, temu = null;
      langkah.forEach(function (l) {
        var r = l.getBoundingClientRect();
        if (r.top < garis && r.bottom > garis) temu = l.getAttribute('data-fokus');
      });
      if (temu === null) {
        if (langkah[0].getBoundingClientRect().top > garis) temu = 'semua';
        else return;
      }
      setFokus(temu);
    }

    gambar();
    return { dariGulir: dariGulir, gambar: gambar };
  })();

  /* ------------------------------------------------------------------ 5c. parallax */
  function parallaxUpdate() {
    $$('[data-parallax]').forEach(function (el) {
      var r = el.parentNode.getBoundingClientRect();
      if (r.bottom < -100 || r.top > vh + 100) return;
      var f = parseFloat(el.getAttribute('data-parallax')) || 0;
      el.style.translate = '0 ' + (((r.top + r.height / 2) - vh / 2) * f).toFixed(1) + 'px';
    });
  }

  /* ------------------------------------------------------------------ 6. magnet */
  function initMagnet() {
    if (hemat || !halus) return;
    $$('[data-magnet]').forEach(function (el) {
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect();
        var dx = e.clientX - (r.left + r.width / 2), dy = e.clientY - (r.top + r.height / 2);
        el.style.translate = (dx * 0.22).toFixed(1) + 'px ' + (dy * 0.32).toFixed(1) + 'px';
      });
      el.addEventListener('pointerleave', function () { el.style.translate = '0 0'; });
    });
  }

  /* ------------------------------------------------------------------ 6. navigasi */
  var nav = $('[data-nav]');
  var navTerakhir = 0;
  function navUpdate(y) {
    if (!nav) return;
    nav.classList.toggle('is-gulir', y > 30);
    var menuBuka = $('#fullscreen-menu.is-buka');
    var turun = y - navTerakhir;
    if (!hemat && !menuBuka) {
      if (y > 260 && turun > 6) nav.classList.add('is-sembunyi');
      else if (turun < -4 || y < 260) nav.classList.remove('is-sembunyi');
    }
    navTerakhir = y;
  }
  function initPenandaNav() {
    var wadah = $('[data-nav-tautan]');
    var ind = $('[data-nav-ind]');
    if (!wadah || !ind) return;
    var tautan = $$('a', wadah);
    function ke(a) {
      if (!a) { ind.style.opacity = '0'; return; }
      ind.style.width = a.offsetWidth + 'px';
      ind.style.transform = 'translate(' + a.offsetLeft + 'px,-50%)';
      ind.style.opacity = '1';
    }
    var aktif = function () { return tautan.filter(function (a) { return a.getAttribute('aria-current') === 'page'; })[0] || null; };
    tautan.forEach(function (a) { a.addEventListener('mouseenter', function () { ke(a); }); a.addEventListener('focus', function () { ke(a); }); });
    wadah.addEventListener('mouseleave', function () { ke(aktif()); });
    wadah.addEventListener('focusout', function () { ke(aktif()); });
    ind.style.transition = 'none'; ke(aktif()); void ind.offsetWidth; ind.style.transition = '';
    window.addEventListener('resize', function () { ke(aktif()); });
  }

  function progresGulir(y) {
    var bar = $('#scroll-progress');
    if (!bar) return;
    var tinggi = document.documentElement.scrollHeight - window.innerHeight;
    bar.style.width = (tinggi > 0 ? (y / tinggi) * 100 : 0) + '%';
  }

  function tiraiCek() {
    $$('[data-tirai]:not(.is-in)').forEach(function (el) {
      var r = el.getBoundingClientRect();
      if (r.top < vh + 100 && r.bottom > -100) el.classList.add('is-in');
    });
  }

  /* ------------------------------------------------------------------ loop gulir */
  var menunggu = false;
  function frame() {
    menunggu = false;
    var y = window.pageYOffset;
    heroUpdate(y);
    hsUpdate(y);
    scrubUpdate();
    tiraiCek();
    if (peta) peta.dariGulir();
    parallaxUpdate();
    navUpdate(y);
    progresGulir(y);
  }
  function jadwal() { if (!menunggu) { menunggu = true; requestAnimationFrame(frame); } }

  function ukur() {
    vw = window.innerWidth; vh = window.innerHeight;
    if (hero.el) {
      var r = hero.el.getBoundingClientRect();
      hero.top = r.top + window.pageYOffset; hero.h = hero.el.offsetHeight;
    }
    hsUkur();
    jadwal();
  }

  /* ------------------------------------------------------------------ 7. menu layar penuh */
  window.toggleFullscreenMenu = function () {
    var m = $('#fullscreen-menu');
    if (m && m.classList.contains('is-buka')) window.closeFullscreenMenu(); else window.openFullscreenMenu();
  };
  window.openFullscreenMenu = function () {
    var m = $('#fullscreen-menu'), b = $('#sandwich-btn');
    if (!m) return;
    m.classList.add('is-buka');
    kunciGulir(true);
    if (b) b.setAttribute('aria-expanded', 'true');
    var g = $$('.mm-burger__garis i', b || document);
    if (g.length === 3) { g[0].style.transform = 'translateY(7px) rotate(45deg)'; g[1].style.opacity = '0'; g[2].style.transform = 'translateY(-7px) rotate(-45deg)'; }
  };
  window.closeFullscreenMenu = function () {
    var m = $('#fullscreen-menu'), b = $('#sandwich-btn');
    if (!m) return;
    m.classList.remove('is-buka');
    kunciGulir(false);
    if (b) b.setAttribute('aria-expanded', 'false');
    var g = $$('.mm-burger__garis i', b || document);
    if (g.length === 3) { g[0].style.transform = ''; g[1].style.opacity = ''; g[2].style.transform = ''; }
  };

  /* ------------------------------------------------------------------ 7. pencarian dan modal */
  function bukaModal(id, tampil) {
    var m = document.getElementById(id);
    if (!m) return null;
    m.classList.remove('hidden'); m.classList.add(tampil || 'flex');
    kunciGulir(true);
    return m;
  }
  function tutupModal(id) {
    var m = document.getElementById(id);
    if (!m) return;
    m.classList.add('hidden'); m.classList.remove('flex');
    kunciGulir(false);
  }

  window.openSearchModal = function () {
    var m = bukaModal('search-modal');
    var input = document.getElementById('search-input');
    if (!m) return;
    if (input) { input.value = ''; setTimeout(function () { input.focus(); }, 80); window.handleLiveSearch(''); }
  };
  window.closeSearchModal = function () { tutupModal('search-modal'); };

  window.handleLiveSearch = function (q) {
    var res = document.getElementById('search-results');
    if (!res) return;
    var term = (q || '').trim().toLowerCase();
    var data = window.DESA_SEARCH_INDEX || [];
    var hasil = term === '' ? data.slice(0, 6) : data.filter(function (item) {
      return (item.judul && item.judul.toLowerCase().indexOf(term) > -1) ||
        (item.ket && item.ket.toLowerCase().indexOf(term) > -1) ||
        (item.tipe && item.tipe.toLowerCase().indexOf(term) > -1);
    });
    if (!hasil.length) {
      res.innerHTML = '<div class="p-8 text-center text-gray-500 text-xs sm:text-sm">Tidak ada yang cocok. Coba kata lain, misalnya "surat", "sawah", atau "kabar".</div>';
      return;
    }
    res.innerHTML = hasil.map(function (item) {
      return '<a href="' + esc(item.url) + '" class="flex items-center justify-between p-3.5 rounded-xl hover:bg-forest-50/70 transition-colors group">' +
        '<div class="flex items-center gap-3 min-w-0">' +
        '<span class="w-8 h-8 rounded-lg bg-forest-100 text-forest-800 flex items-center justify-center shrink-0 text-xs font-bold">' + esc(item.tipe ? item.tipe.charAt(0) : 'D') + '</span>' +
        '<div class="min-w-0"><span class="text-[11px] font-semibold text-forest-700 block">' + esc(item.tipe) + '</span>' +
        '<div class="font-display font-bold text-gray-900 group-hover:text-forest-800 transition-colors text-sm truncate">' + esc(item.judul) + '</div>' +
        '<div class="text-xs text-gray-500 truncate mt-0.5">' + esc(item.ket || '') + '</div></div></div>' +
        '<span class="text-gray-400 group-hover:text-forest-700 text-sm pl-2 shrink-0">&rarr;</span></a>';
    }).join('');
  };

  window.openContactModal = function () { bukaModal('contact-modal'); };
  window.closeContactModal = function () { tutupModal('contact-modal'); };

  window.openInfoModal = function (title, body) {
    var t = document.getElementById('info-modal-title'), b = document.getElementById('info-modal-body');
    if (t) t.textContent = title || 'Informasi Desa';
    if (b) {
      b.innerHTML = body || '<p><strong>Desa Marga Mulya</strong> berada di Kecamatan Mauk, Kabupaten Tangerang, Banten.</p>' +
        '<p>Situs ini menyediakan data desa, syarat pengurusan surat, dan kabar terbaru untuk warga.</p>';
    }
    bukaModal('info-modal');
  };
  window.closeInfoModal = function () { tutupModal('info-modal'); };

  if (!window.showToast) {
    window.showToast = function (pesan) {
      var t = document.getElementById('toast'), p = document.getElementById('toast-message');
      if (!t) return;
      if (p) p.textContent = pesan;
      t.classList.remove('opacity-0', 'translate-y-12');
      clearTimeout(window.__toastT);
      window.__toastT = setTimeout(function () { t.classList.add('opacity-0', 'translate-y-12'); }, 2200);
    };
  }

  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    window.closeFullscreenMenu(); window.closeSearchModal(); window.closeContactModal(); window.closeInfoModal();
  });
  ['search-modal', 'contact-modal', 'info-modal'].forEach(function (id) {
    var el = document.getElementById(id);
    if (!el) return;
    el.setAttribute('data-lenis-prevent', '');
    el.addEventListener('click', function (e) { if (e.target === el) tutupModal(id); });
  });
  ['search-results', 'article-modal-scroll'].forEach(function (id) {
    var el = document.getElementById(id); if (el) el.setAttribute('data-lenis-prevent', '');
  });

  /* ------------------------------------------------------------------ mulai */
  function mulai() {
    initLenis();
    initTautanJangkar();
    pecahKata();
    siapkanScrub();
    initMuncul();
    initMagnet();
    initPenandaNav();
    hsGulirNatif();
    ukur();

    window.addEventListener('scroll', jadwal, { passive: true });
    var tunda = 0;
    window.addEventListener('resize', function () { clearTimeout(tunda); tunda = setTimeout(ukur, 120); });
    window.addEventListener('load', function () { ukur(); setTimeout(ukur, 400); });
    if ('ResizeObserver' in window) {
      var tinggiTerakhir = document.body.offsetHeight;
      new ResizeObserver(function () {
        var t = document.body.offsetHeight;
        if (Math.abs(t - tinggiTerakhir) > 4) { tinggiTerakhir = t; clearTimeout(tunda); tunda = setTimeout(ukur, 80); }
      }).observe(document.body);
    }
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mulai); else mulai();
})();