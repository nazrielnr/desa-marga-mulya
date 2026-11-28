<?php
$jalurAktif = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basis = base_url();
if ($basis !== '' && str_starts_with($jalurAktif, $basis)) {
    $jalurAktif = substr($jalurAktif, strlen($basis));
}
$jalurAktif = '/' . trim($jalurAktif, '/');

/** Menu lengkap (layar penuh). */
$tautan = [
    '/'          => ['label' => 'Beranda', 'desc' => 'Gambaran utama desa'],
    '/profil'    => ['label' => 'Profil Desa', 'desc' => 'Sejarah, wilayah, dan aparatur'],
    '/informasi' => ['label' => 'Data Desa', 'desc' => 'Statistik terbuka beserta sumbernya'],
    '/layanan'   => ['label' => 'Layanan Warga', 'desc' => 'Syarat dan alur pengurusan surat'],
    '/kabar'     => ['label' => 'Kabar Desa', 'desc' => 'Berita, kegiatan, dan pengumuman'],
    '/potensi'   => ['label' => 'UMKM', 'desc' => 'Direktori usaha dan hasil warga'],
    '/galeri'    => ['label' => 'Galeri', 'desc' => 'Foto desa dan sekitarnya'],
    '/kontak'    => ['label' => 'Kontak', 'desc' => 'Kirim pesan ke kantor desa'],
];

/** Tautan ringkas di pil navigasi (layar lebar). */
$ringkas = [
    '/profil'    => 'Profil',
    '/informasi' => 'Data Desa',
    '/layanan'   => 'Layanan',
    '/kabar'     => 'Kabar',
    '/potensi'   => 'UMKM',
    '/galeri'    => 'Galeri',
];

$cocok = static function (string $jalur) use ($jalurAktif): bool {
    return $jalur === '/' ? $jalurAktif === '/' : str_starts_with($jalurAktif, $jalur);
};

$logoSvg = '<svg viewBox="0 0 32 32" class="mm-merek__logo" aria-hidden="true"><circle cx="16" cy="16" r="16" fill="#F4B836"/><path d="M16 27V11" stroke="#1F3B2D" stroke-width="2.4" stroke-linecap="round"/><path d="M16 11c-4 0-5-3-5-6 4 0 5 3 5 6zM16 11c4 0 5-3 5-6-4 0-5 3-5 6zM16 18c-4 0-5-3-5-6 4 0 5 3 5 6zM16 18c4 0 5-3 5-6-4 0-5 3-5 6z" fill="#2F7A48"/></svg>';
$menuWa = pengaturan('whatsapp', '');
?>
<header class="mm-nav" id="site-header" data-nav>
    <div class="mm-nav__pill">
        <a href="<?= url('/') ?>" class="mm-merek" aria-label="Beranda Desa Marga Mulya">
            <?= $logoSvg ?>
            <span class="mm-merek__nama">Desa Marga Mulya</span>
        </a>

        <nav class="mm-nav__tautan" aria-label="Menu utama" data-nav-tautan>
            <span class="mm-nav__ind" data-nav-ind aria-hidden="true"></span>
            <?php foreach ($ringkas as $jalur => $label): ?>
                <a href="<?= url($jalur) ?>"<?= $cocok($jalur) ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="mm-nav__alat">
            <button type="button" class="mm-ikon" onclick="openSearchModal()" aria-label="Cari di situs desa">
                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2"/></svg>
            </button>
            <button type="button" class="mm-ikon" data-gerak-tombol aria-pressed="false" aria-label="Matikan animasi" title="Animasi menyala. Tekan untuk mematikan">
                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M3 9c3-3 6 3 9 0s6 3 9 0M3 15c3-3 6 3 9 0s6 3 9 0"/></svg>
            </button>
            <a href="<?= url('/kontak') ?>" class="mm-btn mm-btn--gelap mm-nav__kontak" data-magnet>Kontak</a>
            <button type="button" class="mm-ikon mm-burger" id="sandwich-btn" onclick="toggleFullscreenMenu()" aria-label="Buka menu" aria-expanded="false" aria-controls="fullscreen-menu">
                <span class="mm-burger__garis" aria-hidden="true"><i></i><i></i><i></i></span>
            </button>
        </div>
    </div>
</header>

<div class="mm-menu" id="fullscreen-menu" role="dialog" aria-modal="true" aria-hidden="true" aria-label="Menu situs" data-lenis-prevent>
    <div class="mm-menu__atas">
        <a href="<?= url('/') ?>" class="mm-merek" onclick="closeFullscreenMenu()">
            <?= $logoSvg ?>
            <span class="mm-merek__nama">Desa Marga Mulya</span>
        </a>
        <button type="button" class="mm-menu__tutup" onclick="closeFullscreenMenu()" aria-label="Tutup menu">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>

    <div class="mm-menu__badan">
        <nav class="mm-menu__daftar" aria-label="Semua halaman">
            <?php $urut = 0; foreach ($tautan as $jalur => $info): ?>
                <a href="<?= url($jalur) ?>" onclick="closeFullscreenMenu()" style="--i: <?= $urut ?>"<?= $cocok($jalur) ? ' aria-current="page"' : '' ?>>
                    <span class="mm-menu__judul"><?= e($info['label']) ?></span>
                    <span class="mm-menu__ket"><?= e($info['desc']) ?></span>
                </a>
            <?php $urut++; endforeach; ?>
        </nav>

        <aside class="mm-menu__kartu" style="--i: 3">
            <h3>Kantor Desa Marga Mulya</h3>
            <p>Surat pengantar, keterangan usaha, dan konsultasi administrasi diurus langsung di kantor desa.</p>
            <dl>
                <div><dt>Jam layanan</dt><dd><?= e(pengaturan('jam_layanan', '')) ?></dd></div>
                <div><dt>Alamat</dt><dd><?= e(pengaturan('alamat', '')) ?></dd></div>
                <?php if ($menuWa !== ''): ?>
                <div><dt>WhatsApp</dt><dd><?= e($menuWa) ?></dd></div>
                <?php endif; ?>
            </dl>
            <button type="button" class="mm-btn mm-btn--terang" onclick="closeFullscreenMenu(); openContactModal()">Kirim pesan ke petugas</button>
            <a href="<?= url('/admin/masuk') ?>" class="mm-btn mm-btn--kaca">Portal petugas desa</a>
        </aside>
    </div>

    <div class="mm-menu__bawah">
        <span>&copy; <?= date('Y') ?> Pemerintah Desa Marga Mulya</span>
        <span>EcoQuest IIT Challenge 2026</span>
    </div>
</div>