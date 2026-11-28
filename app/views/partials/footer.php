<?php
$namaDesa   = pengaturan('nama_desa', 'Desa Marga Mulya');
$kecamatan  = pengaturan('kecamatan', 'Mauk');
$kabupaten  = pengaturan('kabupaten', 'Tangerang');
$provinsi   = pengaturan('provinsi', 'Banten');
$alamat     = pengaturan('alamat');
$kodePos    = pengaturan('kode_pos');
$telepon    = pengaturan('telepon');
$whatsapp   = pengaturan('whatsapp');
$email      = pengaturan('email');
$jamLayanan = pengaturan('jam_layanan');
$koordinat  = pengaturan('koordinat', '-6.0345, 106.5258');
?>
<footer class="hd-kaki">
    <svg class="hd-kaki__ombak" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40 C 180 90, 360 0, 540 40 S 900 90, 1080 40 S 1320 10, 1440 40 V80 H0 Z" fill="#1F3B2D"/></svg>
    <div class="hd-kaki__isi">
        <div class="hd-kaki__grid">
            <div>
                <a href="<?= url('/') ?>" class="hd-kaki__merek">
                    <svg viewBox="0 0 32 32" width="40" height="40" aria-hidden="true"><circle cx="16" cy="16" r="16" fill="#F4B836"/><path d="M16 27V11" stroke="#1F3B2D" stroke-width="2.4" stroke-linecap="round"/><path d="M16 11c-4 0-5-3-5-6 4 0 5 3 5 6zM16 11c4 0 5-3 5-6-4 0-5 3-5 6zM16 18c-4 0-5-3-5-6 4 0 5 3 5 6zM16 18c4 0 5-3 5-6-4 0-5 3-5 6z" fill="#2F7A48"/></svg>
                    <span><b>Marga Mulya</b><small>Kecamatan <?= e($kecamatan) ?>, <?= e($kabupaten) ?></small></span>
                </a>
                <p>Situs resmi Pemerintah <?= e($namaDesa) ?>. Tempat mencari kabar, data, dan layanan untuk warga desa.</p>
                <div class="hd-kaki__sosial">
                    <?php if ($whatsapp !== ''): ?><a href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a><?php endif; ?>
                    <?php if ($telepon !== ''): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $telepon)) ?>">Telepon</a><?php endif; ?>
                    <?php if ($email !== ''): ?><a href="mailto:<?= e($email) ?>">Surel</a><?php endif; ?>
                    <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($koordinat) ?>" target="_blank" rel="noopener noreferrer">Peta</a>
                </div>
            </div>
            <div>
                <h4>Layanan Surat</h4>
                <ul>
                    <?php foreach (array_slice(semua_layanan(), 0, 4) as $l): ?>
                        <li><a href="<?= url('/layanan#layanan-' . $l['id']) ?>"><?= e($l['nama']) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="<?= url('/layanan') ?>"><b>Semua layanan &rarr;</b></a></li>
                </ul>
            </div>
            <div>
                <h4>Jelajahi</h4>
                <ul>
                    <li><a href="<?= url('/profil') ?>">Profil Desa</a></li>
                    <li><a href="<?= url('/informasi') ?>">Data Desa</a></li>
                    <li><a href="<?= url('/potensi') ?>">Potensi &amp; UMKM</a></li>
                    <li><a href="<?= url('/kabar') ?>">Kabar Desa</a></li>
                    <li><a href="<?= url('/galeri') ?>">Galeri</a></li>
                </ul>
            </div>
            <div>
                <h4>Kantor Desa</h4>
                <p><?= e($alamat) ?><br>Kecamatan <?= e($kecamatan) ?><br>Kabupaten <?= e($kabupaten) ?>, <?= e($provinsi) ?> <?= e($kodePos) ?></p>
                <p><b>Pelayanan:</b> <?= e($jamLayanan) ?></p>
                <p><a href="<?= url('/admin/masuk') ?>" class="hd-kaki__kecil">Portal Petugas Desa</a></p>
            </div>
        </div>
        <div class="hd-kaki__bawah">
            <p>&copy; <?= date('Y') ?> Pemerintah <?= e($namaDesa) ?>.</p>
            <div>
                <button type="button" onclick="openInfoModal('Syarat Layanan Desa')">Syarat Layanan</button>
                <button type="button" onclick="openInfoModal('Kebijakan Privasi Data')">Kebijakan Privasi</button>
                <button type="button" onclick="openContactModal()">Hubungi Petugas</button>
                <button type="button" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })">Ke Atas &uarr;</button>
            </div>
        </div>
    </div>
</footer>