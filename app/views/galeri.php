<?php
/** @var array $galeri */

// Kumpulkan seluruh foto unik dari database + seluruh aset foto desa agar koleksi maksimal & beragam
$koleksi  = [];
$sudahAda = [];

foreach ($galeri as $g) {
    $jalur = ltrim((string) ($g['gambar'] ?? ''), '/');
    if ($jalur === '' || isset($sudahAda[$jalur])) continue;
    $sudahAda[$jalur] = true;
    $koleksi[] = [
        'gambar'   => $jalur,
        'judul'    => (string) ($g['judul'] ?? 'Potret Desa'),
        'kategori' => (string) ($g['kategori'] ?: 'Umum'),
    ];
}

$semuaFotoTambahan = [
    ['gambar' => 'assets/foto/desa-marga-mulya-hero.jpg', 'judul' => 'Suasana Pedesaan Marga Mulya', 'kategori' => 'Wilayah'],
    ['gambar' => 'assets/foto/tambak-udang.jpg', 'judul' => 'Tambak Udang Pesisir', 'kategori' => 'Perikanan'],
    ['gambar' => 'assets/foto/kerupuk-udang.jpg', 'judul' => 'Olahan Kerupuk Udang Warga', 'kategori' => 'UMKM'],
    ['gambar' => 'assets/foto/nelayan-perahu.jpg', 'judul' => 'Perahu Nelayan Pesisir', 'kategori' => 'Perikanan'],
    ['gambar' => 'assets/foto/nelayan-menarik-jaring.jpg', 'judul' => 'Nelayan Menarik Jaring', 'kategori' => 'Perikanan'],
    ['gambar' => 'assets/foto/pasar-ikan.jpg', 'judul' => 'Pasar Hasil Laut', 'kategori' => 'Ekonomi'],
    ['gambar' => 'assets/foto/mangrove-dan-tambak.jpg', 'judul' => 'Kawasan Mangrove & Tambak', 'kategori' => 'Wilayah'],
    ['gambar' => 'assets/foto/tambak-silvofishery.jpg', 'judul' => 'Tambak Silvofishery', 'kategori' => 'Perikanan'],
    ['gambar' => 'assets/foto/pantai-tangerang.jpg', 'judul' => 'Pesisir Utara Tangerang', 'kategori' => 'Wilayah'],
    ['gambar' => 'assets/foto/sungai-cisadane.jpg', 'judul' => 'Aliran Sungai Cisadane', 'kategori' => 'Wilayah'],
    ['gambar' => 'assets/foto/tambak-panen-ikan.jpg', 'judul' => 'Panen Ikan Tambak', 'kategori' => 'Perikanan'],
    ['gambar' => 'assets/foto/beras.jpg', 'judul' => 'Beras Hasil Petani', 'kategori' => 'Pertanian'],
    ['gambar' => 'assets/foto/jagung.jpg', 'judul' => 'Panen Jagung Hibrida', 'kategori' => 'Pertanian'],
    ['gambar' => 'assets/foto/sawah-banten.jpg', 'judul' => 'Hamparan Sawah Hijau', 'kategori' => 'Pertanian'],
    ['gambar' => 'assets/foto/waduk.jpg', 'judul' => 'Waduk Pengairan', 'kategori' => 'Sumber daya air'],
    ['gambar' => 'assets/foto/posyandu.jpg', 'judul' => 'Pelayanan Posyandu Warga', 'kategori' => 'Kesehatan'],
    ['gambar' => 'assets/foto/sekolah.jpg', 'judul' => 'Sarana Pendidikan Dasar', 'kategori' => 'Pendidikan'],
    ['gambar' => 'assets/foto/rumah-warga.jpg', 'judul' => 'Permukiman Warga Desa', 'kategori' => 'Permukiman'],
    ['gambar' => 'assets/foto/gang-kampung.jpg', 'judul' => 'Lingkungan Kampung', 'kategori' => 'Permukiman'],
    ['gambar' => 'assets/foto/jalan-desa.jpg', 'judul' => 'Akses Jalan Desa', 'kategori' => 'Infrastruktur'],
];

foreach ($semuaFotoTambahan as $t) {
    if (!isset($sudahAda[$t['gambar']]) && is_file(APP_ROOT . '/public/' . $t['gambar'])) {
        $sudahAda[$t['gambar']] = true;
        $koleksi[] = $t;
    }
}

