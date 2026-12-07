<?php
/** @var array $wilayahDesa, $penduduk, $potensi, $kabar, $agenda, $galeri, $kartu */

$nilai = static function (array $baris, string $label): float {
    foreach ($baris as $b) {
        if ($b['label'] === $label) {
            return (float) $b['nilai'];
        }
    }
    return 0.0;
};

// Semua angka dibaca dari database (tabel statistik dan pengaturan), bukan ditulis tangan.
$laki          = $nilai($penduduk, 'Penduduk laki-laki');
$perempuan     = $nilai($penduduk, 'Penduduk perempuan');
$totalPenduduk = $laki + $perempuan;
$luasKm2       = pengaturan('luas_km2', '5,36');
$luasAngka     = (float) str_replace(',', '.', $luasKm2);
$sawahHa       = statistik_satu('pertanian', 'Lahan sawah desa');
$lahanTidur    = statistik_satu('pertanian', 'Lahan tidur dibuka');
$jagungKg      = statistik_satu('pertanian', 'Panen jagung BUMDes');
$jumlahRt      = (int) pengaturan('jumlah_rt', '0');
$jumlahRw      = (int) pengaturan('jumlah_rw', '0');
$jamLayanan    = pengaturan('jam_layanan', '');
$jarakKec      = pengaturan('jarak_kecamatan', '4');
$alamatKantor  = pengaturan('alamat', '');

$utama = $kabar[0] ?? null;
$lain  = array_slice($kabar ?? [], 1, 3);

$bln = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$agendaTampil = [];
foreach (array_slice($agenda ?? [], 0, 5) as $a) {
    $ts = strtotime($a['tanggal']);
    $agendaTampil[] = [
        'id'        => (int) ($a['id'] ?? 0),
        'hari'      => date('j', $ts),
        'bulan'     => $bln[(int) date('n', $ts) - 1],
        'tahun'     => date('Y', $ts),
        'judul'     => $a['judul'],
        'waktu'     => trim((string) ($a['waktu'] ?? '')),
        'lokasi'    => trim((string) ($a['lokasi'] ?? '')),
        'deskripsi' => (string) ($a['deskripsi'] ?? ''),
        'gcal'      => agenda_google_calendar_url($a),
        'gmaps'     => agenda_google_maps_url($a),
    ];
}

$galeriMuat = $galeri ?? [];
while ($galeriMuat !== [] && count($galeriMuat) < 8) {
    $galeriMuat = array_merge($galeriMuat, $galeri);
}
$baris1 = $galeriMuat;
$baris2 = array_reverse($galeriMuat);
?>

<!-- ==================== 1. HERO: foto berbingkai yang membesar saat digulir ==================== -->
<section class="mm-hero" id="hero" data-hero>
    <div class="mm-hero__stick">
        <div class="mm-hero__frame" data-hero-frame>
            <div class="mm-hero__foto">
                <img class="mm-hero__img" data-hero-img src="<?= url('assets/foto/desa-marga-mulya-hero.jpg') ?>" alt="Pemandangan Desa Marga Mulya yang asri dengan sawah hijau, rumah warga, dan pepohonan" fetchpriority="high">
            </div>
            <div class="mm-hero__shade"></div>

            <div class="mm-hero__isi" data-hero-isi>
                <h1 class="mm-hero__judul" data-split>Desa Marga Mulya</h1>
                <p class="mm-hero__sub" style="--ad: .55s">Portal resmi Desa Marga Mulya — temukan direktori UMKM warga, kontak pedagang lokal, kabar desa, dan layanan surat.</p>

                <button type="button" class="mm-cari" onclick="openSearchModal()" style="--ad: .7s">
                    <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2"/></svg>
                    <span>Cari UMKM, surat, kabar...</span>
                    <b>Cari</b>
                </button>

                <div class="mm-hero__aksi" style="--ad: .85s">
                    <a href="<?= url('/potensi') ?>" class="mm-btn mm-btn--terang" data-magnet>
                        Direktori UMKM
                        <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <a href="<?= url('/layanan') ?>" class="mm-btn mm-btn--kaca" data-magnet>Layanan Surat</a>
                </div>
            </div>

            <a href="#kisah-desa" class="mm-hero__gulir" data-gulir-ke="#kisah-desa" data-hero-kredit aria-label="Gulir ke bawah">
                <span>Gulir</span><i aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>

