<?php
/** @var array $sejarah, $aparatur, $fasilitas */

$kepala = $aparatur[0] ?? null;
$lain = array_slice($aparatur, 1);
$misi = array_filter(array_map('trim', explode("\n", pengaturan('misi'))));
?>

<div class="w-full px-5 sm:px-8 py-8 sm:py-12">
    <div class="max-w-[1280px] mx-auto flex flex-col gap-12 sm:gap-16">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-8 border-b border-line">
            <div class="max-w-2xl flex flex-col gap-3">
                <h1 class="font-display text-[32px] sm:text-[44px] lg:text-[48px] font-bold tracking-[-0.03em] leading-[1.1] text-ink">
                    Desa yang dimekarkan pada 1983.
                </h1>
                <p class="text-[16px] sm:text-[17px] leading-relaxed text-secondary">
                    Marga Mulya dimekarkan dari Desa Ketapang pada 1983. Kini 6 RW, 25 RT, dan 8.619 warga mengelola 6,14 kilometer persegi wilayah secara bergotong royong.
                </p>
            </div>

            <div class="shrink-0 flex flex-col sm:items-end gap-1 pb-1">
                <div class="font-display text-[28px] sm:text-[36px] font-extrabold text-ink leading-none">
                    <?= e(pengaturan('luas_km2')) ?> <span class="text-[15px] font-medium text-secondary">km²</span>
                </div>
                <div class="text-[13px] text-tertiary">
                    <?= e(pengaturan('jumlah_rw')) ?> RW &middot; <?= e(pengaturan('jumlah_rt')) ?> RT &middot; <?= e(pengaturan('ketinggian')) ?> mdpl
                </div>
            </div>
        </header>

        <!-- ==================== 1. LETAK & PENGGUNAAN LAHAN ==================== -->
        <section class="reveal grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start" aria-labelledby="judul-geografi">
            <!-- Left: Letak dan Batas -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <div>
                    <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink leading-tight" id="judul-geografi">
                        Batas Wilayah
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3">
                    <?php
                    $arahBatas = [
                        'utara'   => ['label' => 'Utara', 'ikon' => 'M5 10l7-7m0 0l7 7m-7-7v18'],
                        'timur'   => ['label' => 'Timur', 'ikon' => 'M14 5l7 7m0 0l-7 7m7-7H3'],
                        'selatan' => ['label' => 'Selatan', 'ikon' => 'M19 14l-7 7m0 0l-7-7m7 7V3'],
                        'barat'   => ['label' => 'Barat', 'ikon' => 'M10 19l-7-7m0 0l7-7m-7 7h18'],
                    ];
                    ?>
                    <?php foreach ($arahBatas as $arah => $data): ?>
                        <?php $isi = pengaturan('batas_' . $arah); ?>
                        <?php if ($isi === '') { continue; } ?>
                        <div class="bg-subtle border border-line rounded-xl p-4 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-white border border-line flex items-center justify-center text-ink shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="<?= $data['ikon'] ?>"/></svg>
                                </span>
                                <div>
                                    <span class="text-[12px] text-tertiary block font-medium">Batas <?= $data['label'] ?></span>
                                    <span class="font-display text-[15px] font-semibold text-ink"><?= e($isi) ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php
                    // Batas desa per arah belum dipublikasikan; yang tersedia batas kecamatan.
                    $batasKecamatan = [
                        'utara'   => pengaturan('batas_kecamatan_utara'),
                        'timur'   => pengaturan('batas_kecamatan_timur'),
                        'selatan' => pengaturan('batas_kecamatan_selatan'),
                        'barat'   => pengaturan('batas_kecamatan_barat'),
                    ];
                    ?>
                    <div class="rounded-xl border border-dashed border-line p-4 flex flex-col gap-2">
                        <span class="text-[12px] font-semibold text-ink">Batas Kecamatan Mauk</span>
                        <ul class="grid grid-cols-2 gap-x-4 gap-y-1 text-[13px] text-secondary">
                            <?php foreach ($batasKecamatan as $arah => $isi): ?>
                                <?php if ($isi === '') { continue; } ?>
                                <li><span class="text-tertiary"><?= e(ucfirst($arah)) ?>:</span> <?= e($isi) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <p class="text-[12.5px] leading-relaxed text-tertiary">
                            <?= e(pengaturan('catatan_batas')) ?>
                        </p>
                    </div>
                </div>

                <p class="text-[14.5px] leading-relaxed text-secondary bg-white border border-line rounded-xl p-4">
                    Wilayah desa berada pada ketinggian <?= e(pengaturan('ketinggian')) ?> meter di atas permukaan laut dengan topografi datar. Sebagian lahan berupa sawah tadah hujan yang diairi dengan pompanisasi; sisanya kebun, permukiman, dan lahan kering.
                </p>
            </div>

            <!-- Right: Penggunaan Lahan Table -->
            <div class="lg:col-span-7 flex flex-col gap-6">
                <div>
                    <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink leading-tight">
                        Penggunaan Lahan
                    </h2>
                </div>

                <div class="rounded-2xl border border-dashed border-line bg-subtle p-6 flex flex-col gap-3">
                    <p class="font-display text-[17px] font-bold text-ink">Rincian penggunaan lahan belum tersedia</p>
                    <p class="text-[14.5px] leading-relaxed text-secondary">
                        BPS menerbitkan penggunaan lahan Desa Marga Mulya terakhir pada 2011, dengan total 536 hektare —
                        sementara luas desa yang berlaku sekarang 614 hektare. Kedua angka tidak dapat dijumlahkan tanpa
                        menebak, sehingga rinciannya tidak ditampilkan di sini.
                    </p>
                    <p class="text-[14.5px] leading-relaxed text-secondary">
                        Yang tercatat resmi: 285 hektare lahan sawah pada 2017, dan 40 hektare lahan tidur yang dibuka
                        kembali untuk pertanian sejak 2024. Rincian terkini dapat diminta ke kantor desa.
                    </p>
                </div>

                <dl class="grid grid-cols-2 gap-3">
                    <div class="bg-white border border-line rounded-xl p-4">
                        <dt class="text-[12px] text-tertiary font-medium">Luas wilayah</dt>
                        <dd class="font-display text-[22px] font-bold text-ink mt-1"><?= e(pengaturan('luas_km2')) ?> km²</dd>
                    </div>
                    <div class="bg-white border border-line rounded-xl p-4">
                        <dt class="text-[12px] text-tertiary font-medium">Porsi kecamatan</dt>
                        <dd class="font-display text-[22px] font-bold text-ink mt-1">13,66%</dd>
                    </div>
                    <div class="bg-white border border-line rounded-xl p-4">
                        <dt class="text-[12px] text-tertiary font-medium">Lahan sawah</dt>
                        <dd class="font-display text-[22px] font-bold text-ink mt-1">285 ha</dd>
                    </div>
                    <div class="bg-white border border-line rounded-xl p-4">
                        <dt class="text-[12px] text-tertiary font-medium">Ketinggian</dt>
                        <dd class="font-display text-[22px] font-bold text-ink mt-1"><?= e(pengaturan('ketinggian')) ?> mdpl</dd>
                    </div>
                </dl>

                <p class="sumber"><span class="sumber__label">Sumber</span><span class="sumber__butir">BPS, KCDA Mauk 2026 (luas dan porsi)</span><span class="sumber__butir">BPS, KCDA Mauk 2020 (lahan sawah)</span><span class="sumber__butir">BSIP Banten, 2024 (lahan tidur)</span></p>
            </div>
        </section>

        <!-- ==================== 2. SEJARAH, VISI & MISI ==================== -->
        <section class="reveal grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start pt-6 border-t border-line" aria-labelledby="judul-sejarah">
            <!-- Left: Sejarah Desa -->
            <div class="lg:col-span-7 flex flex-col gap-5">
                <div>
                    <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink leading-tight" id="judul-sejarah">
                        <?= e($sejarah['judul'] ?? 'Sejarah Desa Marga Mulya') ?>
                    </h2>
                </div>

                <div class="text-[15.5px] sm:text-[16.5px] leading-[1.8] text-neutral-800 space-y-4 prose-p:mb-4">
                    <?= $sejarah['isi'] ?? '' ?>
                </div>
            </div>

            <!-- Right: Visi & Misi -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <?php if (trim((string) pengaturan('visi')) !== ''): ?>
                    <div class="bg-ink text-white rounded-2xl p-6 sm:p-8 flex flex-col gap-3 shadow-md">
                        <span class="text-[13px] text-neutral-400 font-medium">Visi Desa</span>
                        <h3 class="font-display text-[20px] sm:text-[22px] font-bold leading-snug text-white">
                            “<?= e(pengaturan('visi')) ?>”
                        </h3>
                    </div>
                <?php endif; ?>

                <?php if ($misi !== []): ?>
                    <div class="bg-subtle border border-line rounded-2xl p-6 flex flex-col gap-4">
                        <h3 class="font-display text-[18px] font-bold text-ink">Misi Desa</h3>
                        <ol class="flex flex-col gap-3">
                            <?php foreach ($misi as $i => $m): ?>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-ink text-white text-[12px] font-bold flex items-center justify-center shrink-0 mt-0.5">
                                        <?= $i + 1 ?>
                                    </span>
                                    <span class="text-[14.5px] leading-relaxed text-secondary flex-1">
                                        <?= e($m) ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                <?php else: ?>
                    <div class="rounded-2xl border border-dashed border-line bg-subtle p-6 flex flex-col gap-2">
                        <h3 class="font-display text-[17px] font-bold text-ink">Visi dan misi belum dipublikasikan</h3>
                        <p class="text-[14.5px] leading-relaxed text-secondary">
                            Dokumen visi dan misi desa belum tersedia untuk umum. Isinya akan ditampilkan di sini setelah
                            kantor desa menerbitkannya.
                        </p>
                    </div>
                <?php endif; ?>

                <div class="bg-white border border-line rounded-2xl p-6 flex flex-col gap-3">
                    <h3 class="font-display text-[16px] font-bold text-ink">Status pembangunan</h3>
                    <div class="flex items-baseline gap-2">
                        <span class="font-display text-[30px] font-extrabold text-ink leading-none"><?= e(pengaturan('idm_status', 'MAJU')) ?></span>
                        <span class="text-[13px] text-tertiary">Indeks Desa 2025</span>
                    </div>
                    <p class="text-[13.5px] leading-relaxed text-secondary">
                        Skor <?= e(pengaturan('idm_skor')) ?>, sedikit di atas rata-rata Kecamatan Mauk. Status ini naik dari
                        “berkembang” pada 2021 menjadi “maju” sejak 2022.
                    </p>
                    <p class="sumber"><span class="sumber__label">Sumber</span><span class="sumber__butir">Kemendesa, Indeks Desa 2025</span></p>
                </div>
            </div>
        </section>

        <!-- ==================== 3. APARATUR PEMERINTAHAN DESA ==================== -->
        <section class="reveal flex flex-col gap-8 pt-6 border-t border-line" aria-labelledby="judul-pemerintahan">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-[28px] sm:text-[34px] font-bold text-ink" id="judul-pemerintahan">
                        Aparatur Pemerintah Desa
                    </h2>
                </div>
                <p class="text-[14px] text-secondary max-w-md">
                    <?= count($aparatur) ?> aparatur desa melayani <?= e(pengaturan('jumlah_rw')) ?> RW dan <?= e(pengaturan('jumlah_rt')) ?> RT di Marga Mulya.
                </p>
            </div>

            <!-- Spotlight: Kepala Desa -->
            <?php if ($kepala): ?>
                <div class="bg-subtle border border-line rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row items-center sm:items-start justify-between gap-6">
                    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5 text-center sm:text-left">
                        <div class="w-20 h-20 rounded-2xl bg-ink text-white font-display text-[26px] font-bold flex items-center justify-center shrink-0 shadow-md">
                            <?= strtoupper(substr($kepala['nama'], 0, 2)) ?>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="px-3 py-1 rounded-full bg-ink text-white text-[12px] font-semibold w-fit mx-auto sm:mx-0">
                                <?= e($kepala['jabatan']) ?>
                            </span>
                            <h3 class="font-display text-[22px] sm:text-[26px] font-bold text-ink mt-1">
                                <?= e($kepala['nama']) ?>
                            </h3>
                            <p class="text-[13.5px] text-secondary">
                                Menjabat <strong class="text-ink font-semibold"><?= e(pengaturan('masa_jabatan')) ?></strong>
                                · Periode 2021–2027
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-3.5 py-1.5 rounded-full bg-white border border-line text-[12px] font-semibold text-ink">
                            Aktif Menjabat
                        </span>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Grid Perangkat & Kepala Dusun -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                <?php foreach ($lain as $a): ?>
                    <div class="bg-white border border-line rounded-2xl p-5 hover:border-ink hover:shadow-sm transition-all flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-subtle border border-line text-ink font-display text-[16px] font-bold flex items-center justify-center shrink-0">
                            <?= strtoupper(substr($a['nama'], 0, 2)) ?>
                        </div>
                        <div class="flex-1 min-w-0 flex flex-col gap-1">
                            <span class="text-[12px] font-medium text-secondary">
                                <?= e($a['jabatan']) ?>
                            </span>
                            <h4 class="font-display text-[16px] font-bold text-ink truncate">
                                <?= e($a['nama']) ?>
                            </h4>
                            <div class="flex items-center gap-2 text-[12px] text-tertiary">
                                <span><?= $a['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Aparatur Stats Footer -->
            <div class="bg-subtle rounded-xl p-4 text-[13px] text-secondary flex flex-col gap-2 border border-line">
                <span>Keterwakilan perempuan: <strong class="text-ink font-semibold"><?= e(count(array_filter($aparatur, static fn ($a) => $a['jenis_kelamin'] === 'P'))) ?> dari <?= count($aparatur) ?></strong> aparatur desa.</span>
                <span class="text-[12.5px] text-tertiary">Jenjang pendidikan dan riwayat jabatan aparatur belum dipublikasikan.</span>
                <p class="sumber"><span class="sumber__label">Sumber</span><span class="sumber__butir">Situs resmi Desa Marga Mulya (arsip Maret 2025)</span></p>
            </div>
        </section>

        <!-- ==================== 4. FASILITAS UMUM ==================== -->
        <section class="reveal flex flex-col gap-6 pt-6 border-t border-line" aria-labelledby="judul-fasilitas">
            <div>
                <h2 class="font-display text-[28px] sm:text-[34px] font-bold text-ink" id="judul-fasilitas">
                    Fasilitas Umum Desa
                </h2>
                <p class="text-[14.5px] text-secondary mt-1">
                    Sarana yang mendukung pelayanan administrasi, kesehatan, ibadah, dan pendidikan warga sehari-hari.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php foreach ($fasilitas as $f): ?>
                    <div class="bg-white border border-line rounded-2xl p-5 flex flex-col justify-between hover:border-ink transition-colors">
                        <span class="text-[13px] text-secondary font-medium"><?= e($f['label']) ?></span>
                        <div class="mt-3">
                            <span class="font-display text-[26px] font-bold text-ink"><?= e(angka((float) $f['nilai'])) ?></span>
                            <span class="text-[13px] text-tertiary ml-1 font-medium"><?= e($f['satuan']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

    </div>
</div>