$kategoriList = [];
foreach ($koleksi as $item) {
    $k = $item['kategori'];
    $kategoriList[$k] = ($kategoriList[$k] ?? 0) + 1;
}

// Cek apakah file video lokal sudah tersedia di public/assets/video/ (utamakan .webm ringan)
$videoRel = '';
$videoDir = APP_ROOT . '/public/assets/video';
if (is_dir($videoDir)) {
    foreach (['webm', 'mp4', 'mov', 'm4v'] as $ext) {
        $kandidatFiles = glob($videoDir . '/*.' . $ext);
        if (!empty($kandidatFiles)) {
            $videoRel = 'assets/video/' . rawurlencode(basename($kandidatFiles[0]));
            break;
        }
    }
}
$reelFotos = array_slice($koleksi, 0, 10);
?>

<style>
body.hal-galeri {
  background: var(--mm-kabut);
  color: var(--mm-ink);
}
.glr-hp-wrap {
  padding-bottom: clamp(4rem, 8vw, 6.5rem);
}

/* 1. Scroll-Driven Phone Opening Hero (Senada Beranda) */
.glr-hero {
  position: relative;
  height: 185vh;
}
.glr-hero__stick {
  position: sticky;
  top: 0;
  height: 100vh;
  height: 100svh;
  min-height: 580px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  padding-top: 4.5rem;
}
.glr-hero__bg-grid {
  position: absolute;
  inset: 0;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
  padding: 10px;
  opacity: .16;
  transform: scale(1.08);
  pointer-events: none;
  transition: opacity .2s linear;
}
@media (min-width: 768px) {
  .glr-hero__bg-grid { grid-template-columns: repeat(5, 1fr); gap: 14px; padding: 14px; }
}
.glr-hero__bg-grid img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 16px;
}

/* Bingkai HP yang membesar saat di-scroll */
.glr-phone {
  position: relative;
  z-index: 5;
  width: min(330px, 84vw);
  height: min(560px, 74svh);
  border-radius: 42px;
  background: #14301F;
  padding: 12px;
  box-shadow: 0 36px 80px -24px rgba(10, 26, 17, .55), 0 0 0 2px rgba(255, 255, 255, .25);
  will-change: transform, border-radius;
  transform-origin: center center;
}
.glr-phone__notch {
  position: absolute;
  top: 20px;
  left: 50%;
  transform: translateX(-50%);
  width: 96px;
  height: 22px;
  border-radius: 999px;
  background: #0A1A11;
  z-index: 10;
  transition: opacity .25s ease;
}
.glr-phone__layar {
  width: 100%;
  height: 100%;
  border-radius: 32px;
  overflow: hidden;
  background: #0F261A;
  position: relative;
  display: flex;
  flex-direction: column;
}
.glr-phone__head {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  padding: 2.9rem 1rem 1rem;
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  background: linear-gradient(180deg, rgba(10, 26, 17, .85), transparent);
  z-index: 4;
  pointer-events: none;
}
.glr-phone__head h1 {
  color: #FFFFFF !important;
  font-family: var(--mm-serif);
  font-size: 1.45rem;
  line-height: 1;
}
.glr-phone__head span {
  color: #F2B544;
  font-size: .72rem;
  font-weight: 700;
}
.glr-phone__media {
  position: relative;
  flex: 1;
  width: 100%;
  height: 100%;
  overflow: hidden;
}
.glr-phone__video {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
.glr-phone__reel {
  position: absolute;
  inset: 0;
}
.glr-phone__reel img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: 0;
  transform: scale(1.08);
  transition: opacity .55s ease, transform 3.2s linear;
}
.glr-phone__reel img.is-aktif {
  opacity: 1;
  transform: scale(1);
}
.glr-phone__bar {
  position: absolute;
  left: 14px;
  right: 14px;
  bottom: 14px;
  z-index: 5;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 6px 10px;
  border-radius: 999px;
  background: rgba(10, 26, 17, .72);
  -webkit-backdrop-filter: blur(8px);
  backdrop-filter: blur(8px);
}
.glr-phone__bar-trek {
  flex: 1;
  height: 3px;
  border-radius: 999px;
  background: rgba(255, 255, 255, .25);
  overflow: hidden;
}
.glr-phone__bar-isi {
  height: 100%;
  width: 0%;
  background: #F2B544;
  border-radius: 999px;
}
.glr-phone__bar-waktu {
  color: #FFFFFF;
  font-size: 10px;
  font-weight: 700;
  font-variant-numeric: tabular-nums;
}
.glr-hero__hint {
  position: absolute;
  bottom: 1.4rem;
  left: 50%;
  transform: translateX(-50%);
  z-index: 6;
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  padding: .45rem 1rem;
  border-radius: 999px;
  background: rgba(251, 252, 247, .92);
  color: var(--mm-ink);
  font-size: .78rem;
  font-weight: 600;
  box-shadow: 0 8px 24px -8px rgba(20, 48, 31, .35);
}

