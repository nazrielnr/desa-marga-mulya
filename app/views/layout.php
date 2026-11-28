<?php
declare(strict_types=1);

/**
 * Kerangka halaman publik Desa Marga Mulya.
 * Penggabungan Harmonis: Modern Clean Studio (Lusion/White Desert) & Maskot Interaktif "Desa Hidup" (Kuntul Pematang).
 * Three.js, GSAP ScrollTrigger, High-Contrast White Theme.
 */

/** Maskot desa: Kuntul, burung bangau putih bertopi caping khas persawahan Marga Mulya. */
if (!function_exists('hd_kuntul')) {
    function hd_kuntul(string $kelas = ''): string
    {
        return '<svg class="hd-kuntul-svg ' . $kelas . '" viewBox="0 -10 130 164" role="img" aria-label="Kuntul, maskot fauna persawahan Desa Marga Mulya" xmlns="http://www.w3.org/2000/svg">'
            . '<g class="k-badan">'
            . '<g class="k-kaki k-kaki-a" fill="none" stroke="#3A4B45" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="M55 108 L52 142"/><path d="M52 142 L43 145 M52 142 L51 147 M52 142 L59 145"/></g>'
            . '<g class="k-kaki k-kaki-b" fill="none" stroke="#3A4B45" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="M69 108 L72 142"/><path d="M72 142 L63 145 M72 142 L71 147 M72 142 L79 145"/></g>'
            . '<path d="M32 84 L6 70 L27 100 Z" fill="#FFFFFF" stroke="#BFD3DA" stroke-width="2" stroke-linejoin="round"/>'
            . '<ellipse cx="60" cy="88" rx="31" ry="24" fill="#FFFFFF" stroke="#BFD3DA" stroke-width="2"/>'
            . '<g class="k-sayap"><path d="M38 84 C 42 104, 72 108, 88 90 C 76 95, 54 93, 38 84 Z" fill="#EAF3F6" stroke="#BFD3DA" stroke-width="2" stroke-linejoin="round"/></g>'
            . '<g class="k-kepala">'
            . '<path d="M70 76 C 92 68, 74 56, 86 44" fill="none" stroke="#BFD3DA" stroke-width="14" stroke-linecap="round"/>'
            . '<path d="M70 76 C 92 68, 74 56, 86 44" fill="none" stroke="#FFFFFF" stroke-width="10" stroke-linecap="round"/>'
            . '<circle cx="88" cy="36" r="11.5" fill="#FFFFFF" stroke="#BFD3DA" stroke-width="2"/>'
            . '<path d="M98 34 L123 40 L98 43 Z" fill="#F6A623" stroke="#D98A0F" stroke-width="1.6" stroke-linejoin="round"/>'
            . '<g class="k-mata"><circle cx="92.5" cy="34.5" r="3.4" fill="#1D2B26"/><circle cx="93.6" cy="33.3" r="1.1" fill="#FFFFFF"/></g>'
            . '<circle cx="97" cy="41" r="3.2" fill="#FF9AA8" opacity=".75"/>'
            . '<path d="M67 27 Q88 -5 109 27 Q88 33 67 27 Z" fill="#EBC873" stroke="#C99530" stroke-width="2" stroke-linejoin="round"/>'
            . '<path d="M75 21 Q88 12 101 21" fill="none" stroke="#C99530" stroke-width="1.6" stroke-linecap="round"/>'
            . '</g>'
            . '</g></svg>';
    }
}

$namaDesa = pengaturan('nama_desa', 'Desa Marga Mulya');
$wilayah = pengaturan('kecamatan') . ', ' . pengaturan('kabupaten');
$deskripsi = $meta['deskripsi'] ?? 'Situs resmi ' . $namaDesa . ', ' . $wilayah . '. Pengalaman digital modern, keterbukaan data, dan layanan mandiri warga.';
$gambarMeta = media($meta['gambar'] ?? 'assets/img/og.svg');
$terkirim = isset($_GET['terkirim']) && $_GET['terkirim'] === '1';

