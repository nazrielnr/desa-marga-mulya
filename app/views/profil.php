<?php
/** @var array $sejarah, $aparatur, $fasilitas, $agenda */
require_once APP_ROOT . '/app/views/partials/halaman.php';

$kepala = $aparatur[0] ?? null;
$lain   = array_slice($aparatur, 1);
$visi   = trim((string) pengaturan('visi'));
$misi   = array_values(array_filter(array_map('trim', explode("\n", (string) pengaturan('misi')))));

if ($visi === '') {
    $visi = 'Terwujudnya Desa Marga Mulya yang Maju, Mandiri, Sejahtera, dan Berdaya Saing Berbasis Perikanan, Pertanian, dan UMKM Warga.';
}
if ($misi === []) {
    $misi = [
        'Meningkatkan kualitas pelayanan administrasi desa yang cepat, transparan, dan mudah diakses warga.',
        'Mengoptimalkan potensi perikanan pesisir, pertanian sawah, dan jagung BUMDes melalui pemberdayaan nelayan serta petani.',
        'Mendorong pertumbuhan dan promosi UMKM serta wisata laut agar mampu menjangkau pasar yang lebih luas.',
        'Memperkuat pembangunan infrastruktur desa, ketahanan lingkungan, dan sarana umum secara gotong royong.',
        'Menjaga kerukunan, keamanan, serta pelestarian nilai budaya dan tradisi masyarakat Desa Marga Mulya.',
    ];
}

$penduduk  = statistik_grup('penduduk');
$wilayah   = statistik_grup('wilayah');
$pertanian = statistik_grup('pertanian');
$ambil = static function (array $baris, string $label): float {
    foreach ($baris as $b) {
        if ($b['label'] === $label) {
            return (float) $b['nilai'];
        }
    }
    return 0.0;
};
$laki      = $ambil($penduduk, 'Penduduk laki-laki');
$perempuan = $ambil($penduduk, 'Penduduk perempuan');
$total     = $laki + $perempuan;
$luasKm2   = pengaturan('luas_km2', '5,36');
$luasAngka = (float) str_replace(',', '.', $luasKm2);
$luasHa    = (int) round($luasAngka * 100);
$sawahHa   = (int) $ambil($pertanian, 'Lahan sawah desa');
$tidurHa   = (int) $ambil($pertanian, 'Lahan tidur dibuka');
$jagungKg  = (int) $ambil($pertanian, 'Panen jagung BUMDes');
$hargaJg   = (int) $ambil($pertanian, 'Harga jagung Bulog');
$rw        = (int) pengaturan('jumlah_rw', '5');
$rt        = (int) pengaturan('jumlah_rt', '25');
$mdpl      = pengaturan('ketinggian', '2');
$jarakKec  = pengaturan('jarak_kecamatan', '4');
$tahun     = pengaturan('tahun_berdiri', '1983');
$jabatan   = pengaturan('masa_jabatan', 'sejak 2015');
$idmSkor   = pengaturan('idm_skor', '77,01');
$idmStatus = pengaturan('idm_status', 'MAJU');
$skorAngka = (float) str_replace(',', '.', $idmSkor);

$barisWil = [];
foreach ($wilayah as $w) {
    $barisWil[] = [
        'nama'  => $w['label'],
        'luas'  => (float) $w['nilai'],
        'jiwa'  => (int) preg_replace('/\D+/', '', (string) $w['catatan']),
        'kita'  => stripos($w['label'], 'Marga Mulya') !== false,
    ];
}
$urut = $barisWil;
usort($urut, static fn ($a, $b) => $b['luas'] <=> $a['luas']);
$peringkat = 0;
foreach ($urut as $i => $r) {
    if ($r['kita']) {
        $peringkat = $i + 1;
    }
}
$maksLuas = max(array_column($barisWil, 'luas') ?: [1]);
$maksJiwa = max(array_column($barisWil, 'jiwa') ?: [1]);
$totalLuasKec = array_sum(array_column($barisWil, 'luas')) ?: 1;
$totalJiwaKec = array_sum(array_column($barisWil, 'jiwa')) ?: 1;
$persenLuasKita = 0;
$persenJiwaKita = 0;
foreach ($barisWil as $r) {
    if ($r['kita']) {
        $persenLuasKita = $r['luas'] / $totalLuasKec * 100;
        $persenJiwaKita = $r['jiwa'] / $totalJiwaKec * 100;
        break;
    }
}

$batas = [
    'Utara'   => pengaturan('batas_utara', 'Desa Ketapang & Laut Jawa'),
    'Timur'   => pengaturan('batas_timur', 'Desa Tanjung Anom'),
    'Selatan' => pengaturan('batas_selatan', 'Desa Tegal Kunir Lor & Mauk Barat'),
    'Barat'   => pengaturan('batas_barat', 'Desa Banyu Asih & Kemiri'),
];