/* 2. Koleksi Foto + Filter */
.glr-chip {
  display: inline-flex;
  align-items: center;
  gap: .35rem;
  padding: .48rem 1rem;
  border-radius: 999px;
  background: var(--mm-kertas);
  border: 1px solid rgba(20, 48, 31, .16);
  color: var(--mm-ink2);
  font: 600 .8rem/1 var(--mm-sans);
  cursor: pointer;
  white-space: nowrap;
  transition: all .22s var(--mm-ease);
}
.glr-chip:hover {
  border-color: var(--mm-ink);
  color: var(--mm-ink);
}
.glr-chip.is-aktif {
  background: var(--mm-ink);
  border-color: var(--mm-ink);
  color: #FFFFFF !important;
}

/* Grid ala Galeri HP (Masonry Rapat dengan Animasi Tirai & Parallax) */
.glr-masonry {
  columns: 2;
  column-gap: 10px;
}
@media (min-width: 640px) {
  .glr-masonry { columns: 3; column-gap: 14px; }
}
@media (min-width: 1024px) {
  .glr-masonry { columns: 4; column-gap: 16px; }
}
.glr-tile {
  break-inside: avoid;
  margin-bottom: 10px;
  position: relative;
  border-radius: 18px;
  overflow: hidden;
  background: #DCE5D5;
  cursor: zoom-in;
  display: block;
  width: 100%;
  border: 0;
  padding: 0;
  transition: transform .45s var(--mm-ease), box-shadow .45s var(--mm-ease);
}
@media (min-width: 640px) {
  .glr-tile { margin-bottom: 14px; border-radius: 22px; }
}
@media (min-width: 1024px) {
  .glr-tile { margin-bottom: 16px; }
}
.glr-tile:hover {
  transform: translateY(-4px) scale(1.015);
  box-shadow: 0 22px 42px -22px rgba(20, 48, 31, .45);
  z-index: 2;
}
.glr-tile img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
.glr-tile--tinggi { aspect-ratio: 3 / 4; }
.glr-tile--kotak  { aspect-ratio: 1 / 1; }
.glr-tile--lebar  { aspect-ratio: 4 / 3; }

.glr-tile__overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, transparent 52%, rgba(10, 26, 17, .82) 100%);
  opacity: 0;
  transition: opacity .28s ease;
  display: flex;
  align-items: flex-end;
  padding: .9rem;
  text-align: left;
}
.glr-tile:hover .glr-tile__overlay,
.glr-tile:focus-visible .glr-tile__overlay {
  opacity: 1;
}
.glr-tile__judul {
  color: #FFFFFF !important;
  font-size: .82rem;
  font-weight: 600;
  line-height: 1.3;
}

.glr-lb-nav {
  position: fixed;
  top: 50%;
  transform: translateY(-50%);
  z-index: 90;
  width: 46px;
  height: 46px;
  border-radius: 50%;
  background: rgba(255, 255, 255, .15);
  border: 1px solid rgba(255, 255, 255, .25);
  color: #FFFFFF;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: background-color .2s, transform .2s;
}
.glr-lb-nav:hover {
  background: rgba(255, 255, 255, .95);
  color: #14301F;
}
.glr-lb-prev { left: 16px; }
.glr-lb-next { right: 16px; }
</style>

