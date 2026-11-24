<?php
/** @var array $potensi, $umkm */
$kategoriUmkm = array_values(array_unique(array_column($umkm, 'kategori')));
?>

<div class="w-full px-5 sm:px-8 py-8 sm:py-12">
    <div class="max-w-[1280px] mx-auto flex flex-col gap-12 sm:gap-16">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-8 border-b border-line">
            <div class="max-w-2xl flex flex-col gap-3">
                <h1 class="font-display text-[32px] sm:text-[44px] lg:text-[48px] font-bold tracking-[-0.03em] leading-[1.1] text-ink">
                    Tanah, bambu, dan hasil olahan warga.
                </h1>
                <p class="text-[16px] sm:text-[17px] leading-relaxed text-secondary">
                    Pertanian menjadi tulang punggung penghidupan desa, didukung kerajinan anyaman bambu dan aneka olahan pangan UMKM yang menambah pendapatan keluarga warga di luar musim panen.
                </p>
            </div>

            <div class="shrink-0 flex flex-col sm:items-end gap-1 pb-1">
                <div class="font-display text-[28px] sm:text-[36px] font-extrabold text-ink leading-none">
                    <?= count($potensi) ?> <span class="text-[15px] font-medium text-secondary">Komoditas</span>
                </div>
                <div class="text-[13px] text-tertiary">
                    <?= count($umkm) ?> UMKM terdaftar
                </div>
            </div>
        </header>

        <!-- ==================== 1. KOMODITAS & POTENSI UNGGULAN ==================== -->
        <section class="reveal flex flex-col gap-8" aria-labelledby="judul-potensi">
            <div>
                <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink leading-tight" id="judul-potensi">
                    Komoditas Utama
                </h2>
                <p class="text-[14.5px] text-secondary mt-1">
                    Komoditas pertanian, perkebunan, dan kerajinan yang menjadi dasar perekonomian Marga Mulya.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php foreach ($potensi as $p): ?>
                    <article class="bg-white border border-line rounded-2xl p-5 sm:p-6 hover:shadow-md transition-all flex flex-col sm:flex-row gap-5 items-start">
                        <div class="w-full sm:w-44 aspect-[4/3] sm:aspect-square rounded-xl overflow-hidden bg-subtle shrink-0">
                            <img
                                src="<?= e(media($p['gambar'])) ?>"
                                alt="<?= e($p['nama']) ?>"
                                loading="lazy"
                                class="w-full h-full object-cover photo-zoom"
                                onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'"
                            >
                        </div>
                        <div class="flex-1 min-w-0 flex flex-col justify-between h-full gap-3">
                            <div class="flex flex-col gap-1">
                                <span class="text-[12px] font-semibold text-secondary">
                                    <?= e($p['kategori']) ?>
                                </span>
                                <h3 class="font-display text-[20px] font-bold text-ink mt-0.5">
                                    <?= e($p['nama']) ?>
                                </h3>
                                <div class="font-display text-[24px] font-extrabold text-ink my-0.5">
                                    <?= e($p['angka']) ?> <span class="text-[13px] font-medium text-tertiary"><?= e($p['satuan']) ?></span>
                                </div>
                                <p class="text-[14px] leading-relaxed text-secondary clamp-3">
                                    <?= e($p['deskripsi']) ?>
                                </p>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- ==================== 2. DIREKTORI UMKM WARGA ==================== -->
        <section class="reveal flex flex-col gap-8 pt-8 border-t border-line" aria-labelledby="judul-umkm">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink leading-tight" id="judul-umkm">
                        Direktori UMKM Desa
                    </h2>
                    <p class="text-[14.5px] text-secondary mt-1">
                        Produk pangan, kerajinan tangan, dan jasa rumahan yang menerima pemesanan langsung dari warga.
                    </p>
                </div>
            </div>

            <!-- Grid UMKM Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($umkm as $u): ?>
                    <article class="bg-white border border-line rounded-2xl p-6 hover:border-ink hover:shadow-sm transition-all flex flex-col justify-between gap-5">
                        <div class="flex flex-col gap-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[12px] font-semibold text-secondary">
                                    <?= e($u['kategori']) ?>
                                </span>
                                <?php if ($u['unggulan']): ?>
                                    <span class="text-[11px] font-semibold text-ink bg-subtle border border-line px-2 py-0.5 rounded-md">
                                        Unggulan
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h3 class="font-display text-[18px] font-bold text-ink leading-snug">
                                <?= e($u['nama']) ?>
                            </h3>

                            <p class="text-[12.5px] text-tertiary">
                                <?= e($u['pemilik']) ?> · <?= e($u['alamat']) ?>
                            </p>

                            <p class="text-[14px] leading-relaxed text-secondary clamp-3">
                                <?= e($u['deskripsi']) ?>
                            </p>
                        </div>

                        <div class="pt-4 border-t border-line flex items-center justify-between gap-3 mt-auto">
                            <div>
                                <div class="text-[11px] text-tertiary">Estimasi Harga</div>
                                <div class="font-display text-[15px] font-bold text-ink whitespace-nowrap">
                                    <?= e(str_replace('–', '-', $u['harga'])) ?>
                                </div>
                            </div>

                            <?php if ($u['kontak'] !== ''): ?>
                                <a
                                    href="https://wa.me/<?= e($u['kontak']) ?>?text=Halo%20<?= urlencode($u['nama']) ?>,%20saya%20tertarik%20dengan%20produk%20Anda%20melalui%20situs%20Desa%20Marga%20Mulya"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 bg-ink text-white hover:bg-neutral-800 px-3.5 py-2 rounded-xl text-[12px] font-medium transition-colors shrink-0"
                                >
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                    <span>Pesan WA</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- ==================== 3. AJAKAN PENDAFTARAN UMKM ==================== -->
        <section class="reveal bg-subtle border border-line rounded-2xl p-6 sm:p-10 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex flex-col gap-2 max-w-xl text-center sm:text-left">
                <h3 class="font-display text-[20px] sm:text-[24px] font-bold text-ink">
                    Miliki usaha di Marga Mulya dan ingin terdaftar di sini?
                </h3>
                <p class="text-[14.5px] text-secondary leading-relaxed">
                    Pemerintah desa memfasilitasi promosi produk lokal warga secara cuma-cuma. Hubungi pengelola data desa untuk mendaftarkan usaha Anda.
                </p>
            </div>
            <button
                type="button"
                onclick="openContactModal()"
                class="bg-ink hover:bg-neutral-800 text-white rounded-xl px-6 py-3 text-[14px] font-medium transition-colors shrink-0 cursor-pointer"
            >
                Daftarkan Usaha Saya
            </button>
        </section>

    </div>
</div>