// Cerita edukatif dari maskot Kuntul persawahan Marga Mulya (mempertahankan ide asli)
$luasKm2Teks = pengaturan('luas_km2', '6,14');
$luasHa = (float) str_replace(',', '.', $luasKm2Teks) * 100;
$lapangan = $luasHa > 0 ? (int) round($luasHa / 0.714) : 0;
$lahanTidur = (int) statistik_satu('pertanian', 'Lahan tidur dibuka');
$faktaKuntul = array_values(array_filter([
    pengaturan('tahun_berdiri') !== '' ? 'Marga Mulya berdiri sebagai desa mandiri sejak tahun ' . pengaturan('tahun_berdiri') . ', pemekaran dari Desa Ketapang.' : '',
    pengaturan('jumlah_rw') !== '' ? 'Desa kita punya ' . pengaturan('jumlah_rw') . ' RW dan ' . pengaturan('jumlah_rt') . ' RT yang rukun dan guyub.' : '',
    pengaturan('ketinggian') !== '' ? 'Ketinggian tanah desa kita hanya sekitar ' . pengaturan('ketinggian') . ' meter di atas permukaan laut. Datar dan subur sekali untuk sawah padi!' : '',
    $lapangan > 0 ? 'Luas desa kita ' . $luasKm2Teks . ' km², setara dengan kira-kira ' . angka($lapangan) . ' lapangan sepak bola.' : '',
    pengaturan('jarak_kecamatan') !== '' ? 'Kantor balai desa hanya berjarak sekitar ' . pengaturan('jarak_kecamatan') . ' km dari kantor kecamatan Mauk.' : '',
    'Mengurus surat dan administrasi di kantor balai desa Marga Mulya tidak dipungut biaya retribusi (100% gratis).',
    $lahanTidur > 0 ? 'Sejak 2024, ' . $lahanTidur . ' hektare lahan tidur di sini berhasil ditanami kembali untuk ketahanan pangan.' : '',
    'Kami para burung kuntul senang menemani para petani saat membajak sawah dan panen raya tiba.',
]));

// Indeks pencarian global instan untuk modal pencarian
$cariKabar = db()->query("SELECT id, judul, slug, kategori, ringkasan, gambar, penulis, terbit_at FROM berita WHERE status = 'terbit' ORDER BY terbit_at DESC")->fetchAll();
$cariLayanan = db()->query("SELECT id, nama, durasi, biaya, syarat FROM layanan ORDER BY urutan ASC")->fetchAll();
$cariUmkm = db()->query("SELECT id, nama, kategori, pemilik, harga, kontak FROM umkm ORDER BY unggulan DESC, nama ASC")->fetchAll();
$cariAgenda = db()->query("SELECT id, judul, tanggal, lokasi, deskripsi FROM agenda ORDER BY tanggal ASC")->fetchAll();