<div class="glr-hp-wrap">

    <!-- ==================== 1. HERO BUKA GALERI HP (ANIMASI SCROLL) ==================== -->
    <section class="glr-hero" id="glr-hero" aria-label="Pembuka Galeri Desa">
        <div class="glr-hero__stick">
            <!-- Latar belakang mozaik foto -->
            <div class="glr-hero__bg-grid" id="glr-bg-grid" aria-hidden="true">
                <?php foreach (array_slice($koleksi, 0, 15) as $bg): ?>
                    <img src="<?= e(media($bg['gambar'])) ?>" alt="">
                <?php endforeach; ?>
            </div>

            <!-- Bingkai HP interaktif yang membesar saat di-scroll -->
            <div class="glr-phone" id="glr-phone">
                <div class="glr-phone__notch" id="glr-notch" aria-hidden="true"></div>
                <div class="glr-phone__layar">
                    <div class="glr-phone__head">
                        <h1>Galeri Desa.</h1>
                        <span>00:20</span>
                    </div>
                    <div class="glr-phone__media">
                        <?php if ($videoRel !== ''): ?>
                            <video
                                id="glr-video"
                                class="glr-phone__video"
                                src="<?= url($videoRel) ?>"
                                autoplay
                                muted
                                loop
                                playsinline
                                preload="auto"
                            ></video>
                        <?php else: ?>
                            <div class="glr-phone__reel" id="glr-reel">
                                <?php foreach ($reelFotos as $rIdx => $rf): ?>
                                    <img
                                        src="<?= e(media($rf['gambar'])) ?>"
                                        alt="<?= e($rf['judul']) ?>"
                                        class="<?= $rIdx === 0 ? 'is-aktif' : '' ?>"
                                    >
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="glr-phone__bar" aria-hidden="true">
                            <span class="glr-phone__bar-waktu" id="glr-bar-waktu">00:00</span>
                            <div class="glr-phone__bar-trek"><div class="glr-phone__bar-isi" id="glr-bar-isi"></div></div>
                            <span class="glr-phone__bar-waktu">00:20</span>
                        </div>
                    </div>
                </div>
            </div>

            <a href="#glr-koleksi" class="glr-hero__hint" id="glr-hint" data-gulir-ke="#glr-koleksi">
                <span>Gulir untuk membuka galeri</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </a>
        </div>
    </section>

    <!-- ==================== 2. KOLEKSI FOTO ALA GALERI HP ==================== -->
    <section id="glr-koleksi" class="scroll-mt-24 px-3 sm:px-8 pt-6" aria-label="Semua foto desa">
        <div class="mm-wadah flex flex-col gap-7">

            <div class="flex flex-col items-center gap-4 text-center">
                <h2 class="mm-serif text-[clamp(2rem,4.5vw,3.3rem)] leading-none text-[#14301F]" data-split>
                    Potret Desa Marga Mulya.
                </h2>

                <div class="flex items-center justify-center flex-wrap gap-2" role="group" aria-label="Saring foto" data-naik>
                    <button type="button" class="glr-chip is-aktif" data-glr-filter="semua">
                        Semua (<?= count($koleksi) ?>)
                    </button>
                    <?php foreach ($kategoriList as $namaKat => $jml): ?>
                        <button type="button" class="glr-chip" data-glr-filter="<?= e(mb_strtolower($namaKat)) ?>">
                            <?= e($namaKat) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="glr-masonry" class="glr-masonry">
                <?php
                $rasioKelas = ['glr-tile--tinggi', 'glr-tile--kotak', 'glr-tile--lebar', 'glr-tile--kotak', 'glr-tile--tinggi', 'glr-tile--lebar'];
                foreach ($koleksi as $idx => $item):
                    $rk = $rasioKelas[$idx % count($rasioKelas)];
                ?>
                    <button
                        type="button"
                        class="glr-tile <?= $rk ?> glr-item"
                        data-idx="<?= $idx ?>"
                        data-kategori="<?= e(mb_strtolower($item['kategori'])) ?>"
                        data-galeri="<?= e(media($item['gambar'])) ?>"
                        data-alt="<?= e($item['judul']) ?>"
                        data-keterangan="<?= e($item['judul']) ?>"
                        data-naik
                        style="--d: <?= $idx % 4 ?>"
                        aria-label="Buka foto <?= e($item['judul']) ?>"
                    >
                        <div class="mm-foto w-full h-full" data-tirai>
                            <img
                                src="<?= e(media($item['gambar'])) ?>"
                                alt="<?= e($item['judul']) ?>"
                                loading="lazy"
                                onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'"
                            >
                        </div>
                        <span class="glr-tile__overlay">
                            <span class="glr-tile__judul"><?= e($item['judul']) ?></span>
                        </span>
                    </button>
                <?php endforeach; ?>
            </div>

        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Animasi Scroll Buka Bingkai HP + Video 20 Detik yang Dipercepat saat Scroll
    var heroEl   = document.getElementById('glr-hero');
    var phone    = document.getElementById('glr-phone');
    var notch    = document.getElementById('glr-notch');
    var bgGrid   = document.getElementById('glr-bg-grid');
    var hint     = document.getElementById('glr-hint');
    var videoEl  = document.getElementById('glr-video');
    var reelEl   = document.getElementById('glr-reel');
    var barIsi   = document.getElementById('glr-bar-isi');
    var barWaktu = document.getElementById('glr-bar-waktu');

    var batasDetik = 20;
    var lastScrollY = window.pageYOffset;
    var speedBoost = 1;

    function fmtDetik(s) {
        var d = Math.min(batasDetik, Math.max(0, Math.floor(s)));
        return '00:' + (d < 10 ? '0' + d : String(d));
    }

    if (videoEl) {
        videoEl.addEventListener('timeupdate', function () {
            if (videoEl.currentTime >= batasDetik) {
                videoEl.currentTime = 0;
            }
            var t = videoEl.currentTime % batasDetik;
            if (barIsi) barIsi.style.width = ((t / batasDetik) * 100).toFixed(1) + '%';
            if (barWaktu) barWaktu.textContent = fmtDetik(t);
        });

        // Pause otomatis saat frame HP keluar dari viewport agar tidak membebani CPU/GPU
        if ('IntersectionObserver' in window && heroEl) {
            var videoVisObs = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        videoEl.play().catch(function () {});
                    } else {
                        videoEl.pause();
                    }
                });
            }, { threshold: 0.05 });
            videoVisObs.observe(heroEl);
        }
    } else if (reelEl) {
        var reelImgs = Array.prototype.slice.call(reelEl.querySelectorAll('img'));
        var reelWaktu = 0;
        var reelLastTs = null;
        var reelAktif = 0;

        function jalankanReel(ts) {
            if (reelLastTs === null) reelLastTs = ts;
            var dt = Math.min(0.05, (ts - reelLastTs) / 1000);
            reelLastTs = ts;

            speedBoost += (1 - speedBoost) * 0.08;
            reelWaktu = (reelWaktu + dt * speedBoost) % batasDetik;

            var baruIdx = Math.floor((reelWaktu / batasDetik) * reelImgs.length) % reelImgs.length;
            if (baruIdx !== reelAktif) {
                reelImgs[reelAktif].classList.remove('is-aktif');
                reelImgs[baruIdx].classList.add('is-aktif');
                reelAktif = baruIdx;
            }

            if (barIsi) barIsi.style.width = ((reelWaktu / batasDetik) * 100).toFixed(1) + '%';
            if (barWaktu) barWaktu.textContent = fmtDetik(reelWaktu);
            requestAnimationFrame(jalankanReel);
        }
        if (reelImgs.length) requestAnimationFrame(jalankanReel);
    }

    if (heroEl && phone) {
        var ticking = false;
        var rateTimer = null;
        function updateHeroScroll() {
            ticking = false;
            var rect = heroEl.getBoundingClientRect();
            var total = Math.max(1, heroEl.offsetHeight - window.innerHeight);
            var prog = Math.min(1, Math.max(0, -rect.top / total));

            var scale = 1 + prog * 1.35;
            var rad   = 42 * (1 - prog * 0.75);
            phone.style.transform = 'scale(' + scale.toFixed(3) + ')';
            phone.style.borderRadius = rad.toFixed(1) + 'px';

            if (notch) notch.style.opacity = String(Math.max(0, 1 - prog * 3));
            if (bgGrid) bgGrid.style.opacity = String((0.16 + prog * 0.55).toFixed(2));
            if (hint) hint.style.opacity = String(Math.max(0, 1 - prog * 4));

            var dy = Math.abs(window.pageYOffset - lastScrollY);
            lastScrollY = window.pageYOffset;
            if (dy > 2) {
                speedBoost = Math.min(5, 1.8 + dy * 0.06);
                if (videoEl && !videoEl.paused) {
                    var targetRate = Math.min(2.5, 1.25 + dy * 0.03);
                    if (Math.abs(videoEl.playbackRate - targetRate) > 0.15) {
                        videoEl.playbackRate = targetRate;
                    }
                    clearTimeout(rateTimer);
                    rateTimer = setTimeout(function () { videoEl.playbackRate = 1; }, 220);
                }
            }
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(updateHeroScroll);
            }
        }, { passive: true });
        updateHeroScroll();
    }

    // 2. Filter kategori
    var tombolFilter = document.querySelectorAll('[data-glr-filter]');
    var tiles = Array.prototype.slice.call(document.querySelectorAll('.glr-item'));

    tombolFilter.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var kat = btn.getAttribute('data-glr-filter');
            tombolFilter.forEach(function (b) { b.classList.remove('is-aktif'); });
            btn.classList.add('is-aktif');

            tiles.forEach(function (tile) {
                var cocok = kat === 'semua' || tile.getAttribute('data-kategori') === kat;
                tile.style.display = cocok ? 'block' : 'none';
            });
        });
    });

    // 3. Lightbox ala Galeri HP (geser kiri/kanan)
    var bingkai = document.querySelector('[data-bingkai]');
    var gbr     = document.querySelector('[data-bingkai-gambar]');
    var ket     = document.querySelector('[data-bingkai-ket]');
    var tutup   = document.querySelector('[data-bingkai-tutup]');

    if (!bingkai || !gbr) return;

    var prevBtn = document.createElement('button');
    prevBtn.type = 'button';
    prevBtn.className = 'glr-lb-nav glr-lb-prev hidden';
    prevBtn.setAttribute('aria-label', 'Foto sebelumnya');
    prevBtn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>';

    var nextBtn = document.createElement('button');
    nextBtn.type = 'button';
    nextBtn.className = 'glr-lb-nav glr-lb-next hidden';
    nextBtn.setAttribute('aria-label', 'Foto berikutnya');
    nextBtn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>';

    bingkai.appendChild(prevBtn);
    bingkai.appendChild(nextBtn);

    var aktifTiles = [];
    var curPos = 0;

    function tampilkan(pos) {
        if (!aktifTiles.length) return;
        curPos = (pos + aktifTiles.length) % aktifTiles.length;
        var el = aktifTiles[curPos];
        gbr.src = el.getAttribute('data-galeri');
        gbr.alt = el.getAttribute('data-alt') || '';
        if (ket) ket.textContent = el.getAttribute('data-keterangan') || '';
    }

    function buka(el) {
        aktifTiles = tiles.filter(function (t) { return t.style.display !== 'none'; });
        var idx = aktifTiles.indexOf(el);
        tampilkan(idx >= 0 ? idx : 0);
        bingkai.hidden = false;
        bingkai.classList.remove('hidden');
        bingkai.classList.add('flex');
        prevBtn.classList.remove('hidden');
        nextBtn.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function tutupModal() {
        bingkai.hidden = true;
        bingkai.classList.add('hidden');
        bingkai.classList.remove('flex');
        prevBtn.classList.add('hidden');
        nextBtn.classList.add('hidden');
        gbr.src = '';
        document.body.style.overflow = '';
    }

    tiles.forEach(function (tile) {
        tile.addEventListener('click', function () { buka(tile); });
    });

    prevBtn.addEventListener('click', function (e) { e.stopPropagation(); tampilkan(curPos - 1); });
    nextBtn.addEventListener('click', function (e) { e.stopPropagation(); tampilkan(curPos + 1); });
    if (tutup) tutup.addEventListener('click', tutupModal);
    bingkai.addEventListener('click', function (e) { if (e.target === bingkai) tutupModal(); });

    document.addEventListener('keydown', function (e) {
        if (bingkai.hidden) return;
        if (e.key === 'Escape') tutupModal();
        if (e.key === 'ArrowLeft') tampilkan(curPos - 1);
        if (e.key === 'ArrowRight') tampilkan(curPos + 1);
    });
});
</script>
