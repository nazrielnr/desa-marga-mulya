<?php
/** @var array $sejarah, $aparatur, $fasilitas */
require_once APP_ROOT . '/app/views/partials/halaman.php';

$kepala = $aparatur[0] ?? null;
$lain   = array_slice($aparatur, 1);
$visi   = trim((string) pengaturan('visi'));
$misi   = array_values(array_filter(array_map('trim', explode("\n", (string) pengaturan('misi')))));

// Data dummy cadangan bila visi/misi belum diisi di database
if ($visi === '') {
    $visi = 'Terwujudnya Desa Marga Mulya yang Maju, Mandiri, Sejahtera, dan Berdaya Saing Berbasis Pertanian, Perikanan, dan UMKM Warga.';
}
if ($misi === []) {
    $misi = [
        'Meningkatkan kualitas pelayanan administrasi desa yang cepat, transparan, dan mudah diakses warga.',
        'Mengoptimalkan potensi pertanian sawah, jagung BUMDes, dan sektor pesisir melalui pemberdayaan petani serta nelayan.',
        'Mendorong pertumbuhan dan promosi UMKM warga agar mampu menjangkau pasar yang lebih luas.',
        'Memperkuat pembangunan infrastruktur desa, ketahanan lingkungan, dan sarana umum secara gotong royong.',
        'Menjaga kerukunan, keamanan, serta pelestarian nilai budaya dan tradisi masyarakat Desa Marga Mulya.',
    ];
}

// Semua angka diambil dari basis data (tanpa nilai cadangan karangan sendiri).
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
$luasKm2   = pengaturan('luas_km2');
$luasAngka = (float) str_replace(',', '.', $luasKm2);
$luasHa    = (int) round($luasAngka * 100);
$sawahHa   = (int) $ambil($pertanian, 'Lahan sawah desa');
$tidurHa   = (int) $ambil($pertanian, 'Lahan tidur dibuka');
$jagungKg  = (int) $ambil($pertanian, 'Panen jagung BUMDes');
$hargaJg   = (int) $ambil($pertanian, 'Harga jagung Bulog');
$rw        = (int) pengaturan('jumlah_rw');
$rt        = (int) pengaturan('jumlah_rt');
$mdpl      = pengaturan('ketinggian');
$jarakKec  = pengaturan('jarak_kecamatan');
$tahun     = pengaturan('tahun_berdiri');
$jabatan   = pengaturan('masa_jabatan');
$idmSkor   = pengaturan('idm_skor');
$idmStatus = pengaturan('idm_status');
$skorAngka = (float) str_replace(',', '.', $idmSkor);

// Peringkat luas di antara desa se-kecamatan (dihitung dari data, bukan ditulis tangan)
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