<!-- ==================== 1b. SEHARI DI MARGA MULYA (langit berganti saat digulir) ==================== -->
<section class="hr" id="sehari" data-hari aria-label="Sehari di Marga Mulya">
    <div class="hr__stick">
        <div class="hr__kaca">
            <?php require APP_ROOT . '/app/views/partials/sehari-desa.php'; ?>

            <div class="hr__atas">
                <h2 class="hr__judul" data-split>Sehari di Marga Mulya</h2>
                <div class="hr__jam" aria-hidden="true">
                    <svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="21" fill="none" stroke="currentColor" stroke-opacity=".35" stroke-width="2"/><line data-hari-jarum x1="24" y1="24" x2="24" y2="10" stroke="currentColor" stroke-width="3" stroke-linecap="round" style="transform-origin:24px 24px"/><circle cx="24" cy="24" r="3" fill="currentColor"/></svg>
                    <b data-hari-jam>05.30</b>
                </div>
            </div>

            <div class="hr__panel-wadah">
                <article class="hr__panel is-aktif" data-hari-panel>
                    <span class="hr__waktu">Subuh</span>
                    <h3>Sawah mulai diairi</h3>
                    <p>Sebagian sawah di Marga Mulya tadah hujan. Pompa air membantu mengairi lahan supaya tetap bisa ditanam.</p>
                </article>
                <article class="hr__panel" data-hari-panel>
                    <span class="hr__waktu">Pagi</span>
                    <h3>Jagung dari Kampung Nagrek</h3>
                    <p>BUMDes Cipta Mulya Bersih mengurus jagung hibrida. Panen 2026 sekitar <?= number_format($jagungKg, 0, ',', '.') ?> kg, diserap Bulog.</p>
                </article>
                <article class="hr__panel" data-hari-panel>
                    <span class="hr__waktu">Siang</span>
                    <h3>Kantor desa melayani warga</h3>
                    <p>Surat pengantar, domisili, dan keterangan usaha diurus di kantor desa. Jam layanan: <?= e($jamLayanan) ?>.</p>
                    <a class="mm-tautan" href="<?= url('/layanan') ?>">Lihat syarat surat <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                </article>
                <article class="hr__panel" data-hari-panel>
                    <span class="hr__waktu">Sore</span>
                    <h3>Di tepi waduk Bebulak</h3>
                    <p>Desember 2025, warga dan pemerintah desa membangun tanggul penahan tanah 38 meter di sisi waduk secara swadaya.</p>
                </article>
                <article class="hr__panel" data-hari-panel>
                    <span class="hr__waktu">Malam</span>
                    <h3>Dibaca dari rumah</h3>
                    <p>Kabar, data, dan syarat surat bisa dibuka kapan saja, tanpa menunggu jam layanan kantor.</p>
                    <a class="mm-tautan" href="<?= url('/informasi') ?>">Buka data desa <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                </article>
            </div>

            <div class="hr__titik" aria-hidden="true"><i class="is-aktif"></i><i></i><i></i><i></i><i></i></div>
        </div>
    </div>
</section>

