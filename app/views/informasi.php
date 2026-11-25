<?php
/** @var array $statistik, $agenda */

$grup = static fn (string $kunci): array => $statistik[$kunci] ?? [];
$jumlah = static fn (string $kunci): float => total_nilai($statistik[$kunci] ?? []);
$ambil = static function (string $kunci, string $label) use ($statistik): float {
    foreach ($statistik[$kunci] ?? [] as $b) {
        if ($b['label'] === $label) {
            return (float) $b['nilai'];
        }
    }
    return 0.0;
};

$laki = $ambil('penduduk', 'Penduduk laki-laki');
$perempuan = $ambil('penduduk', 'Penduduk perempuan');
$totalPenduduk = $laki + $perempuan;
$totalPekerjaan = $jumlah('pekerjaan');
$totalPendidikan = $jumlah('pendidikan');
$totalAgama = $jumlah('ibadah');
$balitaStunting = $ambil('kesehatan', 'Balita stunting');

$semuaBaris = [];
foreach ($statistik as $kumpulan) {
    foreach ($kumpulan as $b) {
        $semuaBaris[] = $b;
    }
}
$daftarSumber = sumber_unik($semuaBaris);

$bagian = [
    'kependudukan' => 'Kependudukan',
    'pekerjaan'    => 'Angkatan kerja',
    'pendidikan'   => 'Pendidikan',
    'agama'        => 'Agama',
    'kesehatan'    => 'Kesehatan',
    'pertanian'    => 'Pertanian',
    'ekonomi'      => 'Ekonomi',
    'infrastruktur'=> 'Infrastruktur',
    'agenda'       => 'Agenda desa',
];
?>

