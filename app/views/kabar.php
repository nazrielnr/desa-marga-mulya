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

<div class="w-full px-5 sm:px-8 py-8 sm:py-12">
    <div class="max-w-[1280px] mx-auto flex flex-col gap-10 sm:gap-14">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-8 border-b border-line">
            <div class="max-w-2xl flex flex-col gap-3">
                <h1 class="font-display text-[32px] sm:text-[44px] lg:text-[48px] font-bold tracking-[-0.03em] leading-[1.1] text-ink">
                    Kabar dari balai desa.
                </h1>
                <p class="text-[16px] sm:text-[17px] leading-relaxed text-secondary">
                    Catatan kegiatan, hasil musyawarah, penyaluran bantuan, dan pengumuman pelayanan masyarakat Marga Mulya.
                </p>
            </div>

            <div class="shrink-0 flex flex-col sm:items-end gap-1 pb-1">
                <div class="font-display text-[28px] sm:text-[36px] font-extrabold text-ink leading-none">
                    <?= e(angka($total)) ?> <span class="text-[15px] font-medium text-secondary">Tulisan</span>
                </div>
                <div class="text-[13px] text-tertiary">
                    <?= count($kategoriAda) ?> kategori topik berita
                </div>
            </div>
        </header>

        <!-- ==================== KATEGORI FILTER TABS ==================== -->
        <nav class="reveal flex items-center gap-6 overflow-x-auto no-scrollbar pb-3 border-b border-line" aria-label="Saring menurut kategori">
            <a
                href="<?= e($dasar) ?>"
                class="pb-2 text-[14px] whitespace-nowrap transition-colors border-b-2 <?= $kategori === null ? 'border-ink text-ink font-semibold' : 'border-transparent text-tertiary hover:text-ink font-medium' ?>"
            >
                Semua Kategori (<?= e(angka($total)) ?>)
            </a>
            <?php foreach ($kategoriAda as $k): ?>
                <a
                    href="<?= e($dasar . '?kategori=' . urlencode($k['kategori'])) ?>"
                    class="pb-2 text-[14px] whitespace-nowrap transition-colors border-b-2 <?= $kategori === $k['kategori'] ? 'border-ink text-ink font-semibold' : 'border-transparent text-tertiary hover:text-ink font-medium' ?>"
                >
                    <?= e($k['kategori']) ?> (<?= e($k['jumlah']) ?>)
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- ==================== KABAR GRID ==================== -->
        <?php if ($daftar === []): ?>
            <div class="reveal bg-subtle rounded-2xl p-12 text-center flex flex-col items-center gap-3 border border-line">
                <p class="font-display text-[20px] font-bold text-ink">Belum ada tulisan pada kategori ini</p>
                <p class="text-[14px] text-secondary max-w-md">Kembali ke daftar seluruh kabar untuk membaca berita dan arsip lainnya.</p>
                <a href="<?= e($dasar) ?>" class="mt-2 bg-ink text-white px-5 py-2.5 rounded-xl text-[13px] font-medium hover:bg-neutral-800 transition-colors">
                    Lihat semua kabar desa
                </a>
            </div>
        <?php else: ?>
            <div class="reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
                <?php foreach ($daftar as $b): ?>
                    <article
                        onclick="openArticleModal('<?= e($b['slug']) ?>', <?= htmlspecialchars(json_encode($b['judul']), ENT_QUOTES) ?>, '<?= e($b['kategori']) ?>', '<?= e(tanggal_id($b['terbit_at'])) ?> · <?= e($b['penulis']) ?>', <?= htmlspecialchars(json_encode($b['ringkasan']), ENT_QUOTES) ?>, '<?= e(media($b['gambar'])) ?>')"
                        class="group flex flex-col cursor-pointer"
                    >
                        <div class="relative w-full aspect-[16/10] rounded-2xl overflow-hidden bg-subtle mb-4">
                            <img
                                src="<?= e(media($b['gambar'])) ?>"
                                alt="<?= e($b['judul']) ?>"
                                loading="lazy"
                                class="w-full h-full object-cover photo-zoom"
                                onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'"
                            >
                            <button
                                type="button"
                                data-bookmark-btn="<?= e($b['slug']) ?>"
                                onclick="toggleBookmark('<?= e($b['slug']) ?>', event)"
                                aria-label="Simpan artikel"
                                class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-ink flex items-center justify-center shadow-sm opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity cursor-pointer"
                            >
                                <svg class="w-4 h-4 fill-none text-current" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                            </button>
                        </div>

                        <div class="flex flex-col gap-2">
                            <div class="flex items-center gap-2 text-[13px] text-tertiary">
                                <span class="font-semibold text-ink"><?= e($b['kategori']) ?></span>
                                <span>&middot;</span>
                                <span><?= e(tanggal_id($b['terbit_at'])) ?></span>
                                <span>&middot;</span>
                                <span><?= e($b['penulis']) ?></span>
                            </div>
                            <h2 class="font-display text-[20px] font-bold tracking-[-0.02em] leading-[1.25] text-ink group-hover:text-secondary transition-colors clamp-2">
                                <a href="<?= url('/kabar/' . $b['slug']) ?>" onclick="event.stopPropagation()">
                                    <?= e($b['judul']) ?>
                                </a>
                            </h2>
                            <p class="text-[14.5px] leading-relaxed text-secondary clamp-2">
                                <?= e(potong($b['ringkasan'], 180)) ?>
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- ==================== PAGINASI ==================== -->
            <?php if ($totalHalaman > 1): ?>
                <nav class="reveal mt-12 flex justify-center items-center gap-2" aria-label="Halaman kabar">
                    <?php if ($halaman > 1): ?>
                        <a href="<?= e($tautan($halaman - 1)) ?>" class="w-10 h-10 rounded-full border border-line flex items-center justify-center text-ink hover:bg-subtle transition-colors" aria-label="Halaman sebelumnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>
                        <a
                            href="<?= e($tautan($i)) ?>"
                            class="w-10 h-10 rounded-full flex items-center justify-center text-[14px] font-medium transition-colors <?= $i === $halaman ? 'bg-ink text-white font-bold' : 'border border-line text-secondary hover:text-ink hover:bg-subtle' ?>"
                            <?= $i === $halaman ? 'aria-current="page"' : '' ?>
                        >
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($halaman < $totalHalaman): ?>
                        <a href="<?= e($tautan($halaman + 1)) ?>" class="w-10 h-10 rounded-full border border-line flex items-center justify-center text-ink hover:bg-subtle transition-colors" aria-label="Halaman berikutnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>

    </div>
</div>