<!-- ==================== 2. KISAH DESA + PETA BERCERITA ==================== -->
<section class="mm-kisah" id="kisah-desa" data-kisah>
    <div class="mm-wadah mm-kisah__grid">

        <div class="mm-kisah__teks">
            <div class="mm-kisah__intro">
                <h2 class="mm-h2" data-split>Desa dataran di Mauk, hidup dari sawah dan kerja bersama.</h2>
                <p class="mm-kisah__lead mm-scrub" data-scrub>Marga Mulya berdiri sebagai desa sendiri pada 28 September 1983, hasil pemekaran dari Desa Ketapang. Lahan yang lama terbengkalai kini dibuka kembali, dan jagung hasil BUMDes sudah diserap Bulog.</p>

                <ul class="mm-angka">
                    <li data-naik style="--d: 0">
                        <span class="mm-angka__ikon">
                            <svg class="mm-ikon-gambar mm-ik-orang" viewBox="0 0 32 32" aria-hidden="true"><g class="a"><circle pathLength="1" cx="11" cy="10" r="4"/><path pathLength="1" d="M4 26c0-5 3-8 7-8s7 3 7 8"/></g><g class="b"><circle pathLength="1" cx="22" cy="12" r="3.2"/><path pathLength="1" d="M19 20c4-1 9 1 9 6"/></g></svg>
                        </span>
                        <div>
                            <strong><span data-count="<?= (int) $totalPenduduk ?>" data-des="0"><?= number_format($totalPenduduk, 0, ',', '.') ?></span> <small>warga</small></strong>
                            <span><?= number_format($laki, 0, ',', '.') ?> laki-laki dan <?= number_format($perempuan, 0, ',', '.') ?> perempuan (BPS 2026)</span>
                        </div>
                    </li>
                    <li data-naik style="--d: 1">
                        <span class="mm-angka__ikon">
                            <svg class="mm-ikon-gambar mm-ik-luas" viewBox="0 0 32 32" aria-hidden="true"><path class="sudut" pathLength="1" d="M4 11V4h7"/><path class="sudut" pathLength="1" d="M21 4h7v7"/><path class="sudut" pathLength="1" d="M28 21v7h-7"/><path class="sudut" pathLength="1" d="M11 28H4v-7"/><circle pathLength="1" cx="16" cy="16" r="3"/></svg>
                        </span>
                        <div>
                            <strong><span data-count="<?= $luasAngka ?>" data-des="2"><?= e($luasKm2) ?></span> <small>km²</small></strong>
                            <span>Wilayah dataran rendah, sekitar 2 meter di atas permukaan laut</span>
                        </div>
                    </li>
                    <li data-naik style="--d: 2">
                        <span class="mm-angka__ikon">
                            <svg class="mm-ikon-gambar mm-ik-padi" viewBox="0 0 32 32" aria-hidden="true"><g class="batang"><path pathLength="1" d="M9 29V13"/><path pathLength="1" d="M9 13c-3-1-4-4-4-6 3 0 4 3 4 6zM9 20c-3-1-4-3-4-5"/></g><g class="batang"><path pathLength="1" d="M16 29V8"/><path pathLength="1" d="M16 8c-3-1-4-4-4-6 3 0 4 3 4 6zM16 8c3-1 4-4 4-6-3 0-4 3-4 6zM16 17c-3-1-4-3-4-5M16 17c3-1 4-3 4-5"/></g><g class="batang"><path pathLength="1" d="M23 29V13"/><path pathLength="1" d="M23 13c3-1 4-4 4-6-3 0-4 3-4 6zM23 20c3-1 4-3 4-5"/></g></svg>
                        </span>
                        <div>
                            <strong><span data-count="<?= (int) $sawahHa ?>" data-des="0"><?= number_format($sawahHa, 0, ',', '.') ?></span> <small>hektare sawah</small></strong>
                            <span>Data 2017. Sebagian tadah hujan dan diairi dengan pompa</span>
                        </div>
                    </li>
                    <li data-naik style="--d: 3">
                        <span class="mm-angka__ikon">
                            <svg class="mm-ikon-gambar mm-ik-rumah" viewBox="0 0 32 32" aria-hidden="true"><path pathLength="1" d="M3 15L16 4l13 11"/><path pathLength="1" d="M7 13v15h18V13"/><rect class="jendela" x="13" y="18" width="6" height="6" rx="1"/></svg>
                        </span>
                        <div>
                            <strong><span data-count="<?= $jumlahRt ?>" data-des="0"><?= $jumlahRt ?></span> <small>RT dalam <?= $jumlahRw ?> RW</small></strong>
                            <span>Terdiri dari beberapa kampung, di antaranya Bebulak dan Nagrek</span>
                        </div>
                    </li>
                </ul>
            </div>

            <ul class="mm-langkah">
                <li class="mm-langkah__item" data-fokus="kantor" style="--c: #2E7D4F">
                    <article class="mm-langkah__kartu">
                        <div class="mm-langkah__foto mm-foto" data-tirai><img src="<?= url('assets/foto/kantor-desa-marga-mulya.jpg') ?>" alt="Kantor Desa Marga Mulya" loading="lazy"></div>
                        <div class="mm-langkah__teks">
                            <h3 class="mm-langkah__judul"><i class="mm-langkah__titik"></i>Kantor desa di Kampung Bebulak</h3>
                            <p>Surat pengantar, keterangan domisili, dan keterangan usaha diurus di sini, di tepi Jalan Raya Tanjung Kait. Jam layanan: <?= e($jamLayanan) ?>.</p>
                            <a class="mm-tautan" href="<?= url('/layanan') ?>">Lihat syarat surat <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                        </div>
                    </article>
                </li>
                <li class="mm-langkah__item" data-fokus="sawah" style="--c: #6E9A3C">
                    <article class="mm-langkah__kartu">
                        <div class="mm-langkah__foto mm-foto" data-tirai><img src="<?= url('assets/foto/sawah-banten.jpg') ?>" alt="Sawah di dataran Banten" loading="lazy"></div>
                        <div class="mm-langkah__teks">
                            <h3 class="mm-langkah__judul"><i class="mm-langkah__titik"></i>Sawah yang dihidupkan lagi</h3>
                            <p>Sekitar <?= number_format($sawahHa, 0, ',', '.') ?> hektare sawah, sebagian tadah hujan. Lewat pompanisasi, <?= number_format($lahanTidur, 0, ',', '.') ?> hektare lahan tidur kembali ditanami sejak 2024.</p>
                            <a class="mm-tautan" href="<?= url('/informasi#pertanian') ?>">Data pertanian <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                        </div>
                    </article>
                </li>
                <li class="mm-langkah__item" data-fokus="nagrek" style="--c: #E0A526">
                    <article class="mm-langkah__kartu">
                        <div class="mm-langkah__foto mm-foto" data-tirai><img src="<?= url('assets/foto/jagung.jpg') ?>" alt="Tanaman jagung" loading="lazy"></div>
                        <div class="mm-langkah__teks">
                            <h3 class="mm-langkah__judul"><i class="mm-langkah__titik"></i>Jagung dari Kampung Nagrek</h3>
                            <p>BUMDes Cipta Mulya Bersih menanam jagung hibrida. Panen 2026 sekitar <?= number_format($jagungKg, 0, ',', '.') ?> kg pipil, dibeli Bulog Rp6.400 per kilogram.</p>
                            <a class="mm-tautan" href="<?= url('/potensi') ?>">Potensi dan UMKM <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                        </div>
                    </article>
                </li>
                <li class="mm-langkah__item" data-fokus="waduk" style="--c: #2B8A96">
                    <article class="mm-langkah__kartu">
                        <div class="mm-langkah__foto mm-foto" data-tirai><img src="<?= url('assets/foto/waduk.jpg') ?>" alt="Waduk" loading="lazy"></div>
                        <div class="mm-langkah__teks">
                            <h3 class="mm-langkah__judul"><i class="mm-langkah__titik"></i>Waduk Kampung Bebulak</h3>
                            <p>Salah satu sumber air bagi lahan sekitar. Desember 2025, warga dan pemerintah desa membangun tanggul penahan sepanjang 38 meter dari patungan sendiri.</p>
                            <a class="mm-tautan" href="<?= url('/kabar') ?>">Baca kabar desa <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                        </div>
                    </article>
                </li>
                <li class="mm-langkah__item" data-fokus="mauk" style="--c: #5C7380">
                    <article class="mm-langkah__kartu">
                        <div class="mm-langkah__foto mm-foto" data-tirai><img src="<?= url('assets/foto/kantor-kecamatan-mauk.jpg') ?>" alt="Kantor Kecamatan Mauk" loading="lazy"></div>
                        <div class="mm-langkah__teks">
                            <h3 class="mm-langkah__judul"><i class="mm-langkah__titik"></i>Sekitar <?= e($jarakKec) ?> km ke Kecamatan Mauk</h3>
                            <p>Kantor kecamatan berjarak sekitar <?= e($jarakKec) ?> kilometer dari kantor desa lewat Jalan Raya Tanjung Kait.</p>
                            <a class="mm-tautan" href="<?= url('/profil') ?>">Profil dan wilayah <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                        </div>
                    </article>
                </li>
            </ul>
        </div>

        <div class="mm-kisah__peta">
            <figure class="mm-peta" data-peta>
                <div class="mm-peta__bingkai">
                    <?php require APP_ROOT . '/app/views/partials/peta-desa.php'; ?>
                    <span class="mm-peta__tanda">Sketsa ilustrasi, tidak berskala</span>
                    <button type="button" class="mm-peta__semua" data-fokus-semua>Lihat seluruh desa</button>
                    <div class="mm-peta__pin-wadah">
                        <button type="button" class="mm-pin" data-pin="kantor" data-x="322" data-y="288" data-w="250" style="--c: #2E7D4F; --i: 0" aria-label="Kantor Desa Marga Mulya">
                            <span class="mm-pin__isi"><span class="mm-pin__kepala"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V9l8-5 8 5v11M9 20v-6h6v6"/></svg></span><span class="mm-pin__ekor"></span><span class="mm-pin__label">Kantor desa</span></span>
                        </button>
                        <button type="button" class="mm-pin" data-pin="sawah" data-x="232" data-y="520" data-w="300" style="--c: #6E9A3C; --i: 1" aria-label="Sawah">
                            <span class="mm-pin__isi"><span class="mm-pin__kepala"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21V9M12 9c-2-1-3-3-3-6 2 0 3 2 3 6zM12 9c2-1 3-3 3-6-2 0-3 2-3 6zM12 15c-2-1-3-2-3-4M12 15c2-1 3-2 3-4"/></svg></span><span class="mm-pin__ekor"></span><span class="mm-pin__label">Sawah</span></span>
                        </button>
                        <button type="button" class="mm-pin" data-pin="nagrek" data-x="148" data-y="138" data-w="240" style="--c: #E0A526; --i: 2" aria-label="Kampung Nagrek">
                            <span class="mm-pin__isi"><span class="mm-pin__kepala"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3c3 2 4 6 3 10s-3 7-3 8c0 0-3-4-3-8s0-8 3-10zM9 10h6M9 14h6"/></svg></span><span class="mm-pin__ekor"></span><span class="mm-pin__label">Kampung Nagrek</span></span>
                        </button>
                        <button type="button" class="mm-pin" data-pin="waduk" data-x="486" data-y="612" data-w="260" style="--c: #2B8A96; --i: 3" aria-label="Waduk Kampung Bebulak">
                            <span class="mm-pin__isi"><span class="mm-pin__kepala"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3s6 6.5 6 11a6 6 0 01-12 0c0-4.5 6-11 6-11z"/></svg></span><span class="mm-pin__ekor"></span><span class="mm-pin__label">Waduk Bebulak</span></span>
                        </button>
                        <button type="button" class="mm-pin" data-pin="mauk" data-x="584" data-y="74" data-w="260" style="--c: #5C7380; --i: 4" aria-label="Kecamatan Mauk">
                            <span class="mm-pin__isi"><span class="mm-pin__kepala"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 0h11l-2 4 2 4H5"/></svg></span><span class="mm-pin__ekor"></span><span class="mm-pin__label">Kecamatan Mauk</span></span>
                        </button>
                    </div>
                </div>
                <div class="mm-peta__daftar" role="group" aria-label="Pilih tempat di peta">
                    <button type="button" class="mm-chip is-aktif" data-chip="semua">Semua</button>
                    <button type="button" class="mm-chip" data-chip="kantor">Kantor desa</button>
                    <button type="button" class="mm-chip" data-chip="sawah">Sawah</button>
                    <button type="button" class="mm-chip" data-chip="nagrek">Nagrek</button>
                    <button type="button" class="mm-chip" data-chip="waduk">Waduk</button>
                    <button type="button" class="mm-chip" data-chip="mauk">Kec. Mauk</button>
                </div>
                <figcaption class="mm-sr">Sketsa ilustrasi wilayah desa. Letak dan jarak tidak sesuai skala; batas desa belum dipublikasikan.</figcaption>
            </figure>
        </div>

    </div>
