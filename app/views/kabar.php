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

$estimasiBaca = static function (string $teks): int {
    $kata = str_word_count(strip_tags($teks));
    return max(1, (int) ceil($kata / 160));
};

$coverStory   = ($halaman === 1 && count($daftar) > 0) ? $daftar[0] : null;
$sideStories  = $coverStory !== null ? array_slice($daftar, 1, 3) : [];
$listStories  = $coverStory !== null ? array_slice($daftar, 4) : $daftar;
$totalSemua   = array_sum(array_map(static fn ($k) => (int) ($k['jumlah'] ?? 0), $kategoriAda));
?>

<style>
/* Gaya Editorial Warta Desa — berbeda layout dari halaman lain, tetap selaras palet & font */
body.hal-kabar {
  background: var(--mm-kabut);
  color: var(--mm-ink);
}
body.hal-kabar #utama {
  padding-top: 6.5rem !important;
}
.wrt-wrap {
  padding-bottom: clamp(4rem, 8vw, 6.5rem);
}
.wrt-masthead {
  padding-top: 1rem;
  padding-bottom: 1.25rem;
}
.wrt-meta-bar {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: .75rem 1.5rem;
  padding-block: .8rem;
  border-top: 2px solid var(--mm-ink);
  border-bottom: 1px solid rgba(20, 48, 31, .2);
  font-size: .8rem;
  font-weight: 600;
  letter-spacing: .04em;
  text-transform: uppercase;
  color: var(--mm-ink2);
}
.wrt-ticker {
  background: var(--mm-ink);
  color: #fff;
  padding: .9rem 1.75rem;
  border-radius: 999px;
}
.wrt-ticker__viewport {
  overflow: hidden;
  -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 28px, #000 calc(100% - 28px), transparent 100%);
  mask-image: linear-gradient(90deg, transparent 0%, #000 28px, #000 calc(100% - 28px), transparent 100%);
}
.wrt-ticker__track {
  display: flex;
  width: max-content;
  gap: 0;
  will-change: transform;
}
.wrt-ticker__item {
  display: inline-flex;
  align-items: center;
  gap: .55rem;
  padding-right: 2.75rem;
  color: rgba(255, 255, 255, .92);
  font-size: .72rem;
  line-height: 1.2;
  font-weight: 500;
  text-decoration: none;
  white-space: nowrap;
  transition: color .2s;
}
.wrt-ticker__item:hover {
  color: var(--mm-gabah);
}
.wrt-ticker__dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--mm-gabah);
  flex-shrink: 0;
}

/* Cover Story Full-Bleed */
.wrt-cover {
  position: relative;
  border-radius: 30px;
  overflow: hidden;
  min-height: 430px;
  background: #14301F;
  display: flex;
  align-items: flex-end;
  box-shadow: 0 28px 56px -30px rgba(20, 48, 31, .45);
}
.wrt-cover__img {
  position: absolute;
  inset: 0;
}
.wrt-cover__img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform .9s var(--mm-ease);
}
.wrt-cover:hover .wrt-cover__img img {
  transform: scale(1.05);
}
.wrt-cover__shade {
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(10, 26, 17, .12) 0%, rgba(10, 26, 17, .48) 45%, rgba(10, 26, 17, .94) 100%);
  pointer-events: none;
}
.wrt-cover__isi {
  position: relative;
  z-index: 2;
  padding: clamp(1.5rem, 3.5vw, 2.5rem);
  padding-bottom: clamp(2.6rem, 4.2vw, 3rem);
  width: 100%;
  pointer-events: none;
}
.wrt-cover__isi a {
  pointer-events: auto;
}
.wrt-cover__judul,
.wrt-cover__judul a {
  color: #FFFFFF !important;
}
.wrt-cover__judul a:hover {
  color: var(--mm-gabah) !important;
}

