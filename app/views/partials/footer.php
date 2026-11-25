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
$tahunData  = pengaturan('tahun_data', date('Y'));
?>
<footer class="w-full border-t border-line bg-white px-5 sm:px-8 pt-16 pb-12 mt-20 sm:mt-28">
    <div class="max-w-[1280px] mx-auto flex flex-col gap-12 sm:gap-14">
        <!-- 4-Kolom Proporsional Seimbang -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 xl:gap-12 pb-14 border-b border-line">
            <!-- Kolom 1: Identitas Desa & Kontak Cepat (4 Kolom) -->
            <div class="col-span-1 sm:col-span-2 lg:col-span-4 flex flex-col gap-5">
                <a href="<?= url('/') ?>" class="flex items-center gap-3 w-fit focus:outline-none group">
                    <span class="w-9 h-9 rounded-xl bg-ink text-white flex items-center justify-center shrink-0 shadow-sm group-hover:bg-neutral-800 transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 28 28">
                            <path d="M0 0h11v17H0z"/><path d="M13 0h15v9H13z"/><path d="M13 11h6v17h-6z"/><path d="M21 11h7v17h-7z"/><path d="M0 19h11v9H0z"/>
                        </svg>
                    </span>
                    <div class="flex flex-col">
                        <span class="font-display text-[18px] font-bold tracking-tight text-ink leading-tight">Marga Mulya</span>
                        <span class="text-[11.5px] font-medium text-tertiary leading-tight">Kecamatan <?= e($kecamatan) ?>, <?= e($kabupaten) ?></span>
                    </div>
                </a>

                <p class="text-[14.5px] leading-relaxed text-secondary max-w-sm">
                    Situs resmi Pemerintah <?= e($namaDesa) ?>. Pusat keterbukaan informasi publik, arsip kegiatan, dan pelayanan administrasi warga desa.
                </p>

                <div class="flex items-center gap-3 pt-2">
                    <?php if ($whatsapp !== ''): ?>
                        <a
                            href="https://wa.me/<?= e($whatsapp) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="WhatsApp Balai Desa"
                            class="w-10 h-10 rounded-xl bg-subtle hover:bg-ink hover:text-white text-secondary flex items-center justify-center transition-colors"
                        >
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2C6.495 2 2 6.495 2 12.031c0 1.769.46 3.497 1.332 5.02L2 22l5.093-1.334a10.02 10.02 0 004.938 1.365h.004c5.536 0 10.031-4.495 10.031-10.031C22.066 6.495 17.57 2 12.031 2z"/></svg>
                        </a>
                    <?php endif; ?>
                    <?php if ($telepon !== ''): ?>
                        <a
                            href="tel:<?= e(preg_replace('/[^0-9+]/', '', $telepon)) ?>"
                            aria-label="Telepon Kantor Desa"
                            class="w-10 h-10 rounded-xl bg-subtle hover:bg-ink hover:text-white text-secondary flex items-center justify-center transition-colors"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </a>
                    <?php endif; ?>
                    <?php if ($email !== ''): ?>
                        <a
                            href="mailto:<?= e($email) ?>"
                            aria-label="Surel Resmi Desa"
                            class="w-10 h-10 rounded-xl bg-subtle hover:bg-ink hover:text-white text-secondary flex items-center justify-center transition-colors"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </a>
                    <?php endif; ?>
                    <a
                        href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($koordinat) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Peta Kantor Desa"
                        class="w-10 h-10 rounded-xl bg-subtle hover:bg-ink hover:text-white text-secondary flex items-center justify-center transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Kolom 2: Layanan Surat (3 Kolom) -->
            <div class="col-span-1 sm:col-span-1 lg:col-span-3 flex flex-col gap-4">
                <h4 class="font-display text-[15px] font-bold text-ink tracking-tight">Layanan Surat</h4>
                <ul class="flex flex-col gap-3 text-[14px] text-secondary">
                    <?php foreach (array_slice(semua_layanan(), 0, 4) as $l): ?>
                        <li><a href="<?= url('/layanan#layanan-' . $l['id']) ?>" class="hover:text-ink transition-colors"><?= e($l['nama']) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="<?= url('/layanan') ?>" class="hover:text-ink font-medium text-ink transition-colors inline-flex items-center gap-1.5 pt-1">Semua layanan surat &rarr;</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Informasi (2 Kolom) -->
            <div class="col-span-1 sm:col-span-1 lg:col-span-2 flex flex-col gap-4">
                <h4 class="font-display text-[15px] font-bold text-ink tracking-tight">Informasi</h4>
                <ul class="flex flex-col gap-3 text-[14px] text-secondary">
                    <li><a href="<?= url('/profil') ?>" class="hover:text-ink transition-colors">Profil Desa</a></li>
                    <li><a href="<?= url('/informasi') ?>" class="hover:text-ink transition-colors">Data Kependudukan</a></li>
                    <li><a href="<?= url('/potensi') ?>" class="hover:text-ink transition-colors">Potensi & UMKM</a></li>
                    <li><a href="<?= url('/kabar') ?>" class="hover:text-ink transition-colors">Kabar Terkini</a></li>
                    <li><a href="<?= url('/galeri') ?>" class="hover:text-ink transition-colors">Galeri Dokumentasi</a></li>
                </ul>
            </div>

            <!-- Kolom 4: Balai Desa & Jam Pelayanan (3 Kolom) -->
            <div class="col-span-1 sm:col-span-1 lg:col-span-3 flex flex-col gap-4">
                <h4 class="font-display text-[15px] font-bold text-ink tracking-tight">Kantor Desa</h4>
                <p class="text-[14px] leading-relaxed text-secondary">
                    <?= e($alamat) ?><br>
                    Kecamatan <?= e($kecamatan) ?><br>
                    Kabupaten <?= e($kabupaten) ?>, <?= e($provinsi) ?> <?= e($kodePos) ?>
                </p>

                <div class="flex flex-col gap-2 pt-2 border-t border-line/60 text-[13px]">
                    <div class="flex flex-col sm:flex-row sm:items-baseline gap-1">
                        <span class="text-tertiary">Pelayanan:</span>
                        <span class="text-ink font-medium"><?= e($jamLayanan) ?></span>
                    </div>
                    <?php if ($telepon !== ''): ?>
                        <div class="flex items-center gap-1.5">
                            <span class="text-tertiary">Telepon:</span>
                            <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $telepon)) ?>" class="text-ink font-medium hover:underline"><?= e($telepon) ?></a>
                        </div>
                    <?php elseif ($email !== ''): ?>
                        <div class="flex items-center gap-1.5 min-w-0">
                            <span class="text-tertiary shrink-0">Surel:</span>
                            <a href="mailto:<?= e($email) ?>" class="text-ink font-medium hover:underline truncate"><?= e($email) ?></a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="pt-2">
                    <a
                        href="<?= url('/admin/masuk') ?>"
                        class="inline-flex items-center gap-2 text-[13px] font-medium text-secondary hover:text-ink transition-colors"
                    >
                        <svg class="w-4 h-4 text-tertiary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Portal Petugas Desa</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Baris Bawah: Hak Cipta & Tautan Regulasi -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-6 pt-2 text-[13px] text-tertiary">
            <p>&copy; <?= date('Y') ?> Pemerintah <?= e($namaDesa) ?>. Hak cipta dilindungi.</p>
            <div class="flex items-center gap-6 sm:gap-8 flex-wrap justify-center">
                <button type="button" onclick="openInfoModal('Syarat Layanan Desa')" class="hover:text-ink transition-colors cursor-pointer">
                    Syarat Layanan
                </button>
                <button type="button" onclick="openInfoModal('Kebijakan Privasi Data')" class="hover:text-ink transition-colors cursor-pointer">
                    Kebijakan Privasi
                </button>
                <button type="button" onclick="openContactModal()" class="hover:text-ink transition-colors cursor-pointer">
                    Hubungi Petugas
                </button>
                <button
                    type="button"
                    onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
                    class="hover:text-ink transition-colors inline-flex items-center gap-1.5 cursor-pointer font-medium"
                    aria-label="Kembali ke atas"
                >
                    <span>Ke Atas</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                </button>
            </div>
        </div>
    </div>
</footer>