</section>

<!-- ==================== 3. JELAJAHI (gulir menyamping) ==================== -->
<?php if (count($kartu) > 0): ?>
<section class="mm-jelajah" data-hs>
    <div class="mm-jelajah__stick">
        <div class="mm-wadah mm-jelajah__kepala">
            <div>
                <h2 class="mm-h2" data-split>Apa saja yang bisa dibuka di situs ini</h2>
                <div class="mm-jelajah__bar" aria-hidden="true"><i data-hs-bar></i></div>
            </div>
            <p data-naik>Geser atau gulir untuk melihat semuanya. Setiap kartu membuka halaman tersendiri.</p>
        </div>
        <div class="mm-jelajah__jendela">
            <div class="mm-jelajah__lintasan" data-hs-lintasan>
                <?php foreach ($kartu as $k): ?>
                <a class="mm-kartu" href="<?= url($k['tautan']) ?>">
                    <div class="mm-kartu__foto"><img src="<?= media($k['gambar']) ?>" alt="" loading="lazy" data-hs-img></div>
                    <span class="mm-kartu__panah"><svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                    <div class="mm-kartu__teks">
                        <h3><?= e($k['judul']) ?></h3>
                        <p><?= e($k['keterangan']) ?></p>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ==================== 4. KABAR + AGENDA ==================== -->
