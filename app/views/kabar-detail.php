<?php
/** @var array $berita, $lainnya */
?>

<style>
body.hal-kabar-detail {
  background: var(--mm-kabut);
  color: var(--mm-ink);
}
body.hal-kabar-detail #utama {
  padding-top: 4.75rem !important;
}
.kdt-wrap {
  padding-bottom: clamp(4rem, 8vw, 6.5rem);
}
.kdt-isi {
  color: #14301F;
  font-size: 1.0625rem;
  line-height: 1.85;
  overflow-wrap: anywhere;
}
.kdt-isi img,
.kdt-isi video,
.kdt-isi iframe {
  max-width: 100%;
  height: auto;
}
.kdt-isi table {
  display: block;
  width: 100%;
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}
.kdt-isi pre {
  max-width: 100%;
  overflow-x: auto;
}
.kdt-isi p,
.kdt-isi li,
.kdt-isi blockquote,
.kdt-isi h2,
.kdt-isi h3,
.kdt-isi h4,
.kdt-isi strong,
.kdt-isi span {
  color: #14301F;
}
.kdt-isi p {
  margin-bottom: 1.25rem;
}
.kdt-isi h2,
.kdt-isi h3 {
  font-family: var(--mm-serif);
  margin-top: 1.75rem;
  margin-bottom: .75rem;
}
.kdt-isi ul,
.kdt-isi ol {
  padding-left: 1.35rem;
  margin-bottom: 1.25rem;
}
.kdt-isi ul { list-style: disc; }
.kdt-isi ol { list-style: decimal; }
.kdt-btn {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  min-height: 44px;
  padding: .55rem 1.05rem;
  border-radius: 999px;
  background: var(--mm-kertas);
  border: 1px solid rgba(20, 48, 31, .2);
  color: #14301F;
  font: 600 .82rem/1 var(--mm-sans);
  cursor: pointer;
  transition: all .25s var(--mm-ease);
}
.kdt-btn:hover {
  background: var(--mm-ink);
  border-color: var(--mm-ink);
  color: #fff;
}
.kdt-btn .fill-ink { fill: currentColor; }
.kdt-btn .fill-none { fill: none; }
</style>

<div class="kdt-wrap px-4 sm:px-8 pt-4 sm:pt-6">
    <div class="max-w-4xl mx-auto flex flex-col gap-8">

        <!-- ==================== BREADCRUMB & HEADER ==================== -->
        <article class="flex flex-col gap-7">
            <nav class="flex flex-wrap items-center gap-2 text-[13px] text-[#66796D]" aria-label="Remah roti" data-naik>
                <a href="<?= url('/kabar') ?>" class="text-[#3E5446] hover:text-[#14301F] font-medium transition-colors">Kabar Desa</a>
                <span>/</span>
                <span class="text-[#2E7D4F] font-semibold"><?= e($berita['kategori']) ?></span>
            </nav>

            <header class="flex flex-col gap-4">
                <div class="flex flex-wrap items-center gap-2 text-[12.5px] text-[#2E7D4F] font-semibold uppercase tracking-wider" data-naik>
                    <span><?= e(tanggal_id($berita['terbit_at'], true)) ?></span>
                    <span>&middot;</span>
                    <span>Oleh <?= e($berita['penulis']) ?></span>
                </div>

                <h1 class="mm-serif text-[clamp(1.85rem,4.5vw,3.4rem)] leading-[1.2] text-[#14301F]" data-split>
                    <?= e($berita['judul']) ?>
                </h1>

                <p class="text-[1.05rem] sm:text-[1.15rem] leading-relaxed text-[#3E5446]" data-naik style="--d: 1">
                    <?= e($berita['ringkasan']) ?>
                </p>

                <!-- Action Bar -->
                <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-[#14301F]/12" data-naik style="--d: 2">
                    <button
                        type="button"
                        data-bookmark-btn="<?= e($berita['slug']) ?>"
                        onclick="toggleBookmark('<?= e($berita['slug']) ?>', event)"
                        class="kdt-btn"
                    >
                        <svg class="w-4 h-4 fill-none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                        <span>Simpan Artikel</span>
                    </button>
                    <button
                        type="button"
                        onclick="copyArticleLink()"
                        class="kdt-btn"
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
                <figure class="w-full my-1" data-naik>
                    <div class="mm-foto w-full aspect-[16/9] rounded-[28px] overflow-hidden border border-[#14301F]/12 bg-[#E6ECE0]" data-tirai>
                        <img
                            src="<?= e(media($berita['gambar'])) ?>"
                            alt="<?= e($berita['judul']) ?>"
                            class="w-full h-full object-cover"
                            onerror="this.src='<?= url('assets/img/og.svg') ?>'"
                        >
                        <?= foto_sumber_badge($berita['gambar'], $berita['gambar_kredit'] ?? '') ?>
                    </div>
                </figure>
            <?php endif; ?>

            <!-- Article Body Content -->
            <div class="rounded-[28px] bg-[#FBFCF7] border border-[#14301F]/12 p-6 sm:p-10 kdt-isi" data-naik>
                <?= $berita['isi'] ?>
            </div>

            <!-- Footer Return Link -->
            <div class="pt-4 border-t border-[#14301F]/12 flex items-center justify-between">
                <a
                    href="<?= url('/kabar') ?>"
                    class="mm-btn mm-btn--garis !min-h-[42px] !py-2 !px-5 !text-[13.5px]"
                    data-magnet
                >
                    &larr; Kembali ke Kabar Desa
                </a>
            </div>
        </article>

    </div>
</div>