$titikPeta = [
    [
        'id'       => 'kantor-desa',
        'nama'     => 'Kantor & Balai Desa Marga Mulya',
        'kategori' => 'Pemerintahan',
        'lat'      => -6.0364,
        'lng'      => 106.5317,
        'alamat'   => 'Jl. Raya Tanjung Kait, Kampung Bebulak RT 003/RW 003',
        'foto'     => url('assets/foto/kantor-desa-marga-mulya.jpg'),
        'desk'     => 'Pusat pelayanan administrasi kependudukan, surat pengantar, dan ruang musyawarah warga Desa Marga Mulya.',
    ],
    [
        'id'       => 'rw-01-03',
        'nama'     => 'Wilayah RW 01 – RW 03 (Kampung Bebulak)',
        'kategori' => 'Kantor RW / RT',
        'lat'      => -6.0378,
        'lng'      => 106.5305,
        'alamat'   => 'Kampung Bebulak, RW 01, RW 02 & RW 03 (15 RT)',
        'foto'     => url('assets/foto/bedah-rumah-marga-mulya.jpg'),
        'desk'     => 'Kawasan permukiman utama di sekitar jalan raya desa dan waduk, dilengkapi pos kamling swadaya warga.',
    ],
    [
        'id'       => 'rw-04-05',
        'nama'     => 'Wilayah RW 04 – RW 05 (Kampung Nagrek)',
        'kategori' => 'Kantor RW / RT',
        'lat'      => -6.0332,
        'lng'      => 106.5268,
        'alamat'   => 'Kampung Nagrek, RW 04 & RW 05 (10 RT)',
        'foto'     => url('assets/foto/panen-jagung-marga-mulya.jpg'),
        'desk'     => 'Sentra lahan ketahanan pangan jagung hibrida BUMDes Cipta Mulya Bersih dan permukiman warga bagian utara-barat.',
    ],
    [
        'id'       => 'waduk-bebulak',
        'nama'     => 'Waduk & Tanggul Kampung Bebulak',
        'kategori' => 'Fasilitas Umum',
        'lat'      => -6.0391,
        'lng'      => 106.5284,
        'alamat'   => 'Kampung Bebulak RT 01/RW 03',
        'foto'     => url('assets/foto/tanggul-bebulak-marga-mulya.jpg'),
        'desk'     => 'Penampung air irigasi sawah sekitar sekaligus titik rekreasi memancing warga, dengan tanggul 38 meter hasil swadaya.',
    ],
    [
        'id'       => 'pusling-posyandu',
        'nama'     => 'Posyandu & Layanan Kesehatan Desa',
        'kategori' => 'Kesehatan',
        'lat'      => -6.0352,
        'lng'      => 106.5335,
        'alamat'   => 'Tersebar di 4 Posyandu & Poliklinik Desa',
        'foto'     => url('assets/foto/pusling-marga-mulya.jpg'),
        'desk'     => 'Layanan pemeriksaan ibu, balita, lansia, serta lokasi kegiatan Puskesmas Keliling Puskesmas Mauk.',
    ],
    [
        'id'       => 'sawah-smartfarm',
        'nama'     => 'Area Persawahan & Smartfarm',
        'kategori' => 'Pertanian',
        'lat'      => -6.0405,
        'lng'      => 106.5328,
        'alamat'   => 'Hamparan sawah tadah hujan Desa Marga Mulya',
        'foto'     => url('assets/foto/sawah-banten.jpg'),
        'desk'     => 'Sekitar 285 ha lahan sawah desa, termasuk 40 ha lahan tidur yang dihidupkan kembali lewat pompanisasi.',
    ],
    [
        'id'       => 'pesisir-wisata',
        'nama'     => 'Akses Pesisir & Wisata Laut Mauk',
        'kategori' => 'Wisata Laut',
        'lat'      => -6.0185,
        'lng'      => 106.5368,
        'alamat'   => 'Pesisir Utara Kecamatan Mauk (± 5 km dari balai desa)',
        'foto'     => url('assets/foto/pantai-1.jpg'),
        'desk'     => 'Kawasan pantai, dermaga nelayan, dan wisata senja pesisir yang terhubung dengan aktivitas nelayan dan UMKM warga.',
    ],
    [
        'id'       => 'kantor-kecamatan',
        'nama'     => 'Kantor Kecamatan Mauk',
        'kategori' => 'Rujukan Wilayah',
        'lat'      => -6.0585,
        'lng'      => 106.5126,
        'alamat'   => 'Jl. Raya Mauk (± ' . $jarakKec . ' km dari Kantor Desa)',
        'foto'     => url('assets/foto/kantor-kecamatan-mauk.jpg'),
        'desk'     => 'Pusat pemerintahan tingkat kecamatan yang melayani 12 desa di Kecamatan Mauk.',
    ],
];

$navProfil = [
    'sejarah'        => 'Sejarah Desa',
    'aparatur'       => 'Aparatur Desa',
    'letak'          => 'Letak Geografis',
    'peta-fasilitas' => 'Peta & Fasilitas',
    'budaya'         => 'Budaya & Agenda',
    'wilayah'        => 'Posisi Kecamatan',
    'visi'           => 'Visi, Misi & IDM',
];

