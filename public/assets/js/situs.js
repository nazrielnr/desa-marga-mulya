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
    if (!on) root.style.overflow = '';
    if (lenis) { if (on) lenis.stop(); else lenis.start(); }
  }
  window.__kunciGulir = kunciGulir;

  function initTautanJangkar() {
    document.addEventListener('click', function (e) {
      var a = e.target.closest && e.target.closest('a[data-gulir-ke], a[href^="#"]');
      if (!a) return;
      var h = a.getAttribute('data-gulir-ke') || a.getAttribute('href');
      if (!h || h.length < 2 || h.charAt(0) !== '#') return;
      var el = document.getElementById(h.slice(1));
      if (!el) return;
      e.preventDefault();
      gulirKe(el, el.hasAttribute('data-usaha') ? -96 : 0);
      if (el.hasAttribute('data-usaha')) {
        setTimeout(function () { el.classList.remove('is-sorot'); void el.offsetWidth; el.classList.add('is-sorot'); }, 700);
      }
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
  var heroLastE = -1;

  function heroUpdate(y) {
    if (!hero.el || !heroFrame || hemat) return;
    var p = clamp((y - hero.top) / Math.max(1, hero.h - vh), 0, 1);
    var e = inOut(clamp(p / 0.78, 0, 1));
    if (Math.abs(e - heroLastE) < 0.0005) return;
    heroLastE = e;
    var kecil = vw < 700;
    var t = kecil ? 84 : 96, s = kecil ? 12 : Math.round(vw * 0.022), b = kecil ? 14 : 28, r = kecil ? 28 : 40;
    heroFrame.style.setProperty('--t', lerp(t, 0, e).toFixed(1) + 'px');
    heroFrame.style.setProperty('--s', lerp(s, 0, e).toFixed(1) + 'px');
    heroFrame.style.setProperty('--b', lerp(b, 0, e).toFixed(1) + 'px');
    heroFrame.style.setProperty('--r', lerp(r, 0, e).toFixed(1) + 'px');
    if (heroImg) heroImg.style.transform = 'translate3d(0,0,0) scale(' + (1.04 + e * 0.08).toFixed(4) + ')';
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
    var scrollY = Math.max(0, y);
    nav.classList.toggle('is-gulir', scrollY > 30);
    var menuBuka = $('#fullscreen-menu.is-buka');
    var turun = scrollY - navTerakhir;
    if (!hemat && !menuBuka) {
      if (scrollY > 260 && turun > 6) nav.classList.add('is-sembunyi');
      else if (turun < -4 || scrollY < 260) nav.classList.remove('is-sembunyi');
    }
    navTerakhir = scrollY;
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


  /* ------------------------------------------------------------------ BARU: sehari di desa (langit berganti) */
  var HARI_T = [0, 0.25, 0.5, 0.75, 1];
  var HARI_WARNA = {
    s1:   ['#23325E', '#5E9FD8', '#3C86D0', '#5A5B9E', '#0E1A3A'],
    s2:   ['#8A6FA8', '#A9D3EE', '#8CC4EE', '#E58F6E', '#1E2E5C'],
    s3:   ['#F2A28C', '#FDE7B8', '#E3F3FB', '#FFC27A', '#3B4B7E'],
    sun:  ['#FFD2A0', '#FFF1B8', '#FFFBE0', '#FFB05C', '#FFD2A0'],
    h1:   ['#4A4F7A', '#7FA6B8', '#86B3C4', '#7A5E86', '#1C2A4E'],
    h2:   ['#3B5A5E', '#6BA183', '#5FA278', '#5E6E6B', '#17304A'],
    g1:   ['#46684F', '#7DB05C', '#6FB550', '#7A8F4A', '#1F3B33'],
    g2:   ['#3B5A45', '#6BA050', '#5CA343', '#6A7E40', '#1A3330'],
    air:  ['#6F7FA6', '#9ACFE0', '#6FC1DA', '#F0A27E', '#2A3B66'],
    awan: ['#C9A9C4', '#FFFFFF', '#FFFFFF', '#FFD2B8', '#5A6590'],
    fg:   ['#1C3A30', '#2F6B3C', '#2A6A38', '#2E4A32', '#0F2220'],
    tint: ['#2A2A66', '#FFE9B0', '#FFFFFF', '#FF8A4C', '#0B1230'],
    dinding: ['#D9CBBF', '#FFF4E3', '#FFF8EA', '#F2D9C0', '#6B6F8C'],
    atap: ['#7A5A5A', '#B8603E', '#B8603E', '#A8584A', '#4A3A4A'],
    pohon: ['#2B5A40', '#3F8A47', '#3F8A47', '#3A6A44', '#1B3A32'],
    win:  ['#FFD36B', '#BFE0EA', '#BFE0EA', '#FFD9A0', '#FFD36B']
  };
  var HARI_ANGKA = {
    tinta: [0.25, 0.08, 0, 0.18, 0.3],
    malam: [0.85, 0, 0, 0.1, 1],
    siang: [0, 1, 1, 0.4, 0]
  };
  function hex2rgb(h) { h = h.replace('#', ''); return [parseInt(h.substr(0, 2), 16), parseInt(h.substr(2, 2), 16), parseInt(h.substr(4, 2), 16)]; }
  function warnaPada(arr, t) {
    var i = 0;
    while (i < 3 && t > HARI_T[i + 1]) i++;
    var k = clamp((t - HARI_T[i]) / (HARI_T[i + 1] - HARI_T[i]), 0, 1);
    k = k * k * (3 - 2 * k);
    var a = hex2rgb(arr[i]), b = hex2rgb(arr[i + 1]);
    return 'rgb(' + Math.round(lerp(a[0], b[0], k)) + ',' + Math.round(lerp(a[1], b[1], k)) + ',' + Math.round(lerp(a[2], b[2], k)) + ')';
  }
  function angkaPada(arr, t) {
    var i = 0;
    while (i < 3 && t > HARI_T[i + 1]) i++;
    var k = clamp((t - HARI_T[i]) / (HARI_T[i + 1] - HARI_T[i]), 0, 1);
    k = k * k * (3 - 2 * k);
    return lerp(arr[i], arr[i + 1], k);
  }

  var hari = { el: $('[data-hari]'), svg: $('#hr-svg'), top: 0, h: 0, aktif: -1 };
  var hariPanel = $$('[data-hari-panel]');
  var hariTitik = $$('.hr__titik i');
  var hariJam = $('[data-hari-jam]');
  var hariJarum = $('[data-hari-jarum]');
  var hariTerakhir = -1;

  function hariUpdate(y) {
    if (!hari.el || !hari.svg || hemat) return;
    var p = clamp((y - hari.top) / Math.max(1, hari.h - vh), 0, 1);
    if (Math.abs(p - hariTerakhir) < 0.0004) return;
    hariTerakhir = p;
    var st = hari.svg.style;
    Object.keys(HARI_WARNA).forEach(function (k) { st.setProperty('--' + k, warnaPada(HARI_WARNA[k], p)); });
    Object.keys(HARI_ANGKA).forEach(function (k) { st.setProperty('--' + k, angkaPada(HARI_ANGKA[k], p).toFixed(3)); });
    // matahari: terbit dari kiri, tenggelam di kanan
    var u = clamp(p / 0.88, 0, 1);
    st.setProperty('--sx', lerp(120, 1320, u).toFixed(1));
    st.setProperty('--sy', (600 - Math.sin(u * Math.PI) * 490).toFixed(1));
    // bulan
    var mx, my;
    if (p < 0.5) { mx = 1180 - p * 200; my = 170 + p * 300; } else { var mu = clamp((p - 0.72) / 0.28, 0, 1); mx = lerp(1250, 600, mu); my = lerp(420, 150, mu); }
    st.setProperty('--mx', mx.toFixed(1)); st.setProperty('--my', my.toFixed(1));
    var malam = angkaPada(HARI_ANGKA.malam, p);
    st.setProperty('--bulan', (p > 0.5 && p < 0.72 ? 0 : malam).toFixed(3));
    // jam: 05.30 sampai 19.30
    var menit = 330 + p * 840, jj = Math.floor(menit / 60), mm = Math.floor(menit % 60);
    if (hariJam) hariJam.textContent = (jj < 10 ? '0' : '') + jj + '.' + (mm < 10 ? '0' : '') + mm;
    if (hariJarum) hariJarum.style.transform = 'rotate(' + (((menit / 60) % 12) / 12 * 360).toFixed(1) + 'deg)';
    var idx = clamp(Math.round(p * 4), 0, 4);
    if (idx !== hari.aktif) {
      hari.aktif = idx;
      hariPanel.forEach(function (el, i) { el.classList.toggle('is-aktif', i === idx); });
      hariTitik.forEach(function (el, i) { el.classList.toggle('is-aktif', i === idx); });
    }
  }

  /* ------------------------------------------------------------------ BARU: panggung potensi */
  var show = { el: $('[data-show]'), items: $$('[data-pt-item]'), aktif: -1 };
  function showSet(i) {
    if (i === show.aktif || !show.items[i]) return;
    show.aktif = i;
    var it = show.items[i];
    var panggung = $('[data-panggung]');
    show.items.forEach(function (el, k) { el.classList.toggle('is-aktif', k === i); });
    $$('[data-catatan]').forEach(function (el) { el.classList.toggle('is-aktif', +el.getAttribute('data-catatan') === i); });
    $$('.pt-objek').forEach(function (el) { el.classList.toggle('is-aktif', el.getAttribute('data-objek') === it.getAttribute('data-objek')); });
    if (panggung) panggung.style.setProperty('--warna', it.getAttribute('data-warna'));
    var kata = $('[data-kata]');
    if (kata) { kata.textContent = it.getAttribute('data-kata'); kata.classList.remove('ganti'); void kata.offsetWidth; kata.classList.add('ganti'); }
    var tanda = $('[data-kategori-aktif]');
    if (tanda) tanda.textContent = it.getAttribute('data-kategori');
  }
  function showUpdate() {
    if (!show.el || !show.items.length) return;
    var garis = window.innerWidth >= 1024 ? vh * 0.5 : vh * 0.66, temu = -1;
    show.items.forEach(function (el, i) {
      var r = el.getBoundingClientRect();
      if (r.top < garis && r.bottom > garis) temu = i;
    });
    if (temu === -1) { if (show.items[0].getBoundingClientRect().top > garis) temu = 0; else return; }
    showSet(temu);
  }

  /* ------------------------------------------------------------------ BARU: indeks data, mosaik, alur */
  var indeks = { el: $('[data-indeks]'), bagian: $$('[data-bagian]'), tautan: $$('[data-spy]'), isi: $('[data-indeks-isi]') };
  function indeksUpdate() {
    if (!indeks.el || !indeks.bagian.length) return;
    var garis = vh * 0.35, aktif = indeks.bagian[0].id;
    indeks.bagian.forEach(function (b) { if (b.getBoundingClientRect().top < garis) aktif = b.id; });
    indeks.tautan.forEach(function (a) {
      var on = a.getAttribute('data-spy') === aktif;
      a.classList.toggle('is-aktif', on);
      if (on) a.setAttribute('aria-current', 'location'); else a.removeAttribute('aria-current');
    });
    if (indeks.isi) {
      var a0 = indeks.bagian[0].getBoundingClientRect().top, z = indeks.bagian[indeks.bagian.length - 1].getBoundingClientRect().bottom;
      indeks.isi.parentNode.style.setProperty('--p', clamp((garis - a0) / Math.max(1, z - a0), 0, 1).toFixed(4));
    }
  }

  function mosaikUpdate() {
    if (hemat) return;
    $$('[data-mosaik]').forEach(function (m) {
      var r = m.getBoundingClientRect();
      if (r.bottom < -80 || r.top > vh + 80) return;
      var kotak = m.children, n = Math.round(clamp((vh * 0.92 - r.top) / (r.height + vh * 0.35), 0, 1) * kotak.length);
      for (var i = 0; i < kotak.length; i++) kotak[i].classList.toggle('on', i < n);
    });
  }

  function alurUpdate() {
    $$('[data-alur]').forEach(function (a) {
      var jalur = $('.ly-alur__jalur', a);
      if (!jalur) return;
      var r = jalur.getBoundingClientRect();
      if (r.bottom < -50 || r.top > vh) return;
      jalur.style.setProperty('--p', clamp((vh * 0.72 - r.top) / Math.max(1, r.height - 80), 0, 1).toFixed(4));
      $$('[data-alur-langkah]', a).forEach(function (li) {
        li.classList.toggle('is-aktif', li.getBoundingClientRect().top < vh * 0.72);
      });
    });
  }

  /* ------------------------------------------------------------------ BARU: cek berkas layanan dan saring usaha */
  function initCek() {
    var wadah = $('[data-cek]');
    if (!wadah) return;
    var tabs = $$('[data-cek-tab]', wadah), panels = $$('[data-cek-panel]', wadah);
    function pilih(i) {
      tabs.forEach(function (t) { var on = +t.getAttribute('data-cek-tab') === i; t.classList.toggle('is-aktif', on); t.setAttribute('aria-selected', on ? 'true' : 'false'); });
      panels.forEach(function (p) { p.classList.toggle('is-aktif', +p.getAttribute('data-cek-panel') === i); });
    }
    tabs.forEach(function (t) { t.addEventListener('click', function () { pilih(+t.getAttribute('data-cek-tab')); }); });
    panels.forEach(function (p) {
      var kotak = $$('[data-cek-kotak]', p), cincin = $('[data-cek-cincin]', p), isi = $('.ly-cincin__isi', p), hitung = $('[data-cek-hitung]', p);
      function perbarui() {
        var n = kotak.filter(function (k) { return k.checked; }).length, total = kotak.length || 1;
        if (hitung) hitung.textContent = n + '/' + kotak.length;
        if (isi) isi.style.strokeDashoffset = (163.4 * (1 - n / total)).toFixed(1);
        p.classList.toggle('is-lengkap', kotak.length > 0 && n === kotak.length);
      }
      function susunTeks() {
        var baris = $$('.ly-syarat__teks', p).map(function (t, i) { return (kotak[i] && kotak[i].checked ? '[x] ' : '[ ] ') + t.textContent.trim(); });
        return 'Berkas untuk ' + p.getAttribute('data-nama') + ':\n' + baris.join('\n') + '\n\nSumber: situs Desa Marga Mulya';
      }
      var wa = $('[data-cek-wa]', p), salin = $('[data-cek-salin]', p);
      var waNomor = wa ? (wa.getAttribute('data-wa-nomor') || '') : '';
      function pasangWa() { if (wa) wa.setAttribute('href', 'https://wa.me/' + waNomor + '?text=' + encodeURIComponent(susunTeks())); }
      if (salin) salin.addEventListener('click', function () {
        var teks = susunTeks();
        var beres = function () { if (window.showToast) window.showToast('Daftar berkas disalin'); };
        if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(teks).then(beres, beres);
        else { var ta = document.createElement('textarea'); ta.value = teks; document.body.appendChild(ta); ta.select(); try { document.execCommand('copy'); } catch (e) {} document.body.removeChild(ta); beres(); }
      });
      kotak.forEach(function (k) { k.addEventListener('change', function () { perbarui(); pasangWa(); }); });
      perbarui(); pasangWa();
    });
  }

  function initFilterUsaha() {
    var chips = $$('[data-filter]');
    var baris = $$('[data-usaha]');
    if (!chips.length || !baris.length) return;
    var inputCari = $('#umkm-cari');
    var kosong = $('#umkm-kosong');
    var aktifKat = 'semua';

    function terapkan() {
      var q = inputCari ? inputCari.value.trim().toLowerCase() : '';
      var tampil = 0;
      baris.forEach(function (b, i) {
        var katOk = aktifKat === 'semua' || b.getAttribute('data-kategori') === aktifKat;
        var teks = b.getAttribute('data-cari') || '';
        var teksOk = !q || teks.indexOf(q) !== -1;
        var sembunyi = !(katOk && teksOk);
        b.classList.toggle('is-sembunyi', sembunyi);
        b.style.display = sembunyi ? 'none' : '';
        b.classList.remove('is-masuk');
        if (!sembunyi) {
          tampil++;
          void b.offsetWidth;
          b.style.animationDelay = ((tampil - 1) * 50) + 'ms';
          b.classList.add('is-masuk');
        }
      });
      if (kosong) kosong.classList.toggle('hidden', tampil > 0);
      ukur();
    }

    chips.forEach(function (c) {
      c.addEventListener('click', function () {
        aktifKat = c.getAttribute('data-filter') || 'semua';
        chips.forEach(function (x) { x.classList.toggle('is-aktif', x === c); });
        terapkan();
      });
    });
    if (inputCari) {
      inputCari.addEventListener('input', terapkan);
    }
  }

  /* ------------------------------------------------------------------ BARU: pasar desa (gulir menyusuri lapak) */
  var pasar = { el: $('[data-pasar]'), svg: $('#lp-svg'), grup: $$('[data-lp-par]'), lapak: $$('.lp-lapak'), hitung: $('[data-lp-hitung]'), bar: $('[data-lp-bar]'), top: 0, h: 0, dunia: 0, terbuka: -1 };
  function pasarUkur() {
    if (!pasar.el || !pasar.svg || !pasar.grup.length) return;
    pasar.dunia = +pasar.grup[pasar.grup.length - 1].getAttribute('data-w') || 3000;
    var r = pasar.el.getBoundingClientRect();
    pasar.top = r.top + window.pageYOffset; pasar.h = pasar.el.offsetHeight;
    if (hemat) {
      pasar.svg.setAttribute('viewBox', '0 0 ' + pasar.dunia + ' 800');
      pasar.svg.setAttribute('preserveAspectRatio', 'xMinYMid meet');
    } else {
      pasar.svg.setAttribute('preserveAspectRatio', vw < 700 ? 'xMinYMid slice' : 'xMidYMid slice');
    }
  }
  function pasarUpdate(y) {
    if (!pasar.el || !pasar.svg || hemat) return;
    var p = clamp((y - pasar.top) / Math.max(1, pasar.h - vh), 0, 1);
    var rect = pasar.svg.getBoundingClientRect();
    if (!rect.width) return;
    var skala = Math.max(rect.width / 1440, rect.height / 800);
    var tampak = rect.width / skala;
    pasar.grup.forEach(function (g) {
      var w = +g.getAttribute('data-w') || 3000;
      g.style.transform = 'translate(' + (-p * Math.max(0, w - tampak)).toFixed(1) + 'px,0)';
    });
    var buka = 0;
    pasar.lapak.forEach(function (a) {
      var l = a.getBoundingClientRect().left;
      var on = l < vw * 0.8;
      if (on) buka++;
      if (on !== a.classList.contains('is-buka')) a.classList.toggle('is-buka', on);
    });
    if (buka !== pasar.terbuka) { pasar.terbuka = buka; if (pasar.hitung) pasar.hitung.textContent = buka; }
    if (pasar.bar) pasar.bar.style.transform = 'scaleX(' + p.toFixed(4) + ')';
  }

  /* ------------------------------------------------------------------ BARU: kartu usaha bertumpuk */
  function tumpukUpdate() {
    var wadah = $('[data-tumpuk]');
    if (!wadah || hemat) return;
    var kartu = $$('.us-kartu', wadah);
    kartu.forEach(function (c, i) {
      var next = kartu[i + 1];
      if (!next) { c.style.transform = ''; return; }
      var atas = parseFloat(getComputedStyle(c).top) || 90;
      var d = clamp(1 - (next.getBoundingClientRect().top - atas) / (vh * 0.55), 0, 1);
      c.style.transform = d > 0.001 ? 'scale(' + (1 - 0.055 * d).toFixed(4) + ')' : '';
    });
  }

  /* ------------------------------------------------------------------ BARU: perjalanan surat */
  var surat = { el: $('[data-surat]'), svg: $('#sj-svg'), jalur: $('#sj-jalur'), kertas: $('#sj-kertas'), panel: $$('[data-sj-panel]'), titik: $$('.sj__titik i'), st: $$('.sj-stasiun'), stempel: $('.sj-stempel'), top: 0, h: 0, len: 0, frak: [], aktif: -1 };
  function suratUkur() {
    if (!surat.el || !surat.jalur) return;
    var r = surat.el.getBoundingClientRect();
    surat.top = r.top + window.pageYOffset; surat.h = surat.el.offsetHeight;
    surat.len = surat.jalur.getTotalLength();
    if (!surat.frak.length) {
      surat.st.forEach(function (g) {
        var m = /translate\(([-\d.]+)\s+([-\d.]+)\)/.exec(g.parentNode.getAttribute('transform') || '');
        var best = 0, bd = 1e9;
        if (m) for (var i = 0; i <= 240; i++) { var pt = surat.jalur.getPointAtLength(surat.len * i / 240); var d = Math.hypot(pt.x - m[1], pt.y - m[2]); if (d < bd) { bd = d; best = i / 240; } }
        surat.frak.push(best);
      });
    }
    if (hemat) suratPasang(1);
  }
  function suratPasang(t) {
    surat.jalur.style.strokeDashoffset = (1 - t).toFixed(4);
    var pt = surat.jalur.getPointAtLength(surat.len * t);
    surat.kertas.setAttribute('transform', 'translate(' + pt.x.toFixed(1) + ' ' + (pt.y - 14).toFixed(1) + ')');
    var capai = -1;
    surat.st.forEach(function (g, i) {
      var on = t >= surat.frak[i] - 0.004;
      if (on) capai = i;
      g.classList.toggle('is-capai', on);
    });
    if (surat.stempel) surat.stempel.classList.toggle('is-cap', t >= 0.995);
    surat.kertas.style.opacity = t >= 0.995 ? '0' : '1';
    surat.kertas.style.transition = 'opacity .3s';
    if (capai !== surat.aktif) {
      surat.aktif = capai;
      surat.panel.forEach(function (el, i) { el.classList.toggle('is-aktif', i === Math.max(0, capai)); });
      surat.titik.forEach(function (el, i) { el.classList.toggle('is-aktif', i === Math.max(0, capai)); });
    }
  }
  function suratUpdate(y) {
    if (!surat.el || !surat.jalur || hemat || !surat.frak.length) return;
    var p = clamp((y - surat.top) / Math.max(1, surat.h - vh), 0, 1);
    suratPasang(clamp(p / 0.86, 0, 1));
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
    hariUpdate(y);
    showUpdate();
    indeksUpdate();
    mosaikUpdate();
    alurUpdate();
    pasarUpdate(y);
    tumpukUpdate();
    suratUpdate(y);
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
    pasarUkur();
    suratUkur();
    if (hari.el) { var rh = hari.el.getBoundingClientRect(); hari.top = rh.top + window.pageYOffset; hari.h = hari.el.offsetHeight; hariTerakhir = -1; if (hari.svg) hari.svg.setAttribute('preserveAspectRatio', vw < 700 ? 'xMaxYMid slice' : 'xMidYMid slice'); }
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
    m.setAttribute('aria-hidden', 'false');
    kunciGulir(true);
    if (b) b.setAttribute('aria-expanded', 'true');
    var g = $$('.mm-burger__garis i', b || document);
    if (g.length === 3) { g[0].style.transform = 'translateY(7px) rotate(45deg)'; g[1].style.opacity = '0'; g[2].style.transform = 'translateY(-7px) rotate(-45deg)'; }
    var tutupBtn = $('.mm-menu__tutup', m);
    if (tutupBtn) setTimeout(function () {
      try { tutupBtn.focus({ preventScroll: true }); } catch (e) { tutupBtn.focus(); }
    }, 120);
  };
  window.closeFullscreenMenu = function () {
    var m = $('#fullscreen-menu'), b = $('#sandwich-btn');
    if (!m) return;
    var wasOpen = m.classList.contains('is-buka');
    m.classList.remove('is-buka');
    m.setAttribute('aria-hidden', 'true');
    kunciGulir(false);
    if (b) b.setAttribute('aria-expanded', 'false');
    var g = $$('.mm-burger__garis i', b || document);
    if (g.length === 3) { g[0].style.transform = ''; g[1].style.opacity = ''; g[2].style.transform = ''; }
    if (wasOpen && b && m.contains(document.activeElement)) b.focus();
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
  window.closeArticleModal = function () { tutupModal('article-modal'); };

  window.copyArticleLink = function () {
    var tautan = window.location.href;
    var selesai = function () { window.showToast('Tautan berita disalin'); };
    if (navigator.share && window.matchMedia && window.matchMedia('(pointer: coarse)').matches) {
      navigator.share({ title: document.title, url: tautan }).catch(function () {});
      return;
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(tautan).then(selesai, selesai);
    } else {
      var ta = document.createElement('textarea');
      ta.value = tautan;
      document.body.appendChild(ta);
      ta.select();
      try { document.execCommand('copy'); } catch (e) {}
      document.body.removeChild(ta);
      selesai();
    }
  };

  function getBookmarks() {
    try {
      var raw = localStorage.getItem('mm_simpan_kabar');
      var parsed = raw ? JSON.parse(raw) : [];
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) { return []; }
  }
  function sinkronBookmark() {
    var simpanan = getBookmarks();
    $$('[data-bookmark-btn]').forEach(function (btn) {
      var slug = btn.getAttribute('data-bookmark-btn');
      var aktif = simpanan.indexOf(slug) !== -1;
      btn.setAttribute('aria-pressed', aktif ? 'true' : 'false');
      var svg = $('svg', btn);
      if (svg) {
        svg.classList.toggle('fill-ink', aktif);
        svg.classList.toggle('fill-none', !aktif);
      }
      var label = $('span', btn);
      if (label && /Simpan|Tersimpan/.test(label.textContent)) {
        label.textContent = aktif ? 'Tersimpan' : 'Simpan Artikel';
      }
    });
  }
  window.toggleBookmark = function (slug, e) {
    if (e && e.preventDefault) e.preventDefault();
    if (e && e.stopPropagation) e.stopPropagation();
    if (!slug) return;
    var simpanan = getBookmarks();
    var idx = simpanan.indexOf(slug);
    var ditambah = idx === -1;
    if (ditambah) simpanan.push(slug); else simpanan.splice(idx, 1);
    try { localStorage.setItem('mm_simpan_kabar', JSON.stringify(simpanan)); } catch (err) {}
    sinkronBookmark();
    window.showToast(ditambah ? 'Artikel disimpan di perangkat ini' : 'Artikel dihapus dari simpanan');
  };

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
    window.closeFullscreenMenu(); window.closeSearchModal(); window.closeContactModal(); window.closeInfoModal(); window.closeArticleModal();
  });
  ['search-modal', 'contact-modal', 'info-modal', 'article-modal'].forEach(function (id) {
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
    initCek();
    initFilterUsaha();
    initPenandaNav();
    hsGulirNatif();
    sinkronBookmark();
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