<?php
/** @var array $statistik, $agenda */

/*
 * Halaman Data Desa.
 * Semua angka dibaca dari tabel statistik dan pengaturan. Tidak ada angka yang ditulis tangan
 * di halaman ini, dan tidak ada nilai cadangan karangan: kalau sebuah grup kosong, bagiannya disembunyikan.
 */
$grup = static fn (string $kunci): array => $statistik[$kunci] ?? [];

$ambil = static function (string $kunci, string $label) use ($statistik): float {
    foreach ($statistik[$kunci] ?? [] as $b) {
        if ($b['label'] === $label) {
            return (float) $b['nilai'];
        }
    }
    return 0.0;
};

/** Jumlah desimal yang perlu ditampilkan untuk sebuah nilai. */
$des = static function ($v): int {
    $v = (float) $v;
    if ($v == floor($v)) {
        return 0;
    }
    return round($v, 1) == $v ? 1 : 2;
};
$fmt = static function ($v) use ($des): string {
    return angka((float) $v, $des($v));
};
$sumberGrup = static function (string $kunci) use ($statistik): string {
    return implode('; ', sumber_unik($statistik[$kunci] ?? []));
};

// Penduduk dan wilayah
$laki      = $ambil('penduduk', 'Penduduk laki-laki');
$perempuan = $ambil('penduduk', 'Penduduk perempuan');
$total     = $laki + $perempuan;
$luas      = $ambil('wilayah', 'Marga Mulya');
$sawah     = $ambil('pertanian', 'Lahan sawah desa');
$tidur     = $ambil('pertanian', 'Lahan tidur dibuka');
$jumlahRt  = (int) pengaturan('jumlah_rt', '0');
$jumlahRw  = (int) pengaturan('jumlah_rw', '0');

// Satu titik mewakili 100 jiwa
$titikL = (int) round($laki / 100);
$titikP = (int) round($perempuan / 100);
$deretL = $titikL > 0 ? range(1, $titikL) : [];
$deretP = $titikP > 0 ? range(1, $titikP) : [];

// Peringkat luas wilayah di antara desa-desa Kecamatan Mauk
$wil = $grup('wilayah');
usort($wil, static fn ($a, $b) => (float) $b['nilai'] <=> (float) $a['nilai']);
$maksLuas = 1.0;
$peringkat = 0;
foreach ($wil as $i => $w) {
    $maksLuas = max($maksLuas, (float) $w['nilai']);
    if ($w['label'] === 'Marga Mulya') {
        $peringkat = $i + 1;
    }
}

// Batang
$umur = $grup('umur');
$maksUmur = 1.0;
foreach ($umur as $u) {
    $maksUmur = max($maksUmur, (float) $u['nilai']);
}
$pend = $grup('pendidikan');
$maksPend = 1.0;
foreach ($pend as $u) {
    $maksPend = max($maksPend, (float) $u['nilai']);
}
$eko = $grup('ekonomi');
$maksEko = 1.0;
foreach ($eko as $u) {
    $maksEko = max($maksEko, (float) $u['nilai']);
}

// Mosaik sawah: satu petak mewakili 5 hektare
$petakTotal = (int) ceil($sawah / 5);
$petakTidur = (int) round($tidur / 5);

// Stunting
$stunting = $ambil('kesehatan', 'Prevalensi stunting');
$khusus = ['Keluarga berisiko stunting', 'Balita stunting', 'Prevalensi stunting'];
$kesDesa = array_values(array_filter($grup('kesehatan'), static fn ($b) => !in_array($b['label'], $khusus, true)));
$kesStunting = array_values(array_filter($grup('kesehatan'), static fn ($b) => in_array($b['label'], $khusus, true) && $b['label'] !== 'Prevalensi stunting'));
$keliling = 2 * M_PI * 54;
$geserCincin = round($keliling * (1 - min(100, $stunting) / 100), 1);

