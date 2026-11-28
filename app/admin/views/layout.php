<?php
declare(strict_types=1);

$u = pengguna();
$aktif = $aktif ?? '';
$kilat = ambil_kilat();
$namaDesa = pengaturan('nama_desa', 'Desa Marga Mulya');

$pesanBelumDibaca = 0;
if ($u) {
    try {
        $pesanBelumDibaca = (int) db()->query('SELECT COUNT(*) FROM pesan WHERE dibaca = 0')->fetchColumn();
    } catch (\Throwable $e) {
        $pesanBelumDibaca = 0;
    }
}

$hariMap = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
$bulanMap = ['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'];
$namaHari = $hariMap[date('l')] ?? date('l');
$tanggalFormat = $namaHari . ', ' . date('j') . ' ' . ($bulanMap[date('m')] ?? date('F')) . ' ' . date('Y');

$grupMenu = [
    'Utama' => [
        'dasbor' => ['/admin', 'Dasbor', '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>', 0],
        'berita' => ['/admin/berita', 'Kabar Desa', '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>', 0],
        'galeri' => ['/admin/galeri', 'Galeri Foto', '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>', 0],
        'kartu' => ['/admin/kartu', 'Menu Sorotan Beranda', '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h6v6H4zM14 5h6v6h-6zM4 15h6v4H4zM14 15h6v4h-6z"/></svg>', 0],
        'agenda' => ['/admin/agenda', 'Agenda Kegiatan', '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>', 0],
    ],
    'Data & Layanan' => [
        'layanan'   => ['/admin/layanan', 'Layanan Surat', '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>', 0],
        'umkm'      => ['/admin/umkm', 'UMKM Warga', '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>', 0],
        'potensi'   => ['/admin/potensi', 'Potensi Desa', '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>', 0],
        'aparatur'  => ['/admin/aparatur', 'Aparatur Desa', '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>', 0],
        'statistik' => ['/admin/statistik', 'Data Statistik', '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>', 0],
    ],
    'Interaksi & Sistem' => [
        'pesan'       => ['/admin/pesan', 'Pesan Masuk', '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>', $pesanBelumDibaca],
        'halaman'     => ['/admin/halaman', 'Halaman Profil', '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>', 0],
        'pengaturan'  => ['/admin/pengaturan', 'Pengaturan Situs', '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>', 0],
    ],
];

// Breadcrumbs logic
$jejak = [
    ['label' => 'Dasbor', 'url' => url('/admin')]
];
if ($view !== 'dasbor' && $u) {
    if (!empty($nama) && !empty($konfig)) {
        if ($view === 'formulir') {
            $jejak[] = ['label' => $konfig['judul'], 'url' => url('/admin/' . $nama)];
            $jejak[] = ['label' => !empty($id) ? 'Ubah Data' : 'Tambah Baru', 'url' => ''];
        } else {
            $jejak[] = ['label' => $konfig['judul'], 'url' => ''];
        }
    } else {
        $jejak[] = ['label' => $judul, 'url' => ''];
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= e($judul) ?> | CMS <?= e($namaDesa) ?></title>
    <meta name="robots" content="noindex,nofollow">
    <link rel="icon" href="<?= url('assets/img/tanda.svg') ?>?v=2" type="image/svg+xml">

    <!-- Tipografi sama dengan situs: Young Serif untuk judul, Inter untuk isi -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Young+Serif&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Young Serif', 'Georgia', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        canvas: '#FBFCF7',
                        subtle: '#F2F6EA',
                        surface: '#E8EFDD',
                        ink: '#14301F',
                        secondary: '#3E5446',
                        tertiary: '#66796D',
                        line: '#DDE4D3',
                        neutral: {
                            50: '#F7F9F2', 100: '#EEF3E4', 200: '#DDE4D3', 300: '#C3CDB8',
                            400: '#8FA096', 500: '#66796D', 600: '#4F6256', 700: '#3E5446',
                            800: '#254434', 900: '#14301F', 950: '#0C1F14'
                        },
                        padi: { DEFAULT: '#2E7D4F', gelap: '#1B5434' },
                        air: '#2B8A96',
                        gabah: '#F2B544',
                        desa: {
                            50: '#F0FDF4',
                            100: '#DCFCE7',
                            200: '#BBF7D0',
                            500: '#22C55E',
                            600: '#16A34A',
                            700: '#15803D',
                            800: '#1B5434',
                            900: '#14301F',
                        }
                    }
                }
            }
        };
    </script>

    <!-- Custom Administrative & Form Polish CSS -->
    <link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>?v=<?= APP_VERSION ?>">