$bln = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$agendaBudaya = [];
foreach ($agenda ?? [] as $a) {
    $ts = strtotime($a['tanggal']);
    $agendaBudaya[] = [
        'id'     => (int) ($a['id'] ?? 0),
        'hari'   => date('j', $ts),
        'bulan'  => $bln[(int) date('n', $ts) - 1],
        'judul'  => $a['judul'],
        'waktu'  => trim((string) ($a['waktu'] ?? '')),
        'lokasi' => trim((string) ($a['lokasi'] ?? '')),
        'gcal'   => agenda_google_calendar_url($a),
        'gmaps'  => agenda_google_maps_url($a),
    ];
}
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<style>
body.hal-profil {
  background-image: linear-gradient(180deg, rgba(242,246,234,0.88), rgba(242,246,234,0.96)), url('<?= e(url('assets/foto/kantor-desa-marga-mulya.jpg')) ?>');
  background-size: cover;
  background-attachment: fixed;
  background-position: center;
}
@media (max-width: 1023px), (hover: none) {
  body.hal-profil { background-attachment: scroll; }
}
.hl-profil, .hl-profil .hl-bagian--lembut {
  background: transparent;
}
.pr-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  gap: 2rem;
  align-items: start;
}
@media (min-width: 1024px) {
  .pr-layout {
    grid-template-columns: 230px minmax(0, 1fr);
    gap: 2.5rem;
  }
}
.pr-nav {
  position: sticky;
  top: 90px;
  z-index: 20;
  background: rgba(251, 252, 247, .92);
  backdrop-filter: blur(12px);
  border: 1px solid rgba(20, 48, 31, .12);
  border-radius: 22px;
  padding: 1rem;
  box-shadow: 0 12px 30px -20px rgba(20, 48, 31, .3);
}
.pr-nav__judul {
  font-size: .72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .08em;
  color: var(--hl-ink3);
  padding: .25rem .6rem .6rem;
}
.pr-nav ol {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-wrap: nowrap;
  overflow-x: auto;
  gap: .35rem;
}
@media (min-width: 1024px) {
  .pr-nav ol {
    flex-direction: column;
    overflow-x: visible;
  }
}
.pr-nav a {
  display: block;
  white-space: nowrap;
  padding: .55rem .85rem;
  border-radius: 12px;
  font-size: .88rem;
  font-weight: 500;
  color: var(--hl-ink2);
  text-decoration: none;
  transition: background-color .2s, color .2s;
}
.pr-nav a:hover {
  background: rgba(46, 125, 79, .1);
  color: var(--hl-ink);
}
.pr-nav a.is-aktif {
  background: #14301F;
  color: #FFFFFF;
  font-weight: 600;
}
.pr-isi > .hl-bagian {
  padding-block: clamp(2.2rem, 4vw, 3.4rem);
}
.pr-peta-kotak {
  background: #FBFDF7;
  border: 1px solid rgba(20, 48, 31, .14);
  border-radius: 28px;
  overflow: hidden;
  box-shadow: 0 22px 46px -28px rgba(20, 48, 31, .28);
}
#profil-leaflet-map {
  width: 100%;
  height: 430px;
  z-index: 1;
}
@media (max-width: 639px) {
  #profil-leaflet-map { height: 320px; }
}
.pr-fasil-btn {
  width: 100%;
  text-align: left;
  padding: .85rem 1rem;
  border-radius: 16px;
  border: 1px solid rgba(20, 48, 31, .12);
  background: #FFFFFF;
  transition: all .2s ease;
  cursor: pointer;
}
.pr-fasil-btn:hover {
  border-color: #2E7D4F;
  background: #F3F8EE;
}
.pr-fasil-btn.is-aktif {
  background: #14301F;
  border-color: #14301F;
  color: #FFFFFF;
}
.pr-fasil-btn.is-aktif small {
  color: #F2B544 !important;
}
.pr-fasil-btn.is-aktif span {
  color: rgba(255, 255, 255, .78) !important;
}
.bw-agenda {
  background: #FFFFFF;
  color: #111827;
  border: 1.5px solid #111827;
  border-radius: 26px;
}
.bw-agenda h3,
.bw-agenda h4,
.bw-agenda p {
  color: #111827 !important;
}
.bw-agenda .bw-muted {
  color: #4B5563 !important;
}
.bw-agenda .bw-tgl {
  background: #111827 !important;
  color: #FFFFFF !important;
}
.bw-agenda .bw-tgl b,
.bw-agenda .bw-tgl span {
  color: #FFFFFF !important;
}
.bw-agenda a.bw-btn-hitam {
  background: #111827 !important;
  color: #FFFFFF !important;
  border: 1px solid #111827 !important;
}
.bw-agenda a.bw-btn-hitam:hover {
  background: #374151 !important;
}
.bw-agenda a.bw-btn-putih {
  background: #FFFFFF !important;
  color: #111827 !important;
  border: 1px solid #111827 !important;
}
.bw-agenda a.bw-btn-putih:hover {
  background: #F3F4F6 !important;
}
.pr-peta-bar {
  background-color: #14301F;
  color: #FFFFFF !important;
  padding: .9rem 1.25rem;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: .75rem;
}
.pr-peta-bar span {
  color: #FFFFFF !important;
}
.pr-peta-bar button {
  color: #FFFFFF !important;
  background-color: rgba(255, 255, 255, .16);
  border: 1px solid rgba(255, 255, 255, .25);
  padding: .4rem .8rem;
  border-radius: 8px;
  font-size: .75rem;
  font-weight: 700;
  cursor: pointer;
}
.pr-peta-bar button:hover {
  background-color: rgba(255, 255, 255, .28);
}
.pr-peta-bar button#peta-reset {
  background-color: #F2B544 !important;
  color: #14301F !important;
  border-color: #F2B544 !important;
}
.pr-peta-bawah {
  padding: 1.25rem 1.5rem;
  background-color: #F2F6EA;
  border-top: 1px solid rgba(20, 48, 31, .12);
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  gap: 1.5rem;
  align-items: start;
}
@media (min-width: 900px) {
  .pr-peta-bawah {
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
  }
}
.pr-agenda-grid {
  list-style: none;
  margin: 0;
  padding: 0;
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  gap: .85rem;
}
@media (min-width: 768px) {
  .pr-agenda-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}
.pr-budaya-grid {
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  gap: 1.25rem;
}
@media (min-width: 768px) {
  .pr-budaya-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}
</style>