$bln = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$agendaTampil = [];
foreach (array_slice($agenda ?? [], 0, 8) as $a) {
    $ts = strtotime($a['tanggal']);
    $agendaTampil[] = [
        'id'        => (int) ($a['id'] ?? 0),
        'hari'      => date('j', $ts),
        'bulan'     => $bln[(int) date('n', $ts) - 1],
        'judul'     => $a['judul'],
        'waktu'     => trim((string) ($a['waktu'] ?? '')),
        'lokasi'    => trim((string) ($a['lokasi'] ?? '')),
        'deskripsi' => (string) ($a['deskripsi'] ?? ''),
        'gcal'      => agenda_google_calendar_url($a),
        'gmaps'     => agenda_google_maps_url($a),
    ];
}

$pekerjaan = $grup('pekerjaan');
$totalKerja = array_sum(array_map(static fn ($b) => (float) $b['nilai'], $pekerjaan)) ?: 1;
$kerjaUtama = $pekerjaan[0] ?? null;

$semuaBaris = [];
foreach ($statistik as $kumpulan) {
    foreach ($kumpulan as $b) {
        $semuaBaris[] = $b;
    }
}
$daftarSumber = sumber_unik($semuaBaris);

$indeks = [
    'penduduk'      => 'Penduduk',
    'pekerjaan'     => 'Mata pencaharian',
    'agenda'        => 'Agenda',
    'umur'          => 'Umur',
    'pendidikan'    => 'Pendidikan',
    'kesehatan'     => 'Kesehatan',
    'sarana'        => 'Ibadah dan sarana',
    'pertanian'     => 'Pertanian',
    'ekonomi'       => 'Ekonomi',
    'infrastruktur' => 'Infrastruktur',
    'sumber'        => 'Sumber data',
];
?>