</head>
<body class="bg-subtle text-ink font-sans text-[15.5px] min-h-screen antialiased selection:bg-padi selection:text-white" style="background-image: linear-gradient(180deg, rgba(242,246,234,0.88), rgba(242,246,234,0.96)), url('<?= url('assets/foto/kantor-desa-marga-mulya.jpg') ?>'); background-size: cover; background-attachment: fixed; background-position: center;">
<a href="#cms-isi" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-ink focus:text-white focus:rounded-lg focus:shadow-lg focus:outline-none">
    Langsung ke isi utama
</a>

<?php if (!$u): ?>
    <!-- ==================== TAMU / LOGIN VIEW ==================== -->
    <main id="cms-isi" class="min-h-screen flex items-center justify-center">
        <?php require APP_ROOT . '/app/admin/views/' . $view . '.php'; ?>
    </main>
<?php else: ?>
    <!-- ==================== LOGGED IN ADMIN APP SHELL ==================== -->
    <div class="flex min-h-screen w-full">

        <!-- Backdrop overlay for mobile drawer -->
        <div id="sidebar-backdrop" class="fixed inset-0 bg-neutral-950/40 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity" onclick="toggleCmsSidebar()"></div>

        <!-- Sidebar Navigation Drawer -->
        <aside id="cms-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-line flex flex-col transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:self-start lg:h-screen lg:shrink-0">
            <!-- Sidebar Brand Header -->
            <div class="h-16 px-6 border-b border-line flex items-center justify-between gap-3 shrink-0">
                <a href="<?= url('/admin') ?>" class="flex items-center gap-3 group focus:outline-none">
                    <span class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                        <svg viewBox="0 0 32 32" class="w-9 h-9" aria-hidden="true"><circle cx="16" cy="16" r="16" fill="#F4B836"/><path d="M16 27V11" stroke="#1F3B2D" stroke-width="2.4" stroke-linecap="round"/><path d="M16 11c-4 0-5-3-5-6 4 0 5 3 5 6zM16 11c4 0 5-3 5-6-4 0-5 3-5 6zM16 18c-4 0-5-3-5-6 4 0 5 3 5 6zM16 18c4 0 5-3 5-6-4 0-5 3-5 6z" fill="#2F7A48"/></svg>
                    </span>
                    <div class="flex flex-col">
                        <span class="font-display font-bold text-[17px] tracking-tight text-ink leading-tight group-hover:text-neutral-700 transition-colors">Marga Mulya</span>
                        <span class="text-[12.5px] font-medium text-secondary leading-tight">Panel Administrasi</span>
                    </div>
                </a>

                <!-- Mobile close button -->
                <button type="button" onclick="toggleCmsSidebar()" aria-label="Tutup menu navigasi" class="lg:hidden w-11 h-11 rounded-lg text-secondary hover:text-ink hover:bg-neutral-100 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Sidebar Navigation Links Scroll Area -->
            <div class="flex-1 overflow-y-auto px-4 py-5 space-y-6 custom-scrollbar">
                <?php foreach ($grupMenu as $namaGrup => $daftarMenu): ?>
                    <div>
                        <div class="px-3 pb-2 text-[12px] font-bold text-ink">
                            <?= e($namaGrup) ?>
                        </div>
                        <nav class="space-y-1" aria-label="<?= e($namaGrup) ?>">
                            <?php foreach ($daftarMenu as $kunci => [$tautan, $label, $iconSvg, $badgeCount]): ?>
                                <?php $isAktif = ($aktif === $kunci); ?>
                                <a
                                    href="<?= url($tautan) ?>"
                                    class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-[13.5px] transition-all duration-150 <?= $isAktif ? 'bg-ink text-white font-semibold shadow-xs' : 'text-secondary hover:text-ink hover:bg-neutral-100/80 font-medium' ?>"
                                    <?= $isAktif ? 'aria-current="page"' : '' ?>
                                >
                                    <div class="flex items-center gap-3">
                                        <span class="<?= $isAktif ? 'text-white' : 'text-neutral-500 group-hover:text-ink' ?> transition-colors">
                                            <?= $iconSvg ?>
                                        </span>
                                        <span><?= e($label) ?></span>
                                    </div>
                                    <?php if ($badgeCount > 0): ?>
                                        <span class="min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-bold flex items-center justify-center <?= $isAktif ? 'bg-white text-ink' : 'bg-red-500 text-white animate-pulse' ?>">
                                            <?= $badgeCount ?>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </nav>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Sidebar User & Footer Area -->
            <div class="p-4 border-t border-line bg-neutral-50/50 shrink-0">
                <div class="p-3 bg-white border border-neutral-200/80 rounded-xl shadow-xs">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-desa-800 text-white font-semibold text-xs flex items-center justify-center shrink-0 shadow-xs">
                            <?= strtoupper(substr($u['nama'] ?? 'A', 0, 1)) ?>
                        </div>
                        <div class="flex flex-col min-w-0 flex-1">
                            <span class="text-[13px] font-semibold text-ink truncate"><?= e($u['nama']) ?></span>
                            <span class="text-[11px] font-medium text-emerald-700 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <?= e(ucfirst($u['peran'] ?? 'Admin')) ?>
                            </span>
                        </div>
                    </div>

                    <div class="mt-3 pt-2.5 border-t border-neutral-100 flex items-center justify-between text-xs font-medium">
                        <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="text-secondary hover:text-ink flex items-center gap-1 transition-colors">
                            <span>Buka Situs</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                        <a href="<?= url('/admin/keluar') ?>" class="text-red-600 hover:text-red-700 hover:underline transition-colors">
                            Keluar
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Workspace Shell (Right Shell) -->
        <div class="flex-1 flex flex-col min-w-0 min-h-screen">

            <!-- Top Header Shell with Breadcrumb & Tools -->
            <header class="h-16 bg-white/85 backdrop-blur-xl border-b border-line px-4 sm:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
                <!-- Left: Mobile Toggle & Breadcrumbs -->
                <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                    <button
                        type="button"
                        onclick="toggleCmsSidebar()"
                        class="lg:hidden w-11 h-11 rounded-xl border border-line bg-white hover:bg-neutral-50 flex items-center justify-center text-secondary hover:text-ink transition-colors cursor-pointer shrink-0"
                        aria-label="Buka menu navigasi"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <!-- Breadcrumbs -->
                    <nav class="flex items-center text-[13px] text-tertiary overflow-hidden" aria-label="Breadcrumb">
                        <ol class="flex items-center gap-2 truncate">
                            <?php foreach ($jejak as $idx => $item): ?>
                                <?php if ($idx > 0): ?>
                                    <li class="text-neutral-400 select-none" aria-hidden="true">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </li>
                                <?php endif; ?>
                                <li class="truncate">
                                    <?php if ($idx === 0): ?>
                                        <a href="<?= e($item['url']) ?>" class="hover:text-ink font-medium transition-colors flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-neutral-400 hover:text-ink transition-colors" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                            <span class="hidden sm:inline"><?= e($item['label']) ?></span>
                                        </a>
                                    <?php elseif (!empty($item['url'])): ?>
                                        <a href="<?= e($item['url']) ?>" class="hover:text-ink font-medium transition-colors">
                                            <?= e($item['label']) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-ink font-semibold truncate" aria-current="page">
                                            <?= e($item['label']) ?>
                                        </span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </nav>
                </div>

                <!-- Right Toolbar Elements -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <!-- Calendar Date -->
                    <div class="hidden md:flex items-center gap-2 text-[12.5px] font-medium text-secondary bg-subtle px-3 py-1.5 rounded-lg border border-line">
                        <svg class="w-3.5 h-3.5 text-tertiary" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span><?= e($tanggalFormat) ?></span>
                    </div>

                    <!-- Direct Public Link Button -->
                    <a
                        href="<?= url('/') ?>"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[12.5px] font-medium border border-line bg-white hover:bg-subtle text-ink transition-colors cursor-pointer"
                    >
                        <span>Lihat Situs</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>

                    <!-- Status Indicator -->
                    <div class="flex items-center gap-1.5 pl-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                        <span class="hidden sm:inline text-[12px] font-medium text-secondary">Sistem Normal</span>
                    </div>
                </div>
            </header>

            <!-- Main Content Container with Proper Spacing -->
            <main id="cms-isi" class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-10 py-8 lg:py-10 flex flex-col gap-6">

                <!-- Flash Notice / Status Message -->
                <?php if ($kilat): ?>
                    <?php
                    $isGalat = ($kilat['jenis'] === 'galat');
                    $bgClass = $isGalat ? 'bg-red-50 border-red-200 text-red-900' : 'bg-emerald-50 border-emerald-200 text-emerald-900';
                    $iconClass = $isGalat ? 'text-red-500' : 'text-emerald-600';
                    ?>
                    <div class="flex items-center justify-between gap-3 p-4 rounded-xl border <?= $bgClass ?> text-sm shadow-xs transition-all duration-200" role="status" id="cms-flash-notice">
                        <div class="flex items-center gap-3">
                            <span class="<?= $iconClass ?> shrink-0">
                                <?php if ($isGalat): ?>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <?php else: ?>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <?php endif; ?>
                            </span>
                            <span class="font-medium"><?= e($kilat['pesan']) ?></span>
                        </div>
                        <button type="button" onclick="document.getElementById('cms-flash-notice')?.remove()" class="text-neutral-500 hover:text-neutral-800 p-1 rounded-lg hover:bg-black/5 transition-colors" aria-label="Tutup pemberitahuan">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Page Header (Only for non-dasbor views or views needing standard header) -->
                <?php if ($view !== 'dasbor' && $view !== 'masuk'): ?>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
                        <div>
                            <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                                <?= e($judul) ?>
                            </h1>
                            <?php if (!empty($konfig['keterangan'])): ?>
                                <p class="text-secondary text-sm mt-1 max-w-2xl">
                                    <?= e($konfig['keterangan']) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <?php if ($view === 'daftar' && !empty($nama)): ?>
                            <div class="shrink-0">
                                <a
                                    href="<?= url('/admin/' . $nama . '/baru') ?>"
                                    data-cms-modal="<?= url('/admin/' . $nama . '/baru?fragmen=1') ?>"
                                    data-cms-title="Tambah <?= e($konfig['judul']) ?> Baru"
                                    class="inline-flex items-center gap-2 bg-ink text-white hover:bg-neutral-800 rounded-xl px-4 py-2.5 text-[13.5px] font-semibold transition-all shadow-sm active:scale-95 cursor-pointer"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    <span>Tambah Data Baru</span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- Primary View Content Slot -->
                <div class="w-full">
                    <?php require APP_ROOT . '/app/admin/views/' . $view . '.php'; ?>
                </div>

                <!-- Footer System Information -->
                <footer class="mt-auto pt-10 pb-6 border-t border-line text-xs text-tertiary flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p>© <?= date('Y') ?> Pemerintah Desa Marga Mulya. Sistem Pengelolaan Informasi Desa Terpadu.</p>
                    <div class="flex items-center gap-4">
                        <span>Versi <?= APP_VERSION ?></span>
                        <span>&middot;</span>
                        <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="hover:text-ink underline">Portal Publik</a>
                    </div>
                </footer>

            </main>
        </div>
    </div>

    <!-- ==================== SIDEBAR KANAN (DRAWER UBAH NILAI) ==================== -->
    <div id="cms-drawer-backdrop" class="fixed inset-0 bg-neutral-950/40 backdrop-blur-xs z-50 hidden transition-opacity duration-300 opacity-0" onclick="closeCmsDrawer()"></div>
    <aside id="cms-right-drawer" class="fixed inset-y-0 right-0 z-50 w-full sm:max-w-xl lg:max-w-2xl bg-white border-l border-line shadow-2xl flex flex-col transform translate-x-full transition-transform duration-300 ease-in-out" aria-label="Ubah Data">
        <!-- Header Panel -->
        <div class="h-16 px-6 border-b border-line flex items-center justify-between gap-4 shrink-0 bg-white">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-8 h-8 rounded-lg bg-subtle border border-line flex items-center justify-center text-ink shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </span>
                <div class="flex flex-col min-w-0">
                    <h2 id="cms-drawer-title" class="font-display font-bold text-[15px] text-ink truncate leading-tight">Ubah Data</h2>
                    <span class="text-[11px] text-secondary leading-tight">Perbarui nilai dan simpan tanpa meninggalkan halaman</span>
                </div>
            </div>
            <button type="button" onclick="closeCmsDrawer()" class="w-11 h-11 sm:w-9 sm:h-9 rounded-lg text-secondary hover:text-ink hover:bg-neutral-100 flex items-center justify-center transition-colors cursor-pointer shrink-0" aria-label="Tutup panel">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <!-- Body Slot -->
        <div id="cms-drawer-body" class="flex-1 overflow-y-auto p-6 sm:p-8 custom-scrollbar">
            <!-- Dynamic edit form injected here -->
        </div>
    </aside>

    <!-- ==================== MODAL DIALOG (TULIS / TAMBAH BARU) ==================== -->
    <div id="cms-modal-backdrop" class="fixed inset-0 bg-neutral-950/40 backdrop-blur-xs z-50 hidden items-center justify-center p-4 sm:p-6 transition-opacity duration-200 opacity-0" onclick="handleCmsModalBackdrop(event)">
        <div id="cms-center-modal" class="w-full max-w-2xl bg-white rounded-2xl border border-line shadow-2xl flex flex-col max-h-[90svh] overflow-hidden transform scale-95 transition-all duration-200 ease-out" role="dialog" aria-modal="true" aria-labelledby="cms-modal-title">
            <!-- Header Modal -->
            <div class="h-16 px-6 border-b border-line flex items-center justify-between gap-4 shrink-0 bg-white">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-8 h-8 rounded-lg bg-ink text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    </span>
                    <div class="flex flex-col min-w-0">
                        <h2 id="cms-modal-title" class="font-display font-bold text-[15px] text-ink truncate leading-tight">Tulis Data Baru</h2>
                        <span class="text-[11px] text-secondary leading-tight">Isi informasi untuk menambahkan entri baru ke sistem</span>
                    </div>
                </div>
                <button type="button" onclick="closeCmsModal()" class="w-11 h-11 sm:w-9 sm:h-9 rounded-lg text-secondary hover:text-ink hover:bg-neutral-100 flex items-center justify-center transition-colors cursor-pointer shrink-0" aria-label="Tutup dialog">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <!-- Body Slot -->
            <div id="cms-modal-body" class="flex-1 overflow-y-auto p-6 sm:p-8 custom-scrollbar">
                <!-- Dynamic create form injected here -->
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
    // Responsive Mobile Left Sidebar Toggle
    function toggleCmsSidebar() {
        const sidebar = document.getElementById('cms-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (!sidebar || !backdrop) return;

        const isClosed = sidebar.classList.contains('-translate-x-full');
        if (isClosed) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }

    // Skeleton indicator template
    const cmsSkeletonHtml = `
        <div class="space-y-6 animate-pulse">
            <div class="h-4 bg-neutral-200 rounded w-1/3"></div>
            <div class="space-y-2">
                <div class="h-3 bg-neutral-200 rounded w-1/4"></div>
                <div class="h-10 bg-neutral-100 rounded-xl"></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <div class="h-3 bg-neutral-200 rounded w-1/3"></div>
                    <div class="h-10 bg-neutral-100 rounded-xl"></div>
                </div>
                <div class="space-y-2">
                    <div class="h-3 bg-neutral-200 rounded w-1/3"></div>
                    <div class="h-10 bg-neutral-100 rounded-xl"></div>
                </div>
            </div>
            <div class="space-y-2">
                <div class="h-3 bg-neutral-200 rounded w-1/4"></div>
                <div class="h-24 bg-neutral-100 rounded-xl"></div>
            </div>
            <div class="pt-4 flex gap-3">
                <div class="h-10 bg-neutral-200 rounded-xl w-36"></div>
                <div class="h-10 bg-neutral-100 rounded-xl w-24"></div>
            </div>
        </div>
    `;

    // Right Slide-Over Drawer (Ubah Nilai & Data)
    function openCmsDrawer(url, title = 'Ubah Data') {
        const backdrop = document.getElementById('cms-drawer-backdrop');
        const drawer = document.getElementById('cms-right-drawer');
        const titleEl = document.getElementById('cms-drawer-title');
        const bodyEl = document.getElementById('cms-drawer-body');
        if (!drawer || !bodyEl) return;

        if (titleEl) titleEl.textContent = title;
        bodyEl.innerHTML = cmsSkeletonHtml;

        backdrop.classList.remove('hidden');
        void backdrop.offsetWidth; // Force repaint
        backdrop.classList.remove('opacity-0');
        drawer.classList.remove('translate-x-full');
        document.body.style.overflow = 'hidden';

        const fetchUrl = url.includes('?') ? (url + '&fragmen=1') : (url + '?fragmen=1');
        fetch(fetchUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => {
                if (!res.ok) throw new Error('Gagal mengambil formulir ubah nilai.');
                return res.text();
            })
            .then(html => {
                bodyEl.innerHTML = html;
                const form = bodyEl.querySelector('form');
                if (form) {
                    let lanjut = form.querySelector('input[name="lanjut"]');
                    if (!lanjut) {
                        lanjut = document.createElement('input');
                        lanjut.type = 'hidden';
                        lanjut.name = 'lanjut';
                        form.appendChild(lanjut);
                    }
                    lanjut.value = window.location.pathname + window.location.search;

                    const firstInput = form.querySelector('input:not([type="hidden"]), select, textarea');
                    if (firstInput) setTimeout(() => firstInput.focus(), 150);
                }
            })
            .catch(err => {
                bodyEl.innerHTML = `
                    <div class="p-6 text-center text-red-600 space-y-3">
                        <p class="font-medium text-sm">${err.message || 'Gagal memuat formulir.'}</p>
                        <a href="${url}" class="inline-flex items-center text-xs font-semibold underline text-ink">Buka halaman edit penuh &rarr;</a>
                    </div>
                `;
            });
    }

    function closeCmsDrawer() {
        const backdrop = document.getElementById('cms-drawer-backdrop');
        const drawer = document.getElementById('cms-right-drawer');
        if (!drawer) return;

        drawer.classList.add('translate-x-full');
        if (backdrop) {
            backdrop.classList.add('opacity-0');
            setTimeout(() => {
                backdrop.classList.add('hidden');
            }, 300);
        }
        document.body.style.overflow = '';
    }

    // Centered Modal Dialog (Tulis Baru / Tambah Baru)
    function openCmsModal(url, title = 'Tulis Data Baru') {
        const backdrop = document.getElementById('cms-modal-backdrop');
        const modal = document.getElementById('cms-center-modal');
        const titleEl = document.getElementById('cms-modal-title');
        const bodyEl = document.getElementById('cms-modal-body');
        if (!modal || !bodyEl || !backdrop) return;

        if (titleEl) titleEl.textContent = title;
        bodyEl.innerHTML = cmsSkeletonHtml;

        backdrop.classList.remove('hidden');
        backdrop.classList.add('flex');
        void backdrop.offsetWidth; // Force repaint
        backdrop.classList.remove('opacity-0');
        modal.classList.remove('scale-95');
        modal.classList.add('scale-100');
        document.body.style.overflow = 'hidden';

        const fetchUrl = url.includes('?') ? (url + '&fragmen=1') : (url + '?fragmen=1');
        fetch(fetchUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => {
                if (!res.ok) throw new Error('Gagal mengambil formulir data baru.');
                return res.text();
            })
            .then(html => {
                bodyEl.innerHTML = html;
                const form = bodyEl.querySelector('form');
                if (form) {
                    let lanjut = form.querySelector('input[name="lanjut"]');
                    if (!lanjut) {
                        lanjut = document.createElement('input');
                        lanjut.type = 'hidden';
                        lanjut.name = 'lanjut';
                        form.appendChild(lanjut);
                    }
                    lanjut.value = window.location.pathname + window.location.search;

                    const firstInput = form.querySelector('input:not([type="hidden"]), select, textarea');
                    if (firstInput) setTimeout(() => firstInput.focus(), 150);
                }
            })
            .catch(err => {
                bodyEl.innerHTML = `
                    <div class="p-6 text-center text-red-600 space-y-3">
                        <p class="font-medium text-sm">${err.message || 'Gagal memuat formulir.'}</p>
                        <a href="${url}" class="inline-flex items-center text-xs font-semibold underline text-ink">Buka halaman tambah penuh &rarr;</a>
                    </div>
                `;
            });
    }

    function closeCmsModal() {
        const backdrop = document.getElementById('cms-modal-backdrop');
        const modal = document.getElementById('cms-center-modal');
        if (!modal || !backdrop) return;

        modal.classList.remove('scale-100');
        modal.classList.add('scale-95');
        backdrop.classList.add('opacity-0');
        setTimeout(() => {
            backdrop.classList.remove('flex');
            backdrop.classList.add('hidden');
        }, 200);
        document.body.style.overflow = '';
    }

    function handleCmsModalBackdrop(e) {
        if (e.target && e.target.id === 'cms-modal-backdrop') {
            closeCmsModal();
        }
    }

    // Global Delegated Click Listener for Drawers & Modals
    document.addEventListener('click', function(e) {
        const drawerBtn = e.target.closest('[data-cms-drawer]');
        if (drawerBtn && !e.ctrlKey && !e.metaKey && !e.shiftKey) {
            e.preventDefault();
            const url = drawerBtn.getAttribute('data-cms-drawer') || drawerBtn.getAttribute('href');
            const title = drawerBtn.getAttribute('data-cms-title') || 'Ubah Nilai & Data';
            openCmsDrawer(url, title);
            return;
        }

        const modalBtn = e.target.closest('[data-cms-modal]');
        if (modalBtn && !e.ctrlKey && !e.metaKey && !e.shiftKey) {
            e.preventDefault();
            const url = modalBtn.getAttribute('data-cms-modal') || modalBtn.getAttribute('href');
            const title = modalBtn.getAttribute('data-cms-title') || 'Tulis Data Baru';
            openCmsModal(url, title);
            return;
        }
    });

    // Close on Escape Key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCmsDrawer();
            closeCmsModal();
        }
    });
</script>
</body>
</html>