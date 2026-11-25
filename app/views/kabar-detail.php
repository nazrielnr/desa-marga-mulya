<?php
/** @var array $berita, $lainnya */
?>

<div class="w-full px-4 sm:px-8 py-8 sm:py-16">
    <div class="max-w-[1360px] mx-auto flex flex-col gap-10">

        <!-- ==================== BREADCRUMB & HEADER ==================== -->
        <article class="reveal max-w-4xl mx-auto w-full flex flex-col gap-8">
            <nav class="flex items-center gap-2 text-xs text-gray-400" aria-label="Remah roti">
                <a href="<?= url('/kabar') ?>" class="hover:text-white transition-colors">Kabar Desa</a>
                <span>/</span>
                <span class="text-emerald-400 font-semibold"><?= e($berita['kategori']) ?></span>
            </nav>

            <header class="flex flex-col gap-4">
                <div class="flex items-center gap-2 text-xs text-emerald-400 font-semibold uppercase tracking-wider">
                    <span><?= e(tanggal_id($berita['terbit_at'], true)) ?></span>
                    <span>&middot;</span>
                    <span>Oleh <?= e($berita['penulis']) ?></span>
                </div>

                <h1 class="font-display text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight">
                    <?= e($berita['judul']) ?>
                </h1>

                <p class="text-base sm:text-lg leading-relaxed text-gray-300 font-normal">
                    <?= e($berita['ringkasan']) ?>
                </p>

                <!-- Action Bar -->
                <div class="flex items-center gap-3 pt-4 border-t border-white/10">
                    <button
                        type="button"
                        data-bookmark-btn="<?= e($berita['slug']) ?>"
                        onclick="toggleBookmark('<?= e($berita['slug']) ?>', event)"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel border border-white/15 text-xs font-semibold text-white hover:bg-white/10 transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4 fill-none text-current" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                        <span>Simpan Artikel</span>
                    </button>
                    <button
                        type="button"
                        onclick="copyArticleLink()"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel border border-white/15 text-xs font-semibold text-white hover:bg-white/10 transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                        </svg>
                        <span>Bagikan Berita</span>
                    </button>
                </div>
            </header>

            <!-- Hero Image -->
            <?php if ($berita['gambar'] !== ''): ?>
                <figure class="w-full my-4 flex flex-col gap-2">
                    <div class="w-full aspect-[16/9] rounded-3xl overflow-hidden glass-panel border border-white/10">
                        <img
                            src="<?= e(media($berita['gambar'])) ?>"
                            alt="<?= e($berita['judul']) ?>"
                            class="w-full h-full object-cover"
                            onerror="this.src='<?= url('assets/img/og.svg') ?>'"
                        >
                    </div>
                    <?php if (($berita['gambar_kredit'] ?? '') !== ''): ?>
                        <figcaption class="text-xs text-gray-500 text-center"><?= e($berita['gambar_kredit']) ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endif; ?>

            <!-- Article Body Content -->
            <div class="text-base sm:text-lg leading-[1.8] text-gray-200 space-y-6 pt-6 border-t border-white/10">
                <?= $berita['isi'] ?>
            </div>

            <!-- Footer Return Link -->
            <div class="pt-10 border-t border-white/10 flex items-center justify-between">
                <a
                    href="<?= url('/kabar') ?>"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-400 hover:text-emerald-300"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali ke Kabar Desa</span>
                </a>
            </div>
        </article>

    </div>
</div>