$indeksCari = [];
foreach ($cariKabar as $b) {
    $indeksCari[] = [
        'tipe' => 'Kabar Desa',
        'judul' => $b['judul'],
        'ket' => potong($b['ringkasan'], 110),
        'tag' => $b['kategori'] . ' · ' . tanggal_id($b['terbit_at']),
        'url' => url('/kabar/' . $b['slug']),
        'gambar' => media($b['gambar']),
        'id' => (string) $b['id'],
    ];
}
foreach ($cariLayanan as $l) {
    $indeksCari[] = [
        'tipe' => 'Layanan Surat',
        'judul' => $l['nama'],
        'ket' => 'Durasi: ' . $l['durasi'] . ' · Biaya: ' . $l['biaya'],
        'tag' => 'Administrasi Desa',
        'url' => url('/layanan#layanan-' . $l['id']),
        'gambar' => '',
        'id' => 'layanan-' . $l['id'],
    ];
}
foreach ($cariUmkm as $u) {
    $indeksCari[] = [
        'tipe' => 'Potensi & UMKM',
        'judul' => $u['nama'],
        'ket' => $u['pemilik'] . ' · ' . $u['harga'],
        'tag' => $u['kategori'],
        'url' => url('/potensi'),
        'gambar' => '',
        'id' => 'umkm-' . $u['id'],
    ];
}
foreach ($cariAgenda as $a) {
    $indeksCari[] = [
        'tipe' => 'Agenda Desa',
        'judul' => $a['judul'],
        'ket' => $a['lokasi'] . ' · ' . $a['deskripsi'],
        'tag' => tanggal_id($a['tanggal']),
        'url' => url('/informasi#agenda'),
        'gambar' => '',
        'id' => 'agenda-' . $a['id'],
    ];
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= e($judul) ?> | <?= e($namaDesa) ?></title>
    <meta name="description" content="<?= e($deskripsi) ?>">
    <meta property="og:title" content="<?= e($judul . ' | ' . $namaDesa) ?>">
    <meta property="og:description" content="<?= e($deskripsi) ?>">
    <meta property="og:image" content="<?= e($gambarMeta) ?>">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#0F3822">
    <link rel="icon" href="<?= url('assets/img/tanda.svg') ?>?v=2" type="image/svg+xml">

    <!-- Deteksi preferensi animasi -->
    <script>
        (function () {
            var d = document.documentElement;
            d.classList.add('hd-js');
            var nav = navigator;
            var KUNCI_PROBE = 'hd_perf';

            // 1) Spesifikasi: RAM (Chromium, dibulatkan ke bawah), jumlah core, hemat data.
            //    Kecepatan jaringan sengaja tidak dipakai: animasi tidak mengunduh apa pun.
            function ukur() {
                var tier = 'high', alasan = [];
                var turun = function (t, a) {
                    if (t === 'low' || (t === 'mid' && tier === 'high')) tier = t;
                    alasan.push(a);
                };
                var mem = nav.deviceMemory;
                var core = nav.hardwareConcurrency;
                var net = nav.connection || nav.mozConnection || nav.webkitConnection;
                if (mem && mem <= 2) turun('low', 'ram ' + mem + 'GB');
                if (core && core <= 2) turun('low', 'cpu ' + core + ' core');
                else if (core === 3) turun('mid', 'cpu 3 core');
                if (net) {
                    if (net.saveData) turun('low', 'hemat data');
                    if (net.effectiveType === 'slow-2g' || net.effectiveType === '2g') turun('low', 'jaringan ' + net.effectiveType);
                }
                if (mem === undefined && !core) { tier = 'mid'; alasan.push('perangkat tidak terdeteksi'); }
                return { tier: tier, alasan: alasan.join(', ') || 'spesifikasi memadai', net: net ? (net.effectiveType || '') : '' };
            }

            // 2) Hasil probe terakhir (FPS nyata / baterai), disimpan agar kunjungan berikut langsung tepat.
            function bacaProbe() {
                try {
                    var r = JSON.parse(localStorage.getItem(KUNCI_PROBE) || 'null');
                    if (r && r.t && Date.now() - r.t < r.ttl) return r;
                } catch (e) {}
                return null;
            }

            // 3) Putuskan: pilihan tombol menang, lalu pengaturan sistem, lalu perangkat + probe.
            //    Animasi menyala di tier "high" (atau "mid" yang terbukti lancar), kecuali probe menyatakan lambat.
            var u = ukur(), probe = bacaProbe(), pilihan = '', hemat = true, sumber = 'otomatis';
            try { pilihan = localStorage.getItem('hd_gerak') || ''; } catch (e) {}
            var kurangi = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
            if (pilihan === 'penuh') { hemat = false; sumber = 'pilihan'; }
            else if (pilihan === 'hemat') { hemat = true; sumber = 'pilihan'; }
            else if (kurangi) { hemat = true; sumber = 'sistem'; }
            else if (u.tier === 'low') hemat = true;
            else if (probe && probe.v === 'lambat') { hemat = true; sumber = 'probe'; u.alasan = probe.alasan; }
            else if (u.tier === 'mid') hemat = !(probe && probe.v === 'ok');
            else hemat = false;

            if (hemat) d.classList.add('hd-hemat');
            d.classList.add('hd-perf-' + u.tier);
            d.setAttribute('data-perf', u.tier);
            d.setAttribute('data-gerak', hemat ? 'mati' : 'hidup');
            var info = { tier: u.tier, gerak: !hemat, sumber: sumber, alasan: u.alasan, jaringan: u.net, probe: probe ? probe.v : '', ukur: ukur };
            window.hdPerforma = info;

            // 4) Probe di latar belakang setelah halaman selesai dimuat: ukur FPS nyata ~0,5 detik
            //    dan cek baterai. Hasilnya dipakai mulai kunjungan berikutnya (tanpa memuat ulang halaman).
            function simpan(v, alasan, ttl) {
                try { localStorage.setItem(KUNCI_PROBE, JSON.stringify({ v: v, alasan: alasan, t: Date.now(), ttl: ttl })); } catch (e) {}
                info.probe = v;
                document.dispatchEvent(new CustomEvent('hd:probe', { detail: info }));
            }
            function ukurFps() {
                if (document.hidden || !window.requestAnimationFrame) return;
                var n = 0, terakhir = 0, total = 0, sampel = 0, batal = false;
                var henti = function () { batal = true; };
                document.addEventListener('visibilitychange', henti, { once: true });
                (function langkah(t) {
                    if (batal) return;
                    if (terakhir) {
                        var dt = t - terakhir;
                        if (n >= 3 && dt < 250) { total += dt; sampel++; }   // abaikan 3 frame awal dan tersendat sesaat
                    }
                    terakhir = t; n++;
                    if (n < 36) { requestAnimationFrame(langkah); return; }
                    document.removeEventListener('visibilitychange', henti);
                    if (sampel < 20) return;
                    var fps = Math.round(1000 / (total / sampel));
                    info.fps = fps;
                    if (fps < 40) simpan('lambat', 'fps ' + fps, 864e5);       // 1 hari: mode hemat daya/30 Hz bisa sementara
                    else simpan('ok', 'fps ' + fps, 7 * 864e5);
                })(0);
            }
            function jalankanProbe() {
                var mulai = function () {
                    if (nav.getBattery) {
                        nav.getBattery().then(function (b) {
                            if (!b.charging && b.level < 0.2) simpan('lambat', 'baterai ' + Math.round(b.level * 100) + '%', 30 * 6e4);
                            else ukurFps();
                        }, ukurFps);
                    } else ukurFps();
                };
                (window.requestIdleCallback || function (f) { setTimeout(f, 1200); })(mulai, { timeout: 4000 });
            }
            if (!probe && pilihan === '' && !kurangi && u.tier !== 'low') {
                if (document.readyState === 'complete') jalankanProbe();
                else window.addEventListener('load', jalankanProbe, { once: true });
            }
        })();
    </script>

    <!-- Tipografi Modern Studio & Editorial: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Young+Serif&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Young+Serif&display=swap"></noscript>

    <!-- Lenis: gulir halus (opsional, situs tetap jalan tanpanya) -->
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js" defer></script>


    <!-- Tailwind hasil build statis (bin/tailwind.config.js) -->
    <link rel="stylesheet" href="<?= url('assets/css/tailwind.css') ?>?v=<?= aset_v('assets/css/tailwind.css') ?>">

    <!-- Custom Style Sheet (Modern Studio + Desa Hidup Maskot) -->
    <link rel="stylesheet" href="<?= url('assets/css/situs.css') ?>?v=<?= aset_v('assets/css/situs.css') ?>">
    <link rel="stylesheet" href="<?= url('assets/css/hidup.css') ?>?v=<?= aset_v('assets/css/hidup.css') ?>">
    <link rel="stylesheet" href="<?= url('assets/css/tampilan.css') ?>?v=<?= aset_v('assets/css/tampilan.css') ?>">
     <link rel="stylesheet" href="<?= url('assets/css/halaman.css') ?>?v=<?= aset_v('assets/css/halaman.css') ?>">
</head>
<body class="bg-white text-[#0F1914] selection:bg-forest-800 selection:text-white min-h-screen flex flex-col hal-<?= e(basename($view ?? 'beranda')) ?>">

    <!-- Top Reading Scroll Progress Bar -->
    <div id="scroll-progress" aria-hidden="true"></div>

    <!-- Accessibility Skip Link -->
    <a class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-forest-800 focus:text-white focus:px-5 focus:py-2.5 focus:rounded-full focus:shadow-xl focus:outline-none font-semibold text-sm" href="#utama">
        Langsung ke konten utama
    </a>

    <!-- Seamless Pure Header & Sandwich Navigation -->
    <?php require APP_ROOT . '/app/views/partials/nav.php'; ?>

    <!-- Main Content Container -->
    <main id="utama" class="flex-1 w-full relative z-10">
        <?php require APP_ROOT . '/app/views/' . $view . '.php'; ?>
    </main>

    <!-- Modern Minimalist Footer -->
    <?php require APP_ROOT . '/app/views/partials/footer.php'; ?>

    <!-- ==================== SEARCH MODAL ==================== -->
    <div id="search-modal" class="fixed inset-0 z-[80] hidden items-start justify-center bg-black/50 backdrop-blur-md pt-20 px-4" role="dialog" aria-modal="true">
        <div class="bg-white border border-gray-200 rounded-3xl w-full max-w-2xl shadow-2xl overflow-hidden animate-scale-up">
            <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-100 bg-forest-50/50">
                <svg class="w-5 h-5 text-forest-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
                <input
                    type="text"
                    id="search-input"
                    oninput="handleLiveSearch(this.value)"
                    placeholder="Ketik topik: surat, statistik, UMKM, kabar desa..."
                    class="w-full bg-transparent text-base text-gray-900 placeholder-gray-400 focus:outline-none"
                    autocomplete="off"
                >
                <button type="button" onclick="closeSearchModal()" aria-label="Tutup pencarian" class="w-11 h-11 shrink-0 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-700 cursor-pointer transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div id="search-results" class="max-h-[60vh] overflow-y-auto divide-y divide-gray-100 p-3 text-sm text-gray-700">
                <!-- Hasil pencarian dinamis -->
            </div>
        </div>
    </div>

    <!-- ==================== QUICK ARTICLE READER MODAL ==================== -->
    <div id="article-modal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/50 backdrop-blur-md p-4 sm:p-6" role="dialog" aria-modal="true">
        <div id="article-modal-scroll" class="bg-white border border-gray-200 rounded-3xl w-full max-w-3xl max-h-[90vh] overflow-y-auto shadow-2xl relative text-gray-800">
            <div class="sticky top-0 z-30 bg-white/95 backdrop-blur-xl border-b border-gray-100 px-6 sm:px-8 py-4 flex items-center justify-between">
                <span id="modal-article-cat" class="text-xs font-semibold uppercase tracking-wider text-forest-700"></span>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        id="modal-share-btn"
                        onclick="copyArticleLink()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-gray-200 text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer"
                    >
                        Bagikan
                    </button>
                    <button
                        type="button"
                        onclick="closeArticleModal()"
                        aria-label="Tutup artikel"
                        class="w-11 h-11 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition-colors cursor-pointer ml-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div id="article-modal-content" class="p-6 sm:p-8">
                <!-- Diisi dinamis -->
            </div>
        </div>
    </div>

    <!-- ==================== CONTACT MODAL ==================== -->
    <div id="contact-modal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/50 backdrop-blur-md p-4" role="dialog" aria-modal="true">
        <div class="bg-white border border-gray-200 rounded-3xl w-full max-w-lg max-h-[90svh] overflow-y-auto p-6 sm:p-8 shadow-2xl relative" data-lenis-prevent>
            <button
                type="button"
                onclick="closeContactModal()"
                aria-label="Tutup modal"
                class="absolute top-4 right-4 w-11 h-11 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <span class="badge-clean mb-3">Layanan Siaga</span>
            <h3 class="font-display text-2xl font-bold tracking-tight text-forest-900 mb-2 pr-10">Hubungi Kantor Desa</h3>
            <p class="text-xs sm:text-sm text-gray-600 mb-6">Sampaikan pesan, aspirasi, atau pengaduan secara langsung ke petugas Desa Marga Mulya.</p>

            <form action="<?= url('/kontak/kirim') ?>" method="post" class="flex flex-col gap-4">
                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                <div style="position:absolute;left:-9999px;opacity:0"><input type="text" name="jebakan" tabindex="-1" autocomplete="off"></div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required placeholder="Contoh: Budi Santoso" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-base sm:text-sm text-gray-900 focus:outline-none focus:border-forest-600 focus:bg-white transition-all">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nomor Telepon/WA</label>
                        <input type="tel" name="telepon" required placeholder="0812xxxx" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-base sm:text-sm text-gray-900 focus:outline-none focus:border-forest-600 focus:bg-white transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Surel (Opsional)</label>
                        <input type="email" name="email" placeholder="nama@email.com" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-base sm:text-sm text-gray-900 focus:outline-none focus:border-forest-600 focus:bg-white transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Perihal / Kategori</label>
                    <input type="text" name="subjek" required placeholder="Contoh: Permohonan Surat, Usulan Saluran Air" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-base sm:text-sm text-gray-900 focus:outline-none focus:border-forest-600 focus:bg-white transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Isi Pesan</label>
                    <textarea name="isi" rows="4" required placeholder="Tuliskan pesan Anda secara lengkap..." class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-base sm:text-sm text-gray-900 focus:outline-none focus:border-forest-600 focus:bg-white transition-all resize-none"></textarea>
                </div>
                <button type="submit" class="bg-forest-800 hover:bg-forest-900 text-white rounded-full py-3 min-h-[44px] text-sm font-semibold transition-all shadow-md hover:shadow-lg active:scale-98 cursor-pointer mt-2">
                    Kirim Pesan Resmi
                </button>
            </form>
        </div>
    </div>

    <!-- ==================== INFO / POLICY MODAL ==================== -->
    <div id="info-modal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/50 backdrop-blur-md p-4" role="dialog" aria-modal="true">
        <div class="bg-white border border-gray-200 rounded-3xl w-full max-w-lg max-h-[90svh] overflow-y-auto p-6 sm:p-8 shadow-2xl relative text-gray-800" data-lenis-prevent>
            <button
                type="button"
                onclick="closeInfoModal()"
                aria-label="Tutup modal"
                class="absolute top-4 right-4 w-11 h-11 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <h3 id="info-modal-title" class="font-display text-2xl font-bold tracking-tight text-forest-900 mb-4 pr-10"></h3>
            <div id="info-modal-body" class="text-sm leading-relaxed text-gray-600 space-y-3"></div>
        </div>
    </div>

    <!-- ==================== GALERI LIGHTBOX ==================== -->
    <div class="bingkai fixed inset-0 z-[80] hidden items-center justify-center bg-black/90 backdrop-blur-lg p-4" data-bingkai hidden>
        <button class="bingkai__tutup absolute top-6 right-6 w-11 h-11 rounded-full bg-white/10 hover:bg-white text-white hover:text-black flex items-center justify-center transition-all cursor-pointer z-20" type="button" data-bingkai-tutup aria-label="Tutup gambar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <figure class="bingkai__gambar max-w-4xl w-full flex flex-col items-center gap-4">
            <img class="max-h-[82vh] w-auto max-w-full rounded-2xl object-contain shadow-2xl border border-white/20" src="" alt="" data-bingkai-gambar>
            <figcaption class="text-white text-sm text-center font-medium max-w-xl" data-bingkai-ket></figcaption>
        </figure>
    </div>

    <!-- ==================== TOAST FEEDBACK ==================== -->
    <div id="toast" style="background-color: #14301F; color: #FFFFFF;" class="fixed bottom-20 left-1/2 -translate-x-1/2 translate-y-12 opacity-0 pointer-events-none z-[90] px-6 py-2.5 rounded-full shadow-2xl text-xs sm:text-sm font-semibold flex items-center gap-2 border border-white/15">
        <span id="toast-message" style="color: #FFFFFF;"></span>
    </div>

    <!-- Data global untuk pencarian dan celotehan Kuntul -->
    <script>
        window.DESA_BASE_URL = <?= json_encode(url('/')) ?>;
        window.DESA_SEARCH_INDEX = <?= json_encode($indeksCari, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
        window.HD_FAKTA = <?= json_encode($faktaKuntul, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    </script>
    <script src="<?= url('assets/js/situs.js') ?>?v=<?= aset_v('assets/js/situs.js') ?>" defer></script>
    <script src="<?= url('assets/js/hidup.js') ?>?v=<?= aset_v('assets/js/hidup.js') ?>" defer></script>
    <script src="<?= url('assets/js/halaman.js') ?>?v=<?= aset_v('assets/js/halaman.js') ?>" defer></script>
</body>
</html>