<section class="mm-kabar">
    <div class="mm-wadah">
        <div class="mm-kabar__kepala">
            <h2 class="mm-h2" data-split>Kabar dari desa</h2>
            <a href="<?= url('/kabar') ?>" class="mm-btn mm-btn--garis" data-magnet>Semua kabar
                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>

        <?php if ($utama !== null): ?>
        <a class="mm-utama" href="<?= url('/kabar/' . $utama['slug']) ?>">
            <div class="mm-foto" data-tirai><img src="<?= media($utama['gambar']) ?>" alt="" data-parallax="-.06"></div>
            <div class="mm-utama__kartu" data-naik>
                <div class="mm-meta"><b><?= e($utama['kategori']) ?></b><span><?= tanggal_id($utama['terbit_at']) ?></span></div>
                <h3><?= e($utama['judul']) ?></h3>
                <p><?= e(potong($utama['ringkasan'], 170)) ?></p>
                <span class="mm-tautan">Baca selengkapnya <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
            </div>
        </a>
        <?php endif; ?>

        <div class="mm-kabar__baris">
            <?php foreach ($lain as $i => $b): ?>
            <a class="mm-kecil" href="<?= url('/kabar/' . $b['slug']) ?>" data-naik style="--d: <?= $i ?>">
                <div class="mm-foto" data-tirai><img src="<?= media($b['gambar']) ?>" alt="" loading="lazy"></div>
                <div class="mm-meta"><b><?= e($b['kategori']) ?></b><span><?= tanggal_id($b['terbit_at']) ?></span></div>
                <h3><?= e($b['judul']) ?></h3>
            </a>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- ==================== 4b. KEBUDAYAAN & AGENDA DESA (DITONJOLKAN) ==================== -->
