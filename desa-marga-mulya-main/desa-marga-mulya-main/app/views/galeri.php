<?php
/** @var array $galeri */
$kategori = [];
foreach ($galeri as $g) {
    $kategori[$g['kategori']] = ($kategori[$g['kategori']] ?? 0) + 1;
}
?>

<div class="w-full px-4 sm:px-8 py-8 sm:py-16">
    <div class="max-w-[1360px] mx-auto flex flex-col gap-12 sm:gap-16">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-10 border-b border-white/10">
            <div class="max-w-3xl flex flex-col gap-4">
                <div class="badge-pill border-emerald-500/30 text-emerald-300 w-fit">
                    Dokumentasi & Arsip Visual
                </div>
                <h1 class="font-display text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                    Galeri Suasana & <span class="text-gradient-emerald">Kegiatan Desa.</span>
                </h1>
                <p class="text-base sm:text-lg text-gray-300 leading-relaxed">
                    Dokumentasi fasilitas desa, dinamika panen persawahan, kebersamaan warga di posyandu, dan keasrian alam pesisir Mauk.
                </p>
            </div>

            <div class="shrink-0 flex lg:flex-col items-start lg:items-end gap-2 glass-panel p-5 rounded-3xl border border-white/10">
                <div class="font-display text-3xl sm:text-4xl font-extrabold text-white">
                    <?= count($galeri) ?> <span class="text-sm font-semibold text-emerald-400">Arsip Foto</span>
                </div>
                <div class="text-xs text-gray-400">
                    Lisensi Terbuka & Bebas Hak Cipta
                </div>
            </div>
        </header>

        <!-- ==================== FOTO GRID (CINEMATIC LIGHTBOX) ==================== -->
        <div class="reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 sm:gap-8">
            <?php foreach ($galeri as $g): ?>
                <figure class="glass-panel glass-panel-hover rounded-3xl overflow-hidden border border-white/10 flex flex-col justify-between group">
                    <button
                        class="w-full aspect-[4/3] overflow-hidden bg-dark-surface relative cursor-pointer text-left focus:outline-none"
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
                            class="w-full h-full object-cover photo-zoom-cinematic"
                            onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'"
                        >
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-colors flex items-center justify-center">
                            <span class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-md text-white opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center scale-90 group-hover:scale-100 shadow-xl border border-white/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                            </span>
                        </div>
                        <span class="absolute top-3.5 left-3.5 badge-pill bg-black/60 border-white/20 text-white text-[10px]">
                            <?= e($g['kategori']) ?>
                        </span>
                    </button>

                    <figcaption class="p-5 sm:p-6 flex flex-col gap-2">
                        <h3 class="font-display text-base font-bold text-white group-hover:text-emerald-400 transition-colors line-clamp-1">
                            <?= e($g['judul']) ?>
                        </h3>
                        <p class="text-xs leading-relaxed text-gray-400 line-clamp-2">
                            <?= e($g['keterangan']) ?>
                        </p>
                        <?php if (($g['kredit'] ?? '') !== ''): ?>
                            <p class="text-[10px] text-gray-500 pt-2 border-t border-white/5 truncate"><?= e($g['kredit']) ?></p>
                        <?php endif; ?>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>

    </div>
</div>
