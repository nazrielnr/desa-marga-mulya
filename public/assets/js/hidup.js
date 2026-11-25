/**
 * Desa Marga Mulya — Tema "Desa Hidup"
 * Animasi gulir (zoom antar tempat), kartu bisa dibalik, musim tanam interaktif,
 * maskot Kuntul, dan pengaturan hemat animasi. Tanpa pustaka luar.
 */
(function () {
  'use strict';

  var root = document.documentElement;
  var hemat = root.classList.contains('hd-hemat');
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };
  var lerp = function (a, b, t) { return a + (b - a) * t; };
  var ease = function (t) { return t * t * (3 - 2 * t); };
  var toast = function (m) { if (window.showToast) window.showToast(m); };
  var vh = window.innerHeight, vw = window.innerWidth;
  var scenes = [];
  var coarse = window.matchMedia && window.matchMedia('(hover: none)').matches;

  /* ------------------------------------------------------------ hemat animasi */
  function initGerak() {
    var tb = $('[data-gerak-tombol]');
    if (!tb) return;
    var set = function () {
      tb.setAttribute('aria-pressed', hemat ? 'true' : 'false');
      tb.setAttribute('aria-label', hemat ? 'Nyalakan animasi' : 'Matikan animasi');
      tb.title = hemat ? 'Animasi mati. Tekan untuk menyalakan' : 'Animasi menyala. Tekan untuk mematikan';
    };
    set();
    tb.addEventListener('click', function () {
      try { localStorage.setItem('hd_gerak', hemat ? 'penuh' : 'hemat'); } catch (e) {}
      toast(hemat ? 'Animasi dinyalakan' : 'Animasi dimatikan');
      setTimeout(function () { location.reload(); }, 450);
    });
  }

  /* ------------------------------------------------------------ pengukuran + loop gulir */
  function absTop(el) { return el.getBoundingClientRect().top + window.pageYOffset; }
  function measure() {
    vh = window.innerHeight; vw = window.innerWidth;
    scenes.forEach(function (s) { if (s.setup) s.setup(); s.top = absTop(s.el); s.h = s.el.offsetHeight; });
  }
  var ticking = false, lastY = 0, arah = 'kanan';
  function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(frame); } }
  function frame() {
    ticking = false;
    var y = window.pageYOffset;
    scenes.forEach(function (s) {
      if (y + vh < s.top - 300 || y > s.top + s.h + 300) { if (!s.sudahLuar) { s.fn(s, y, true); s.sudahLuar = true; } return; }
      s.sudahLuar = false; s.fn(s, y, false);
    });
    kuntulFrame(y);
    var kep = $('[data-kepala]'); if (kep) kep.setAttribute('data-gulir', y > 40 ? '1' : '0');
    lastY = y;
  }
  function pinProg(s, y) { return clamp((y - s.top) / Math.max(1, s.h - vh), 0, 1); }

  /* ------------------------------------------------------------ angka menghitung naik */
  function fmt(n, d) { return n.toLocaleString('id-ID', { minimumFractionDigits: d, maximumFractionDigits: d }); }
  function hitung(el) {
    var target = parseFloat(el.getAttribute('data-count')), d = parseInt(el.getAttribute('data-des') || '0', 10);
    if (isNaN(target)) return;
    if (hemat) { el.textContent = fmt(target, d); return; }
    cancelAnimationFrame(el._raf);
    var t0 = null, dur = 1500;
    (function step(t) {
      if (t0 === null) t0 = t;
      var k = clamp((t - t0) / dur, 0, 1), e = 1 - Math.pow(1 - k, 3);
      el.textContent = fmt(target * e, d);
      if (k < 1) el._raf = requestAnimationFrame(step); else el.textContent = fmt(target, d);
    })(performance.now());
  }

  /* ------------------------------------------------------------ muncul saat digulir */
  function initReveal() {
    var els = $$('[data-hd]');
    if (hemat || !('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('is-in'); }); return; }
    var io = new IntersectionObserver(function (list) {
      list.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    els.forEach(function (e) { io.observe(e); });
    // Angka di luar cerita: hitung saat terlihat
    var ioAngka = new IntersectionObserver(function (list) {
      list.forEach(function (en) { if (en.isIntersecting) { hitung(en.target); ioAngka.unobserve(en.target); } });
    }, { threshold: 0.6 });
    $$('.hd-balik [data-count]').forEach(function (e) { ioAngka.observe(e); });
  }

  /* ------------------------------------------------------------ HERO */
  function initHero() {
    var sec = $('[data-hero]'); if (!sec || hemat) return;
    var pin = $('[data-hero-pin]'), isi = $('[data-hero-isi]'), sky = $('[data-sky]'), hint = $('[data-hero-petunjuk]');
    var L = { jauh: $('[data-layer="jauh"]'), tengah: $('[data-layer="tengah"]'), dekat: $('[data-layer="dekat"]'), sun: $('[data-layer="sun"]'), awan: $('[data-layer="awan"]') };
    var mx = 0, my = 0, tx = 0, ty = 0, p = 0, raf = 0;
    var A1 = [143, 211, 234], B1 = [255, 231, 184], A2 = [64, 168, 224], B2 = [201, 236, 255];
    var mix = function (a, b, t) { return 'rgb(' + a.map(function (v, i) { return Math.round(lerp(v, b[i], t)); }).join(',') + ')'; };
    function apply() {
      var kecil = vw < 700 ? 0.6 : 1;
      L.jauh.style.transform = 'translate3d(' + mx * -6 + 'px,' + (my * -4 - p * 10) + 'px,0) scale(' + (1 + p * 0.18) + ')';
      L.tengah.style.transform = 'translate3d(' + mx * -14 + 'px,' + (my * -8) + 'px,0) scale(' + (1 + p * 0.7 * kecil) + ')';
      L.dekat.style.transform = 'translate3d(' + mx * -26 + 'px,' + (my * -12 + p * 30) + 'px,0) scale(' + (1 + p * 1.5 * kecil) + ')';
      L.sun.style.transform = 'translate3d(' + mx * 10 + 'px,' + (-p * 150) + 'px,0) scale(' + (1 + p * 0.35) + ')';
      L.awan.style.transform = 'translate3d(' + mx * 8 + 'px,' + (-p * 60) + 'px,0)';
      var out = ease(clamp((p - 0.75) / 0.25, 0, 1));
      isi.style.transform = 'translate3d(0,' + (-p * 90) + 'px,0) scale(' + (1 + p * 0.12) + ')';
      isi.style.opacity = String(clamp(1 - p * 2, 0, 1));
      isi.style.pointerEvents = p > 0.45 ? 'none' : '';
      sky.style.setProperty('--sky-a', mix(A1, A2, clamp(p * 1.4, 0, 1)));
      sky.style.setProperty('--sky-b', mix(B1, B2, clamp(p * 1.4, 0, 1)));
      pin.style.transform = 'scale(' + (1 - 0.05 * out) + ')';
      pin.style.borderRadius = (44 * out) + 'px';
      if (hint) hint.style.opacity = String(clamp(1 - p * 8, 0, 1));
    }
    function loop() {
      mx = lerp(mx, tx, 0.08); my = lerp(my, ty, 0.08); apply();
      if (Math.abs(mx - tx) > 0.003 || Math.abs(my - ty) > 0.003) raf = requestAnimationFrame(loop); else raf = 0;
    }
    if (!coarse) {
      sec.addEventListener('pointermove', function (e) {
        tx = (e.clientX / vw - 0.5) * 2; ty = (e.clientY / vh - 0.5) * 2;
        if (!raf) raf = requestAnimationFrame(loop);
      });
    }
    scenes.push({ el: sec, fn: function (s, y) { p = pinProg(s, y); apply(); } });
    apply();
  }

  /* ------------------------------------------------------------ STORY: gulir = zoom ke tempat berikutnya */
  function initStory() {
    var sec = $('[data-story]'); if (!sec || hemat) return;
    var babs = $$('.hd-chap', sec), n = babs.length, dots = $$('[data-ke-bab]', sec), nomor = $('[data-bab-nomor]', sec);
    var aktif = -1;
    function setAktif(i) {
      if (i === aktif) return;
      aktif = i;
      babs.forEach(function (b, k) { b.classList.toggle('is-aktif', k === i); });
      dots.forEach(function (d, k) { d.classList.toggle('is-aktif', k === i); });
      if (nomor) nomor.textContent = String(i + 1);
      var c = $('[data-count]', babs[i]); if (c) hitung(c);
    }
    dots.forEach(function (d) {
      d.addEventListener('click', function () {
        var i = parseInt(d.getAttribute('data-ke-bab'), 10);
        var s = scenes.filter(function (x) { return x.el === sec; })[0];
        window.scrollTo({ top: s.top + (i / (n - 1)) * (s.h - vh), behavior: 'smooth' });
      });
    });
    scenes.push({ el: sec, fn: function (s, y) {
      var p = pinProg(s, y), f = p * (n - 1);
      var base = Math.floor(f), fr = f - base;
      // Tahan sebentar di tiap tempat, lalu zoom ke tempat berikutnya
      var e = ease(clamp((fr - 0.28) / 0.44, 0, 1));
      var fp = Math.min(base + e, n - 1);
      babs.forEach(function (b, i) {
        var d = fp - i, o, sc;
        if (d <= -1) { o = 0; sc = 0.8; }
        else if (d < 0) { o = clamp((d + 1) * 1.4, 0, 1); sc = 0.8 + 0.25 * (d + 1); }
        else if (d < 1) { o = clamp(1 - d * 1.4, 0, 1); sc = 1.05 + 0.5 * d; }
        else { o = 0; sc = 1.55; }
        var co = clamp(1 - Math.abs(d) * 2.6, 0, 1);
        b.style.setProperty('--o', o.toFixed(3));
        b.style.setProperty('--s', sc.toFixed(3));
        b.style.setProperty('--co', co.toFixed(3));
        b.style.setProperty('--cy', (-clamp(d, -1, 1) * 40).toFixed(1) + 'px');
      });
      setAktif(clamp(Math.round(fp), 0, n - 1));
    } });
    sec.classList.add('is-pin');
  }

  /* ------------------------------------------------------------ gulir ke samping */
  function initHGulir() {
    var sec = $('[data-hgulir]'); if (!sec) return;
    var trek = $('[data-hgulir-trek]', sec), bar = $('[data-hgulir-bar]', sec), kartu = $$('[data-sektor]', sec);
    var geser = 0, s = { el: sec };
    s.setup = function () {
      var pin = !hemat && vw >= 900;
      sec.classList.toggle('is-pin', pin);
      sec.style.height = '';
      trek.style.transform = '';
      kartu.forEach(function (k) { k.style.removeProperty('--rot'); k.style.removeProperty('--sk'); k.style.removeProperty('--ty'); });
      if (pin) {
        geser = Math.max(0, trek.scrollWidth - vw + 80);
        sec.style.height = (geser + window.innerHeight * 1.05) + 'px';
      }
    };
    s.fn = function (st, y) {
      if (!sec.classList.contains('is-pin')) return;
      var p = pinProg(st, y);
      trek.style.transform = 'translate3d(' + (-p * geser) + 'px,0,0)';
      if (bar) bar.style.transform = 'scaleX(' + p + ')';
      kartu.forEach(function (k) {
        var cx = k.offsetLeft + k.offsetWidth / 2 - p * geser - vw / 2, d = clamp(cx / (vw * 0.55), -1, 1), a = Math.abs(d);
        k.style.setProperty('--rot', (d * 5).toFixed(2) + 'deg');
        k.style.setProperty('--sk', (1 - a * 0.1).toFixed(3));
        k.style.setProperty('--ty', (a * 22).toFixed(1) + 'px');
      });
    };
    scenes.push(s);
  }

  /* ------------------------------------------------------------ kartu angka dibalik */
  function initBalik() {
    $$('[data-balik]').forEach(function (b) {
      b.addEventListener('click', function () {
        var on = b.classList.toggle('is-balik');
        b.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
    });
  }

  /* ------------------------------------------------------------ jarak: motor jalan saat digulir */
  function initMotor() {
    var box = $('[data-prog]'); if (!box) return;
    var motor = $('.hd-motor', box), jalan = $('.hd-jarak__jalan', box);
    scenes.push({ el: box, fn: function (s, y) {
      var p = hemat ? 1 : clamp((y + vh * 0.9 - s.top) / (vh * 0.7), 0, 1);
      motor.style.left = (p * (jalan.offsetWidth - 52)) + 'px';
    } });
  }

  /* ------------------------------------------------------------ langkah surat: jalur tergambar */
  function initLangkah() {
    var box = $('[data-langkah]'); if (!box) return;
    var jalur = $('[data-jalur]', box), surat = $('[data-surat]', box), garis = $('[data-garis]', box), butir = $$('[data-langkah-butir]', box), L = 0;
    if (jalur && jalur.getTotalLength) { L = jalur.getTotalLength(); jalur.style.strokeDasharray = L; }
    scenes.push({ el: box, fn: function (s, y) {
      var p = hemat ? 1 : clamp((y + vh * 0.72 - s.top) / (s.h * 0.95), 0, 1);
      box.style.setProperty('--pg', p.toFixed(3));
      if (jalur && L) {
        jalur.style.strokeDashoffset = L * (1 - p);
        var pt = jalur.getPointAtLength(L * p), svg = jalur.ownerSVGElement, k = svg.getBoundingClientRect().width / 1000;
        surat.style.transform = 'translate(' + (pt.x * k - 23) + 'px,' + (pt.y - 40) + 'px) rotate(' + (Math.sin(p * 18) * 6) + 'deg)';
      }
      butir.forEach(function (b, i) { b.classList.toggle('is-on', p > (i + 0.25) / 3.2 || hemat); });
    } });
  }

  /* ------------------------------------------------------------ musim tanam */
  function initMusim() {
    var m = $('[data-musim]'); if (!m) return;
    var tombol = $$('[data-tahap-ke]', m), teks = $('[data-musim-teks]'), info = $('[data-panen-info]', m), hit = $('[data-panen-hitung]', m), ulang = $('[data-musim-ulang]');
    var pad = $$('[data-padi]', m), panen = 0, awal = parseInt(m.getAttribute('data-awal'), 10) || 2;
    var T = { 1: 'Bibit padi ditanam di sawah yang tergenang air. Masih kecil dan hijau muda.', 2: 'Padi dirawat: diairi, dipupuk, dan dijaga dari hama. Tingginya terus bertambah.', 3: 'Padi menguning dan siap dipanen. Ayo, ketuk rumpun padinya untuk memanen!' };
    function set(t) {
      m.setAttribute('data-tahap', t);
      tombol.forEach(function (b) { b.classList.toggle('is-aktif', parseInt(b.getAttribute('data-tahap-ke'), 10) === t); });
      if (teks) teks.textContent = (t === awal ? 'Sekarang: ' : 'Contoh: ') + ['', 'Tanam', 'Rawat', 'Panen'][t] + '. ' + T[t];
      if (info) info.hidden = t !== 3;
      if (ulang) ulang.hidden = true;
      pad.forEach(function (p) { p.classList.remove('is-panen'); });
      panen = 0; if (hit) hit.textContent = '0';
    }
    tombol.forEach(function (b) { b.addEventListener('click', function () { set(parseInt(b.getAttribute('data-tahap-ke'), 10)); }); });
    pad.forEach(function (p) {
      p.addEventListener('click', function (e) {
        if (m.getAttribute('data-tahap') !== '3' || p.classList.contains('is-panen')) return;
        p.classList.add('is-panen'); panen++;
        if (hit) hit.textContent = String(panen);
        konfeti(e.clientX, e.clientY, ['🌾'], 5);
        if (panen === pad.length) {
          konfeti(e.clientX, e.clientY, ['🎉', '🌾', '⭐'], 14);
          kuntulBilang('Hore! Semua padi sudah dipanen. Alhamdulillah!');
          if (ulang) ulang.hidden = false;
        }
      });
    });
    if (ulang) ulang.addEventListener('click', function () { set(3); });
    set(awal);
  }

  /* ------------------------------------------------------------ miring saat disentuh kursor */
  function initTilt() {
    if (hemat || coarse) return;
    $$('[data-tilt]').forEach(function (el) {
      el.addEventListener('pointermove', function (e) {
        if (el.classList.contains('hd-sektor') && el.closest('.is-pin')) return;
        var r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        el.style.setProperty('--ry', (x * 8).toFixed(2) + 'deg');
        el.style.setProperty('--rx', (-y * 8).toFixed(2) + 'deg');
      });
      el.addEventListener('pointerleave', function () { el.style.setProperty('--ry', '0deg'); el.style.setProperty('--rx', '0deg'); });
    });
  }

  /* ------------------------------------------------------------ konfeti kecil */
  function konfeti(x, y, huruf, jumlah) {
    if (hemat) return;
    for (var i = 0; i < jumlah; i++) {
      var s = document.createElement('span');
      s.className = 'hd-konfeti'; s.textContent = huruf[i % huruf.length];
      s.style.left = x + 'px'; s.style.top = y + 'px';
      document.body.appendChild(s);
      var dx = (Math.random() - 0.5) * 220, dy = -60 - Math.random() * 160;
      if (s.animate) {
        s.animate([{ transform: 'translate(0,0) rotate(0) scale(.6)', opacity: 1 }, { transform: 'translate(' + dx + 'px,' + dy + 'px) rotate(' + (Math.random() * 360) + 'deg) scale(1.1)', opacity: 1, offset: 0.6 }, { transform: 'translate(' + dx * 1.2 + 'px,' + (dy + 120) + 'px) rotate(500deg) scale(.8)', opacity: 0 }], { duration: 1000 + Math.random() * 400, easing: 'cubic-bezier(.2,.7,.3,1)' }).onfinish = (function (el) { return function () { el.remove(); }; })(s);
      } else { s.remove(); }
    }
  }

  /* ------------------------------------------------------------ Kuntul si maskot */
  var kRoot, kBub, kTeks, kTimer, kJalan, kDiam = false, kIdx = 0, kSudah = {};
  function kuntulBilang(teks, ms) {
    if (!kRoot) return;
    kTeks.textContent = teks; kBub.hidden = false;
    clearTimeout(kTimer);
    kTimer = setTimeout(function () { kBub.hidden = true; }, ms || (3800 + teks.length * 55));
  }
  function kuntulFrame(y) {
    if (!kRoot) return;
    var tot = Math.max(1, document.documentElement.scrollHeight - vh), p = clamp(y / tot, 0, 1);
    document.querySelector('[data-pematang]').style.setProperty('--prog', p.toFixed(4));
    if (Math.abs(y - lastY) > 1) {
      arah = y > lastY ? 'kanan' : 'kiri';
      kRoot.setAttribute('data-arah', arah);
      kRoot.classList.add('is-jalan');
      clearTimeout(kJalan); kJalan = setTimeout(function () { kRoot.classList.remove('is-jalan'); }, 160);
    }
    kRoot.setAttribute('data-sisi', p > 0.5 ? 'kanan' : 'kiri');
  }
  function initKuntul() {
    kRoot = $('[data-kuntul]'); if (!kRoot) return;
    kBub = $('[data-kuntul-gelembung]'); kTeks = $('[data-kuntul-teks]', kBub);
    var fakta = window.HD_FAKTA || [];

    // Balon sapaan Buku (Burung Kuntul) langsung muncul otomatis di awal buka website tanpa perlu diklik
    var sapaanAwal = fakta[0] || 'Halo! Aku Buku (Burung Kuntul), maskot desa Marga Mulya! Senang bertemu denganmu.';
    setTimeout(function () {
      kuntulBilang(sapaanAwal, 10000);
    }, 400);

    $('[data-kuntul-klik]').addEventListener('click', function (e) {
      if (fakta.length) { kIdx = (kIdx + 1) % fakta.length; kuntulBilang(fakta[kIdx], 7000); }
      var r = e.currentTarget.getBoundingClientRect(); konfeti(r.left + 30, r.top, ['🌾', '⭐'], 5);
    });
    $('[data-kuntul-tutup]').addEventListener('click', function () {
      kBub.hidden = true; kDiam = true;
      try { localStorage.setItem('hd_kuntul', 'diam'); } catch (e) {}
      toast('Buku istirahat sebentar. Klik Buku kalau mau dengar cerita.');
    });
    if (!hemat && 'IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (list) {
        list.forEach(function (en) {
          var t = en.target.getAttribute('data-kuntul');
          if (en.isIntersecting && t && !kSudah[t] && !kDiam) { kSudah[t] = 1; kuntulBilang(t); }
        });
      }, { threshold: 0.45 });
      $$('[data-kuntul]:not(.hd-kuntul)').forEach(function (e) { io.observe(e); });
    }
    // Benda yang bisa diajak bicara
    document.addEventListener('click', function (e) {
      var el = e.target.closest && e.target.closest('[data-bilang]'); if (!el) return;
      kuntulBilang(el.getAttribute('data-bilang'), 5200);
      konfeti(e.clientX, e.clientY, ['✨', '🌾', '⭐'], 6);
    });
  }

  /* ------------------------------------------------------------ foto galeri: Enter / spasi */
  function initFotoKey() {
    $$('.hd-foto[role="button"]').forEach(function (f) {
      f.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); f.click(); } });
    });
  }

  /* ------------------------------------------------------------ mulai */
  function mulai() {
    initGerak();
    initReveal();
    initBalik();
    initMusim();
    initFotoKey();
    initTilt();
    initKuntul();
    initHero();
    initStory();
    initHGulir();
    initMotor();
    initLangkah();
    // Angka cerita bab 1 langsung berjalan; pada mode hemat semua angka langsung final
    if (hemat) $$('[data-count]').forEach(hitung);
    measure();
    frame();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', function () { measure(); frame(); });
    window.addEventListener('load', function () { measure(); frame(); });
    setTimeout(function () { measure(); frame(); }, 600);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mulai); else mulai();
})();