<section class="mm-budaya-sorot" id="budaya-agenda" aria-labelledby="judul-budaya-agenda" style="background: linear-gradient(180deg, #14301F 0%, #0F2618 100%); color: #FFFFFF; padding-block: clamp(3.5rem, 6vw, 5.5rem);">
    <div class="mm-wadah">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 text-[#F2B544] text-xs font-bold tracking-wider uppercase mb-3">
                    <span class="w-2 h-2 rounded-full bg-[#F2B544]"></span>
                    Kebudayaan &amp; Agenda Warga
                </span>
                <h2 class="mm-h2" id="judul-budaya-agenda" style="color: #FFFFFF;" data-split>Tradisi Hidup &amp; Jadwal Kegiatan Desa</h2>
                <p class="mt-3 text-white/80 max-w-2xl text-base leading-relaxed">Dari Sedekah Bumi dan Wayang Golek hingga kerja bakti rutin—ikuti kegiatan warga Marga Mulya dan simpan jadwalnya langsung ke kalender Anda.</p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="<?= url('/profil#budaya') ?>" class="mm-btn mm-btn--terang" data-magnet>Lihat Budaya Desa</a>
                <a href="<?= url('/informasi#agenda') ?>" class="mm-btn mm-btn--kaca" data-magnet>Semua Agenda</a>
            </div>
        </div>

        <style>
        .mm-ba-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 2rem; align-items: start; }
        @media (min-width: 1024px) { .mm-ba-grid { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); } }
        .mm-ba-cards { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1rem; }
        @media (min-width: 640px) { .mm-ba-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        </style>
        <div class="mm-ba-grid">
            <!-- Sorotan Budaya -->
            <div class="mm-ba-cards">
                <article class="rounded-3xl overflow-hidden bg-white/8 border border-white/15 flex flex-col">
                    <div class="aspect-[16/10] overflow-hidden relative">
                        <img src="<?= url('assets/foto/pawai-hut42-marga-mulya.jpg') ?>" alt="Pawai Tumpeng &amp; Sedekah Bumi Desa Marga Mulya" class="w-full h-full object-cover" loading="lazy">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#F2B544] text-[#14301F] text-xs font-bold">Tradisi Tahunan</span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col gap-2">
                        <h3 class="mm-serif text-xl text-white">Sedekah Bumi &amp; Pawai Tumpeng</h3>
                        <p class="text-sm text-white/80 leading-relaxed">Syukuran hasil bumi, perikanan, dan peternakan tiap 28 September memperingati hari jadi desa sejak 1983.</p>
                    </div>
                </article>
                <article class="rounded-3xl overflow-hidden bg-white/8 border border-white/15 flex flex-col">
                    <div class="aspect-[16/10] overflow-hidden relative">
                        <img src="<?= url('assets/foto/budaya2.webp') ?>" alt="Wayang Golek dan Seni Tradisi Marga Mulya" class="w-full h-full object-cover" loading="lazy">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#2E7D4F] text-xs font-bold" style="color: #FFFFFF !important;">Seni Rakyat</span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col gap-2">
                        <h3 class="mm-serif text-xl text-white">Wayang Golek &amp; Pengajian Akbar</h3>
                        <p class="text-sm text-white/80 leading-relaxed">Pagelaran seni tradisi Sunda-Banten, pengajian warga, dan gotong royong lintas kampung di Bebulak &amp; Nagrek.</p>
                    </div>
                </article>
            </div>

            <!-- Agenda Terdekat + Google Calendar & Google Maps (Hitam-Putih Kontras Tinggi) -->
            <div class="rounded-3xl bg-white text-[#111827] border border-white/20 p-5 sm:p-6 shadow-lg min-w-0">
                <div class="pb-4 border-b border-[#111827]/15 mb-4">
                    <h3 class="mm-serif text-2xl" style="color: #111827 !important;">Agenda Terdekat</h3>
                </div>
                <?php if (count($agendaTampil) > 0): ?>
                <ul class="space-y-3">
                    <?php foreach ($agendaTampil as $a): ?>
                    <li class="p-4 rounded-2xl bg-[#F9FAFB] border border-[#111827]/15 flex flex-col gap-3">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <div class="w-14 h-14 rounded-2xl flex flex-col items-center justify-center shrink-0 leading-none" style="background-color: #111827; color: #FFFFFF;">
                                <b class="text-xl font-extrabold" style="color: #FFFFFF !important;"><?= e($a['hari']) ?></b>
                                <span class="text-[11px] font-bold uppercase mt-0.5" style="color: #FFFFFF !important;"><?= e($a['bulan']) ?></span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="font-bold text-base leading-snug" style="color: #111827 !important;"><?= e($a['judul']) ?></h4>
                                <?php if ($a['waktu'] !== ''): ?>
                                    <p class="text-xs font-semibold mt-1" style="color: #111827 !important;">Jam: <?= e($a['waktu']) ?></p>
                                <?php endif; ?>
                                <?php if ($a['lokasi'] !== ''): ?>
                                    <p class="text-xs mt-0.5" style="color: #374151 !important;">Lokasi: <?= e($a['lokasi']) ?></p>
                                <?php endif; ?>
                                <?php if ($a['deskripsi'] !== ''): ?>
                                    <p class="text-xs mt-1 line-clamp-2" style="color: #4B5563 !important;"><?= e($a['deskripsi']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 sm:pl-[4.35rem]">
                            <a href="<?= e($a['gcal']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold transition-colors" style="background-color: #111827; color: #FFFFFF !important;">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Google Calendar
                            </a>
                            <a href="<?= e($a['gmaps']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition-colors" style="background-color: #FFFFFF; color: #111827 !important; border: 1.5px solid #111827;">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Google Maps
                            </a>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php else: ?>
                <p class="text-sm text-white/75">Belum ada agenda mendatang yang dijadwalkan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- ==================== 5. GALERI BERJALAN ==================== -->
<?php if (count($galeriMuat) > 0): ?>
<section class="mm-galeri" aria-label="Potret desa dan sekitarnya">
    <div class="mm-wadah mm-galeri__kepala">
        <h2 class="mm-h2" data-split>Potret desa dan sekitarnya</h2>
        <a href="<?= url('/galeri') ?>" class="mm-btn mm-btn--garis" data-magnet>Buka galeri
            <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
    </div>
    <div class="mm-lajur">
        <?php foreach (range(0, 1) as $ulang): ?>
        <div class="mm-lajur__isi"<?= $ulang === 1 ? ' aria-hidden="true"' : '' ?>>
            <?php foreach ($baris1 as $g): ?>
            <a class="mm-foto-g" href="<?= url('/galeri') ?>"<?= $ulang === 1 ? ' tabindex="-1"' : '' ?>><img src="<?= media($g['gambar']) ?>" alt="<?= $ulang === 1 ? '' : e($g['judul']) ?>" loading="lazy"><span class="mm-foto-g__judul"><?= e($g['judul']) ?></span></a>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="mm-lajur mm-lajur--balik">
        <?php foreach (range(0, 1) as $ulang): ?>
        <div class="mm-lajur__isi"<?= $ulang === 1 ? ' aria-hidden="true"' : '' ?>>
            <?php foreach ($baris2 as $g): ?>
            <a class="mm-foto-g" href="<?= url('/galeri') ?>" tabindex="-1"><img src="<?= media($g['gambar']) ?>" alt="" loading="lazy"><span class="mm-foto-g__judul"><?= e($g['judul']) ?></span></a>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ==================== 6. KONTAK ==================== -->
<section class="mm-kontak" id="kontak-cepat">
    <div class="mm-kontak__panel">
        <div class="mm-kontak__kiri">
            <h2 class="mm-h2" data-split>Ada yang mau ditanyakan atau diusulkan?</h2>
            <p data-naik>Tulis pesan untuk petugas desa soal surat, bantuan, atau fasilitas umum yang perlu diperbaiki.</p>
            <dl class="mm-kontak__info" data-naik style="--d: 1">
                <div><dt>Kantor desa</dt><dd><?= e($alamatKantor) ?></dd></div>
                <div><dt>Jam layanan</dt><dd><?= e($jamLayanan) ?></dd></div>
            </dl>
        </div>

        <form class="mm-form" action="<?= url('/kontak/kirim') ?>" method="post" data-naik style="--d: 1">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <div style="position:absolute;left:-9999px;opacity:0"><input type="text" name="jebakan" tabindex="-1" autocomplete="off"></div>
            <div class="mm-form__dua">
                <div><label for="k-nama">Nama</label><input id="k-nama" type="text" name="nama" required autocomplete="name"></div>
                <div><label for="k-telepon">Nomor telepon atau WhatsApp</label><input id="k-telepon" type="tel" name="telepon" required autocomplete="tel"></div>
            </div>
            <div><label for="k-subjek">Perihal</label><input id="k-subjek" type="text" name="subjek" required placeholder="Contoh: syarat KTP, usulan perbaikan jalan"></div>
            <div><label for="k-isi">Pesan</label><textarea id="k-isi" name="isi" rows="4" required></textarea></div>
            <button type="submit" class="mm-btn mm-btn--gelap" data-magnet style="justify-self: start">Kirim pesan</button>
        </form>

        <div class="mm-padi" aria-hidden="true">
            <?php foreach (range(0, 27) as $i): ?><i style="--i: <?= $i ?>; --h: <?= $i % 5 ?>"></i><?php endforeach; ?>
        </div>
    </div>
</section>