$fotoKantor = hl_foto('assets/foto/kantor-desa-marga-mulya.jpg');
$batas = [
    'Utara'   => pengaturan('batas_kecamatan_utara'),
    'Timur'   => pengaturan('batas_kecamatan_timur'),
    'Selatan' => pengaturan('batas_kecamatan_selatan'),
    'Barat'   => pengaturan('batas_kecamatan_barat'),
];
$bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
?>
<style>
body.hal-profil {
  background-image: linear-gradient(180deg, rgba(242,246,234,0.86), rgba(242,246,234,0.95)), url('<?= e(url('assets/foto/kantor-desa-marga-mulya.jpg')) ?>');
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
</style>
<div class="hl hl-profil">

    <!-- ============================ HERO ============================ -->
    <header class="hl-hero">
        <div class="hl-wadah hl-hero__grid hl-hero__grid--foto">
            <div class="hl-hero__teks">
                <span class="hl-eyebrow" data-naik><i></i> Profil Desa &middot; Kec. <?= e(pengaturan('kecamatan')) ?>, Kab. <?= e(pengaturan('kabupaten')) ?></span>
                <h1 class="hl-h1" data-split>Mengenal Marga Mulya dari dekat.</h1>
                <p class="hl-lead" data-scrub>Dimekarkan dari Desa Ketapang pada <?= e($tahun) ?>, Marga Mulya adalah desa dataran rendah di pesisir utara Tangerang. <?= e(angka($total)) ?> warga di <?= $rw ?> RW dan <?= $rt ?> RT hidup dari sawah, jagung, dan usaha kecil, dengan semangat gotong royong yang masih terasa.</p>
                <div class="hl-aksi" data-naik style="--d:2">
                    <a href="#wilayah" class="hl-btn hl-btn--isi" data-gulir-ke="#wilayah" data-magnet>Lihat wilayahnya <span aria-hidden="true">&darr;</span></a>
                    <a href="#aparatur" class="hl-btn hl-btn--garis" data-gulir-ke="#aparatur" data-magnet>Kenali aparaturnya</a>
                </div>
            </div>

            <figure class="hl-bingkai" data-naik style="--d:1">
                <div class="hl-bingkai__foto" data-tirai>
                    <img src="<?= e(url('assets/foto/kantor-desa-marga-mulya.jpg')) ?>" alt="Kantor Desa Marga Mulya di Kampung Bebulak" loading="eager" data-parallax="0.05">
                    <?= foto_sumber_badge('assets/foto/kantor-desa-marga-mulya.jpg') ?>
                </div>
                <figcaption>
                    <span><small>Pusat pemerintahan</small><b>Kampung Bebulak &middot; Jl. Raya Tanjung Kait</b></span>
                    <span class="hl-pil"><?= e($jarakKec) ?> km ke Kec. Mauk</span>
                </figcaption>
            </figure>
        </div>

        <div class="hl-wadah">
            <ul class="hl-metrik">
                <li data-naik><b><span data-count="<?= (int) $total ?>" data-des="0"><?= e(angka($total)) ?></span></b><span>jiwa penduduk</span></li>
                <li data-naik style="--d:1"><b><span data-count="<?= $luasAngka ?>" data-des="2"><?= e($luasKm2) ?></span><small> km²</small></b><span><?= $luasHa ?> hektare<?= $peringkat > 0 ? ' &middot; terluas ke-' . $peringkat . ' di Mauk' : '' ?></span></li>
                <li data-naik style="--d:2"><b><span data-count="<?= $rt ?>" data-des="0"><?= $rt ?></span><small> RT</small></b><span>di <?= $rw ?> RW</span></li>
                <li data-naik style="--d:3"><b><span data-count="<?= $sawahHa ?>" data-des="0"><?= $sawahHa ?></span><small> ha</small></b><span>lahan sawah (2017)</span></li>
            </ul>
        </div>
    </header>

    <!-- ============================ POSISI DI KECAMATAN ============================ -->
    <section class="hl-bagian" id="wilayah" aria-labelledby="judul-wilayah">
        <div class="hl-wadah">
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
                <p class="hl-sumber">Sumber: BPS, Kecamatan Mauk Dalam Angka 2026 (Tabel 1.1 dan 3.1).</p>
            </div>
        </div>
    </section>

    <!-- ============================ LETAK & BATAS ============================ -->
    <section class="hl-bagian hl-bagian--lembut" aria-labelledby="judul-letak">
        <div class="hl-wadah">
            <div class="hl-kepala">
                <div>
                    <span class="hl-eyebrow" data-naik><i></i> Letak geografis</span>
                    <h2 class="hl-h2" id="judul-letak" data-split>Dataran rendah dekat laut.</h2>
                </div>
                <p class="hl-sub" data-naik style="--d:1">Tinggi tanah sekitar <?= e($mdpl) ?> meter di atas permukaan laut dengan kontur datar: cocok untuk sawah, dan dekat dengan pesisir.</p>
            </div>

            <div class="hl-letak">
                <div class="hl-mata" data-in aria-label="Batas Kecamatan Mauk menurut arah mata angin">
                    <div class="hl-mata__arah hl-mata__arah--u"><small>Utara</small><b><?= e($batas['Utara']) ?></b></div>
                    <div class="hl-mata__arah hl-mata__arah--b"><small>Barat</small><b><?= e($batas['Barat']) ?></b></div>
                    <div class="hl-mata__arah hl-mata__arah--t"><small>Timur</small><b><?= e($batas['Timur']) ?></b></div>
                    <div class="hl-mata__arah hl-mata__arah--s"><small>Selatan</small><b><?= e($batas['Selatan']) ?></b></div>
                    <div class="hl-mata__tengah">
                        <svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="56" fill="none" stroke="currentColor" stroke-opacity=".2" stroke-dasharray="3 6"/><g class="hl-mata__jarum"><path d="M60 14 L68 60 L60 52 L52 60Z" fill="#F2B544"/><path d="M60 106 L52 60 L60 68 L68 60Z" fill="#14301F"/></g><circle cx="60" cy="60" r="4" fill="#fff" stroke="#14301F" stroke-width="2"/></svg>
                        <strong>Marga Mulya</strong>
                    </div>
                </div>

                <div class="hl-air" data-in>
                    <svg viewBox="0 0 440 280" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Ilustrasi ketinggian desa sekitar <?= e($mdpl) ?> meter di atas permukaan laut">
                        <rect width="440" height="280" fill="#F7F1DC"/>
                        <circle cx="352" cy="64" r="30" fill="#F2B544"/>
                        <path d="M0 150 H440 V280 H0Z" fill="#8FCBD4"/>
                        <path d="M0 140 C 60 128, 120 140, 180 134 S 300 128, 360 138 S 420 134, 440 136 V160 H0Z" fill="#9AC86C"/>
                        <g stroke="#2E7D4F" stroke-width="3" stroke-linecap="round" fill="none"><path d="M60 138 V118 M60 124 q-7 -2 -9 -10 M60 124 q7 -2 9 -10"/><path d="M96 138 V114 M96 121 q-7 -2 -9 -10 M96 121 q7 -2 9 -10"/><path d="M132 138 V120 M132 126 q-7 -2 -9 -10 M132 126 q7 -2 9 -10"/></g>
                        <g class="hl-ombak"><path d="M-80 176 q20 -12 40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0" fill="none" stroke="#fff" stroke-opacity=".75" stroke-width="3" stroke-linecap="round"/><path d="M-60 214 q20 -12 40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0" fill="none" stroke="#fff" stroke-opacity=".5" stroke-width="3" stroke-linecap="round"/></g>
                        <g stroke="#14301F" stroke-width="1.5" stroke-dasharray="5 5"><path d="M210 128 H410"/></g>
                        <rect x="300" y="100" width="110" height="26" rx="13" fill="#14301F"/><text x="355" y="118" text-anchor="middle" fill="#fff" font-size="13" font-weight="700" font-family="Inter, sans-serif"><?= e($mdpl) ?> mdpl</text>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================ SEJARAH ============================ -->
    <section class="hl-bagian" id="sejarah" aria-labelledby="judul-sejarah">
        <div class="hl-wadah hl-sejarah">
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

    <!-- ============================ VISI, MISI, STATUS ============================ -->
    <section class="hl-bagian hl-bagian--rapat" aria-labelledby="judul-visi">
        <div class="hl-wadah">
            <h2 class="hl-sr" id="judul-visi">Visi, misi, dan status pembangunan</h2>
            <style>
            .hl-bagian--rapat .hl-dua {
                align-items: start;
            }
            .hl-visi blockquote {
                margin: .45rem 0 0;
            }
            .hl-visi__pemisah {
                margin: 1.05rem 0 0;
                padding-top: 1.05rem;
                border-top: 1px solid rgba(255, 255, 255, .14);
            }
            .hl-visi .hl-misi {
                margin-top: .55rem;
            }
            .hl-idm {
                align-self: start;
                height: fit-content;
            }
            </style>
            <div class="hl-dua">
                <?php if ($visi !== ''): ?>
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
                <?php else: ?>
                    <article class="hl-kartu hl-kosongan" data-naik>
                        <span class="hl-ikon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 3h7l5 5v13H7zM14 3v5h5M10 13h6M10 17h6"/></svg></span>
                        <h3>Visi dan misi belum dipublikasikan</h3>
                        <p>Dokumen visi dan misi desa belum tersedia untuk umum. Isinya akan tampil di sini setelah kantor desa menerbitkannya. Ingin tahu lebih dulu?</p>
                        <button type="button" class="hl-btn hl-btn--garis hl-btn--kecil" data-hl-kontak data-subjek="Menanyakan visi dan misi desa" data-isi="Halo kantor desa, bolehkah saya mendapatkan dokumen visi dan misi Desa Marga Mulya?">Tanyakan ke kantor desa</button>
                    </article>
                <?php endif; ?>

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
        </div>
    </section>

    <!-- ============================ APARATUR ============================ -->
    <section class="hl-bagian" id="aparatur" aria-labelledby="judul-aparatur">
        <div class="hl-wadah">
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
        </div>
    </section>

    <!-- ============================ BUDAYA & KESENIAN ============================ -->
    <section class="hl-bagian hl-bagian--lembut" id="budaya" aria-labelledby="judul-budaya">
        <div class="hl-wadah">
            <div class="hl-kepala">
                <div>
                    <span class="hl-eyebrow" data-naik><i></i> Budaya &amp; kesenian</span>
                    <h2 class="hl-h2" id="judul-budaya" data-split>Tradisi yang terus dirawat bersama.</h2>
                </div>
                <p class="hl-sub" data-naik style="--d:1">Setiap tahun, warga Marga Mulya menghidupkan kembali tradisi syukur panen, seni pertunjukan rakyat, dan gotong royong lintas kampung.</p>
            </div>

            <style>
            .hl-budaya-grid {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: 1.25rem;
            }
            @media (min-width: 820px) {
                .hl-budaya-grid {
                    grid-template-columns: repeat(3, minmax(0, 1fr));
                }
            }
            .hl-budaya-kartu {
                background: #FBFDF7;
                border: 1px solid rgba(20, 48, 31, .12);
                border-radius: 26px;
                overflow: hidden;
                display: flex;
                flex-direction: column;
                transition: transform .35s ease, box-shadow .35s ease;
            }
            .hl-budaya-kartu:hover {
                transform: translateY(-5px);
                box-shadow: 0 22px 42px -26px rgba(20, 48, 31, .32);
            }
            .hl-budaya-foto {
                position: relative;
                aspect-ratio: 16 / 10;
                overflow: hidden;
                background: #DCE5D5;
            }
            .hl-budaya-foto img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform .6s ease;
            }
            .hl-budaya-kartu:hover .hl-budaya-foto img {
                transform: scale(1.06);
            }
            .hl-budaya-badge {
                position: absolute;
                left: 14px;
                top: 14px;
                display: inline-flex;
                align-items: center;
                gap: .4rem;
                padding: .35rem .8rem;
                border-radius: 999px;
                background: rgba(20, 48, 31, .88);
                color: #FFFFFF;
                font-size: .75rem;
                font-weight: 600;
            }
            .hl-budaya-isi {
                padding: 1.35rem 1.4rem 1.5rem;
                display: flex;
                flex-direction: column;
                gap: .5rem;
            }
            .hl-budaya-isi h3 {
                font: 400 1.35rem/1.2 var(--hl-serif);
                color: var(--hl-ink);
                margin: 0;
            }
            .hl-budaya-isi p {
                font-size: .92rem;
                line-height: 1.58;
                color: var(--hl-ink2);
                margin: 0;
            }
            </style>

            <div class="hl-budaya-grid">
                <article class="hl-budaya-kartu" data-naik style="--d:0">
                    <div class="hl-budaya-foto">
                        <img src="<?= e(url('assets/foto/pawai-hut42-marga-mulya.jpg')) ?>" alt="Pawai HUT ke-42 dan Sedekah Bumi Desa Marga Mulya" loading="lazy">
                        <span class="hl-budaya-badge">Tradisi Tahunan</span>
                        <?= foto_sumber_badge('assets/foto/pawai-hut42-marga-mulya.jpg') ?>
                    </div>
                    <div class="hl-budaya-isi">
                        <h3>Sedekah Bumi &amp; Pawai Tumpeng</h3>
                        <p>Warga dari tiap RT/RW membawa hasil pertanian, perikanan, dan peternakan untuk tasyakuran serta doa bersama saat peringatan HUT Desa setiap 28 September.</p>
                    </div>
                </article>

                <article class="hl-budaya-kartu" data-naik style="--d:1">
                    <div class="hl-budaya-foto">
                        <img src="<?= e(url('assets/foto/budaya2.webp')) ?>" alt="Pertunjukan Wayang Golek dan Seni Tradisi" loading="lazy">
                        <span class="hl-budaya-badge">Seni Pertunjukan</span>
                        <?= foto_sumber_badge('assets/foto/budaya2.webp') ?>
                    </div>
                    <div class="hl-budaya-isi">
                        <h3>Wayang Golek &amp; Seni Rakyat</h3>
                        <p>Pagelaran wayang golek dan pentas kesenian daerah menjadi ruang bertemunya warga lintas generasi untuk mengenang sejarah berdirinya Desa Marga Mulya.</p>
                    </div>
                </article>

                <article class="hl-budaya-kartu" data-naik style="--d:2">
                    <div class="hl-budaya-foto">
                        <img src="<?= e(url('assets/foto/tanggul-bebulak-marga-mulya.jpg')) ?>" alt="Gotong Royong Warga Kampung Bebulak, Desa Marga Mulya" loading="lazy">
                        <span class="hl-budaya-badge">Keguyuban Warga</span>
                        <?= foto_sumber_badge('assets/foto/tanggul-bebulak-marga-mulya.jpg') ?>
                    </div>
                    <div class="hl-budaya-isi">
                        <h3>Gotong Royong &amp; Pengajian Akbar</h3>
                        <p>Warga Kampung Bebulak, Nagrek, dan sekitarnya rutin menggelar pengajian akbar, kerja bakti lingkungan, serta swadaya menjaga fasilitas desa.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- ============================ FASILITAS ============================ -->
    <?php if ($fasilitas !== []): ?>
    <section class="hl-bagian hl-bagian--lembut" aria-labelledby="judul-fasilitas">
        <div class="hl-wadah">
            <div class="hl-kepala">
                <div>
                    <span class="hl-eyebrow" data-naik><i></i> Sarana umum</span>
                    <h2 class="hl-h2" id="judul-fasilitas" data-split>Fasilitas yang tersedia.</h2>
                </div>
                <a class="hl-tautan" href="<?= e(url('/informasi')) ?>" data-naik style="--d:1">Lihat seluruh data desa &rarr;</a>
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
    </section>
    <?php endif; ?>

    <!-- ============================ AJAKAN ============================ -->
    <section class="hl-bagian hl-bagian--rapat" aria-labelledby="judul-lanjut">
        <div class="hl-wadah">
            <div class="hl-gelap hl-gelap--sederhana" data-skala>
                <div class="hl-gelap__teks">
                    <span class="hl-eyebrow hl-eyebrow--terang"><i></i> Selanjutnya</span>
                    <h2 class="hl-h2 hl-h2--terang" id="judul-lanjut">Butuh surat, data, atau ingin bertamu?</h2>
                    <p>Urus surat tanpa antre panjang, baca data desa lengkap dengan sumbernya, atau lihat usaha warga yang bisa dihubungi langsung.</p>
                    <div class="hl-aksi">
                        <a class="hl-btn hl-btn--padi" href="<?= e(url('/layanan')) ?>" data-magnet>Layanan surat</a>
                        <a class="hl-btn hl-btn--terang" href="<?= e(url('/informasi')) ?>">Data desa</a>
                        <a class="hl-btn hl-btn--terang" href="<?= e(url('/potensi#direktori')) ?>">Direktori UMKM</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>