/* Side Stack Stories (Majalah Editorial) */
.wrt-side-item {
  display: grid;
  grid-template-columns: 112px 1fr;
  gap: 1rem;
  align-items: center;
  padding: 1rem;
  border-radius: 22px;
  background: var(--mm-kertas);
  border: 1px solid var(--mm-garis);
  transition: transform .35s var(--mm-ease), border-color .25s, box-shadow .35s var(--mm-ease);
}
.wrt-side-item:hover {
  transform: translateX(6px);
  border-color: rgba(20, 48, 31, .3);
  box-shadow: 0 14px 30px -22px rgba(20, 48, 31, .3);
}
.wrt-side-thumb {
  width: 112px;
  height: 92px;
  border-radius: 16px;
  overflow: hidden;
  background: #E6ECE0;
}
@media (max-width: 480px) {
  .wrt-side-item {
    grid-template-columns: 84px 1fr;
    gap: .75rem;
    padding: .8rem;
  }
  .wrt-side-thumb {
    width: 84px;
    height: 84px;
  }
}
.no-scrollbar {
  scrollbar-width: none;
  -ms-overflow-style: none;
}
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.wrt-side-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform .6s var(--mm-ease);
}
.wrt-side-item:hover .wrt-side-thumb img {
  transform: scale(1.08);
}

/* Horizontal Editorial List Rows (Bukan Grid 3 Kolom Biasa) */
.wrt-row {
  display: grid;
  grid-template-columns: 1fr;
  gap: 1.25rem;
  padding: 1.5rem 0;
  border-bottom: 1px solid rgba(20, 48, 31, .14);
  align-items: center;
  transition: background-color .25s;
}
@media (min-width: 768px) {
  .wrt-row {
    grid-template-columns: 72px 240px 1fr auto;
    gap: 1.75rem;
    padding: 1.75rem 1rem;
    border-radius: 24px;
    border-bottom: 1px solid rgba(20, 48, 31, .12);
  }
  .wrt-row:hover {
    background: var(--mm-kertas);
  }
}
.wrt-row__no {
  font-family: var(--mm-serif);
  font-size: 2rem;
  line-height: 1;
  color: rgba(20, 48, 31, .24);
}
.wrt-row:hover .wrt-row__no {
  color: var(--mm-padi);
}
.wrt-row__foto {
  aspect-ratio: 16 / 10;
  border-radius: 18px;
  overflow: hidden;
  background: #E6ECE0;
  position: relative;
}
.wrt-row__foto img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform .7s var(--mm-ease);
}
.wrt-row:hover .wrt-row__foto img {
  transform: scale(1.06);
}

.wrt-chip {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  padding: .5rem 1rem;
  border-radius: 999px;
  background: transparent;
  border: 1px solid rgba(20, 48, 31, .2);
  color: var(--mm-ink2);
  font: 600 .82rem/1 var(--mm-sans);
  text-decoration: none;
  white-space: nowrap;
  cursor: pointer;
  transition: all .25s var(--mm-ease);
}
.wrt-chip:hover {
  border-color: var(--mm-ink);
  color: var(--mm-ink);
}
.wrt-chip.is-aktif {
  background: var(--mm-ink);
  border-color: var(--mm-ink);
  color: #fff;
}
.wrt-simpan {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: rgba(251, 252, 247, .92);
  color: var(--mm-ink);
  border: 1px solid rgba(20, 48, 31, .15);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: transform .25s var(--mm-pegas), background-color .2s;
}
.wrt-simpan:hover {
  transform: scale(1.1);
  background: var(--mm-gabah);
}
.wrt-simpan .fill-ink { fill: var(--mm-ink); }
.wrt-simpan .fill-none { fill: none; }
</style>

