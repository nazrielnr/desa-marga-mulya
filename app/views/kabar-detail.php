<?php
/** @var array $berita, $lainnya */
?>

<div class="w-full px-5 sm:px-8 py-8 sm:py-12">
    <div class="max-w-[1280px] mx-auto flex flex-col gap-10">

        <!-- ==================== BREADCRUMB & HEADER ==================== -->
        <article class="reveal max-w-4xl mx-auto w-full flex flex-col gap-6">
            <nav class="flex items-center gap-2 text-[13px] text-tertiary" aria-label="Remah roti">
                <a href="<?= url('/kabar') ?>" class="text-secondary hover:text-ink transition-colors font-medium">Kabar Desa</a>
                <span>/</span>
                <span class="text-ink font-semibold"><?= e($berita['kategori']) ?></span>
            </nav>

            <header class="flex flex-col gap-4">
                <div class="flex items-center gap-2 text-[13px] text-secondary">
                    <span><?= e(tanggal_id($berita['terbit_at'], true)) ?></span>
                    <span>&middot;</span>
                    <span>Oleh <strong class="text-ink font-semibold"><?= e($berita['penulis']) ?></strong></span>
                    <span>&middot;</span>
                    <span class="text-ink font-semibold"><?= e($berita['kategori']) ?></span>
                </div>

                <h1 class="font-display text-[30px] sm:text-[42px] lg:text-[46px] font-bold tracking-[-0.03em] leading-[1.12] text-ink">
                    <?= e($berita['judul']) ?>
                </h1>

                <p class="text-[16.5px] sm:text-[18px] leading-relaxed text-secondary font-normal">
                    <?= e($berita['ringkasan']) ?>
                </p>

                <!-- Action Bar: Simpan & Bagikan -->
                <div class="flex items-center gap-3 pt-2">
                    <button
                        type="button"
                        data-bookmark-btn="<?= e($berita['slug']) ?>"
                        onclick="toggleBookmark('<?= e($berita['slug']) ?>', event)"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-line text-[13px] font-medium text-ink hover:bg-subtle transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4 fill-none text-current" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                        <span>Simpan Tulisan</span>
                    </button>
                    <button
                        type="button"
                        onclick="copyArticleLink()"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-line text-[13px] font-medium text-ink hover:bg-subtle transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                        </svg>
                        <span>Bagikan Tautan</span>
                    </button>
                </div>
            </header>

            <!-- Hero Image -->
            <?php if ($berita['gambar'] !== ''): ?>
                <figure class="w-full my-2 flex flex-col gap-2">
                    <div class="w-full aspect-[16/9] rounded-2xl overflow-hidden bg-subtle border border-line">
                        <img
                            src="<?= e(media($berita['gambar'])) ?>"
                            alt="<?= e($berita['judul']) ?>"
                            class="w-full h-full object-cover"
                            onerror="this.src='<?= url('assets/img/og.svg') ?>'"
                        >
                    </div>
                    <?php if (($berita['gambar_kredit'] ?? '') !== ''): ?>
                        <figcaption class="text-[12px] text-tertiary"><?= e($berita['gambar_kredit']) ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endif; ?>

            <!-- Article Body Content -->
            <div class="text-[16.5px] sm:text-[17.5px] leading-[1.8] text-neutral-800 space-y-6 pt-4 border-t border-line/60">
                <?= $berita['isi'] ?>
            </div>

            <?php if (!empty($berita['sumber'])): ?>
                <div class="rounded-2xl border border-line bg-subtle px-5 py-4 flex flex-col gap-1.5">
                    <span class="text-[12px] font-semibold text-ink">Sumber laporan</span>
                    <a href="<?= e($berita['sumber']) ?>" rel="nofollow noopener" target="_blank"
                       class="text-[13px] text-secondary hover:text-ink underline break-words">
                        <?= e(preg_replace('#^https?://#', '', (string) $berita['sumber'])) ?>
                    </a>
                    <span class="text-[12px] text-tertiary">
                        Ditulis ulang dari laporan tersebut. Gambar pada halaman ini adalah foto dokumentasi berlisensi bebas, bukan foto peristiwa.
                    </span>
                </div>
            <?php endif; ?>

            <!-- Footer Return Link -->
            <div class="pt-8 border-t border-line flex items-center justify-between">
                <a
                    href="<?= url('/kabar') ?>"
                    class="inline-flex items-center gap-2 text-[14px] font-semibold text-ink hover:underline"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali ke semua kabar desa</span>
                </a>
            </div>
        </article>

        <!-- ==================== KABAR TERKAIT / LAINNYA ==================== -->
        <?php if (!empty($lainnya)): ?>
            <section class="reveal max-w-4xl mx-auto w-full pt-10 border-t border-line">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-display text-[22px] font-bold text-ink">
                        Kabar lainnya dari balai desa
                    </h3>
                    <a href="<?= url('/kabar') ?>" class="text-[13px] font-medium text-secondary hover:text-ink">
                        Lihat arsip lengkap &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <?php foreach ($lainnya as $l): ?>
                        <article class="group flex flex-col gap-2 cursor-pointer" onclick="window.location.href='<?= url('/kabar/' . $l['slug']) ?>'">
                            <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-subtle mb-1">
                                <img
                                    src="<?= e(media($l['gambar'])) ?>"
                                    alt="<?= e($l['judul']) ?>"
                                    loading="lazy"
                                    class="w-full h-full object-cover photo-zoom"
                                    onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'"
                                >
                            </div>
                            <div class="text-[12px] text-tertiary">
                                <span><?= e(tanggal_id($l['terbit_at'])) ?></span>
                            </div>
                            <h4 class="font-display text-[15px] font-semibold text-ink group-hover:text-secondary transition-colors clamp-2">
                                <?= e($l['judul']) ?>
                            </h4>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

    </div>
</div>
