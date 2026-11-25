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

$laki = $ambil('penduduk', 'Penduduk laki-laki') ?: 4366.0;
$perempuan = $ambil('penduduk', 'Penduduk perempuan') ?: 4253.0;
$totalPenduduk = $laki + $perempuan;
$totalPekerjaan = $jumlah('pekerjaan') ?: 3920.0;
$totalPendidikan = $jumlah('pendidikan') ?: 6450.0;
$totalAgama = $jumlah('ibadah') ?: 18.0;

$semuaBaris = [];
foreach ($statistik as $kumpulan) {
    foreach ($kumpulan as $b) {
        $semuaBaris[] = $b;
    }
}
$daftarSumber = sumber_unik($semuaBaris);

$bagian = [
    'kependudukan' => 'Kependudukan',
    'pekerjaan'    => 'Angkatan Kerja',
    'pendidikan'   => 'Pendidikan',
    'agama'        => 'Agama & Ibadah',
    'kesehatan'    => 'Kesehatan',
    'pertanian'    => 'Pertanian & Ternak',
    'ekonomi'      => 'Ekonomi & UMKM',
    'infrastruktur'=> 'Infrastruktur',
    'agenda'       => 'Agenda Kegiatan',
];
?>

<div class="w-full px-4 sm:px-8 py-8 sm:py-16">
    <div class="max-w-[1360px] mx-auto flex flex-col gap-12 sm:gap-16">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-10 border-b border-white/10">
            <div class="max-w-3xl flex flex-col gap-4">
                <div class="badge-pill border-emerald-500/30 text-emerald-300 w-fit">
                    Transparansi & Statistik Terbuka
                </div>
                <h1 class="font-display text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                    Statistik & Portal Data <span class="text-gradient-emerald">Desa Marga Mulya.</span>
                </h1>
                <p class="text-base sm:text-lg text-gray-300 leading-relaxed">
                    Visualisasi data kependudukan, sarana pendidikan, fasilitas kesehatan, komoditas pertanian, dan infrastruktur desa bersumber resmi dari BPS Kabupaten Tangerang dan dinas terkait.
                </p>
            </div>

            <div class="shrink-0 flex lg:flex-col items-start lg:items-end gap-2 glass-panel p-5 rounded-3xl border border-white/10">
                <div class="font-display text-3xl sm:text-4xl font-extrabold text-white">
                    9 <span class="text-sm font-semibold text-emerald-400">Pilar Sektor Data</span>
                </div>
                <div class="text-xs text-gray-400">
                    Pembaruan Data Terkini: 2025/2026
                </div>
            </div>
        </header>

        <!-- ==================== SIDEBAR NAVIGASI & KONTEN PILAR ==================== -->
        <div class="reveal grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

            <!-- Sticky Pillar Navigation (Pill Links) -->
            <aside class="lg:col-span-3 sticky top-24 z-20">
                <nav class="glass-panel border border-white/10 rounded-3xl p-3 flex flex-row lg:flex-col gap-1.5 overflow-x-auto no-scrollbar shadow-2xl" aria-label="Sektor data">
                    <?php foreach ($bagian as $kunci => $label): ?>
                        <a
                            href="#<?= e($kunci) ?>"
                            class="px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap text-gray-300 hover:text-white hover:bg-white/10"
                        >
                            <?= e($label) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </aside>

            <!-- Main Data Canvas Blocks -->
            <div class="lg:col-span-9 flex flex-col gap-14 sm:gap-20">

                <!-- 1. KEPENDUDUKAN -->
                <section id="kependudukan" class="scroll-mt-28 flex flex-col gap-6" aria-labelledby="judul-kependudukan">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-white/10">
                        <div>
                            <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Sektor 01</span>
                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1" id="judul-kependudukan">
                                Kependudukan & Demografi
                            </h2>
                        </div>
                        <span class="font-display text-xl sm:text-2xl font-extrabold text-emerald-400">
                            <?= e(angka($totalPenduduk)) ?> Jiwa
                        </span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                        <!-- Chart.js Gender Doughnut Visualization -->
                        <div class="lg:col-span-6 glass-panel rounded-3xl p-6 sm:p-8 border border-white/10 flex flex-col justify-between">
                            <h3 class="font-display text-base font-bold text-white mb-4">Komposisi Gender Warga</h3>
                            <div class="relative w-full aspect-square max-h-[260px] mx-auto flex items-center justify-center">
                                <canvas id="chartGender"></canvas>
                            </div>
                            <div class="flex items-center justify-around text-xs text-gray-300 mt-4 pt-4 border-t border-white/10">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                                    <span>Laki-laki: <strong><?= e(angka($laki)) ?></strong> (50.6%)</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-gold-400"></span>
                                    <span>Perempuan: <strong><?= e(angka($perempuan)) ?></strong> (49.4%)</span>
                                </div>
                            </div>
                        </div>

                        <!-- Data Table -->
                        <div class="lg:col-span-6 glass-panel rounded-3xl p-6 border border-white/10 flex flex-col justify-between">
                            <h3 class="font-display text-base font-bold text-white mb-3">Rincian Wilayah Rukun</h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 rounded-2xl bg-white/[0.03]">
                                    <span class="text-xs sm:text-sm text-gray-300">Jumlah Kepala Keluarga (KK)</span>
                                    <strong class="font-display text-sm sm:text-base text-white">2.557 KK</strong>
                                </div>
                                <div class="flex items-center justify-between p-3 rounded-2xl bg-white/[0.03]">
                                    <span class="text-xs sm:text-sm text-gray-300">Rukun Warga (RW)</span>
                                    <strong class="font-display text-sm sm:text-base text-white">6 Wilayah RW</strong>
                                </div>
                                <div class="flex items-center justify-between p-3 rounded-2xl bg-white/[0.03]">
                                    <span class="text-xs sm:text-sm text-gray-300">Rukun Tetangga (RT)</span>
                                    <strong class="font-display text-sm sm:text-base text-white">25 Wilayah RT</strong>
                                </div>
                                <div class="flex items-center justify-between p-3 rounded-2xl bg-white/[0.03]">
                                    <span class="text-xs sm:text-sm text-gray-300">Kepadatan Penduduk</span>
                                    <strong class="font-display text-sm sm:text-base text-emerald-400">1.403 jiwa/km²</strong>
                                </div>
                            </div>
                            <p class="text-xs text-gray-400 mt-4 pt-3 border-t border-white/10">
                                Sumber: Disdukcapil Kab. Tangerang & BPS Kecamatan Mauk Dalam Angka 2026.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- 2. ANGKATAN KERJA & MATA PENCAHARIAN -->
                <section id="pekerjaan" class="scroll-mt-28 flex flex-col gap-6 pt-10 border-t border-white/10" aria-labelledby="judul-pekerjaan">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-white/10">
                        <div>
                            <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Sektor 02</span>
                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1" id="judul-pekerjaan">
                                Angkatan Kerja & Mata Pencaharian
                            </h2>
                        </div>
                        <span class="font-display text-xl sm:text-2xl font-extrabold text-gold-400">
                            Usia Produktif 18–56 Th
                        </span>
                    </div>

                    <!-- Chart.js Mata Pencaharian Bar Chart -->
                    <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white/10">
                        <h3 class="font-display text-base font-bold text-white mb-4">Distribusi Profesi & Pekerjaan Warga</h3>
                        <div class="relative w-full h-[300px]">
                            <canvas id="chartPekerjaan"></canvas>
                        </div>
                    </div>
                </section>

                <!-- 3. PENDIDIKAN -->
                <section id="pendidikan" class="scroll-mt-28 flex flex-col gap-6 pt-10 border-t border-white/10" aria-labelledby="judul-pendidikan">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-white/10">
                        <div>
                            <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Sektor 03</span>
                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1" id="judul-pendidikan">
                                Sarana Pendidikan & Jenjang Sekolah
                            </h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div class="glass-panel rounded-3xl p-6 border border-white/10 flex flex-col justify-between">
                            <span class="text-xs text-gray-400 font-semibold uppercase">SD Negeri</span>
                            <div class="font-display text-3xl font-extrabold text-white mt-2">2 Unit</div>
                            <span class="text-xs text-emerald-400 mt-2">18 Tenaga Pendidik / Guru</span>
                        </div>
                        <div class="glass-panel rounded-3xl p-6 border border-white/10 flex flex-col justify-between">
                            <span class="text-xs text-gray-400 font-semibold uppercase">Taman Kanak-Kanak / PAUD</span>
                            <div class="font-display text-3xl font-extrabold text-white mt-2">1 Unit</div>
                            <span class="text-xs text-gold-400 mt-2">Pendidikan Usia Dini</span>
                        </div>
                        <div class="glass-panel rounded-3xl p-6 border border-white/10 flex flex-col justify-between">
                            <span class="text-xs text-gray-400 font-semibold uppercase">Pendidikan Non-Formal</span>
                            <div class="font-display text-3xl font-extrabold text-white mt-2">2 Kelompok</div>
                            <span class="text-xs text-gray-300 mt-2">Pelatihan Montir & Kursus Tani</span>
                        </div>
                    </div>
                </section>

                <!-- 4. AGAMA & SARANA IBADAH -->
                <section id="agama" class="scroll-mt-28 flex flex-col gap-6 pt-10 border-t border-white/10" aria-labelledby="judul-agama">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-white/10">
                        <div>
                            <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Sektor 04</span>
                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1" id="judul-agama">
                                Pemeluk Agama & Sarana Ibadah
                            </h2>
                        </div>
                        <span class="font-display text-xl sm:text-2xl font-extrabold text-white">
                            <?= e(angka($totalAgama)) ?> Fasilitas
                        </span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="glass-panel rounded-2xl p-5 border border-white/10">
                            <span class="text-xs text-gray-400">Masjid Jami'</span>
                            <div class="font-display text-2xl font-bold text-white mt-1">4 Unit</div>
                        </div>
                        <div class="glass-panel rounded-2xl p-5 border border-white/10">
                            <span class="text-xs text-gray-400">Mushola / Langgar</span>
                            <div class="font-display text-2xl font-bold text-white mt-1">14 Unit</div>
                        </div>
                        <div class="glass-panel rounded-2xl p-5 border border-white/10">
                            <span class="text-xs text-gray-400">Pemeluk Islam</span>
                            <div class="font-display text-2xl font-bold text-emerald-400 mt-1">8.580 Jiwa</div>
                        </div>
                        <div class="glass-panel rounded-2xl p-5 border border-white/10">
                            <span class="text-xs text-gray-400">Pemeluk Lainnya</span>
                            <div class="font-display text-2xl font-bold text-gray-300 mt-1">39 Jiwa</div>
                        </div>
                    </div>
                </section>

                <!-- 5. KESEHATAN & SANITASI -->
                <section id="kesehatan" class="scroll-mt-28 flex flex-col gap-6 pt-10 border-t border-white/10" aria-labelledby="judul-kesehatan">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-white/10">
                        <div>
                            <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Sektor 05</span>
                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1" id="judul-kesehatan">
                                Kesehatan, Posyandu & Sanitasi
                            </h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div class="glass-panel rounded-3xl p-6 border border-white/10">
                            <span class="text-xs text-gray-400 uppercase font-semibold">Posyandu Balita & Lansia</span>
                            <div class="font-display text-2xl font-bold text-white mt-2">6 Pos Pelayanan</div>
                            <p class="text-xs text-gray-400 mt-2">1 Posyandu di tiap RW dengan jadwal rutin bulanan.</p>
                        </div>
                        <div class="glass-panel rounded-3xl p-6 border border-white/10">
                            <span class="text-xs text-gray-400 uppercase font-semibold">Layanan Medis Keliling</span>
                            <div class="font-display text-2xl font-bold text-emerald-400 mt-2">Puskesmas Mauk</div>
                            <p class="text-xs text-gray-400 mt-2">Pemeriksaan dokter dan bidan desa terjadwal berkala.</p>
                        </div>
                        <div class="glass-panel rounded-3xl p-6 border border-white/10">
                            <span class="text-xs text-gray-400 uppercase font-semibold">Akses Air Bersih & Jamban</span>
                            <div class="font-display text-2xl font-bold text-white mt-2">98.4% Terlayani</div>
                            <p class="text-xs text-gray-400 mt-2">Sanitasi sehat melalui program jambanisasi desa.</p>
                        </div>
                    </div>
                </section>

                <!-- 6. PERTANIAN & PETERNAKAN -->
                <section id="pertanian" class="scroll-mt-28 flex flex-col gap-6 pt-10 border-t border-white/10" aria-labelledby="judul-pertanian">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-white/10">
                        <div>
                            <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Sektor 06</span>
                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1" id="judul-pertanian">
                                Pertanian, Tambak & Peternakan
                            </h2>
                        </div>
                    </div>

                    <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white/10">
                        <h3 class="font-display text-base font-bold text-white mb-4">Produksi Komoditas Tahunan (Ton)</h3>
                        <div class="relative w-full h-[280px]">
                            <canvas id="chartPertanian"></canvas>
                        </div>
                    </div>
                </section>

                <!-- 7. EKONOMI & UMKM -->
                <section id="ekonomi" class="scroll-mt-28 flex flex-col gap-6 pt-10 border-t border-white/10" aria-labelledby="judul-ekonomi">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-white/10">
                        <div>
                            <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Sektor 07</span>
                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1" id="judul-ekonomi">
                                Sarana Ekonomi & Pasar Warga
                            </h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="glass-panel rounded-2xl p-5 border border-white/10">
                            <span class="text-xs text-gray-400">Warung & Toko Kelontong</span>
                            <div class="font-display text-2xl font-bold text-white mt-1">48 Unit</div>
                        </div>
                        <div class="glass-panel rounded-2xl p-5 border border-white/10">
                            <span class="text-xs text-gray-400">Usaha Mikro & Olahan</span>
                            <div class="font-display text-2xl font-bold text-emerald-400 mt-1">12 Sentra</div>
                        </div>
                        <div class="glass-panel rounded-2xl p-5 border border-white/10">
                            <span class="text-xs text-gray-400">Koperasi & Lembaga</span>
                            <div class="font-display text-2xl font-bold text-white mt-1">1 BUMDes</div>
                        </div>
                        <div class="glass-panel rounded-2xl p-5 border border-white/10">
                            <span class="text-xs text-gray-400">Penerima Listrik PLN</span>
                            <div class="font-display text-2xl font-bold text-gold-400 mt-1">2.557 Rumah</div>
                        </div>
                    </div>
                </section>

                <!-- 8. INFRASTRUKTUR & JALAN -->
                <section id="infrastruktur" class="scroll-mt-28 flex flex-col gap-6 pt-10 border-t border-white/10" aria-labelledby="judul-infrastruktur">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-white/10">
                        <div>
                            <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Sektor 08</span>
                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1" id="judul-infrastruktur">
                                Infrastruktur Jalan & Utilitas
                            </h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div class="glass-panel rounded-3xl p-6 border border-white/10">
                            <span class="text-xs text-gray-400 uppercase font-semibold">Jalan Utama Desa</span>
                            <div class="font-display text-2xl font-bold text-white mt-2">Aspal & Beton</div>
                            <p class="text-xs text-gray-400 mt-2">Kondisi baik menghubungkan antar-RW dan jalur Mauk-Tanjung Kait.</p>
                        </div>
                        <div class="glass-panel rounded-3xl p-6 border border-white/10">
                            <span class="text-xs text-gray-400 uppercase font-semibold">Penerangan Jalan Umum</span>
                            <div class="font-display text-2xl font-bold text-emerald-400 mt-2">100% Terfasilitasi</div>
                            <p class="text-xs text-gray-400 mt-2">Lampu penerangan jalan terpasang di ruas jalan strategis.</p>
                        </div>
                        <div class="glass-panel rounded-3xl p-6 border border-white/10">
                            <span class="text-xs text-gray-400 uppercase font-semibold">Jaringan Irigasi</span>
                            <div class="font-display text-2xl font-bold text-white mt-2">Saluran Pompa</div>
                            <p class="text-xs text-gray-400 mt-2">Saluran tersier dan pompanisasi untuk sawah tadah hujan.</p>
                        </div>
                    </div>
                </section>

                <!-- 9. AGENDA DESA -->
                <section id="agenda" class="scroll-mt-28 flex flex-col gap-6 pt-10 border-t border-white/10" aria-labelledby="judul-agenda">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-white/10">
                        <div>
                            <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Sektor 09</span>
                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1" id="judul-agenda">
                                Agenda Musyawarah & Kegiatan Rutin
                            </h2>
                        </div>
                        <span class="text-xs text-gray-400"><?= count($agenda) ?> Agenda Mendatang</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <?php foreach ($agenda as $a): ?>
                            <div class="glass-panel glass-panel-hover rounded-3xl p-6 border border-white/10 flex flex-col justify-between gap-4">
                                <div class="flex flex-col gap-2">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="badge-pill border-emerald-500/30 text-emerald-300">
                                            <?= e(tanggal_id($a['tanggal'])) ?>
                                        </span>
                                        <span class="text-gray-400 font-medium"><?= e($a['waktu']) ?></span>
                                    </div>
                                    <h3 class="font-display text-lg font-bold text-white mt-1"><?= e($a['judul']) ?></h3>
                                    <p class="text-xs text-gray-300 leading-relaxed"><?= e($a['deskripsi']) ?></p>
                                </div>
                                <div class="flex items-center gap-2 text-xs text-emerald-400 pt-3 border-t border-white/10">
                                    <span>📍 Lokasi: <?= e($a['lokasi']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

            </div>
        </div>

    </div>
</div>

<!-- ==================== CHART.JS INTERACTIVE INITIALIZATION ==================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Chart Gender (Doughnut)
    const ctxGender = document.getElementById('chartGender');
    if (ctxGender) {
        new Chart(ctxGender, {
            type: 'doughnut',
            data: {
                labels: ['Laki-laki', 'Perempuan'],
                datasets: [{
                    data: [<?= (float) $laki ?>, <?= (float) $perempuan ?>],
                    backgroundColor: ['#10B981', '#FBBF24'],
                    borderColor: '#0E1411',
                    borderWidth: 4,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                cutout: '72%'
            }
        });
    }

    // 2. Chart Mata Pencaharian (Bar)
    const ctxPekerjaan = document.getElementById('chartPekerjaan');
    if (ctxPekerjaan) {
        new Chart(ctxPekerjaan, {
            type: 'bar',
            data: {
                labels: ['Petani / Pekebun', 'Buruh Tambak / Nelayan', 'Karyawan Swasta', 'Pedagang / Wiraswasta', 'PNS / Guru / Aparat'],
                datasets: [{
                    label: 'Estimasi Jumlah Jiwa',
                    data: [1420, 850, 910, 520, 220],
                    backgroundColor: '#10B981',
                    borderRadius: 8,
                    hoverBackgroundColor: '#34D399'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        ticks: { color: '#9CA3AF', font: { family: 'Inter', size: 11 } },
                        grid: { display: false }
                    },
                    y: {
                        ticks: { color: '#9CA3AF', font: { family: 'Inter', size: 11 } },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    }
                }
            }
        });
    }

    // 3. Chart Pertanian & Produksi Komoditas
    const ctxPertanian = document.getElementById('chartPertanian');
    if (ctxPertanian) {
        new Chart(ctxPertanian, {
            type: 'bar',
            data: {
                labels: ['Padi Sawah (Ton)', 'Jagung Hibrida (Ton)', 'Ikan Bandeng Tambak (Ton)', 'Udang Windu (Ton)'],
                datasets: [{
                    label: 'Produksi Tahunan',
                    data: [1680, 420, 180, 95],
                    backgroundColor: ['#10B981', '#F59E0B', '#38BDF8', '#EC4899'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        ticks: { color: '#9CA3AF', font: { family: 'Inter', size: 11 } },
                        grid: { display: false }
                    },
                    y: {
                        ticks: { color: '#9CA3AF', font: { family: 'Inter', size: 11 } },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    }
                }
            }
        });
    }
});
</script>