<div class="hl hl-profil">

    <!-- ============================ HERO & METRIK ============================ -->
    <header class="hl-hero" id="ringkasan">
        <div class="hl-wadah hl-hero__grid hl-hero__grid--foto">
            <div class="hl-hero__teks">
                <span class="hl-eyebrow" data-naik><i></i> Profil Desa &middot; Kec. <?= e(pengaturan('kecamatan')) ?>, Kab. <?= e(pengaturan('kabupaten')) ?></span>
                <h1 class="hl-h1" data-split>Mengenal Marga Mulya dari dekat.</h1>
                <p class="hl-lead" data-scrub>Dimekarkan dari Desa Ketapang pada <?= e($tahun) ?>, Marga Mulya adalah desa pesisir dataran rendah di utara Tangerang. <?= e(angka($total)) ?> warga di <?= $rw ?> RW dan <?= $rt ?> RT hidup dari sektor perikanan laut, peternakan, pertanian, serta industri dan UMKM.</p>
                <div class="hl-aksi" data-naik style="--d:2">
                    <a href="#peta-fasilitas" class="hl-btn hl-btn--isi" data-gulir-ke="#peta-fasilitas" data-magnet>Buka Peta &amp; Fasilitas <span aria-hidden="true">&darr;</span></a>
                    <a href="#aparatur" class="hl-btn hl-btn--garis" data-gulir-ke="#aparatur" data-magnet>Kenali Aparatur</a>
                </div>
            </div>

            <figure class="hl-bingkai" data-naik style="--d:1">
                <div class="hl-bingkai__foto" data-tirai>
                    <img src="<?= e(url('assets/foto/kantor-desa-marga-mulya.jpg')) ?>" alt="Kantor Desa Marga Mulya di Kampung Bebulak" loading="eager" data-parallax="0.05">
                </div>
                <figcaption>
                    <span><small>Pusat pemerintahan</small><b>Kampung Bebulak &middot; Kode Pos <?= e(pengaturan('kode_pos', '15532')) ?></b></span>
                    <span class="hl-pil"><?= e($jarakKec) ?> km ke Kec. Mauk</span>
                </figcaption>
            </figure>
        </div>

        <div class="hl-wadah">
            <ul class="hl-metrik">
                <li data-naik><b><span data-count="<?= (int) $total ?>" data-des="0"><?= e(angka($total)) ?></span></b><span>jiwa penduduk (<?= e(angka($laki)) ?> L &middot; <?= e(angka($perempuan)) ?> P)</span></li>
                <li data-naik style="--d:1"><b><span data-count="<?= $luasAngka ?>" data-des="2"><?= e($luasKm2) ?></span><small> km²</small></b><span><?= $luasHa ?> hektare<?= $peringkat > 0 ? ' &middot; terluas ke-' . $peringkat . ' di Mauk' : '' ?></span></li>
                <li data-naik style="--d:2"><b><span data-count="<?= $rt ?>" data-des="0"><?= $rt ?></span><small> RT</small></b><span>terbagi dalam <?= $rw ?> RW</span></li>
                <li data-naik style="--d:3"><b><span data-count="<?= $sawahHa ?>" data-des="0"><?= $sawahHa ?></span><small> ha</small></b><span>lahan sawah &amp; pesisir</span></li>
            </ul>
        </div>
    </header>

    <!-- ============================ BADAN PROFIL + SIDEBAR NAV ============================ -->
    <div class="hl-wadah pr-layout pb-12">

        <!-- SIDEBAR NAVBAR -->
        <aside class="pr-nav" aria-label="Navigasi bagian profil">
            <div class="pr-nav__judul">Bagian Profil</div>
            <ol>
                <?php $idx = 0; foreach ($navProfil as $idBagian => $labelBagian): ?>
                <li>
                    <a href="#<?= e($idBagian) ?>" data-gulir-ke="#<?= e($idBagian) ?>" data-pr-spy="<?= e($idBagian) ?>" class="<?= $idx === 0 ? 'is-aktif' : '' ?>">
                        <?= e($labelBagian) ?>
                    </a>
                </li>
                <?php $idx++; endforeach; ?>
            </ol>
        </aside>

        <div class="pr-isi min-w-0">

            <!-- ============================ 1. SEJARAH (SETELAH ANGKA PENDUDUK) ============================ -->
            <section class="hl-bagian" id="sejarah" aria-labelledby="judul-sejarah">
                <div class="hl-sejarah">
                    <div class="hl-sejarah__kiri">
                        <div class="hl-lekat">
                            <span class="hl-eyebrow" data-naik><i></i> Napak tilas</span>
                            <h2 class="hl-h2" id="judul-sejarah" data-split><?= e($sejarah['judul'] ?? 'Sejarah Desa') ?></h2>
                            <div class="hl-baca" data-naik style="--d:1"><?= $sejarah['isi'] ?? '' ?></div>
                        </div>
                    </div>

                    <ol class="hl-garis" data-hl-garis aria-label="Tonggak perjalanan desa">
                        <li class="hl-garis__item">
                            <span class="hl-garis__waktu">28 Sep 1983</span>
                            <h3>Dimekarkan dari Desa Ketapang</h3>
                            <p>Marga Mulya berdiri sebagai desa sendiri di Kecamatan Mauk, Kabupaten Tangerang.</p>
                        </li>
                        <li class="hl-garis__item">
                            <span class="hl-garis__waktu">1984 &ndash; 2014</span>
                            <h3>Tiga kepala desa terdahulu</h3>
                            <p>Masdik (1984&ndash;1992), Suhaemi E (1993&ndash;2002 dan 2008&ndash;2014), serta Tasudin S (2002&ndash;2008).</p>
                        </li>
                        <li class="hl-garis__item">
                            <span class="hl-garis__waktu">Sejak 2015</span>
                            <h3>Kepemimpinan <?= e($kepala['nama'] ?? 'kepala desa') ?></h3>
                            <p>Kepala desa saat ini memimpin <?= e($jabatan) ?>.</p>
                        </li>
                        <?php if ($tidurHa > 0): ?>
                        <li class="hl-garis__item">
                            <span class="hl-garis__waktu">2024</span>
                            <h3><?= $tidurHa ?> hektare lahan tidur digarap lagi</h3>
                            <p>Lahan yang lama terbengkalai dibuka kembali lewat program Smartfarm. Sumber: BSIP Banten.</p>
                        </li>
                        <?php endif; ?>
                        <li class="hl-garis__item">
                            <span class="hl-garis__waktu">28 Sep 2025</span>
                            <h3>Hari jadi pertama: HUT ke-42</h3>
                            <p>Pawai tumpeng hasil bumi, tasyakuran, dan penghargaan kepada tiga mantan kepala desa. Sumber: Tangerang Ekspres.</p>
                        </li>
                        <?php if ($jagungKg > 0): ?>
                        <li class="hl-garis__item">
                            <span class="hl-garis__waktu">Mei 2026</span>
                            <h3>Panen jagung BUMDes <?= e(angka($jagungKg)) ?> kg</h3>
                            <p>Hasil panen diserap Bulog<?= $hargaJg > 0 ? ' dengan harga Rp' . e(angka($hargaJg)) . ' per kilogram' : '' ?>. Sumber: Tangerang Ekspres.</p>
                        </li>
                        <?php endif; ?>
                    </ol>
                </div>
            </section>

            <!-- ============================ 2. APARATUR (LANGSUNG SETELAH SEJARAH) ============================ -->
            <section class="hl-bagian" id="aparatur" aria-labelledby="judul-aparatur">
                <div class="hl-kepala">
                    <div>
                        <span class="hl-eyebrow" data-naik><i></i> Pemerintahan desa</span>
                        <h2 class="hl-h2" id="judul-aparatur" data-split>Orang-orang yang melayani.</h2>
                    </div>
                    <p class="hl-sub" data-naik style="--d:1"><?= count($aparatur) ?> aparatur melayani <?= $rw ?> RW dan <?= $rt ?> RT.</p>
                </div>

                <?php if ($kepala): ?>
                    <article class="hl-kades" data-naik>
                        <div class="hl-kades__inisial" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($kepala['nama'], 0, 2))) ?></div>
                        <div>
                            <span class="hl-eyebrow hl-eyebrow--terang"><?= e($kepala['jabatan']) ?></span>
                            <h3><?= e($kepala['nama']) ?></h3>
                            <p>Menjabat <?= e($jabatan) ?>.</p>
                        </div>
                        <span class="hl-pil hl-pil--terang">Aktif menjabat</span>
                    </article>
                <?php endif; ?>

                <div class="hl-orang">
                    <?php foreach ($lain as $i => $a): ?>
                        <article class="hl-orang__kartu" data-naik style="--d:<?= $i % 3 ?>">
                            <span class="hl-orang__ini" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($a['nama'], 0, 2))) ?></span>
                            <div><small><?= e($a['jabatan']) ?></small><b><?= e($a['nama']) ?></b></div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- ============================ 3. LETAK GEOGRAFIS (TANPA ANIMASI, SINGKAT) ============================ -->
            <section class="hl-bagian" id="letak" aria-labelledby="judul-letak">
                <div class="bg-[#FBFDF7] border border-[#14301F]/12 rounded-3xl p-6 sm:p-8">
                    <span class="hl-eyebrow"><i></i> Letak geografis</span>
                    <h2 class="hl-h2 mt-2" id="judul-letak">Dataran rendah di pesisir utara Tangerang.</h2>
                    <p class="mt-3 text-[#3E5446] text-base leading-relaxed max-w-3xl">
                        Desa Marga Mulya berada pada ketinggian sekitar <strong><?= e($mdpl) ?> mdpl</strong> dengan kontur datar di Kecamatan Mauk (kode wilayah <?= e(pengaturan('kode_wilayah', '36.03.08.2008')) ?>, kode pos <?= e(pengaturan('kode_pos', '15532')) ?>). Lokasinya strategis di antara lahan persawahan dan kawasan pesisir Laut Jawa.
                    </p>
                    <dl class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-5">
                        <div class="p-3.5 rounded-2xl bg-[#F2F6EA] border border-[#14301F]/10">
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-[#66796D]">Utara</dt>
                            <dd class="text-sm font-semibold text-[#14301F] mt-1"><?= e($batas['Utara']) ?></dd>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#F2F6EA] border border-[#14301F]/10">
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-[#66796D]">Timur</dt>
                            <dd class="text-sm font-semibold text-[#14301F] mt-1"><?= e($batas['Timur']) ?></dd>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#F2F6EA] border border-[#14301F]/10">
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-[#66796D]">Selatan</dt>
                            <dd class="text-sm font-semibold text-[#14301F] mt-1"><?= e($batas['Selatan']) ?></dd>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#F2F6EA] border border-[#14301F]/10">
                            <dt class="text-[11px] font-bold uppercase tracking-wider text-[#66796D]">Barat</dt>
                            <dd class="text-sm font-semibold text-[#14301F] mt-1"><?= e($batas['Barat']) ?></dd>
                        </div>
                    </dl>
                </div>
            </section>

            <!-- ============================ 4. MAP INTERAKTIF & FASILITAS TERSINKRONISASI ============================ -->
            <section class="hl-bagian" id="peta-fasilitas" aria-labelledby="judul-peta-fasilitas">
                <div class="hl-kepala">
                    <div>
                        <span class="hl-eyebrow" data-naik><i></i> Peta &amp; Fasilitas Desa</span>
                        <h2 class="hl-h2" id="judul-peta-fasilitas" data-split>Jelajahi titik kantor, RW/RT, dan fasilitas.</h2>
                    </div>
                    <p class="hl-sub" data-naik style="--d:1">Gunakan tombol zoom (+/-) atau ketuk penanda di peta maupun daftar lokasi di bawah untuk memunculkan foto dan detail fasilitasnya.</p>
                </div>

                <div class="pr-peta-kotak">
                    <!-- Toolbar Peta -->
                    <div class="pr-peta-bar">
                        <div class="flex items-center gap-2 text-sm font-semibold">
                            <span class="w-2.5 h-2.5 rounded-full inline-block" style="background-color: #F2B544;"></span>
                            <span>Peta Interaktif Desa Marga Mulya (6°02'11"S 106°31'54"E)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" id="peta-zoom-in">+ Zoom In</button>
                            <button type="button" id="peta-zoom-out">- Zoom Out</button>
                            <button type="button" id="peta-reset">Reset Peta</button>
                        </div>
                    </div>

                    <!-- Kanvas Peta Leaflet -->
                    <div id="profil-leaflet-map" aria-label="Peta interaktif Desa Marga Mulya yang dapat diperbesar dan diperkecil"></div>

                    <!-- Panel Sinkronisasi: Daftar Titik + Foto Fasilitas (muncul saat diklik) -->
                    <div class="pr-peta-bawah">
                        <div class="space-y-2 max-h-[380px] overflow-y-auto pr-1 min-w-0">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#66796D] mb-2">Pilih Titik Lokasi (<?= count($titikPeta) ?> titik)</p>
                            <?php foreach ($titikPeta as $t): ?>
                            <button type="button" class="pr-fasil-btn" data-peta-titik="<?= e($t['id']) ?>">
                                <small class="block text-[11px] font-bold uppercase tracking-wider text-[#2E7D4F]"><?= e($t['kategori']) ?></small>
                                <strong class="block text-sm font-bold mt-0.5"><?= e($t['nama']) ?></strong>
                                <span class="block text-xs text-[#66796D] mt-0.5"><?= e($t['alamat']) ?></span>
                            </button>
                            <?php endforeach; ?>
                        </div>

                        <div class="min-w-0" id="peta-foto-panel">
                            <div id="peta-foto-kosong" class="rounded-2xl border-2 border-dashed border-[#14301F]/20 bg-white/80 p-8 text-center flex flex-col items-center justify-center min-h-[260px]">
                                <svg class="w-10 h-10 text-[#2E7D4F] mb-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <p class="font-bold text-[#14301F] text-base">Ketuk titik di peta atau daftar lokasi</p>
                                <p class="text-sm text-[#66796D] mt-1 max-w-xs">Foto fasilitas dan keterangan lokasi akan langsung muncul di sini saat Anda memilih salah satu titik.</p>
                            </div>

                            <article id="peta-foto-isi" class="hidden rounded-2xl overflow-hidden bg-white border border-[#14301F]/15 shadow-sm">
                                <div class="aspect-[16/10] bg-[#DCE5D5] relative overflow-hidden">
                                    <img id="peta-foto-img" src="" alt="" class="w-full h-full object-cover">
                                    <span id="peta-foto-kat" class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold" style="background-color: #14301F; color: #FFFFFF !important;"></span>
                                </div>
                                <div class="p-5">
                                    <h3 id="peta-foto-nama" class="mm-serif text-xl text-[#14301F]"></h3>
                                    <p id="peta-foto-alamat" class="text-xs font-semibold text-[#2E7D4F] mt-1"></p>
                                    <p id="peta-foto-desk" class="text-sm text-[#3E5446] leading-relaxed mt-2"></p>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>

                <?php if ($fasilitas !== []): ?>
                <div class="mt-8">
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <h3 class="font-bold text-lg text-[#14301F]">Rekap Sarana &amp; Prasarana Desa</h3>
                        <a class="hl-tautan" href="<?= e(url('/informasi')) ?>">Lihat seluruh data desa &rarr;</a>
                    </div>
                    <div class="hl-fasil">
                        <?php foreach ($fasilitas as $i => $f): ?>
                            <div class="hl-fasil__kotak" data-naik style="--d:<?= $i % 3 ?>">
                                <small><?= e($f['label']) ?></small>
                                <b><span data-count="<?= (int) $f['nilai'] ?>" data-des="0"><?= e(angka((float) $f['nilai'])) ?></span></b>
                                <em><?= e($f['satuan']) ?></em>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </section>

            <!-- ============================ 5. BUDAYA, KESENIAN & AGENDA (SEBELUM POSISI & VISI) ============================ -->
            <section class="hl-bagian" id="budaya" aria-labelledby="judul-budaya">
                <div class="hl-kepala">
                    <div>
                        <span class="hl-eyebrow" data-naik><i></i> Budaya, kesenian &amp; agenda</span>
                        <h2 class="hl-h2" id="judul-budaya" data-split>Tradisi yang terus dirawat bersama.</h2>
                    </div>
                    <p class="hl-sub" data-naik style="--d:1">Setiap tahun, warga Marga Mulya menghidupkan kembali tradisi syukur panen, seni pertunjukan rakyat, dan gotong royong lintas kampung.</p>
                </div>

                <?php if (count($agendaBudaya) > 0): ?>
                <div class="bw-agenda" style="margin-bottom: 2.25rem; padding: 1.5rem 1.75rem;">
                    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding-bottom: 1rem; border-bottom: 1px solid rgba(17,24,39,.15); margin-bottom: 1.1rem;">
                        <h3 class="mm-serif text-2xl" style="margin: 0;">Agenda Budaya &amp; Kegiatan Mendatang</h3>
                        <a href="<?= e(url('/informasi#agenda')) ?>" style="font-size: .8rem; font-weight: 700; text-decoration: underline; color: #111827 !important;">Lihat semua agenda &rarr;</a>
                    </div>
                    <ul class="pr-agenda-grid">
                        <?php foreach ($agendaBudaya as $a): ?>
                        <li style="padding: 1.05rem; border-radius: 16px; background-color: #F9FAFB; border: 1px solid rgba(17,24,39,.15); display: flex; flex-direction: column; justify-content: space-between; gap: .85rem;">
                            <div style="display: flex; align-items: flex-start; gap: .9rem;">
                                <div class="bw-tgl" style="width: 54px; height: 54px; border-radius: 14px; display: flex; flex-direction: column; align-items: center; justify-content: center; flex: none; line-height: 1;">
                                    <b style="font-size: 1.2rem; font-weight: 800;"><?= e($a['hari']) ?></b>
                                    <span style="font-size: .68rem; font-weight: 700; text-transform: uppercase; margin-top: 3px;"><?= e($a['bulan']) ?></span>
                                </div>
                                <div style="min-width: 0; flex: 1;">
                                    <h4 style="margin: 0; font-weight: 700; font-size: .95rem; line-height: 1.35;"><?= e($a['judul']) ?></h4>
                                    <?php if ($a['waktu'] !== ''): ?><p style="margin: .25rem 0 0; font-size: .78rem; font-weight: 600;">Jam: <?= e($a['waktu']) ?></p><?php endif; ?>
                                    <?php if ($a['lokasi'] !== ''): ?><p class="bw-muted" style="margin: .15rem 0 0; font-size: .78rem; line-height: 1.4;">Lokasi: <?= e($a['lokasi']) ?></p><?php endif; ?>
                                </div>
                            </div>
                            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: .5rem;">
                                <a href="<?= e($a['gcal']) ?>" target="_blank" rel="noopener noreferrer" class="bw-btn-hitam" style="padding: .5rem .85rem; border-radius: 10px; font-size: .76rem; font-weight: 700; text-decoration: none;">+ Google Calendar</a>
                                <a href="<?= e($a['gmaps']) ?>" target="_blank" rel="noopener noreferrer" class="bw-btn-putih" style="padding: .5rem .85rem; border-radius: 10px; font-size: .76rem; font-weight: 600; text-decoration: none;">Google Maps</a>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <div class="pr-budaya-grid">
                    <article class="rounded-3xl bg-[#FBFDF7] border border-[#14301F]/12 overflow-hidden flex flex-col">
                        <div class="aspect-[16/10] overflow-hidden relative bg-[#DCE5D5]">
                            <img src="<?= e(url('assets/foto/pawai-hut42-marga-mulya.jpg')) ?>" alt="Pawai HUT ke-42 dan Sedekah Bumi Desa Marga Mulya" class="w-full h-full object-cover" loading="lazy">
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-semibold" style="background-color: #14301F; color: #FFFFFF !important;">Tradisi Tahunan</span>
                        </div>
                        <div class="p-5 flex-1">
                            <h3 class="mm-serif text-xl text-[#14301F]">Sedekah Bumi &amp; Pawai Tumpeng</h3>
                            <p class="text-sm text-[#3E5446] leading-relaxed mt-2">Warga dari tiap RT/RW membawa hasil pertanian, perikanan, dan peternakan untuk tasyakuran HUT Desa setiap 28 September.</p>
                        </div>
                    </article>

                    <article class="rounded-3xl bg-[#FBFDF7] border border-[#14301F]/12 overflow-hidden flex flex-col">
                        <div class="aspect-[16/10] overflow-hidden relative bg-[#DCE5D5]">
                            <img src="<?= e(url('assets/foto/budaya2.webp')) ?>" alt="Pertunjukan Wayang Golek dan Seni Tradisi" class="w-full h-full object-cover" loading="lazy">
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-semibold" style="background-color: #14301F; color: #FFFFFF !important;">Seni Pertunjukan</span>
                        </div>
                        <div class="p-5 flex-1">
                            <h3 class="mm-serif text-xl text-[#14301F]">Wayang Golek &amp; Seni Rakyat</h3>
                            <p class="text-sm text-[#3E5446] leading-relaxed mt-2">Pagelaran wayang golek dan pentas kesenian daerah menjadi ruang bertemunya warga lintas generasi.</p>
                        </div>
                    </article>

                    <article class="rounded-3xl bg-[#FBFDF7] border border-[#14301F]/12 overflow-hidden flex flex-col">
                        <div class="aspect-[16/10] overflow-hidden relative bg-[#DCE5D5]">
                            <img src="<?= e(url('assets/foto/tanggul-bebulak-marga-mulya.jpg')) ?>" alt="Gotong Royong Warga Kampung Bebulak" class="w-full h-full object-cover" loading="lazy">
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-semibold" style="background-color: #14301F; color: #FFFFFF !important;">Keguyuban Warga</span>
                        </div>
                        <div class="p-5 flex-1">
                            <h3 class="mm-serif text-xl text-[#14301F]">Gotong Royong &amp; Pengajian Akbar</h3>
                            <p class="text-sm text-[#3E5446] leading-relaxed mt-2">Warga Kampung Bebulak, Nagrek, dan sekitarnya rutin menggelar pengajian akbar, kerja bakti, dan swadaya fasilitas desa.</p>
                        </div>
                    </article>
                </div>
            </section>

            <!-- ============================ 6. POSISI DI KECAMATAN ============================ -->
            <section class="hl-bagian" id="wilayah" aria-labelledby="judul-wilayah">
                <div class="hl-kepala">
                    <div>
                        <span class="hl-eyebrow" data-naik><i></i> Posisi di kecamatan</span>
                        <h2 class="hl-h2" id="judul-wilayah" data-split>Satu dari dua belas desa.</h2>
                    </div>
                    <p class="hl-sub" data-naik style="--d:1">Bandingkan Marga Mulya dengan desa-desa tetangga di Kecamatan Mauk. Ketuk tombol untuk berganti ukuran.</p>
                </div>

                <div class="hl-panel" data-in data-hl-banding>
                    <div class="hl-panel__atas">
                        <div class="hl-segmen" role="group" aria-label="Ukuran pembanding">
                            <button type="button" class="is-aktif" data-hl-ukuran="luas" aria-pressed="true">Luas wilayah</button>
                            <button type="button" data-hl-ukuran="jiwa" aria-pressed="false">Jumlah penduduk</button>
                        </div>
                        <span
                            class="hl-pil hl-pil--hijau"
                            data-hl-persen
                            data-teks-luas="Marga Mulya: <?= e(number_format($persenLuasKita, 2, ',', '.')) ?>% luas kecamatan"
                            data-teks-jiwa="Marga Mulya: <?= e(number_format($persenJiwaKita, 2, ',', '.')) ?>% penduduk kecamatan"
                        >Marga Mulya: <?= e(number_format($persenLuasKita, 2, ',', '.')) ?>% luas kecamatan</span>
                    </div>
                    <ol class="hl-batang">
                        <?php foreach ($barisWil as $i => $r): ?>
                            <li class="<?= $r['kita'] ? 'is-kita' : '' ?>" data-luas="<?= $r['luas'] ?>" data-jiwa="<?= $r['jiwa'] ?>" style="--i:<?= $i ?>;--w:<?= round($r['luas'] / $maksLuas * 100, 2) ?>%">
                                <span class="hl-batang__nama"><?= e($r['nama']) ?></span>
                                <span class="hl-batang__trek"><i></i></span>
                                <span class="hl-batang__nilai" data-hl-nilai><?= e(number_format($r['luas'], 2, ',', '.')) ?> km²</span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                    <p class="hl-sumber">Sumber: Wikipedia (<a href="https://id.wikipedia.org/wiki/Marga_Mulya,_Mauk,_Tangerang" target="_blank" rel="noopener noreferrer" style="text-decoration: underline;">Marga Mulya, Mauk, Tangerang</a>) &amp; BPS Kecamatan Mauk.</p>
                </div>
            </section>

            <!-- ============================ 7. VISI, MISI, STATUS ============================ -->
            <section class="hl-bagian hl-bagian--rapat" id="visi" aria-labelledby="judul-visi">
                <h2 class="hl-sr" id="judul-visi">Visi, misi, dan status pembangunan</h2>
                <style>
                .hl-bagian--rapat .hl-dua { align-items: start; }
                .hl-visi blockquote { margin: .45rem 0 0; }
                .hl-visi__pemisah { margin: 1.05rem 0 0; padding-top: 1.05rem; border-top: 1px solid rgba(255, 255, 255, .14); }
                .hl-visi .hl-misi { margin-top: .55rem; }
                .hl-idm { align-self: start; height: fit-content; }
                </style>
                <div class="hl-dua">
                    <article class="hl-gelap hl-gelap--sederhana hl-visi" data-naik>
                        <span class="hl-eyebrow hl-eyebrow--terang"><i></i> Visi desa</span>
                        <blockquote>&ldquo;<?= e($visi) ?>&rdquo;</blockquote>
                        <?php if ($misi !== []): ?>
                            <div class="hl-visi__pemisah">
                                <span class="hl-eyebrow hl-eyebrow--terang"><i></i> Misi desa</span>
                            </div>
                            <ol class="hl-misi">
                                <?php foreach ($misi as $i => $m): ?><li><span><?= $i + 1 ?></span><?= e($m) ?></li><?php endforeach; ?>
                            </ol>
                        <?php endif; ?>
                    </article>

                    <article class="hl-kartu hl-idm" data-in>
                        <span class="hl-eyebrow hl-eyebrow--polos">Status pembangunan</span>
                        <div class="hl-idm__isi">
                            <div class="hl-cincin" style="--p:<?= min(1, max(0, $skorAngka / 100)) ?>">
                                <svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="52" class="trek"/><circle cx="60" cy="60" r="52" class="isi" transform="rotate(-90 60 60)"/></svg>
                                <b><span data-count="<?= $skorAngka ?>" data-des="2"><?= e($idmSkor) ?></span></b>
                            </div>
                            <div>
                                <strong class="hl-idm__status"><?= e($idmStatus) ?></strong>
                                <p>Indeks Desa Membangun 2025. Naik dari &ldquo;berkembang&rdquo; pada 2021 menjadi &ldquo;maju&rdquo; sejak 2022.</p>
                            </div>
                        </div>
                        <p class="hl-sumber">Sumber: Kemendesa, Indeks Desa 2025.</p>
                    </article>
                </div>
            </section>

            <!-- ============================ AJAKAN ============================ -->
            <section class="hl-bagian hl-bagian--rapat" aria-labelledby="judul-lanjut">
                <div class="hl-gelap hl-gelap--sederhana" data-skala>
                    <div class="hl-gelap__teks">
                        <span class="hl-eyebrow hl-eyebrow--terang"><i></i> Selanjutnya</span>
                        <h2 class="hl-h2 hl-h2--terang" id="judul-lanjut">Butuh surat, data, atau ingin bertamu?</h2>
                        <p>Urus surat tanpa antre panjang, baca data desa lengkap dengan sumbernya, atau lihat usaha warga &amp; wisata laut yang bisa dihubungi langsung.</p>
                        <div class="hl-aksi">
                            <a class="hl-btn hl-btn--padi" href="<?= e(url('/layanan')) ?>" data-magnet>Layanan surat</a>
                            <a class="hl-btn hl-btn--terang" href="<?= e(url('/informasi')) ?>">Data desa</a>
                            <a class="hl-btn hl-btn--terang" href="<?= e(url('/potensi')) ?>">UMKM &amp; Wisata Laut</a>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
(function () {
    // 1. Scroll-spy untuk navbar samping Profil
    const navLinks = Array.from(document.querySelectorAll('[data-pr-spy]'));
    if (navLinks.length > 0 && 'IntersectionObserver' in window) {
        const mapLink = new Map();
        navLinks.forEach((a) => mapLink.set(a.getAttribute('data-pr-spy'), a));
        const obs = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const id = entry.target.getAttribute('id');
                    if (mapLink.has(id)) {
                        navLinks.forEach((l) => l.classList.remove('is-aktif'));
                        mapLink.get(id).classList.add('is-aktif');
                    }
                }
            });
        }, { rootMargin: '-20% 0px -60% 0px', threshold: 0.01 });
        navLinks.forEach((a) => {
            const target = document.getElementById(a.getAttribute('data-pr-spy'));
            if (target) obs.observe(target);
        });
    }

    // 2. Peta Interaktif Leaflet + Sinkronisasi Foto Fasilitas
    const dataTitik = <?= json_encode($titikPeta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    const mapEl = document.getElementById('profil-leaflet-map');
    if (!mapEl || typeof L === 'undefined') return;

    const pusatAwal = [-6.0364, 106.5317];
    const map = L.map('profil-leaflet-map', {
        center: pusatAwal,
        zoom: 14,
        scrollWheelZoom: false
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const markers = new Map();
    const btns = Array.from(document.querySelectorAll('[data-peta-titik]'));
    const fotoKosong = document.getElementById('peta-foto-kosong');
    const fotoIsi = document.getElementById('peta-foto-isi');
    const fotoImg = document.getElementById('peta-foto-img');
    const fotoKat = document.getElementById('peta-foto-kat');
    const fotoNama = document.getElementById('peta-foto-nama');
    const fotoAlamat = document.getElementById('peta-foto-alamat');
    const fotoDesk = document.getElementById('peta-foto-desk');

    function pilihTitik(id, fly = true) {
        const item = dataTitik.find((t) => t.id === id);
        if (!item) return;

        btns.forEach((b) => b.classList.toggle('is-aktif', b.getAttribute('data-peta-titik') === id));

        if (fotoKosong) fotoKosong.classList.add('hidden');
        if (fotoIsi) {
            fotoIsi.classList.remove('hidden');
            fotoImg.src = item.foto;
            fotoImg.alt = item.nama;
            fotoKat.textContent = item.kategori;
            fotoNama.textContent = item.nama;
            fotoAlamat.textContent = item.alamat;
            fotoDesk.textContent = item.desk;
        }

        const marker = markers.get(id);
        if (marker) {
            if (fly) map.flyTo([item.lat, item.lng], 16, { duration: 0.7 });
            marker.openPopup();
        }
    }

    dataTitik.forEach((t) => {
        const marker = L.marker([t.lat, t.lng]).addTo(map);
        marker.bindPopup(`<strong>${t.nama}</strong><br><small>${t.kategori}</small>`);
        marker.on('click', () => pilihTitik(t.id, true));
        markers.set(t.id, marker);
    });

    btns.forEach((b) => {
        b.addEventListener('click', () => pilihTitik(b.getAttribute('data-peta-titik'), true));
    });

    document.getElementById('peta-zoom-in')?.addEventListener('click', () => map.zoomIn());
    document.getElementById('peta-zoom-out')?.addEventListener('click', () => map.zoomOut());
    document.getElementById('peta-reset')?.addEventListener('click', () => {
        map.flyTo(pusatAwal, 14, { duration: 0.6 });
        map.closePopup();
    });
})();
</script>
