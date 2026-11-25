<?php
$jalurAktif = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basis = base_url();
if ($basis !== '' && str_starts_with($jalurAktif, $basis)) {
    $jalurAktif = substr($jalurAktif, strlen($basis));
}
$jalurAktif = '/' . trim($jalurAktif, '/');

$tautan = [
    '/'         => 'Beranda',
    '/profil'   => 'Profil',
    '/informasi'=> 'Informasi',
    '/layanan'  => 'Layanan',
    '/kabar'    => 'Kabar',
    '/potensi'  => 'Potensi',
    '/galeri'   => 'Galeri',
    '/kontak'   => 'Kontak',
];
?>
<!-- Floating Rounded Header (Header Melayang) -->
<header class="sticky top-2 sm:top-3 lg:top-4 z-40 w-full px-3 sm:px-6 lg:px-8 py-1 sm:py-1.5 pointer-events-none transition-all duration-300" data-kepala data-terbuka="false">
    <div class="max-w-[1280px] mx-auto pointer-events-auto">
        <!-- Floating Pill Bar -->
        <div id="navbar-pill" class="header-melayang relative w-full bg-white/85 backdrop-blur-xl border border-neutral-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.06)] rounded-full transition-all duration-300">
            <div class="pl-3 sm:pl-6 lg:pl-7 pr-3 sm:pr-6 lg:pr-8 xl:pr-9 h-14 sm:h-[66px] flex items-center justify-between gap-2 lg:gap-4">
                <!-- Logo Desa -->
                <a href="<?= url('/') ?>" class="flex items-center gap-2 sm:gap-3 shrink-0 focus:outline-none group pl-0.5 sm:pl-1 min-w-0" aria-label="Beranda <?= e(pengaturan('nama_desa')) ?>">
                    <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-ink text-white flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 group-hover:bg-neutral-800 transition-all duration-200" aria-hidden="true">
                        <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5 fill-current" viewBox="0 0 28 28">
                            <path d="M0 0h11v17H0z"/><path d="M13 0h15v9H13z"/><path d="M13 11h6v17h-6z"/><path d="M21 11h7v17h-7z"/><path d="M0 19h11v9H0z"/>
                        </svg>
                    </span>
                    <div class="flex flex-col min-w-0">
                        <span class="font-display text-[15px] sm:text-[17px] font-bold tracking-tight text-ink leading-tight group-hover:text-neutral-700 transition-colors truncate">Marga Mulya</span>
                        <span class="text-[10px] sm:text-[11px] font-medium text-tertiary leading-tight truncate max-w-[120px] xs:max-w-[160px] sm:max-w-none">Desa di Kab. Tangerang</span>
                    </div>
                </a>

                <!-- Desktop Navigation Links (Pill Style) -->
                <nav class="hidden lg:flex items-center gap-1 xl:gap-1.5" aria-label="Navigasi Utama">
                    <?php foreach ($tautan as $jalur => $label): ?>
                        <?php
                        $isAktif = ($jalur === '/' && $jalurAktif === '/') || ($jalur !== '/' && str_starts_with($jalurAktif, $jalur));
                        ?>
                        <a
                            href="<?= url($jalur) ?>"
                            class="text-[13px] xl:text-[13.5px] px-3 xl:px-3.5 py-1.5 rounded-full transition-all duration-200 <?= $isAktif ? 'bg-neutral-900/[0.08] text-ink font-semibold' : 'font-medium text-secondary hover:text-ink hover:bg-neutral-100/80' ?>"
                            <?= $isAktif ? 'aria-current="page"' : '' ?>
                        >
                            <?= e($label) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <!-- Right Action Tools -->
                <div class="flex items-center gap-1 sm:gap-2 pr-1 sm:pr-2 lg:pr-2.5">
                    <!-- Search Button -->
                    <button
                        type="button"
                        onclick="openSearchModal()"
                        aria-label="Cari kabar, layanan, atau data"
                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-full hover:bg-neutral-100/80 flex items-center justify-center text-secondary hover:text-ink transition-colors cursor-pointer active:scale-95"
                    >
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                        </svg>
                    </button>

                    <!-- Bookmarks / Saved Button -->
                    <button
                        type="button"
                        onclick="openBookmarkView()"
                        aria-label="Kabar dan artikel tersimpan"
                        class="relative w-9 h-9 sm:w-10 sm:h-10 rounded-full hover:bg-neutral-100/80 flex items-center justify-center text-secondary hover:text-ink transition-colors cursor-pointer active:scale-95"
                    >
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                        <span id="saved-count-badge" class="hidden absolute top-1 right-1 min-w-[16px] h-4 px-1 rounded-full bg-ink text-white text-[10px] font-semibold items-center justify-center shadow-xs">0</span>
                    </button>

                    <!-- Let's Talk / Layanan CTA Button -->
                    <button
                        type="button"
                        onclick="openContactModal()"
                        class="hidden sm:inline-flex items-center justify-center bg-ink text-white hover:bg-neutral-800 rounded-full px-5 py-2.5 text-[13px] font-semibold transition-all shadow-sm hover:shadow active:scale-95 cursor-pointer ml-1.5"
                    >
                        Hubungi Kami
                    </button>

                    <!-- Mobile Hamburger Button -->
                    <button
                        type="button"
                        id="mobile-menu-btn"
                        data-menu-tombol
                        onclick="toggleMobileMenu()"
                        class="lg:hidden w-9 h-9 sm:w-10 sm:h-10 rounded-full hover:bg-neutral-100/80 flex items-center justify-center cursor-pointer transition-colors"
                        aria-label="Buka navigasi menu"
                        aria-expanded="false"
                        aria-controls="mobile-menu"
                    >
                        <div class="w-5 h-3 relative">
                            <span id="ham-top" class="menu-tombol__garis block absolute top-0 left-0 w-full h-[1.5px] bg-ink transition-all duration-300"></span>
                            <span id="ham-bottom" class="block absolute bottom-0 left-0 w-full h-[1.5px] bg-ink transition-all duration-300"></span>
                        </div>
                        <span class="sr-only" data-menu-teks>Menu</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Floating Rounded Menu Drawer -->
        <div id="mobile-menu" class="lg:hidden hidden pointer-events-auto mt-2 w-full bg-white/95 backdrop-blur-2xl border border-line/90 shadow-[0_16px_40px_rgb(0,0,0,0.12)] rounded-2xl p-4 sm:p-5 transition-all duration-300 max-h-[calc(100vh-5.5rem)] overflow-y-auto" data-menu>
            <div class="flex flex-col gap-1">
                <div class="text-[11px] font-semibold tracking-wider text-tertiary uppercase px-3.5 pb-1">Navigasi Desa</div>
                <?php foreach ($tautan as $jalur => $label): ?>
                    <?php $isAktif = ($jalur === '/' && $jalurAktif === '/') || ($jalur !== '/' && str_starts_with($jalurAktif, $jalur)); ?>
                    <a
                        href="<?= url($jalur) ?>"
                        onclick="closeMobileMenu()"
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[15px] transition-colors <?= $isAktif ? 'bg-neutral-900/[0.07] text-ink font-bold' : 'text-secondary hover:text-ink hover:bg-neutral-100/70 font-medium' ?>"
                        <?= $isAktif ? 'aria-current="page"' : '' ?>
                    >
                        <span><?= e($label) ?></span>
                        <?php if ($isAktif): ?>
                            <span class="w-1.5 h-1.5 rounded-full bg-ink"></span>
                        <?php else: ?>
                            <svg class="w-4 h-4 text-tertiary/50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>

                <div class="pt-3 mt-2 border-t border-line flex flex-col gap-2.5">
                    <button
                        type="button"
                        onclick="closeMobileMenu(); openContactModal()"
                        class="w-full bg-ink text-white hover:bg-neutral-800 rounded-full py-2.5 text-[14px] font-medium transition-colors cursor-pointer shadow-sm active:scale-[0.98]"
                    >
                        Hubungi Kantor Desa
                    </button>
                    <button
                        type="button"
                        onclick="closeMobileMenu(); openInfoModal('Tentang Desa Marga Mulya')"
                        class="w-full border border-line text-ink rounded-full py-2.5 text-[14px] font-medium cursor-pointer hover:bg-subtle transition-colors"
                    >
                        Tentang Marga Mulya
                    </button>

                    <!-- Quick Village Info in Drawer -->
                    <div class="mt-1 pt-2 border-t border-line/60 flex items-center justify-between text-[11px] text-tertiary px-2">
                        <span>Pelayanan: <?= e(pengaturan('jam_layanan')) ?></span>
                        <span><?= pengaturan('telepon') !== '' ? 'Telp: ' . e(pengaturan('telepon')) : 'Kp. Bebulak, Kec. Mauk' ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