<div class="w-full px-5 sm:px-8 py-8 sm:py-12">
    <div class="max-w-[1280px] mx-auto flex flex-col gap-10 sm:gap-14">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-8 border-b border-line">
            <div class="max-w-2xl flex flex-col gap-3">
                <h1 class="font-display text-[32px] sm:text-[44px] lg:text-[48px] font-bold tracking-[-0.03em] leading-[1.1] text-ink">
                    Data desa tahun <?= e(pengaturan('tahun_data')) ?>.
                </h1>
                <p class="text-[16px] sm:text-[17px] leading-relaxed text-secondary">
                    Angka kependudukan, pendidikan, kesehatan, pertanian, dan infrastruktur Marga Mulya, diambil langsung dari publikasi BPS Kabupaten Tangerang dan dinas terkait.
                </p>
            </div>

            <div class="shrink-0 flex flex-col sm:items-end gap-1 pb-1">
                <div class="font-display text-[28px] sm:text-[36px] font-extrabold text-ink leading-none">
                    9 <span class="text-[15px] font-medium text-secondary">Sektor Data</span>
                </div>
                <div class="text-[13px] text-tertiary">
                    Pembaruan <?= e(pengaturan('tahun_data')) ?>
                </div>
            </div>
        </header>

        <!-- ==================== CATATAN SUMBER ==================== -->
        <aside class="reveal rounded-2xl border border-line bg-subtle" aria-labelledby="judul-sumber">
            <div class="p-5 sm:p-6 flex flex-col gap-2">
                <h2 class="font-display text-[16px] font-bold text-ink" id="judul-sumber">Asal angka di halaman ini</h2>
                <p class="text-[13.5px] leading-relaxed text-secondary max-w-3xl">
                    Angka ditampilkan apa adanya dari publikasi resmi; tidak ada yang diperkirakan. Sebagian tabel hanya
                    tersedia pada skala kecamatan atau berasal dari tahun yang lebih lama, dan keterangannya ada di tiap tabel.
                    Data yang belum pernah dipublikasikan — jumlah kepala keluarga, rincian penggunaan lahan terkini, mata
                    pencaharian — sengaja tidak ditampilkan.
                </p>
                <details class="group mt-1">
                    <summary class="cursor-pointer list-none inline-flex items-center gap-1.5 text-[13px] font-semibold text-ink select-none">
                        <svg class="w-3.5 h-3.5 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        <span><?= count($daftarSumber) ?> sumber</span>
                    </summary>
                    <ul class="mt-3 flex flex-col gap-1.5 text-[13px] text-secondary border-t border-line pt-3">
                        <?php foreach ($daftarSumber as $s): ?>
                            <li class="flex gap-2">
                                <span class="text-tertiary shrink-0">&middot;</span>
                                <span><?= e($s) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            </div>
        </aside>

        <!-- ==================== SIDEBAR INDEKS & KONTEN ==================== -->
        <div class="reveal grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

            <!-- Sticky Navigation Pills -->
            <aside class="lg:col-span-3 sticky top-24 sm:top-28 lg:top-32 z-20">
                <nav class="bg-subtle border border-line rounded-2xl p-3 flex flex-row lg:flex-col gap-1.5 overflow-x-auto no-scrollbar" aria-label="Bagian data" data-indeks>
                    <?php foreach ($bagian as $kunci => $label): ?>
                        <a
                            href="#<?= e($kunci) ?>"
                            class="px-4 py-2.5 rounded-xl text-[13.5px] font-medium transition-colors whitespace-nowrap text-secondary hover:text-ink hover:bg-white"
                        >
                            <?= e($label) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </aside>

            <!-- Main Data Blocks -->
            <div class="lg:col-span-9 flex flex-col gap-12 sm:gap-16">

                <!-- 1. KEPENDUDUKAN -->
                <section id="kependudukan" class="scroll-mt-32 lg:scroll-mt-36 flex flex-col gap-6" aria-labelledby="judul-kependudukan">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-line">
                        <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink" id="judul-kependudukan">Kependudukan</h2>
                        <span class="font-display text-[20px] font-bold text-ink"><?= e(angka($totalPenduduk)) ?> jiwa</span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                        <div class="tabel-gulir shadow-sm">
                            <table class="data-tabel">
                                <thead>
                                    <tr>
                                        <th scope="col">Kategori</th>
                                        <th scope="col" class="angka">Jumlah</th>
                                        <th scope="col" class="w-16">Satuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($grup('penduduk') as $b): ?>
                                        <tr class="hover:bg-subtle/50 transition-colors">
                                            <th scope="row" class="font-medium text-ink bg-transparent"><?= e($b['label']) ?></th>
                                            <td class="angka font-semibold text-ink"><?= e(angka((float) $b['nilai'], fmod((float) $b['nilai'], 1) > 0 ? 1 : 0)) ?></td>
                                            <td class="text-secondary text-[13px]"><?= e($b['satuan']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="bg-subtle border border-line rounded-2xl p-6 flex flex-col gap-4">
                            <h3 class="font-display text-[16px] font-bold text-ink">Komposisi Gender</h3>
                            <div class="w-full bg-line rounded-full h-3 overflow-hidden flex" role="img" aria-label="Laki-laki <?= e(persen($laki, $totalPenduduk, 1)) ?> persen, perempuan <?= e(persen($perempuan, $totalPenduduk, 1)) ?> persen">
                                <span class="bg-ink h-full" style="width: <?= e(persen_css($laki, $totalPenduduk, 2)) ?>%"></span>
                                <span class="bg-neutral-400 h-full" style="width: <?= e(persen_css($perempuan, $totalPenduduk, 2)) ?>%"></span>
                            </div>
                            <div class="flex items-center justify-between text-[13px]">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-ink"></span>
                                    <span>Laki-laki: <strong><?= e(angka($laki)) ?> jiwa</strong> (<?= e(persen($laki, $totalPenduduk, 1)) ?>%)</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-neutral-400"></span>
                                    <span>Perempuan: <strong><?= e(angka($perempuan)) ?> jiwa</strong> (<?= e(persen($perempuan, $totalPenduduk, 1)) ?>%)</span>
                                </div>
                            </div>
                            <p class="text-[13.5px] leading-relaxed text-secondary pt-2 border-t border-line">
                                <?= e(pengaturan('catatan_kependudukan')) ?>
                            </p>
                        </div>
                    </div>
                </section>

                <!-- 2. ANGKATAN KERJA -->
                <section id="pekerjaan" class="scroll-mt-32 lg:scroll-mt-36 flex flex-col gap-6 pt-8 border-t border-line" aria-labelledby="judul-pekerjaan">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-line">
                        <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink" id="judul-pekerjaan">Angkatan Kerja</h2>
                        <span class="font-display text-[20px] font-bold text-ink">
                            <?= $totalPekerjaan > 0 ? e(angka($totalPekerjaan)) . ' jiwa bekerja' : 'Belum terdata' ?>
                        </span>
                    </div>

                    <?php if ($totalPekerjaan <= 0): ?>
                        <div class="rounded-2xl border border-dashed border-line bg-subtle px-6 py-10 flex flex-col gap-2 items-start">
                            <p class="font-display text-[17px] font-bold text-ink">Angka mata pencaharian belum tersedia</p>
                            <p class="text-[14px] leading-relaxed text-secondary max-w-xl">
                                Publikasi BPS tidak memuat tabel pekerjaan warga per desa. Kantor desa sedang mendata ulang
                                mata pencaharian penduduk; hasilnya akan ditampilkan di halaman ini setelah selesai.
                            </p>
                            <a href="<?= url('/kontak') ?>" class="mt-2 text-[13.5px] font-semibold text-ink underline">
                                Tanyakan data ini ke kantor desa
                            </a>
                        </div>
                    <?php else: ?>
                    <div class="tabel-gulir shadow-sm">
                        <table class="data-tabel">
                            <thead>
                                <tr>
                                    <th scope="col">Mata Pencaharian</th>
                                    <th scope="col" class="angka">Jiwa</th>
                                    <th scope="col" class="angka">Porsi</th>
                                    <th scope="col" class="w-44">Visual</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($grup('pekerjaan') as $b): ?>
                                    <?php $pct = (float) persen_css((float) $b['nilai'], $totalPekerjaan, 1); ?>
                                    <tr class="hover:bg-subtle/50 transition-colors">
                                        <th scope="row" class="font-medium text-ink bg-transparent"><?= e($b['label']) ?></th>
                                        <td class="angka font-semibold text-ink"><?= e(angka((float) $b['nilai'])) ?></td>
                                        <td class="angka text-secondary"><?= e(persen((float) $b['nilai'], $totalPekerjaan, 1)) ?>%</td>
                                        <td>
                                            <div class="w-full bg-subtle rounded-full h-2 overflow-hidden border border-line">
                                                <div class="bg-ink h-full rounded-full" style="width: <?= $pct ?>%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?= catatan_sumber($grup('pekerjaan')) ?>
                    <?php endif; ?>
                    <p class="text-[13.5px] text-tertiary">
                        <?= e(pengaturan('catatan_pekerjaan')) ?>
                    </p>
                </section>

                <!-- 3. PENDIDIKAN -->
                <section id="pendidikan" class="scroll-mt-32 lg:scroll-mt-36 flex flex-col gap-6 pt-8 border-t border-line" aria-labelledby="judul-pendidikan">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-line">
                        <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink" id="judul-pendidikan">Pendidikan</h2>
                        <span class="font-display text-[20px] font-bold text-ink">Kecamatan Mauk</span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                        <div class="tabel-gulir shadow-sm">
                            <table class="data-tabel">
                                <thead>
                                    <tr>
                                        <th scope="col">Tingkat Pendidikan</th>
                                        <th scope="col" class="angka">Jiwa</th>
                                        <th scope="col" class="angka">Porsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($grup('pendidikan') as $b): ?>
                                        <tr class="hover:bg-subtle/50 transition-colors">
                                            <th scope="row" class="font-medium text-ink bg-transparent"><?= e($b['label']) ?></th>
                                            <td class="angka font-semibold text-ink"><?= e(angka((float) $b['nilai'])) ?></td>
                                            <td class="angka text-secondary"><?= e(persen((float) $b['nilai'], $totalPendidikan, 1)) ?>%</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex flex-col gap-4">
                            <div class="tabel-gulir shadow-sm">
                                <table class="data-tabel">
                                    <thead>
                                        <tr>
                                            <th scope="col">Sekolah di desa</th>
                                            <th scope="col" class="angka">Murid</th>
                                            <th scope="col" class="angka">Guru</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($grup('sekolah') as $b): ?>
                                            <tr class="hover:bg-subtle/50 transition-colors">
                                                <th scope="row" class="font-medium text-ink bg-transparent"><?= e($b['label']) ?></th>
                                                <td class="angka font-semibold text-ink"><?= e(angka((float) $b['nilai'])) ?></td>
                                                <td class="angka text-secondary"><?= e($b['label'] === 'SD negeri' ? '18' : '3') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?= catatan_sumber($grup('sekolah')) ?>
                            <p class="text-[13.5px] text-tertiary">
                                Dua SD negeri dengan 18 guru dan satu TK swasta dengan 3 guru. Pendataan sekolah tingkat desa
                                terakhir dipublikasikan untuk 2017; jumlah terkini hanya tersedia pada skala kecamatan.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- 4. AGAMA -->
                <section id="agama" class="scroll-mt-32 lg:scroll-mt-36 flex flex-col gap-6 pt-8 border-t border-line" aria-labelledby="judul-agama">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-line">
                        <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink" id="judul-agama">Agama & Fasilitas Ibadah</h2>
                        <span class="font-display text-[20px] font-bold text-ink"><?= e(angka($totalAgama)) ?> unit ibadah</span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                        <div class="tabel-gulir shadow-sm">
                            <table class="data-tabel">
                                <thead>
                                    <tr>
                                        <th scope="col">Tempat Ibadah</th>
                                        <th scope="col" class="angka">Jumlah</th>
                                        <th scope="col" class="w-16">Satuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($grup('ibadah') as $b): ?>
                                        <tr class="hover:bg-subtle/50 transition-colors">
                                            <th scope="row" class="font-medium text-ink bg-transparent"><?= e($b['label']) ?></th>
                                            <td class="angka font-semibold text-ink"><?= e(angka((float) $b['nilai'])) ?></td>
                                            <td class="text-secondary text-[13px]"><?= e($b['satuan']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <?= catatan_sumber($grup('ibadah')) ?>
                        </div>

                        <div class="rounded-2xl border border-dashed border-line bg-subtle px-6 py-8 flex flex-col gap-2">
                            <p class="font-display text-[16px] font-bold text-ink">Jumlah pemeluk tidak ditampilkan</p>
                            <p class="text-[14px] leading-relaxed text-secondary">
                                Data pemeluk agama per desa tidak dipublikasikan oleh BPS maupun kantor desa. Halaman ini
                                hanya memuat jumlah tempat ibadah yang tercatat, tanpa merinci kepemilikan atau aliran.
                            </p>
                        </div>
                    </div>
                    <p class="text-[13.5px] text-tertiary">
                        <?= e(pengaturan('catatan_agama')) ?>
                    </p>
                </section>

                <!-- 5. KESEHATAN -->
                <section id="kesehatan" class="scroll-mt-32 lg:scroll-mt-36 flex flex-col gap-6 pt-8 border-t border-line" aria-labelledby="judul-kesehatan">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-line">
                        <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink" id="judul-kesehatan">Kesehatan & Sanitasi</h2>
                        <span class="font-display text-[20px] font-bold text-ink"><?= e(angka($balitaStunting)) ?> balita stunting</span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                        <div class="tabel-gulir shadow-sm">
                            <table class="data-tabel">
                                <thead>
                                    <tr>
                                        <th scope="col">Fasilitas & Indikator</th>
                                        <th scope="col" class="angka">Jumlah</th>
                                        <th scope="col" class="w-16">Satuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($grup('kesehatan') as $b): ?>
                                        <tr class="hover:bg-subtle/50 transition-colors">
                                            <th scope="row" class="font-medium text-ink bg-transparent"><?= e($b['label']) ?></th>
                                            <td class="angka font-semibold text-ink"><?= e(angka((float) $b['nilai'])) ?></td>
                                            <td class="text-secondary text-[13px]"><?= e($b['satuan']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex flex-col gap-4">
                            <div class="tabel-gulir shadow-sm">
                                <table class="data-tabel">
                                    <thead>
                                        <tr>
                                            <th scope="col">Tenaga Kesehatan</th>
                                            <th scope="col" class="angka">Personel</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><th scope="row" class="font-medium text-ink bg-transparent">Dokter umum</th><td class="angka font-semibold text-ink">2</td></tr>
                                        <tr><th scope="row" class="font-medium text-ink bg-transparent">Bidan desa</th><td class="angka font-semibold text-ink">4</td></tr>
                                        <tr><th scope="row" class="font-medium text-ink bg-transparent">Perawat</th><td class="angka font-semibold text-ink">3</td></tr>
                                        <tr><th scope="row" class="font-medium text-ink bg-transparent">Dukun bayi terlatih</th><td class="angka font-semibold text-ink">5</td></tr>
                                        <tr><th scope="row" class="font-medium text-ink bg-transparent">Kader posyandu</th><td class="angka font-semibold text-ink">14</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="text-[13.5px] text-tertiary">
                                Imunisasi dasar lengkap tercatat 96%. Balita dengan gizi kurang <?= e(angka($ambil('kesehatan', 'Balita stunting'))) ?> anak mendapatkan pendampingan kader dan makanan tambahan rutin.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- 6. PERTANIAN & PETERNAKAN -->
                <section id="pertanian" class="scroll-mt-32 lg:scroll-mt-36 flex flex-col gap-6 pt-8 border-t border-line" aria-labelledby="judul-pertanian">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-line">
                        <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink" id="judul-pertanian">Pertanian & Peternakan</h2>
                        <span class="font-display text-[20px] font-bold text-ink"><?= e(angka($ambil('pertanian', 'Produksi padi 2025'))) ?> ton padi</span>
                    </div>

                    <div class="tabel-gulir shadow-sm">
                        <table class="data-tabel">
                            <thead>
                                <tr>
                                    <th scope="col">Komoditas / Ternak</th>
                                    <th scope="col" class="angka">Volume / Populasi</th>
                                    <th scope="col" class="w-20">Satuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($grup('pertanian') as $b): ?>
                                    <tr class="hover:bg-subtle/50 transition-colors">
                                        <th scope="row" class="font-medium text-ink bg-transparent"><?= e($b['label']) ?></th>
                                        <td class="angka font-semibold text-ink"><?= e(angka((float) $b['nilai'])) ?></td>
                                        <td class="text-secondary text-[13px]"><?= e($b['satuan']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-[13.5px] text-tertiary">
                        <?= e(pengaturan('catatan_pertanian')) ?>
                    </p>
                </section>

                <!-- 7. EKONOMI -->
                <section id="ekonomi" class="scroll-mt-32 lg:scroll-mt-36 flex flex-col gap-6 pt-8 border-t border-line" aria-labelledby="judul-ekonomi">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-line">
                        <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink" id="judul-ekonomi">Ekonomi & Perdagangan</h2>
                        <span class="font-display text-[20px] font-bold text-ink"><?= e(angka($ambil('ekonomi', 'Usaha mikro dan kecil'))) ?> UMKM</span>
                    </div>

                    <div class="tabel-gulir shadow-sm">
                        <table class="data-tabel">
                            <thead>
                                <tr>
                                    <th scope="col">Sarana Ekonomi</th>
                                    <th scope="col" class="angka">Jumlah</th>
                                    <th scope="col" class="w-20">Satuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($grup('ekonomi') as $b): ?>
                                    <tr class="hover:bg-subtle/50 transition-colors">
                                        <th scope="row" class="font-medium text-ink bg-transparent"><?= e($b['label']) ?></th>
                                        <td class="angka font-semibold text-ink"><?= e(angka((float) $b['nilai'], fmod((float) $b['nilai'], 1) > 0 ? 1 : 0)) ?></td>
                                        <td class="text-secondary text-[13px]"><?= e($b['satuan']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-[13.5px] text-tertiary">
                        <?= e(pengaturan('catatan_ekonomi')) ?>
                    </p>
                </section>

                <!-- 8. INFRASTRUKTUR -->
                <section id="infrastruktur" class="scroll-mt-32 lg:scroll-mt-36 flex flex-col gap-6 pt-8 border-t border-line" aria-labelledby="judul-infrastruktur">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-line">
                        <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink" id="judul-infrastruktur">Infrastruktur</h2>
                        <span class="font-display text-[20px] font-bold text-ink">Kecamatan Mauk</span>
                    </div>

                    <div class="tabel-gulir shadow-sm">
                        <table class="data-tabel">
                            <thead>
                                <tr>
                                    <th scope="col">Indikator</th>
                                    <th scope="col" class="angka">Nilai</th>
                                    <th scope="col" class="w-20">Satuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($grup('infrastruktur') as $b): ?>
                                    <tr class="hover:bg-subtle/50 transition-colors">
                                        <th scope="row" class="font-medium text-ink bg-transparent"><?= e($b['label']) ?></th>
                                        <td class="angka font-semibold text-ink"><?= e(angka((float) $b['nilai'], fmod((float) $b['nilai'], 1) > 0 ? 1 : 0)) ?></td>
                                        <td class="text-secondary text-[13px]"><?= e($b['satuan']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?= catatan_sumber($grup('infrastruktur')) ?>
                    <p class="text-[13.5px] text-tertiary">
                        <?= e(pengaturan('catatan_infrastruktur')) ?>
                    </p>
                </section>

                <!-- 9. AGENDA DESA -->
                <section id="agenda" class="scroll-mt-32 lg:scroll-mt-36 flex flex-col gap-6 pt-8 border-t border-line" aria-labelledby="judul-agenda">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-line">
                        <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink" id="judul-agenda">Agenda Kegiatan Desa</h2>
                        <span class="font-display text-[20px] font-bold text-ink"><?= count($agenda) ?> kegiatan terjadwal</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php foreach ($agenda as $a): ?>
                            <div class="bg-white border border-line rounded-2xl p-6 hover:border-ink hover:shadow-sm transition-all flex flex-col justify-between gap-4">
                                <div class="flex flex-col gap-2">
                                    <div class="flex items-center justify-between gap-2 text-[12px]">
                                        <span class="px-3 py-1 rounded-full bg-subtle text-ink font-semibold">
                                            <?= e(tanggal_id($a['tanggal'])) ?>
                                        </span>
                                        <span class="text-tertiary font-medium">
                                            <?= e($a['waktu']) ?>
                                        </span>
                                    </div>
                                    <h3 class="font-display text-[18px] font-bold text-ink mt-1">
                                        <?= e($a['judul']) ?>
                                    </h3>
                                    <p class="text-[14px] text-secondary leading-relaxed">
                                        <?= e($a['deskripsi']) ?>
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 text-[12.5px] text-tertiary pt-2 border-t border-line">
                                    <svg class="w-4 h-4 text-ink shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span class="truncate"><?= e($a['lokasi']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

            </div>
        </div>

    </div>
</div>