<div class="wrt-wrap">

    <!-- ==================== 1. MASTHEAD SURAT KABAR DESA ==================== -->
    <header class="wrt-masthead">
        <div class="mm-wadah flex flex-col gap-5">
            <div class="wrt-meta-bar" data-naik>
                <span>Warta Resmi · Pemerintah Desa Marga Mulya</span>
                <span class="hidden sm:inline">Kecamatan Mauk · Kabupaten Tangerang</span>
                <span><?= e(angka($total)) ?> Tulisan Terbit · <?= count($kategoriAda) ?> Topik</span>
            </div>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 py-2">
                <h1 class="mm-serif text-[clamp(2.5rem,6vw,4.75rem)] leading-[1.12] text-[#14301F]" data-split>
                    Kabar Marga Mulya.
                </h1>
                <div class="flex flex-wrap items-center gap-2.5" data-naik style="--d: 1">
                    <button type="button" onclick="openSearchModal()" class="mm-btn mm-btn--gelap !min-h-[42px] !py-2 !px-4 !text-[13.5px]" data-magnet>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5"/><path stroke-linecap="round" d="M20 20l-4.2-4.2"/></svg>
                        Cari Berita
                    </button>
                    <a href="<?= url('/informasi#agenda') ?>" class="mm-btn mm-btn--garis !min-h-[42px] !py-2 !px-4 !text-[13.5px]" data-magnet>
                        Agenda Desa
                    </a>
                </div>
            </div>

            <!-- Ticker Berita Berjalan -->
            <?php if (count($daftar) > 1): ?>
                <div class="wrt-ticker" aria-label="Berita terbaru berjalan" data-naik style="--d: 2">
                    <div class="wrt-ticker__viewport">
                        <div class="wrt-ticker__track">
                            <?php foreach (range(0, 1) as $ulang): ?>
                                <?php foreach ($daftar as $item): ?>
                                    <a href="<?= url('/kabar/' . $item['slug']) ?>" class="wrt-ticker__item"<?= $ulang === 1 ? ' tabindex="-1" aria-hidden="true"' : '' ?>>
                                        <i class="wrt-ticker__dot" aria-hidden="true"></i>
                                        <span class="text-[#F2B544] font-semibold"><?= e($item['kategori']) ?>:</span>
                                        <span><?= e($item['judul']) ?></span>
                                    </a>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Filter Topik Inline -->
            <nav class="flex flex-wrap items-center gap-2 pt-1 pb-1" aria-label="Saring menurut kategori">
                <a href="<?= e($dasar) ?>" class="wrt-chip <?= $kategori === null ? 'is-aktif' : '' ?>">
                    Semua (<?= e(angka($totalSemua > 0 ? $totalSemua : $total)) ?>)
                </a>
                <?php foreach ($kategoriAda as $k): ?>
                    <a href="<?= e($dasar . '?kategori=' . urlencode($k['kategori'])) ?>" class="wrt-chip <?= $kategori === $k['kategori'] ? 'is-aktif' : '' ?>">
                        <?= e($k['kategori']) ?> (<?= e($k['jumlah']) ?>)
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <!-- ==================== 2. BENTO EDITORIAL SPREAD (COVER + SIDEBAR STACK) ==================== -->
    <?php if ($daftar === []): ?>
        <section class="mm-wadah py-12">
            <div class="rounded-[28px] bg-[#FBFCF7] border border-[#14301F]/15 p-12 text-center flex flex-col items-center gap-3">
                <p class="mm-serif text-[1.5rem] text-[#14301F]">Belum ada tulisan pada kategori ini</p>
                <p class="text-[14px] text-[#3E5446]">Silakan kembali ke semua topik untuk membaca kabar desa lainnya.</p>
                <a href="<?= e($dasar) ?>" class="mm-btn mm-btn--gelap mt-2">Lihat Semua Kabar</a>
            </div>
        </section>
    <?php else: ?>

        <?php if ($coverStory !== null): ?>
        <section class="mm-wadah pb-8" aria-label="Berita utama">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <!-- Kolom Kiri (7/12): Full-Bleed Cover Story -->
                <article class="lg:col-span-7 wrt-cover group" data-naik>
                    <a href="<?= url('/kabar/' . $coverStory['slug']) ?>" class="wrt-cover__img" aria-label="<?= e($coverStory['judul']) ?>">
                        <div class="mm-foto w-full h-full" data-tirai>
                            <img src="<?= e(media($coverStory['gambar'])) ?>" alt="<?= e($coverStory['judul']) ?>" onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'">
                        </div>
                    </a>
                    <div class="wrt-cover__shade"></div>
                    <?= foto_sumber_badge($coverStory['gambar'], $coverStory['gambar_kredit'] ?? '', 'mm-sumber-foto--utama') ?>

                    <button
                        type="button"
                        class="wrt-simpan absolute top-5 right-5 z-10"
                        data-bookmark-btn="<?= e($coverStory['slug']) ?>"
                        onclick="toggleBookmark('<?= e($coverStory['slug']) ?>', event)"
                        aria-label="Simpan artikel"
                    >
                        <svg class="w-4 h-4 fill-none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                    </button>

                    <div class="wrt-cover__isi flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-2 text-[12px] text-white/85">
                            <span class="px-3 py-1 rounded-full bg-[#F2B544] text-[#14301F] font-bold"><?= e($coverStory['kategori']) ?></span>
                            <span><?= e(tanggal_id($coverStory['terbit_at'])) ?></span>
                            <span>&middot;</span>
                            <span><?= $estimasiBaca($coverStory['ringkasan']) ?> mnt baca</span>
                        </div>
                        <h2 class="wrt-cover__judul mm-serif text-[clamp(1.6rem,3vw,2.35rem)] leading-[1.12]">
                            <a href="<?= url('/kabar/' . $coverStory['slug']) ?>" class="transition-colors">
                                <?= e($coverStory['judul']) ?>
                            </a>
                        </h2>
                        <p class="text-[14px] sm:text-[15px] text-white/80 line-clamp-2 max-w-xl">
                            <?= e($coverStory['ringkasan']) ?>
                        </p>
                    </div>
                </article>

                <!-- Kolom Kanan (5/12): Editorial Digest Stack -->
                <div class="lg:col-span-5 flex flex-col justify-between gap-4">
                    <?php foreach ($sideStories as $idx => $s): ?>
                        <article class="wrt-side-item group" data-naik style="--d: <?= $idx ?>">
                            <a href="<?= url('/kabar/' . $s['slug']) ?>" class="wrt-side-thumb shrink-0">
                                <img src="<?= e(media($s['gambar'])) ?>" alt="<?= e($s['judul']) ?>" loading="lazy" onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'">
                            </a>
                            <div class="min-w-0 flex flex-col gap-1">
                                <div class="flex items-center justify-between gap-2 text-[11px] font-semibold uppercase tracking-wider text-[#2E7D4F]">
                                    <span><?= e($s['kategori']) ?></span>
                                    <span class="text-[#66796D] font-normal normal-case"><?= e(tanggal_id($s['terbit_at'])) ?></span>
                                </div>
                                <h3 class="mm-serif text-[1.08rem] leading-snug text-[#14301F] line-clamp-2">
                                    <a href="<?= url('/kabar/' . $s['slug']) ?>" class="hover:text-[#2E7D4F] transition-colors">
                                        <?= e($s['judul']) ?>
                                    </a>
                                </h3>
                                <p class="text-[12.5px] text-[#3E5446] line-clamp-1"><?= e($s['ringkasan']) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- ==================== 3. DAFTAR ARTIKEL EDITORIAL (BARIS BERNOMOR) ==================== -->
        <?php if ($listStories !== []): ?>
        <section class="mm-wadah pt-4" aria-label="Daftar kabar lainnya">
            <div class="border-t-2 border-[#14301F] pt-5 pb-2 flex items-center justify-between">
                <h2 class="mm-serif text-[1.5rem] text-[#14301F]">
                    <?= $kategori !== null ? 'Arsip Topik: ' . e($kategori) : 'Tulisan Lainnya' ?>
                </h2>
                <span class="text-[12.5px] font-medium text-[#66796D]">Halaman <?= $halaman ?> dari <?= $totalHalaman ?></span>
            </div>

            <div class="flex flex-col">
                <?php foreach ($listStories as $idx => $b): ?>
                    <?php $nomorUrut = ($halaman - 1) * 6 + ($coverStory !== null ? $idx + 5 : $idx + 1); ?>
                    <article class="wrt-row group" data-naik style="--d: <?= $idx % 3 ?>">
                        <div class="wrt-row__no hidden md:block">
                            <?= str_pad((string) $nomorUrut, 2, '0', STR_PAD_LEFT) ?>
                        </div>

                        <a href="<?= url('/kabar/' . $b['slug']) ?>" class="wrt-row__foto block">
                            <img src="<?= e(media($b['gambar'])) ?>" alt="<?= e($b['judul']) ?>" loading="lazy" onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'">
                            <?= foto_sumber_badge($b['gambar'], $b['gambar_kredit'] ?? '') ?>
                        </a>

                        <div class="flex flex-col gap-1.5 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-[12px] text-[#66796D]">
                                <span class="font-bold text-[#2E7D4F]"><?= e($b['kategori']) ?></span>
                                <span>&middot;</span>
                                <span><?= e(tanggal_id($b['terbit_at'])) ?></span>
                                <span>&middot;</span>
                                <span>Oleh <?= e($b['penulis']) ?></span>
                            </div>
                            <h3 class="mm-serif text-[1.35rem] text-[#14301F] leading-snug">
                                <a href="<?= url('/kabar/' . $b['slug']) ?>" class="hover:text-[#2E7D4F] transition-colors">
                                    <?= e($b['judul']) ?>
                                </a>
                            </h3>
                            <p class="text-[13.5px] text-[#3E5446] line-clamp-2 leading-relaxed">
                                <?= e($b['ringkasan']) ?>
                            </p>
                        </div>

                        <div class="flex items-center gap-2.5 justify-end">
                            <button
                                type="button"
                                class="wrt-simpan"
                                data-bookmark-btn="<?= e($b['slug']) ?>"
                                onclick="toggleBookmark('<?= e($b['slug']) ?>', event)"
                                aria-label="Simpan artikel"
                            >
                                <svg class="w-4 h-4 fill-none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                            </button>
                            <a href="<?= url('/kabar/' . $b['slug']) ?>" class="mm-btn mm-btn--garis !min-h-[38px] !py-1.5 !px-4 !text-[12.5px]">
                                Baca
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Paginasi -->
        <?php if ($totalHalaman > 1): ?>
            <nav class="mm-wadah flex items-center justify-center gap-2 pt-8" aria-label="Navigasi halaman">
                <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>
                    <a href="<?= e($tautan($i)) ?>" class="wrt-chip <?= $i === $halaman ? 'is-aktif' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>

    <?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (document.documentElement.classList.contains('hd-hemat')) return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var ticker = document.querySelector('.wrt-ticker');
    var track  = document.querySelector('.wrt-ticker__track');
    if (!ticker || !track) return;

    var setengah = track.scrollWidth / 2;
    var pos = -setengah;
    var jeda = false;
    var kecepatan = 42; // piksel per detik bergerak ke kanan
    var waktuLalu = null;

    ticker.addEventListener('mouseenter', function () { jeda = true; });
    ticker.addEventListener('mouseleave', function () { jeda = false; });
    ticker.addEventListener('focusin', function () { jeda = true; });
    ticker.addEventListener('focusout', function () { jeda = false; });
    ticker.addEventListener('touchstart', function () { jeda = true; }, { passive: true });
    ticker.addEventListener('touchend', function () { setTimeout(function () { jeda = false; }, 1200); }, { passive: true });

    window.addEventListener('resize', function () {
        setengah = track.scrollWidth / 2;
        if (pos < -setengah || pos > 0) pos = -setengah;
    });

    function jalan(ts) {
        if (waktuLalu === null) waktuLalu = ts;
        var dt = Math.min(0.05, (ts - waktuLalu) / 1000);
        waktuLalu = ts;

        if (!jeda && setengah > 0) {
            pos += kecepatan * dt;
            if (pos >= 0) pos -= setengah;
            track.style.transform = 'translate3d(' + pos.toFixed(2) + 'px, 0, 0)';
        }
        requestAnimationFrame(jalan);
    }

    requestAnimationFrame(jalan);
});
</script>

