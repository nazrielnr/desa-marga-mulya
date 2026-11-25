<?php
/** @var array $daftar, $kategoriAda */
/** @var string|null $kategori */
/** @var int $halaman, $totalHalaman, $total */
$dasar = url('/kabar');
$tautan = static function (int $nomor) use ($kategori): string {
    $q = [];
    if ($kategori !== null) {
        $q['kategori'] = $kategori;
    }
    if ($nomor > 1) {
        $q['halaman'] = $nomor;
    }
    return url('/kabar') . ($q ? '?' . http_build_query($q) : '');
};
?>

<div class="w-full px-4 sm:px-8 py-8 sm:py-16">
    <div class="max-w-[1360px] mx-auto flex flex-col gap-12 sm:gap-16">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-10 border-b border-white/10">
            <div class="max-w-3xl flex flex-col gap-4">
                <div class="badge-pill border-emerald-500/30 text-emerald-300 w-fit">
                    Kanal Berita & Pengumuman Resmi
                </div>
                <h1 class="font-display text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                    Kabar & Aktivitas <span class="text-gradient-emerald">Balai Desa.</span>
                </h1>
                <p class="text-base sm:text-lg text-gray-300 leading-relaxed">
                    Dokumentasi kegiatan pembangunan, hasil musyawarah mufakat warga, penyaluran bansos, serta agenda peringatan hari besar di Desa Marga Mulya.
                </p>
            </div>

            <div class="shrink-0 flex lg:flex-col items-start lg:items-end gap-2 glass-panel p-5 rounded-3xl border border-white/10">
                <div class="font-display text-3xl sm:text-4xl font-extrabold text-white">
                    <?= e(angka($total)) ?> <span class="text-sm font-semibold text-emerald-400">Artikel Terbit</span>
                </div>
                <div class="text-xs text-gray-400">
                    <?= count($kategoriAda) ?> Topik Pembahasan
                </div>
            </div>
        </header>

        <!-- ==================== KATEGORI FILTER TABS ==================== -->
        <nav class="reveal flex items-center gap-3 overflow-x-auto no-scrollbar pb-3" aria-label="Saring menurut kategori">
            <a
                href="<?= e($dasar) ?>"
                class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap <?= $kategori === null ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/30' : 'glass-panel text-gray-300 hover:text-white hover:bg-white/10 border border-white/10' ?>"
            >
                Semua Topik (<?= e(angka($total)) ?>)
            </a>
            <?php foreach ($kategoriAda as $k): ?>
                <a
                    href="<?= e($dasar . '?kategori=' . urlencode($k['kategori'])) ?>"
                    class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all whitespace-nowrap <?= $kategori === $k['kategori'] ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/30' : 'glass-panel text-gray-300 hover:text-white hover:bg-white/10 border border-white/10' ?>"
                >
                    <?= e($k['kategori']) ?> (<?= e($k['jumlah']) ?>)
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- ==================== KABAR GRID ==================== -->
        <?php if ($daftar === []): ?>
            <div class="reveal glass-panel rounded-3xl p-12 text-center flex flex-col items-center gap-4 border border-white/10">
                <p class="font-display text-2xl font-bold text-white">Belum ada tulisan pada kategori ini</p>
                <p class="text-sm text-gray-400 max-w-md">Kembali ke arsip utama untuk membaca artikel dan berita desa lainnya.</p>
                <a href="<?= e($dasar) ?>" class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2.5 rounded-full text-xs font-semibold transition-all">
                    Lihat Semua Kabar Desa
                </a>
            </div>
        <?php else: ?>
            <div class="reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($daftar as $b): ?>
                    <article
                        onclick="openArticleModal('<?= e($b['slug']) ?>', <?= htmlspecialchars(json_encode($b['judul']), ENT_QUOTES) ?>, '<?= e($b['kategori']) ?>', '<?= e(tanggal_id($b['terbit_at'])) ?> · <?= e($b['penulis']) ?>', <?= htmlspecialchars(json_encode($b['ringkasan']), ENT_QUOTES) ?>, '<?= e(media($b['gambar'])) ?>')"
                        class="glass-panel glass-panel-hover rounded-3xl overflow-hidden border border-white/10 flex flex-col cursor-pointer group"
                    >
                        <div class="relative w-full aspect-[16/10] overflow-hidden bg-dark-surface">
                            <img
                                src="<?= e(media($b['gambar'])) ?>"
                                alt="<?= e($b['judul']) ?>"
                                loading="lazy"
                                class="w-full h-full object-cover photo-zoom-cinematic"
                                onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'"
                            >
                            <span class="absolute top-3.5 left-3.5 badge-pill bg-black/60 border-white/20 text-white text-[10px]">
                                <?= e($b['kategori']) ?>
                            </span>
                            <button
                                type="button"
                                data-bookmark-btn="<?= e($b['slug']) ?>"
                                onclick="toggleBookmark('<?= e($b['slug']) ?>', event)"
                                aria-label="Simpan artikel"
                                class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-black/60 hover:bg-emerald-600 text-white flex items-center justify-center transition-all cursor-pointer backdrop-blur-md border border-white/20"
                            >
                                <svg class="w-4 h-4 fill-none text-current" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                            </button>
                        </div>

                        <div class="p-6 sm:p-7 flex flex-col flex-grow justify-between gap-4">
                            <div>
                                <div class="text-[11px] text-gray-400 mb-2">
                                    <?= e(tanggal_id($b['terbit_at'])) ?> · Oleh <?= e($b['penulis']) ?>
                                </div>
                                <h2 class="font-display text-lg sm:text-xl font-bold text-white group-hover:text-emerald-400 transition-colors line-clamp-2 leading-snug">
                                    <?= e($b['judul']) ?>
                                </h2>
                                <p class="text-xs sm:text-sm text-gray-400 line-clamp-2 mt-2 leading-relaxed">
                                    <?= e($b['ringkasan']) ?>
                                </p>
                            </div>

                            <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs font-semibold text-emerald-400">
                                <span>Baca Selengkapnya</span>
                                <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Paginasi -->
            <?php if ($totalHalaman > 1): ?>
                <nav class="flex items-center justify-center gap-2 pt-8" aria-label="Navigasi halaman">
                    <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>
                        <a
                            href="<?= e($tautan($i)) ?>"
                            class="w-10 h-10 rounded-2xl flex items-center justify-center text-xs font-semibold transition-all <?= $i === $halaman ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/30' : 'glass-panel text-gray-300 hover:text-white border border-white/10' ?>"
                        >
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>

    </div>
</div>
