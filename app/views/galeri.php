<?php
/** @var array $galeri */
$kategori = [];
foreach ($galeri as $g) {
    $kategori[$g['kategori']] = ($kategori[$g['kategori']] ?? 0) + 1;
}
?>

<div class="w-full px-5 sm:px-8 py-8 sm:py-12">
    <div class="max-w-[1280px] mx-auto flex flex-col gap-10 sm:gap-14">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-8 border-b border-line">
            <div class="max-w-2xl flex flex-col gap-3">
                <h1 class="font-display text-[32px] sm:text-[44px] lg:text-[48px] font-bold tracking-[-0.03em] leading-[1.1] text-ink">
                    Desa dan sekitarnya.
                </h1>
                <p class="text-[16px] sm:text-[17px] leading-relaxed text-secondary">
                    Foto kantor desa dan kecamatan, ditambah foto suasana bertema pertanian, permukiman, dan pesisir
                    Banten. Setiap foto mencantumkan sumbernya; yang bukan berlokasi di desa ini diberi keterangan jelas.
                </p>
            </div>

            <div class="shrink-0 flex flex-col sm:items-end gap-1 pb-1">
                <div class="font-display text-[28px] sm:text-[36px] font-extrabold text-ink leading-none">
                    <?= count($galeri) ?> <span class="text-[15px] font-medium text-secondary">Foto Terbit</span>
                </div>
                <div class="text-[13px] text-tertiary">
                    Dua berlokasi di desa ini
                </div>
            </div>
        </header>

        <!-- ==================== FOTO GRID ==================== -->
        <div class="reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($galeri as $g): ?>
                <figure class="group flex flex-col gap-3">
                    <button
                        class="w-full aspect-[4/3] rounded-2xl overflow-hidden bg-subtle relative border border-line cursor-pointer text-left focus:outline-none focus:ring-2 focus:ring-ink"
                        type="button"
                        data-galeri="<?= e(media($g['gambar'])) ?>"
                        data-alt="<?= e($g['judul'] . '. ' . $g['keterangan']) ?>"
                        data-keterangan="<?= e($g['judul'] . '. ' . $g['keterangan']) ?>"
                        aria-label="Perbesar gambar <?= e($g['judul']) ?>"
                    >
                        <img
                            src="<?= e(media($g['gambar'])) ?>"
                            alt="<?= e($g['judul']) ?>"
                            loading="lazy"
                            class="w-full h-full object-cover photo-zoom"
                            onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'"
                        >
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/25 transition-colors flex items-center justify-center">
                            <span class="w-10 h-10 rounded-full bg-white/90 text-ink opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center shadow-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                            </span>
                        </div>
                    </button>

                    <figcaption class="flex flex-col gap-1.5">
                        <div class="flex items-center gap-2 text-[12px] text-tertiary">
                            <span class="font-semibold text-ink"><?= e($g['kategori']) ?></span>
                        </div>
                        <h3 class="font-display text-[16px] font-bold text-ink leading-snug group-hover:text-secondary transition-colors clamp-1">
                            <?= e($g['judul']) ?>
                        </h3>
                        <p class="text-[13px] leading-relaxed text-secondary clamp-2">
                            <?= e($g['keterangan']) ?>
                        </p>
                        <?php if (($g['kredit'] ?? '') !== ''): ?>
                            <p class="text-[11.5px] leading-snug text-tertiary"><?= e($g['kredit']) ?></p>
                        <?php endif; ?>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>

    </div>
</div>