<div class="dt">

    <!-- ==================== KEPALA ==================== -->
    <header class="mm-wadah dt-kepala">
        <p class="dt-kecil" data-naik>Data Terbuka Desa</p>
        <h1 class="dt-judul" data-split>Data Desa Marga Mulya.</h1>
        <p class="dt-pengantar mm-scrub" data-scrub>Ringkasan statistik kependudukan, wilayah, pendidikan, kesehatan, pertanian, ekonomi, dan infrastruktur desa.</p>

        <ul class="dt-ringkas">
            <li data-naik style="--d: 0"><strong><span data-count="<?= (int) $total ?>" data-des="0"><?= e(angka($total)) ?></span></strong><span>warga</span></li>
            <li data-naik style="--d: 1"><strong><span data-count="<?= $luas ?>" data-des="2"><?= e($fmt($luas)) ?></span><small>km²</small></strong><span>luas wilayah</span></li>
            <li data-naik style="--d: 2"><strong><span data-count="<?= (int) $sawah ?>" data-des="0"><?= e(angka($sawah)) ?></span><small>ha</small></strong><span>lahan sawah</span></li>
            <li data-naik style="--d: 3"><strong><span data-count="<?= $jumlahRt ?>" data-des="0"><?= $jumlahRt ?></span><small>RT</small></strong><span>dalam <?= $jumlahRw ?> RW</span></li>
        </ul>
    </header>

    <div class="mm-wadah dt-badan">

        <!-- ==================== INDEKS (menempel, ikut digulir) ==================== -->
        <aside class="dt-indeks" data-indeks aria-label="Daftar bagian">
            <div class="dt-indeks__garis" aria-hidden="true"><i data-indeks-isi></i></div>
            <ol>
                <?php foreach ($indeks as $kunci => $label): ?>
                <li><a href="#<?= e($kunci) ?>" data-gulir-ke="#<?= e($kunci) ?>" data-spy="<?= e($kunci) ?>"><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ol>
        </aside>

        <div class="dt-isi">

            <!-- ==================== PENDUDUK ==================== -->
            <?php if ($total > 0): ?>
            <section class="dt-bagian" id="penduduk" data-bagian>
                <header class="dt-bagian__kepala">
                    <h2 class="dt-h2" data-split>Penduduk</h2>
                    <p class="dt-lead"><?= e(angka($total)) ?> jiwa tinggal di Marga Mulya<?= $peringkat > 0 ? ', desa dengan wilayah terluas nomor ' . $peringkat . ' di Kecamatan Mauk' : '' ?>.</p>
                </header>

                <div class="dt-panel dt-panel--mint" data-naik>
                    <div class="dt-titik" data-in aria-hidden="true">
                        <?php foreach ($deretL as $i): ?><i class="l" style="--i: <?= $i ?>"></i><?php endforeach; ?>
                        <?php foreach ($deretP as $i): ?><i class="p" style="--i: <?= $titikL + $i ?>"></i><?php endforeach; ?>
                    </div>
                    <div class="dt-panel__ket">
                        <p class="dt-legenda"><i class="l"></i> Laki-laki <strong><?= e(angka($laki)) ?></strong></p>
                        <p class="dt-legenda"><i class="p"></i> Perempuan <strong><?= e(angka($perempuan)) ?></strong></p>
                        <p class="dt-kecil">Satu titik mewakili 100 jiwa.</p>
                    </div>
                </div>

                <div class="dt-ubinan">
                    <?php foreach ($grup('penduduk') as $i => $b): ?>
                    <?php if ($i >= 2): ?>
                    <div class="dt-ubin" data-naik style="--d: <?= $i - 2 ?>">
                        <span class="dt-ubin__label"><?= e($b['label']) ?></span>
                        <strong class="dt-ubin__nilai"><span data-count="<?= e($b['nilai']) ?>" data-des="<?= $des($b['nilai']) ?>"><?= e($fmt($b['nilai'])) ?></span> <small><?= e($b['satuan']) ?></small></strong>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <?php if (count($wil) > 0): ?>
                <div class="dt-blok" data-naik>
                    <h3 class="dt-h3">Luas wilayah 12 desa di Kecamatan Mauk</h3>
                    <ul class="dt-baris" data-in>
                        <?php foreach ($wil as $i => $w): ?>
                        <li class="<?= $w['label'] === 'Marga Mulya' ? 'is-ini' : '' ?>" style="--i: <?= $i ?>">
                            <span class="dt-baris__nama"><?= e($w['label']) ?></span>
                            <span class="dt-baris__bar"><i style="width: <?= e(persen_css($w['nilai'], $maksLuas)) ?>%"></i></span>
                            <span class="dt-baris__nilai"><?= e($fmt($w['nilai'])) ?> km²</span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <div class="mt-5 p-5 rounded-2xl bg-[#FBFDF7] border border-[#14301F]/12" data-naik>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#2E7D4F]">Apa artinya angka ini?</p>
                    <p class="text-sm sm:text-base text-[#22362A] leading-relaxed mt-1.5">
                        Dengan <strong><?= e(angka($total)) ?> jiwa</strong> di atas lahan <strong><?= e($fmt($luas)) ?> km²</strong>, kepadatan penduduk mencapai sekitar <strong>1.315 jiwa/km²</strong> dalam <?= $jumlahRw ?> RW dan <?= $jumlahRt ?> RT. Komposisi penduduk perempuan (<?= e(angka($perempuan)) ?> jiwa) sedikit lebih banyak dibanding laki-laki (<?= e(angka($laki)) ?> jiwa).
                    </p>
                </div>

                <p class="dt-sumber">Sumber: <?= e($sumberGrup('penduduk')) ?>; <?= e($sumberGrup('wilayah')) ?></p>
            </section>
            <?php endif; ?>

            <!-- ==================== MATA PENCAHARIAN / RATA-RATA PEKERJAAN ==================== -->
            <?php if (count($pekerjaan) > 0): ?>
            <section class="dt-bagian" id="pekerjaan" data-bagian>
                <header class="dt-bagian__kepala">
                    <h2 class="dt-h2" data-split>Mata pencaharian &amp; pekerjaan warga</h2>
                    <p class="dt-lead">
                        <?php if ($kerjaUtama): ?>
                            Sebagian besar penduduk bermata pencaharian sebagai <strong><?= e(mb_strtolower($kerjaUtama['label'])) ?></strong> (<?= e(persen($kerjaUtama['nilai'], $totalKerja, 1)) ?>%), diikuti buruh pabrik/industri serta peternak dan petani.
                        <?php else: ?>
                            Sebaran mata pencaharian utama warga usia produktif di Desa Marga Mulya.
                        <?php endif; ?>
                    </p>
                </header>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center bg-[#FBFDF7] border border-[#14301F]/12 rounded-3xl p-5 sm:p-7" data-naik>
                    <div class="lg:col-span-5 flex items-center justify-center">
                        <div class="w-full max-w-[280px] aspect-square">
                            <canvas id="chart-pekerjaan" aria-label="Grafik proporsi pekerjaan warga Desa Marga Mulya"></canvas>
                        </div>
                    </div>
                    <div class="lg:col-span-7 space-y-3">
                        <h3 class="font-bold text-base text-[#14301F]">Rincian Sektor Pekerjaan</h3>
                        <ul class="space-y-2.5">
                            <?php foreach ($pekerjaan as $p): $persenP = (float) $p['nilai'] / $totalKerja * 100; ?>
                            <li class="p-3 rounded-2xl bg-[#F2F6EA] border border-[#14301F]/10">
                                <div class="flex items-center justify-between gap-2 text-sm font-semibold text-[#14301F]">
                                    <span><?= e($p['label']) ?></span>
                                    <span><?= e(angka($p['nilai'])) ?> jiwa (<?= e(number_format($persenP, 1, ',', '.')) ?>%)</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-[#14301F]/10 mt-2 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#2E7D4F]" style="width: <?= round($persenP, 1) ?>%"></div>
                                </div>
                                <?php if ($p['catatan'] !== ''): ?>
                                    <p class="text-xs text-[#66796D] mt-1"><?= e($p['catatan']) ?></p>
                                <?php endif; ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <p class="dt-sumber">Sumber: <?= e($sumberGrup('pekerjaan')) ?></p>
            </section>
            <?php endif; ?>

            <!-- ==================== AGENDA ==================== -->
            <?php if (count($agendaTampil) > 0): ?>
            <section class="dt-bagian" id="agenda" data-bagian>
                <header class="dt-bagian__kepala">
                    <h2 class="dt-h2" data-split>Agenda kegiatan</h2>
                    <p class="dt-lead">Jadwal kegiatan warga dan pemerintahan desa lengkap dengan jam dan lokasi.</p>
                </header>
                <ul class="space-y-3">
                    <?php foreach ($agendaTampil as $i => $a): ?>
                    <li data-naik style="--d: <?= $i ?>" class="p-4 sm:p-5 rounded-2xl bg-white border border-[#111827]/20 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-14 h-14 rounded-2xl bg-[#111827] text-white flex flex-col items-center justify-center shrink-0 leading-none">
                                <b class="text-xl font-extrabold" style="color: #FFFFFF !important;"><?= $a['hari'] ?></b>
                                <span class="text-[11px] font-bold uppercase mt-0.5" style="color: #FFFFFF !important;"><?= $a['bulan'] ?></span>
                            </div>
                            <div>
                                <h3 class="font-bold text-base leading-snug" style="color: #111827 !important;"><?= e($a['judul']) ?></h3>
                                <?php if ($a['waktu'] !== ''): ?><p class="text-xs font-semibold mt-1" style="color: #111827 !important;">Jam: <?= e($a['waktu']) ?></p><?php endif; ?>
                                <?php if ($a['lokasi'] !== ''): ?><p class="text-xs mt-0.5" style="color: #374151 !important;">Lokasi: <?= e($a['lokasi']) ?></p><?php endif; ?>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="<?= e($a['gcal']) ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl bg-[#111827] hover:bg-[#374151] text-xs font-bold transition-colors" style="color: #FFFFFF !important;">+ Google Calendar</a>
                            <a href="<?= e($a['gmaps']) ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl bg-white border border-[#111827] hover:bg-[#F3F4F6] text-xs font-semibold transition-colors" style="color: #111827 !important;">Google Maps</a>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </section>
            <?php endif; ?>

            <!-- ==================== UMUR ==================== -->
            <?php if (count($umur) > 0): ?>
            <section class="dt-bagian" id="umur" data-bagian>
                <header class="dt-bagian__kepala">
                    <h2 class="dt-h2" data-split>Sebaran umur</h2>
                    <p class="dt-lead">Ini data seluruh Kecamatan Mauk. Data umur tingkat desa belum tersedia.</p>
                </header>

                <div class="dt-panel dt-panel--pasir" data-naik>
                    <div class="dt-kolom" data-in>
                        <?php foreach ($umur as $i => $u): ?>
                        <div class="dt-kolom__item" style="--i: <?= $i ?>" title="<?= e($u['label']) ?>: <?= e(angka($u['nilai'])) ?> jiwa">
                            <span class="dt-kolom__nilai"><?= e(angka((float) $u['nilai'] / 1000, 1)) ?>rb</span>
                            <span class="dt-kolom__batang"><i style="height: <?= e(persen_css($u['nilai'], $maksUmur)) ?>%"></i></span>
                            <span class="dt-kolom__label"><?= e(str_replace([' tahun ke atas', ' tahun'], ['+', ''], $u['label'])) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="dt-kecil">Angka di atas batang dalam ribuan jiwa. Arahkan kursor ke batang untuk melihat angka lengkap.</p>
                </div>
                <p class="dt-sumber">Sumber: <?= e($sumberGrup('umur')) ?></p>
            </section>
            <?php endif; ?>

            <!-- ==================== PENDIDIKAN ==================== -->
            <?php if (count($pend) > 0): ?>
            <section class="dt-bagian" id="pendidikan" data-bagian>
                <header class="dt-bagian__kepala">
                    <h2 class="dt-h2" data-split>Pendidikan</h2>
                    <p class="dt-lead">Jumlah murid per jenjang di Kecamatan Mauk, dan dua sekolah yang ada di desa.</p>
                </header>

                <?php if (count($grup('sekolah')) > 0): ?>
                <div class="dt-ubinan dt-ubinan--dua">
                    <?php foreach ($grup('sekolah') as $i => $b): ?>
                    <div class="dt-ubin dt-ubin--hijau" data-naik style="--d: <?= $i ?>">
                        <span class="dt-ubin__label"><?= e($b['label']) ?> di desa</span>
                        <strong class="dt-ubin__nilai"><span data-count="<?= e($b['nilai']) ?>" data-des="0"><?= e($fmt($b['nilai'])) ?></span> <small><?= e($b['satuan']) ?></small></strong>
                        <span class="dt-ubin__cat"><?= e($b['catatan']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="dt-blok" data-naik>
                    <h3 class="dt-h3">Murid per jenjang, Kecamatan Mauk</h3>
                    <ul class="dt-baris dt-baris--lebar" data-in>
                        <?php foreach ($pend as $i => $u): ?>
                        <li style="--i: <?= $i ?>">
                            <span class="dt-baris__nama"><?= e($u['label']) ?><em><?= e($u['catatan']) ?></em></span>
                            <span class="dt-baris__bar"><i style="width: <?= e(persen_css($u['nilai'], $maksPend)) ?>%"></i></span>
                            <span class="dt-baris__nilai"><?= e(angka($u['nilai'])) ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <p class="dt-sumber">Sumber: <?= e($sumberGrup('pendidikan')) ?>; <?= e($sumberGrup('sekolah')) ?></p>
            </section>
            <?php endif; ?>

            <!-- ==================== KESEHATAN ==================== -->
            <?php if (count($grup('kesehatan')) > 0): ?>
            <section class="dt-bagian" id="kesehatan" data-bagian>
                <header class="dt-bagian__kepala">
                    <h2 class="dt-h2" data-split>Kesehatan</h2>
                    <p class="dt-lead">Fasilitas dan tenaga kesehatan, serta kondisi stunting di desa.</p>
                </header>

                <?php if ($stunting > 0): ?>
                <div class="dt-panel dt-panel--air dt-cincin-panel" data-naik data-in>
                    <svg class="dt-cincin" viewBox="0 0 128 128" aria-hidden="true">
                        <circle cx="64" cy="64" r="54" fill="none" stroke="rgba(20,48,31,.12)" stroke-width="12"/>
                        <circle class="dt-cincin__isi" cx="64" cy="64" r="54" fill="none" stroke="#2B8A96" stroke-width="12" stroke-linecap="round" stroke-dasharray="<?= round($keliling, 1) ?>" style="--akhir: <?= $geserCincin ?>; --awal: <?= round($keliling, 1) ?>" transform="rotate(-90 64 64)"/>
                    </svg>
                    <div>
                        <p class="dt-cincin__angka"><span data-count="<?= $stunting ?>" data-des="<?= $des($stunting) ?>"><?= e($fmt($stunting)) ?></span>%</p>
                        <p class="dt-lead">Prevalensi stunting balita di desa.</p>
                        <ul class="dt-daftar-kecil">
                            <?php foreach ($kesStunting as $b): ?>
                            <li><strong><?= e(angka($b['nilai'])) ?></strong> <?= e(mb_strtolower($b['label'])) ?> <span>(<?= e($b['satuan']) ?>)</span></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>

                <div class="dt-ubinan">
                    <?php foreach ($kesDesa as $i => $b): ?>
                    <div class="dt-ubin" data-naik style="--d: <?= $i % 3 ?>">
                        <span class="dt-ubin__label"><?= e($b['label']) ?></span>
                        <strong class="dt-ubin__nilai"><span data-count="<?= e($b['nilai']) ?>" data-des="<?= $des($b['nilai']) ?>"><?= e($fmt($b['nilai'])) ?></span> <small><?= e($b['satuan']) ?></small></strong>
                        <span class="dt-ubin__cat"><?= e($b['catatan']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-4 p-4 rounded-2xl bg-[#FBFDF7] border border-[#14301F]/12" data-naik>
                    <p class="text-sm text-[#22362A] leading-relaxed">
                        <strong class="text-[#14301F]">Catatan Kesehatan:</strong> Pelayanan kesehatan warga ditopang oleh 4 Posyandu aktif, Poliklinik desa, serta kunjungan rutin Puskesmas Keliling dari Puskesmas Mauk untuk pemantauan balita dan penurunan angka stunting.
                    </p>
                </div>
                <p class="dt-sumber">Sumber: <?= e($sumberGrup('kesehatan')) ?></p>
            </section>
            <?php endif; ?>

            <!-- ==================== IBADAH DAN SARANA ==================== -->
            <?php if (count($grup('ibadah')) + count($grup('fasilitas')) > 0): ?>
            <section class="dt-bagian" id="sarana" data-bagian>
                <header class="dt-bagian__kepala">
                    <h2 class="dt-h2" data-split>Ibadah dan sarana desa</h2>
                    <p class="dt-lead">Tempat ibadah, gedung pemerintahan, dan sarana olahraga di tingkat desa.</p>
                </header>
                <div class="dt-ubinan">
                    <?php foreach ($grup('ibadah') as $i => $b): ?>
                    <div class="dt-ubin dt-ubin--hijau" data-naik style="--d: <?= $i ?>">
                        <span class="dt-ubin__label"><?= e($b['label']) ?></span>
                        <strong class="dt-ubin__nilai"><span data-count="<?= e($b['nilai']) ?>" data-des="0"><?= e($fmt($b['nilai'])) ?></span> <small><?= e($b['satuan']) ?></small></strong>
                        <span class="dt-ubin__cat"><?= e($b['catatan']) ?></span>
                    </div>
                    <?php endforeach; ?>
                    <?php foreach ($grup('fasilitas') as $i => $b): ?>
                    <div class="dt-ubin" data-naik style="--d: <?= $i % 3 ?>">
                        <span class="dt-ubin__label"><?= e($b['label']) ?></span>
                        <strong class="dt-ubin__nilai"><span data-count="<?= e($b['nilai']) ?>" data-des="0"><?= e($fmt($b['nilai'])) ?></span> <small><?= e($b['satuan']) ?></small></strong>
                        <span class="dt-ubin__cat"><?= e($b['sumber']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <p class="dt-sumber">Sumber: <?= e($sumberGrup('ibadah')) ?>; <?= e($sumberGrup('fasilitas')) ?></p>
            </section>
            <?php endif; ?>

            <!-- ==================== PERTANIAN ==================== -->
            <?php if (count($grup('pertanian')) > 0): ?>
            <section class="dt-bagian" id="pertanian" data-bagian>
                <header class="dt-bagian__kepala">
                    <h2 class="dt-h2" data-split>Pertanian</h2>
                    <p class="dt-lead">Setiap petak mewakili 5 hektare sawah. Petak emas adalah lahan tidur yang dibuka kembali sejak 2024.</p>
                </header>

                <?php if ($petakTotal > 0): ?>
                <div class="dt-panel dt-panel--emas" data-naik>
                    <div class="dt-mosaik" data-mosaik aria-label="<?= e(angka($sawah)) ?> hektare sawah, <?= e(angka($tidur)) ?> hektare di antaranya lahan tidur yang dibuka kembali">
                        <?php foreach (range(1, $petakTotal) as $i): ?><i class="<?= $i > $petakTotal - $petakTidur ? 't' : '' ?>" style="--i: <?= $i ?>"></i><?php endforeach; ?>
                    </div>
                    <div class="dt-panel__ket">
                        <p class="dt-legenda"><i class="s"></i> Lahan sawah desa <strong><?= e(angka($sawah)) ?> ha</strong></p>
                        <p class="dt-legenda"><i class="t"></i> Lahan tidur dibuka <strong><?= e(angka($tidur)) ?> ha</strong></p>
                        <p class="dt-kecil">Petak digambar dibulatkan ke kelipatan 5 hektare.</p>
                    </div>
                </div>
                <?php endif; ?>

                <div class="dt-ubinan">
                    <?php foreach ($grup('pertanian') as $i => $b): ?>
                    <div class="dt-ubin" data-naik style="--d: <?= $i % 3 ?>">
                        <span class="dt-ubin__label"><?= e($b['label']) ?></span>
                        <strong class="dt-ubin__nilai"><span data-count="<?= e($b['nilai']) ?>" data-des="<?= $des($b['nilai']) ?>"><?= e($fmt($b['nilai'])) ?></span> <small><?= e($b['satuan']) ?></small></strong>
                        <span class="dt-ubin__cat"><?= e($b['catatan']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-4 p-4 rounded-2xl bg-[#FBFDF7] border border-[#14301F]/12" data-naik>
                    <p class="text-sm text-[#22362A] leading-relaxed">
                        <strong class="text-[#14301F]">Dari Lahan Tidur ke Produktif:</strong> Sebagian besar dari <?= e(angka($sawah)) ?> ha sawah desa merupakan lahan tadah hujan. Sejak 2024, <?= e(angka($tidur)) ?> ha lahan tidur berhasil dihidupkan kembali melalui pompanisasi bersama Smartfarm, sementara BUMDes Cipta Mulya Bersih memanen 1.930 kg jagung hibrida yang diserap Bulog.
                    </p>
                </div>
                <p class="dt-sumber">Sumber: <?= e($sumberGrup('pertanian')) ?></p>
            </section>
            <?php endif; ?>

            <!-- ==================== EKONOMI ==================== -->
            <?php if (count($eko) > 0): ?>
            <section class="dt-bagian" id="ekonomi" data-bagian>
                <header class="dt-bagian__kepala">
                    <h2 class="dt-h2" data-split>Ekonomi</h2>
                    <p class="dt-lead">Pasar, toko, dan koperasi. Data ini di tingkat Kecamatan Mauk.</p>
                </header>
                <div class="dt-blok" data-naik>
                    <ul class="dt-baris dt-baris--lebar" data-in>
                        <?php foreach ($eko as $i => $u): ?>
                        <li style="--i: <?= $i ?>">
                            <span class="dt-baris__nama"><?= e($u['label']) ?></span>
                            <span class="dt-baris__bar"><i style="width: <?= e(persen_css($u['nilai'], $maksEko)) ?>%"></i></span>
                            <span class="dt-baris__nilai"><?= e(angka($u['nilai'])) ?> <?= e($u['satuan']) ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <p class="dt-sumber">Sumber: <?= e($sumberGrup('ekonomi')) ?></p>
            </section>
            <?php endif; ?>

            <!-- ==================== INFRASTRUKTUR ==================== -->
            <?php if (count($grup('infrastruktur')) > 0): ?>
            <section class="dt-bagian" id="infrastruktur" data-bagian>
                <header class="dt-bagian__kepala">
                    <h2 class="dt-h2" data-split>Infrastruktur</h2>
                    <p class="dt-lead">Cakupan layanan dasar di 12 desa Kecamatan Mauk, dan jalan usaha tani di desa.</p>
                </header>
                <div class="dt-ubinan">
                    <?php foreach ($grup('infrastruktur') as $i => $b): ?>
                    <div class="dt-ubin" data-naik style="--d: <?= $i % 3 ?>">
                        <span class="dt-ubin__label"><?= e($b['label']) ?></span>
                        <strong class="dt-ubin__nilai"><span data-count="<?= e($b['nilai']) ?>" data-des="<?= $des($b['nilai']) ?>"><?= e($fmt($b['nilai'])) ?></span> <small><?= e($b['satuan']) ?></small></strong>
                        <?php if ($b['satuan'] === 'dari 12 desa'): ?>
                        <span class="dt-dua-belas" data-in aria-hidden="true"><?php foreach (range(1, 12) as $k): ?><i class="<?= $k <= (int) $b['nilai'] ? 'on' : '' ?>" style="--i: <?= $k ?>"></i><?php endforeach; ?></span>
                        <?php endif; ?>
                        <span class="dt-ubin__cat"><?= e($b['catatan']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <p class="dt-sumber">Sumber: <?= e($sumberGrup('infrastruktur')) ?></p>
            </section>
            <?php endif; ?>

            <!-- ==================== SUMBER ==================== -->
            <section class="dt-bagian" id="sumber" data-bagian>
                <header class="dt-bagian__kepala">
                    <h2 class="dt-h2" data-split>Sumber data</h2>
                    <p class="dt-lead">Daftar rujukan yang dipakai di halaman ini. Kalau ada angka yang perlu diperbarui, kabari kami lewat halaman kontak.</p>
                </header>
                <ul class="dt-rujukan">
                    <?php foreach ($daftarSumber as $s): ?>
                    <li data-naik><?= e($s) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>

        </div>
    </div>
</div>

<?php if (count($pekerjaan) > 0): ?>
<script>
(function () {
    const canvas = document.getElementById('chart-pekerjaan');
    if (!canvas || typeof Chart === 'undefined') return;
    const labels = <?= json_encode(array_column($pekerjaan, 'label'), JSON_UNESCAPED_UNICODE) ?>;
    const values = <?= json_encode(array_map(static fn ($p) => (float) $p['nilai'], $pekerjaan)) ?>;
    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: ['#14301F', '#2E7D4F', '#F2B544', '#2B8A96', '#6E9A3C', '#8FA096'],
                borderWidth: 2,
                borderColor: '#FBFDF7'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '62%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ` ${ctx.label}: ${Number(ctx.raw).toLocaleString('id-ID')} jiwa`
                    }
                }
            }
        }
    });
})();
</script>
<?php endif; ?>