<?php
/** @var array $sejarah, $aparatur, $fasilitas */

$kepala = $aparatur[0] ?? null;
$lain = array_slice($aparatur, 1);
$misi = array_filter(array_map('trim', explode("\n", (string) pengaturan('misi'))));
?>

<div class="w-full px-4 sm:px-8 py-8 sm:py-16">
    <div class="max-w-[1360px] mx-auto flex flex-col gap-12 sm:gap-20">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-10 border-b border-white/10">
            <div class="max-w-3xl flex flex-col gap-4">
                <div class="badge-pill border-emerald-500/30 text-emerald-300 w-fit">
                    Identitas & Pemerintahan
                </div>
                <h1 class="font-display text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                    Desa Marga Mulya Sejak <span class="text-gradient-emerald">Tahun 1983.</span>
                </h1>
                <p class="text-base sm:text-lg text-gray-300 leading-relaxed">
                    Hasil pemekaran dari Desa Ketapang. Kini membawahi 6 RW, 25 RT, dan 8.619 jiwa yang hidup berdampingan di dataran pesisir seluas 6,14 kilometer persegi.
                </p>
            </div>

            <div class="shrink-0 flex lg:flex-col items-start lg:items-end gap-2 glass-panel p-5 rounded-3xl border border-white/10">
                <div class="font-display text-3xl sm:text-4xl font-extrabold text-white">
                    <?= e(pengaturan('luas_km2', '6,14')) ?> <span class="text-sm font-semibold text-emerald-400">km²</span>
                </div>
                <div class="text-xs text-gray-400">
                    6 RW · 25 RT · Ketinggian <?= e(pengaturan('ketinggian', '2')) ?> mdpl
                </div>
            </div>
        </header>

        <!-- ==================== 1. GEOGRAFI & BATAS WILAYAH ==================== -->
        <section class="reveal grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start" aria-labelledby="judul-geografi">
            <div class="lg:col-span-5 flex flex-col gap-6">
                <div>
                    <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Kondisi Geografis</span>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1" id="judul-geografi">
                        Batas Administrasi
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3">
                    <?php
                    $arahBatas = [
                        'utara'   => ['label' => 'Utara', 'ikon' => 'M5 10l7-7m0 0l7 7m-7-7v18', 'isi' => pengaturan('batas_utara') ?: 'Laut Jawa (Kecamatan Mauk)'],
                        'timur'   => ['label' => 'Timur', 'ikon' => 'M14 5l7 7m0 0l-7 7m7-7H3', 'isi' => pengaturan('batas_timur') ?: 'Kecamatan Sukadiri'],
                        'selatan' => ['label' => 'Selatan', 'ikon' => 'M19 14l-7 7m0 0l-7-7m7 7V3', 'isi' => pengaturan('batas_selatan') ?: 'Kecamatan Rajeg'],
                        'barat'   => ['label' => 'Barat', 'ikon' => 'M10 19l-7-7m0 0l7-7m-7 7h18', 'isi' => pengaturan('batas_barat') ?: 'Kecamatan Kemiri'],
                    ];
                    ?>
                    <?php foreach ($arahBatas as $arah => $data): ?>
                        <div class="glass-panel rounded-2xl p-4 flex items-center gap-4 border border-white/10 hover:border-emerald-500/30 transition-all">
                            <span class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="<?= $data['ikon'] ?>"/></svg>
                            </span>
                            <div>
                                <span class="text-xs text-gray-400 block font-medium">Batas <?= $data['label'] ?></span>
                                <span class="font-display text-sm sm:text-base font-semibold text-white"><?= e($data['isi']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="glass-panel rounded-2xl p-5 border border-white/10 text-xs sm:text-sm text-gray-300 leading-relaxed">
                    Wilayah desa berada pada elevasi 2 meter di atas permukaan laut dengan topografi landai. Sebagian besar lahan berupa areal persawahan produktif yang ditunjang saluran irigasi dan pompanisasi terpadu.
                </div>
            </div>

            <!-- Right Column: Land Use Card & Metrics -->
            <div class="lg:col-span-7 flex flex-col gap-6">
                <div>
                    <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Tata Ruang Lahan</span>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1">
                        Sebaran Penggunaan Lahan
                    </h2>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="glass-panel rounded-2xl p-4 border border-white/10 flex flex-col justify-between">
                        <span class="text-xs text-gray-400">Total Luas</span>
                        <div class="font-display text-2xl font-bold text-white mt-2"><?= e(pengaturan('luas_km2', '6,14')) ?> <span class="text-xs font-normal text-emerald-400">km²</span></div>
                        <span class="text-[10px] text-gray-500 mt-1">614 Hektare</span>
                    </div>
                    <div class="glass-panel rounded-2xl p-4 border border-white/10 flex flex-col justify-between">
                        <span class="text-xs text-gray-400">Lahan Sawah</span>
                        <div class="font-display text-2xl font-bold text-emerald-400 mt-2">288 <span class="text-xs font-normal text-white">Ha</span></div>
                        <span class="text-[10px] text-gray-500 mt-1">Sawah Padi Aktif</span>
                    </div>
                    <div class="glass-panel rounded-2xl p-4 border border-white/10 flex flex-col justify-between">
                        <span class="text-xs text-gray-400">Kebun & Tegal</span>
                        <div class="font-display text-2xl font-bold text-gold-400 mt-2">166 <span class="text-xs font-normal text-white">Ha</span></div>
                        <span class="text-[10px] text-gray-500 mt-1">Jagung & Palawija</span>
                    </div>
                    <div class="glass-panel rounded-2xl p-4 border border-white/10 flex flex-col justify-between">
                        <span class="text-xs text-gray-400">Pemukiman/Umum</span>
                        <div class="font-display text-2xl font-bold text-white mt-2">160 <span class="text-xs font-normal text-white">Ha</span></div>
                        <span class="text-[10px] text-gray-500 mt-1">Rumah, Jalan & Fasum</span>
                    </div>
                </div>

                <!-- Descriptive History & Expansion -->
                <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white/10 text-gray-300 text-sm sm:text-base leading-relaxed space-y-4">
                    <p>
                        Pemerintah Desa Marga Mulya bersama kelompok tani terus merevitalisasi lahan tidur sejak awal tahun 2024. Hingga kini, seluas 40 hektare lahan tidur telah berhasil dibuka kembali dan dikonversi menjadi kebun jagung hibrida yang diserap langsung oleh Bulog.
                    </p>
                    <p class="text-xs text-gray-400 pt-2 border-t border-white/10">
                        Sumber Data: BPS Kabupaten Tangerang, BSIP Banten, dan Dokumentasi Desa Marga Mulya.
                    </p>
                </div>
            </div>
        </section>

        <!-- ==================== 2. SEJARAH, VISI & MISI ==================== -->
        <section class="reveal grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start pt-10 border-t border-white/10">
            <div class="lg:col-span-7 flex flex-col gap-6">
                <div>
                    <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Napak Tilas</span>
                    <h2 class="font-display text-2xl sm:text-4xl font-bold text-white mt-1">
                        <?= e($sejarah['judul'] ?? 'Sejarah Berdirinya Desa Marga Mulya') ?>
                    </h2>
                </div>
                <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white/10 text-gray-300 text-sm sm:text-base leading-relaxed space-y-4">
                    <?= $sejarah['isi'] ?? '<p>Desa Marga Mulya berdiri sejak 28 September 1983 sebagai hasil pemekaran wilayah dari Desa Ketapang, Kecamatan Mauk, Kabupaten Tangerang.</p>' ?>
                </div>
            </div>

            <div class="lg:col-span-5 flex flex-col gap-6">
                <!-- Visi Card -->
                <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-emerald-500/30 bg-gradient-to-br from-emerald-950/40 via-dark-surface to-dark-base relative overflow-hidden">
                    <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Visi Pembangunan Desa</span>
                    <h3 class="font-display text-xl sm:text-2xl font-bold text-white mt-2 leading-snug">
                        “<?= e(pengaturan('visi') ?: 'Terwujudnya Desa Marga Mulya yang Mandiri, Religius, Sejahtera, dan Berdaya Saing melalui Pertanian Berkelanjutan.') ?>”
                    </h3>
                </div>

                <!-- Misi Card -->
                <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white/10 flex flex-col gap-4">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Misi Utama</span>
                    <ul class="flex flex-col gap-3">
                        <?php 
                        $daftarMisi = $misi ?: [
                            'Mewujudkan tata kelola pemerintahan desa yang bersih, transparan, dan berorientasi pelayanan warga.',
                            'Meningkatkan produktivitas sektor pertanian melalui pompanisasi dan pemanfaatan lahan tidur.',
                            'Mengembangkan kapasitas UMKM lokal dan memperluas akses pasar produk unggulan desa.',
                            'Meningkatkan kualitas fasilitas pelayanan kesehatan posyandu dan pendidikan terpadu.'
                        ];
                        ?>
                        <?php foreach ($daftarMisi as $idx => $m): ?>
                            <li class="flex items-start gap-3 text-xs sm:text-sm text-gray-300">
                                <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">
                                    <?= $idx + 1 ?>
                                </span>
                                <span class="leading-relaxed"><?= e($m) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>

        <!-- ==================== 3. APARATUR PEMERINTAHAN DESA ==================== -->
        <section class="reveal flex flex-col gap-8 pt-10 border-t border-white/10" aria-labelledby="judul-aparatur">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Pamong & Pelayan Warga</span>
                    <h2 class="font-display text-2xl sm:text-4xl font-bold text-white mt-1" id="judul-aparatur">
                        Struktur Aparatur Pemerintah Desa
                    </h2>
                </div>
                <p class="text-xs sm:text-sm text-gray-400 max-w-sm">
                    Dedikasi segenap jajaran pamong desa dalam mengayomi dan melayani keperluan warga Marga Mulya.
                </p>
            </div>

            <!-- Head of Village Spotlight -->
            <?php if ($kepala): ?>
                <div class="glass-panel rounded-3xl p-6 sm:p-10 border border-white/15 flex flex-col sm:flex-row items-center sm:items-start justify-between gap-6 bg-gradient-to-r from-emerald-950/30 to-dark-surface">
                    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 text-center sm:text-left">
                        <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-emerald-500 to-emerald-800 text-white font-display text-3xl font-extrabold flex items-center justify-center shrink-0 shadow-2xl border border-white/10">
                            <?= strtoupper(substr($kepala['nama'], 0, 2)) ?>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <span class="badge-pill border-emerald-500/40 text-emerald-300 w-fit mx-auto sm:mx-0">
                                <?= e($kepala['jabatan']) ?>
                            </span>
                            <h3 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1">
                                <?= e($kepala['nama']) ?>
                            </h3>
                            <p class="text-xs sm:text-sm text-gray-300">
                                Mengabdi untuk desa sejak <strong class="text-emerald-400"><?= e(pengaturan('masa_jabatan', '2015')) ?></strong>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-4 py-2 rounded-full glass-panel text-xs font-semibold text-emerald-400 border border-emerald-500/30">
                            Status: Aktif Menjabat
                        </span>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Grid Perangkat & Pamong Desa -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php foreach ($lain as $a): ?>
                    <div class="glass-panel glass-panel-hover rounded-3xl p-6 border border-white/10 flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-white/5 border border-white/10 text-emerald-400 font-display font-bold text-lg flex items-center justify-center shrink-0">
                            <?= strtoupper(substr($a['nama'], 0, 2)) ?>
                        </div>
                        <div class="min-w-0 flex flex-col">
                            <span class="text-[11px] font-semibold text-emerald-400 uppercase tracking-wider truncate">
                                <?= e($a['jabatan']) ?>
                            </span>
                            <h4 class="font-display text-base font-bold text-white truncate mt-0.5">
                                <?= e($a['nama']) ?>
                            </h4>
                            <span class="text-xs text-gray-400 mt-0.5">Pemerintah Desa</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

    </div>
</div>
