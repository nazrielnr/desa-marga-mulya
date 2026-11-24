<?php
declare(strict_types=1);

/**
 * Kerangka halaman publik Desa Marga Mulya.
 * Modern editorial typography & layout, Inter + Plus Jakarta Sans.
 */

$namaDesa = pengaturan('nama_desa', 'Desa Marga Mulya');
$wilayah = pengaturan('kecamatan') . ', ' . pengaturan('kabupaten');
$deskripsi = $meta['deskripsi'] ?? 'Situs resmi ' . $namaDesa . ', ' . $wilayah . '.';
$gambarMeta = media($meta['gambar'] ?? 'assets/img/og.svg');
$terkirim = isset($_GET['terkirim']) && $_GET['terkirim'] === '1';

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> | <?= e($namaDesa) ?></title>
    <meta name="description" content="<?= e($deskripsi) ?>">
    <meta property="og:title" content="<?= e($judul . ' | ' . $namaDesa) ?>">
    <meta property="og:description" content="<?= e($deskripsi) ?>">
    <meta property="og:image" content="<?= e($gambarMeta) ?>">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#0F0F0F">
    <link rel="icon" href="<?= url('assets/img/tanda.svg') ?>" type="image/svg+xml">

    <!-- Clean Modern Editorial Typography (Inter + Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        canvas: '#FFFFFF',
                        subtle: '#F6F6F5',
                        ink: '#0F0F0F',
                        secondary: '#525252',
                        tertiary: '#737373',
                        line: '#E7E7E5',
                        desa: {
                            50: '#F0FDF4',
                            100: '#DCFCE7',
                            600: '#16A34A',
                            700: '#15803D',
                            800: '#10564F',
                            900: '#0A3833',
                        }
                    }
                }
            }
        };
    </script>

    <!-- Custom Modern Editorial & Utility CSS -->
    <link rel="stylesheet" href="<?= url('assets/css/situs.css') ?>?v=<?= APP_VERSION ?>">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFFFFF;
            color: #0F0F0F;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        h1, h2, h3, h4, h5, h6, .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Subtle Image Motion */
        .photo-zoom {
            transition: transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .group:hover .photo-zoom {
            transform: scale(1.04);
        }

        /* Line Clamping */
        .clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Subtle Entrance Animation */
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Hide Scrollbars */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Clean Checkbox */
        .clean-check {
            appearance: none;
            width: 16px;
            height: 16px;
            border: 1.5px solid rgba(255, 255, 255, 0.35);
            border-radius: 4px;
            background: transparent;
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
            margin-top: 2px;
            transition: all 0.2s ease;
        }
        .clean-check:checked {
            background: #FFFFFF;
            border-color: #FFFFFF;
        }
        .clean-check:checked::after {
            content: '';
            position: absolute;
            left: 4.5px;
            top: 1.5px;
            width: 4.5px;
            height: 8.5px;
            border: solid #0F0F0F;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        /* Toast */
        #toast {
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.25s ease;
        }
    </style>
</head>
<body class="bg-canvas text-ink selection:bg-ink selection:text-white overflow-x-hidden min-h-screen flex flex-col hal-<?= e(basename($view ?? 'beranda')) ?>">

    <!-- Accessibility Skip Link -->
    <a class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-ink focus:text-white focus:px-4 focus:py-2 focus:rounded-full focus:shadow-lg focus:outline-none" href="#utama">
        Langsung ke isi utama
    </a>

    <!-- Floating Rounded Announcement Pill (Desktop/Tablet Only) -->
    <div id="pengumuman-bar" class="hidden sm:block w-full pt-2.5 sm:pt-3.5 px-3 sm:px-6 lg:px-8 transition-all duration-300">
        <div class="max-w-[1280px] mx-auto flex justify-center">
            <div class="group relative inline-flex items-center gap-2.5 sm:gap-3.5 px-4 sm:px-5 py-1.5 sm:py-2 rounded-full bg-white/90 backdrop-blur-xl border border-neutral-200/80 shadow-[0_4px_20px_rgba(15,15,15,0.04)] text-[12px] text-secondary hover:border-neutral-300 transition-all duration-300">
                <!-- Jam Pelayanan -->
                <span class="text-secondary font-medium">
                    <span class="text-tertiary">Pelayanan:</span> <?= e(pengaturan('jam_layanan')) ?>
                </span>

                <?php if (pengaturan('telepon') !== ''): ?>
                    <span class="text-neutral-300 hidden md:inline">·</span>
                    <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', pengaturan('telepon'))) ?>" class="hidden md:inline-flex items-center gap-1.5 text-ink hover:text-ink/70 font-medium transition-colors">
                        <svg class="w-3.5 h-3.5 text-tertiary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span><?= e(pengaturan('telepon')) ?></span>
                    </a>
                <?php endif; ?>

                <?php if (pengaturan('whatsapp') !== ''): ?>
                    <span class="text-neutral-300 hidden sm:inline">·</span>
                    <a href="https://wa.me/<?= e(pengaturan('whatsapp')) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-semibold text-ink hover:text-ink/70 transition-colors">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12.031 2C6.495 2 2 6.495 2 12.031c0 1.769.46 3.497 1.332 5.02L2 22l5.093-1.334a10.02 10.02 0 004.938 1.365h.004c5.536 0 10.031-4.495 10.031-10.031C22.066 6.495 17.57 2 12.031 2z"/></svg>
                        <span>WhatsApp Desa</span>
                    </a>
                <?php elseif (pengaturan('email') !== ''): ?>
                    <span class="text-neutral-300 hidden sm:inline">·</span>
                    <a href="mailto:<?= e(pengaturan('email')) ?>" class="inline-flex items-center gap-1.5 font-medium text-ink hover:text-ink/70 transition-colors">
                        <svg class="w-3.5 h-3.5 text-tertiary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span><?= e(pengaturan('email')) ?></span>
                    </a>
                <?php endif; ?>

                <!-- Dismiss Button -->
                <button type="button" onclick="tutupPengumuman()" class="w-5 h-5 rounded-full hover:bg-neutral-100 text-tertiary hover:text-ink flex items-center justify-center transition-colors cursor-pointer ml-0.5" aria-label="Sembunyikan pengumuman">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Floating Rounded Header & Navigation -->
    <?php require APP_ROOT . '/app/views/partials/nav.php'; ?>

    <!-- Main Content Container -->
    <main id="utama" class="flex-1 w-full">
        <?php require APP_ROOT . '/app/views/' . $view . '.php'; ?>
    </main>

    <!-- Modern Editorial Footer -->
    <?php require APP_ROOT . '/app/views/partials/footer.php'; ?>

    <!-- ==================== SEARCH MODAL ==================== -->
    <div id="search-modal" class="fixed inset-0 z-50 hidden items-start justify-center bg-black/50 backdrop-blur-sm pt-16 sm:pt-24 px-4" role="dialog" aria-modal="true">
        <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl overflow-hidden border border-line">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-line">
                <svg class="w-5 h-5 text-tertiary shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
                <input
                    type="text"
                    id="search-input"
                    oninput="handleLiveSearch(this.value)"
                    placeholder="Cari kabar desa, jenis layanan surat, UMKM, atau data..."
                    class="w-full bg-transparent text-[15px] text-ink placeholder:text-tertiary focus:outline-none"
                >
                <button type="button" onclick="closeSearchModal()" aria-label="Tutup pencarian" class="w-8 h-8 rounded-full hover:bg-subtle flex items-center justify-center text-secondary hover:text-ink cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div id="search-results" class="max-h-[60vh] overflow-y-auto divide-y divide-line p-2">
                <!-- Hasil pencarian dinamis -->
            </div>
        </div>
    </div>

    <!-- ==================== QUICK ARTICLE READER MODAL ==================== -->
    <div id="article-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-3 sm:p-6" role="dialog" aria-modal="true">
        <div id="article-modal-scroll" class="bg-white rounded-2xl w-full max-w-3xl max-h-[92vh] overflow-y-auto shadow-2xl relative">
            <div class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-line px-5 sm:px-8 py-3.5 flex items-center justify-between">
                <span id="modal-article-cat" class="text-[13px] font-medium text-secondary"></span>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        id="modal-bookmark-btn"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg border border-line text-[13px] font-medium text-ink hover:bg-subtle transition-colors cursor-pointer"
                    >
                        Simpan
                    </button>
                    <button
                        type="button"
                        id="modal-share-btn"
                        onclick="copyArticleLink()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg border border-line text-[13px] font-medium text-ink hover:bg-subtle transition-colors cursor-pointer"
                    >
                        Bagikan
                    </button>
                    <button
                        type="button"
                        onclick="closeArticleModal()"
                        aria-label="Tutup pembaca artikel"
                        class="w-9 h-9 rounded-full bg-subtle hover:bg-ink hover:text-white text-ink flex items-center justify-center transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div id="article-modal-content">
                <!-- Diisi dinamis -->
            </div>
        </div>
    </div>

    <!-- ==================== CONTACT / LET'S TALK MODAL ==================== -->
    <div id="contact-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4" role="dialog" aria-modal="true">
        <div class="bg-white rounded-2xl w-full max-w-lg p-6 sm:p-8 shadow-2xl relative">
            <button
                type="button"
                onclick="closeContactModal()"
                aria-label="Tutup modal"
                class="absolute top-5 right-5 w-9 h-9 rounded-full bg-subtle hover:bg-ink hover:text-white flex items-center justify-center transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <h3 class="font-display text-[26px] font-bold tracking-tight text-ink mb-1.5">Bicara dengan Kantor Desa</h3>
            <p class="text-[14px] text-secondary mb-6">Punya pertanyaan, usulan pembangunan, atau laporan masyarakat? Kirimkan pesan resmi ke kantor desa.</p>

            <form action="<?= url('/kontak/kirim') ?>" method="post" class="flex flex-col gap-4">
                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                <div style="position:absolute;left:-9999px;opacity:0"><input type="text" name="jebakan" tabindex="-1" autocomplete="off"></div>

                <div>
                    <label class="block text-[13px] font-medium text-ink mb-1.5">Nama Lengkap</label>
                    <input type="text" name="nama" required placeholder="Nama Anda" class="w-full bg-subtle rounded-xl px-4 py-3 text-[14px] text-ink placeholder:text-tertiary focus:outline-none focus:ring-1 focus:ring-ink">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[13px] font-medium text-ink mb-1.5">Surel (Email)</label>
                        <input type="email" name="email" placeholder="nama@email.com" class="w-full bg-subtle rounded-xl px-4 py-3 text-[14px] text-ink placeholder:text-tertiary focus:outline-none focus:ring-1 focus:ring-ink">
                    </div>
                    <div>
                        <label class="block text-[13px] font-medium text-ink mb-1.5">No. Telepon / WA</label>
                        <input type="tel" name="telepon" placeholder="08xxxxxxxxxx" class="w-full bg-subtle rounded-xl px-4 py-3 text-[14px] text-ink placeholder:text-tertiary focus:outline-none focus:ring-1 focus:ring-ink">
                    </div>
                </div>
                <div>
                    <label class="block text-[13px] font-medium text-ink mb-1.5">Perihal / Subjek</label>
                    <input type="text" name="subjek" required placeholder="Contoh: Pertanyaan Layanan Surat KK" class="w-full bg-subtle rounded-xl px-4 py-3 text-[14px] text-ink placeholder:text-tertiary focus:outline-none focus:ring-1 focus:ring-ink">
                </div>
                <div>
                    <label class="block text-[13px] font-medium text-ink mb-1.5">Pesan</label>
                    <textarea name="isi" rows="4" required placeholder="Tuliskan pesan atau pertanyaan Anda selengkapnya..." class="w-full bg-subtle rounded-xl px-4 py-3 text-[14px] text-ink placeholder:text-tertiary focus:outline-none focus:ring-1 focus:ring-ink resize-none"></textarea>
                </div>
                <button type="submit" class="bg-ink hover:bg-neutral-800 text-white rounded-full py-3 text-[14px] font-medium transition-colors cursor-pointer mt-1">
                    Kirim Pesan
                </button>
            </form>
        </div>
    </div>

    <!-- ==================== INFO / POLICY MODAL ==================== -->
    <div id="info-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4" role="dialog" aria-modal="true">
        <div class="bg-white rounded-2xl w-full max-w-lg p-6 sm:p-8 shadow-2xl relative">
            <button
                type="button"
                onclick="closeInfoModal()"
                aria-label="Tutup modal"
                class="absolute top-5 right-5 w-9 h-9 rounded-full bg-subtle hover:bg-ink hover:text-white flex items-center justify-center transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <h3 id="info-modal-title" class="font-display text-[26px] font-bold tracking-tight text-ink mb-4"></h3>
            <div id="info-modal-body" class="text-[15px] leading-relaxed text-secondary space-y-3"></div>
        </div>
    </div>

    <!-- ==================== GALERI LIGHTBOX (BINGKAI) ==================== -->
    <div class="bingkai fixed inset-0 z-50 hidden items-center justify-center bg-black/85 backdrop-blur-sm p-4" data-bingkai hidden>
        <button class="bingkai__tutup absolute top-6 right-6 w-11 h-11 rounded-full bg-white/20 hover:bg-white text-white hover:text-ink flex items-center justify-center transition-colors cursor-pointer z-20" type="button" data-bingkai-tutup aria-label="Tutup gambar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <figure class="bingkai__gambar max-w-4xl w-full flex flex-col items-center gap-4">
            <img class="max-h-[80vh] w-auto max-w-full rounded-xl object-contain shadow-2xl" src="" alt="" data-bingkai-gambar>
            <figcaption class="text-white/90 text-[14px] text-center font-medium max-w-xl" data-bingkai-ket></figcaption>
        </figure>
    </div>

    <!-- ==================== TOAST FEEDBACK ==================== -->
    <div id="toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 translate-y-12 opacity-0 pointer-events-none z-[80] bg-ink text-white px-5 py-2.5 rounded-full shadow-lg text-[13px] font-medium flex items-center gap-2">
        <span id="toast-message"></span>
    </div>

    <!-- Inject Global Search Index & Base URL -->
    <script>
        window.DESA_BASE_URL = <?= json_encode(url('/')) ?>;
        window.DESA_SEARCH_INDEX = <?= json_encode($indeksCari, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    </script>
    <script src="<?= url('assets/js/situs.js') ?>?v=<?= APP_VERSION ?>" defer></script>
</body>
</html>
