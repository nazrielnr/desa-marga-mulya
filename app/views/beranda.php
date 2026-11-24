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

$totalPenduduk = $nilai($penduduk, 'Penduduk laki-laki') + $nilai($penduduk, 'Penduduk perempuan');
$laki = $nilai($penduduk, 'Penduduk laki-laki');
$perempuan = $nilai($penduduk, 'Penduduk perempuan');
$kk = 0.0;
$luasKm2 = $nilai($wilayahDesa, 'Marga Mulya');
// Total resmi BPS (44,94 km²) berbeda tipis dari jumlah 12 angka desa yang
// sudah dibulatkan dua desimal, jadi total diambil dari pengaturan.
$luasKecamatan = (float) str_replace(',', '.', pengaturan('luas_kecamatan', '44.94'));
$kelompok = kelompok_wilayah($wilayahDesa);
$tahap = (int) pengaturan('musim_tahap', '2');
$sawah = 285.0;
$agendaTerdekat = $agenda[0] ?? null;

$slidesKabar = array_slice($kabar, 0, 5);
$stripKabar = array_slice($kabar, 0, 3);
$galeriFoto = $galeri ?? [];
?>

<div class="w-full">

    <!-- ==================== 1. HERO SECTION & CAROUSEL ==================== -->
    <section class="w-full px-5 sm:px-8 pt-6 sm:pt-8 pb-12 sm:pb-16">
        <div class="max-w-[1280px] mx-auto flex flex-col gap-8">

            <!-- Main Cover Story Carousel -->
            <div class="reveal relative w-full h-[460px] sm:h-[540px] lg:h-[600px] rounded-2xl overflow-hidden bg-neutral-900 select-none" id="hero-slider">
                <div id="hero-slides-track" class="flex w-full h-full transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)]">
                    <?php foreach ($slidesKabar as $idx => $art): ?>
                        <div
                            onclick="openArticleModal('<?= e($art['slug']) ?>', <?= htmlspecialchars(json_encode($art['judul']), ENT_QUOTES) ?>, '<?= e($art['kategori']) ?>', '<?= e(tanggal_id($art['terbit_at'])) ?> · <?= e($art['penulis']) ?>', <?= htmlspecialchars(json_encode($art['ringkasan']), ENT_QUOTES) ?>, '<?= e(media($art['gambar'])) ?>')"
                            class="group relative w-full h-full shrink-0 cursor-pointer overflow-hidden"
                        >
                            <img
                                src="<?= e(media($art['gambar'])) ?>"
                                alt="<?= e($art['judul']) ?>"
                                class="w-full h-full object-cover photo-zoom"
                                onerror="this.src='<?= url('assets/img/og.svg') ?>'"
                            >
                            <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.3) 45%, rgba(0,0,0,0.88) 100%);"></div>

                            <!-- Story Content -->
                            <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-10 pr-20 sm:pr-44 pb-5 sm:pb-10 z-10">
                                <div class="max-w-[720px] flex flex-col gap-2 sm:gap-3">
                                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 text-[11.5px] sm:text-[13px] text-white/90">
                                        <span class="font-semibold text-white whitespace-nowrap"><?= e($art['kategori']) ?></span>
                                        <span class="text-white/60">&middot;</span>
                                        <span class="whitespace-nowrap font-medium text-white/90"><?= e(tanggal_id($art['terbit_at'])) ?></span>
                                        <span class="text-white/60">&middot;</span>
                                        <span class="whitespace-nowrap text-white/80"><?= e($art['penulis']) ?></span>
                                    </div>
                                    <h1 class="font-display text-[20px] sm:text-[34px] lg:text-[44px] font-bold tracking-[-0.03em] leading-[1.15] sm:leading-[1.1] text-white line-clamp-3 sm:line-clamp-none">
                                        <?= e($art['judul']) ?>
                                    </h1>
                                    <p class="hidden sm:block text-[15px] leading-relaxed text-white/80 max-w-[580px] clamp-2">
                                        <?= e($art['ringkasan']) ?>
                                    </p>
                                    <?php if (($art['gambar_kredit'] ?? '') !== ''): ?>
                                        <p class="text-[10.5px] sm:text-[11.5px] text-white/55 truncate max-w-full"><?= e($art['gambar_kredit']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Clean Bottom-Right Controls -->
                <div class="absolute bottom-4 right-4 sm:bottom-6 sm:right-6 z-20 flex items-center gap-2 sm:gap-3">
                    <div id="hero-dots" class="hidden sm:flex items-center gap-1.5 mr-2">
                        <?php foreach ($slidesKabar as $idx => $art): ?>
                            <button
                                type="button"
                                onclick="event.stopPropagation(); goToHeroSlide(<?= $idx ?>)"
                                aria-label="Slide <?= $idx + 1 ?>"
                                class="hero-dot h-1.5 rounded-full transition-all duration-300 cursor-pointer <?= $idx === 0 ? 'w-6 bg-white' : 'w-1.5 bg-white/45' ?>"
                            ></button>
                        <?php endforeach; ?>
                    </div>
                    <button
                        type="button"
                        onclick="event.stopPropagation(); prevHeroSlide()"
                        aria-label="Kabar sebelumnya"
                        class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white/20 hover:bg-white text-white hover:text-ink backdrop-blur-md flex items-center justify-center transition-colors cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <button
                        type="button"
                        onclick="event.stopPropagation(); nextHeroSlide()"
                        aria-label="Kabar berikutnya"
                        class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white/20 hover:bg-white text-white hover:text-ink backdrop-blur-md flex items-center justify-center transition-colors cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- 3-Column Recent Stories Strip -->
            <div id="recent-strip" class="reveal grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-0 md:divide-x md:divide-line pt-6 sm:pt-8">
                <?php foreach ($stripKabar as $idx => $art): ?>
                    <article
                        onclick="openArticleModal('<?= e($art['slug']) ?>', <?= htmlspecialchars(json_encode($art['judul']), ENT_QUOTES) ?>, '<?= e($art['kategori']) ?>', '<?= e(tanggal_id($art['terbit_at'])) ?> · <?= e($art['penulis']) ?>', <?= htmlspecialchars(json_encode($art['ringkasan']), ENT_QUOTES) ?>, '<?= e(media($art['gambar'])) ?>')"
                        class="group flex items-center gap-4 cursor-pointer <?= $idx === 0 ? 'md:pr-7' : ($idx === 1 ? 'md:px-7' : 'md:pl-7') ?>"
                    >
                        <div class="w-[104px] h-[76px] rounded-xl overflow-hidden bg-subtle shrink-0">
                            <img
                                src="<?= e(media($art['gambar'])) ?>"
                                alt="<?= e($art['judul']) ?>"
                                class="w-full h-full object-cover photo-zoom"
                                onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'"
                            >
                        </div>
                        <div class="flex-1 min-w-0 flex flex-col gap-1.5">
                            <div class="flex items-center gap-1.5 text-[12px] text-tertiary">
                                <span class="text-ink font-medium"><?= e($art['kategori']) ?></span>
                                <span>&middot;</span>
                                <span><?= e(tanggal_id($art['terbit_at'])) ?></span>
                            </div>
                            <h2 class="font-display text-[15px] font-semibold leading-[1.3] text-ink group-hover:text-secondary transition-colors clamp-2">
                                <?= e($art['judul']) ?>
                            </h2>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        </div>
    </section>

    <!-- ==================== RINGKASAN ANGKA DESA ==================== -->
    <section class="w-full px-5 sm:px-8 pb-12 sm:pb-16" aria-label="Ringkasan angka desa">
        <div class="max-w-[1280px] mx-auto">
            <div class="reveal grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <div class="bg-subtle rounded-2xl p-6 flex flex-col justify-between border border-line">
                    <span class="text-[13px] font-medium text-secondary">Jumlah Penduduk</span>
                    <div class="mt-4">
                        <span class="font-display text-[32px] sm:text-[40px] font-extrabold text-ink leading-none"><?= e(angka($totalPenduduk)) ?></span>
                        <span class="text-[14px] text-tertiary ml-1 font-medium">jiwa</span>
                    </div>
                    <span class="text-[12px] text-tertiary mt-2">BPS, data 2025</span>
                </div>
                <div class="bg-subtle rounded-2xl p-6 flex flex-col justify-between border border-line">
                    <span class="text-[13px] font-medium text-secondary">Luas Wilayah</span>
                    <div class="mt-4">
                        <span class="font-display text-[32px] sm:text-[40px] font-extrabold text-ink leading-none"><?= e(angka($luasKm2, 2)) ?></span>
                        <span class="text-[14px] text-tertiary ml-1 font-medium">km²</span>
                    </div>
                    <span class="text-[12px] text-tertiary mt-2">13,66% luas Kecamatan Mauk</span>
                </div>
                <div class="bg-subtle rounded-2xl p-6 flex flex-col justify-between border border-line">
                    <span class="text-[13px] font-medium text-secondary">Lahan Sawah</span>
                    <div class="mt-4">
                        <span class="font-display text-[32px] sm:text-[40px] font-extrabold text-ink leading-none"><?= e(angka($sawah)) ?></span>
                        <span class="text-[14px] text-tertiary ml-1 font-medium">hektare</span>
                    </div>
                    <span class="text-[12px] text-tertiary mt-2">Data desa 2017</span>
                </div>
                <div class="bg-subtle rounded-2xl p-6 flex flex-col justify-between border border-line">
                    <span class="text-[13px] font-medium text-secondary">Status Desa</span>
                    <div class="mt-4">
                        <span class="font-display text-[32px] sm:text-[40px] font-extrabold text-ink leading-none"><?= e(pengaturan('idm_status', 'MAJU')) ?></span>
                    </div>
                    <span class="text-[12px] text-tertiary mt-2">Indeks Desa 2025, skor <?= e(pengaturan('idm_skor')) ?></span>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 2. TODAY'S HIGHLIGHT (SOROTAN UTAMA DESA) ==================== -->
    <section id="highlight" class="w-full bg-subtle px-5 sm:px-8 py-16 sm:py-24 border-y border-line">
        <div class="max-w-[1280px] mx-auto">
            <div class="reveal flex items-end justify-between gap-4 mb-10">
                <div>
                    <h2 class="font-display text-[30px] sm:text-[38px] font-bold tracking-[-0.03em] leading-[1.1] text-ink">
                        Sorotan utama desa
                    </h2>
                </div>
                <a href="<?= url('/informasi') ?>" class="hidden sm:inline-flex items-center gap-1.5 text-[14px] font-medium text-secondary hover:text-ink transition-colors">
                    Semua data desa
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                    </svg>
                </a>
            </div>

            <div class="reveal grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                <!-- Left: Dominant Lead Feature (Peta Penggunaan Lahan) -->
                <div class="lg:col-span-7 flex flex-col gap-5">
                    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-line shadow-sm">
                        <div class="flex items-center justify-between gap-4 mb-4">
                            <div>
                                <h3 class="font-display text-[20px] font-bold text-ink">Luas Wilayah Kecamatan Mauk <?= e(pengaturan('tahun_data')) ?></h3>
                                <p class="text-[13px] text-secondary">Skala <?= e(pengaturan('peta_skala')) ?> · <?= e(angka($luasKecamatan, 2)) ?> km² · Desa Marga Mulya disorot</p>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-white border border-line text-secondary text-[12px] font-semibold">
                                Interaktif
                            </span>
                        </div>

                        <!-- Interactive Map Canvas -->
                        <div class="pembuka__aksi" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;">
                            <a href="<?= url('/informasi') ?>">Baca data desa</a>
                            <a href="<?= url('/layanan') ?>">Syarat urus surat</a>
                        </div>
                        <?= peta_wilayah($wilayahDesa, pengaturan('nama_desa', 'Marga Mulya')) ?>

                        <!-- Legenda Peta -->
                        <ul class="legenda pt-2">
                            <li class="legenda__butir">
                                <span class="legenda__warna legenda__warna--sorot"></span>
                                <span><?= e(pengaturan('nama_desa', 'Marga Mulya')) ?></span>
                                <span class="legenda__angka"><?= e(angka($luasKm2, 2)) ?> km²</span>
                            </li>
                            <li class="legenda__butir">
                                <span class="legenda__warna legenda__warna--tetangga-1"></span>
                                <span>Desa lain di Kecamatan Mauk</span>
                                <span class="legenda__angka"><?= e(count($kelompok) - 1) ?> desa</span>
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-col gap-2">
                        <p class="text-[15px] sm:text-[16px] leading-relaxed text-secondary">
                            Marga Mulya seluas <?= e(angka($luasKm2, 2)) ?> kilometer persegi, sekitar sepertujuh luas Kecamatan Mauk. Sawah tadah hujan seluas <?= e(angka($sawah)) ?> hektare menjadi andalan pangan, sebagian dibuka kembali dari lahan tidur sejak 2024 dan diairi dengan pompanisasi.
                        </p>
                    </div>
                </div>

                <!-- Right: 3 Clean Editorial Cards -->
                <div class="lg:col-span-5 flex flex-col gap-5">
                    <!-- Card 1: Keadaan Musim Tanam -->
                    <div class="bg-white rounded-2xl p-6 border border-line hover:shadow-[0_12px_32px_rgba(0,0,0,0.06)] transition-all flex flex-col gap-3">
                        <div class="flex items-center justify-between text-[13px] text-tertiary">
                            <span class="font-medium text-ink">Musim Tanam</span>
                            <span>Pekan Ini</span>
                        </div>
                        <h4 class="font-display text-[20px] font-bold text-ink">
                            <?= e(pengaturan('musim_label')) ?>
                        </h4>
                        <p class="text-[14px] text-secondary">
                            Tahapan musim tanam padi di sawah tadah hujan Marga Mulya.
                        </p>
                        <div class="flex items-center gap-2 pt-2">
                            <?php foreach (['Tanam', 'Rawat', 'Panen'] as $i => $nama): ?>
                                <div class="flex-1 flex flex-col gap-1.5">
                                    <div class="h-2 rounded-full <?= $i + 1 <= $tahap ? 'bg-ink' : 'bg-line' ?>"></div>
                                    <span class="text-[11px] <?= $i + 1 === $tahap ? 'font-bold text-ink' : 'text-tertiary' ?>"><?= $nama ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Card 2: Agenda Desa Terdekat -->
                    <?php if ($agendaTerdekat): ?>
                        <div class="bg-white rounded-2xl p-6 border border-line hover:shadow-[0_12px_32px_rgba(0,0,0,0.06)] transition-all flex flex-col gap-3">
                            <div class="flex items-center justify-between text-[13px] text-tertiary">
                                <span class="font-medium text-ink">Agenda Terdekat</span>
                                <span><?= e(tanggal_id($agendaTerdekat['tanggal'])) ?></span>
                            </div>
                            <h4 class="font-display text-[20px] font-bold text-ink">
                                <?= e($agendaTerdekat['judul']) ?>
                            </h4>
                            <p class="text-[14px] text-secondary">
                                <?= e($agendaTerdekat['lokasi']) ?> · <?= e($agendaTerdekat['deskripsi']) ?>
                            </p>
                            <a href="<?= url('/informasi#agenda') ?>" class="text-[13px] font-semibold text-ink hover:underline pt-1 inline-flex items-center gap-1">
                                Lihat seluruh agenda desa
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- Card 3: Layanan Surat Kilat -->
                    <div class="bg-white rounded-2xl p-6 border border-line hover:shadow-[0_12px_32px_rgba(0,0,0,0.06)] transition-all flex flex-col gap-3">
                        <div class="flex items-center justify-between text-[13px] text-tertiary">
                            <span class="font-medium text-ink">Layanan Surat</span>
                            <span class="text-secondary font-semibold">Gratis</span>
                        </div>
                        <h4 class="font-display text-[20px] font-bold text-ink">
                            Urus Surat Administrasi, Sekali Datang
                        </h4>
                        <p class="text-[14px] text-secondary">
                            Pengantar dusun, KTP, Kartu Keluarga, dan surat keterangan lainnya selesai pada hari yang sama tanpa biaya.
                        </p>
                        <a href="<?= url('/layanan') ?>" class="text-[13px] font-semibold text-ink hover:underline pt-1 inline-flex items-center gap-1">
                            Buka panduan & syarat surat
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 3. BROWSE BY TOPIC (JELAJAHI SEKTOR DESA) ==================== -->
    <section id="topics" class="w-full px-5 sm:px-8 py-16 sm:py-24">
        <div class="max-w-[1280px] mx-auto">
            <div class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-10">
                <div>
                    <h2 class="font-display text-[30px] sm:text-[38px] font-bold tracking-[-0.03em] leading-[1.1] text-ink">
                        Jelajahi sektor desa
                    </h2>
                </div>
                <p class="text-[15px] text-secondary max-w-[380px]">
                    Telusuri profil pemerintahan, layanan warga, potensi komoditas, dan kehidupan masyarakat Marga Mulya.
                </p>
            </div>

            <!-- Kartu topik bergambar (dari tabel kartu) -->
            <div id="topics-grid" class="reveal grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <?php foreach ($kartu as $k): ?>
                    <a href="<?= e(url($k['tautan'])) ?>" class="group relative aspect-[4/3] sm:aspect-[5/4] rounded-2xl overflow-hidden text-left bg-neutral-900 cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink">
                        <img
                            src="<?= e(media($k['gambar'])) ?>"
                            alt="<?= e($k['judul']) ?>"
                            loading="lazy"
                            class="w-full h-full object-cover photo-zoom opacity-85"
                            onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'"
                        >
                        <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(0,0,0,0.05) 0%, rgba(0,0,0,0.82) 100%);"></div>
                        <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5 flex flex-col gap-1">
                            <h3 class="font-display text-[19px] sm:text-[21px] font-bold tracking-[-0.02em] text-white"><?= e($k['judul']) ?></h3>
                            <?php if ($k['keterangan'] !== ''): ?>
                                <p class="hidden sm:block text-[13px] leading-snug text-white/80 clamp-2"><?= e($k['keterangan']) ?></p>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ==================== 4. LATEST STORIES (KABAR DESA TERKINI) ==================== -->
    <section id="kabar-terkini" class="w-full px-5 sm:px-8 pt-6 pb-20 sm:pb-28">
        <div class="max-w-[1280px] mx-auto">
            <!-- Header + Underline Filter Tabs -->
            <div class="reveal flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-6 mb-10 border-b border-line">
                <div class="flex items-center gap-3 flex-wrap">
                    <h2 class="font-display text-[30px] sm:text-[38px] font-bold tracking-[-0.03em] leading-[1.1] text-ink">
                        Kabar terbaru
                    </h2>
                    <span id="active-filter-badge" class="hidden items-center gap-1.5 bg-subtle text-ink text-[13px] font-medium px-2.5 py-1 rounded-md border border-line">
                        <span id="active-filter-label">Semua</span>
                        <button type="button" onclick="clearBerandaFilter()" class="ml-0.5 text-tertiary hover:text-ink cursor-pointer" aria-label="Hapus saringan">&times;</button>
                    </span>
                </div>

                <!-- Clean Underline Tabs -->
                <div id="quick-filters" class="flex items-center gap-6 overflow-x-auto no-scrollbar max-w-full">
                    <?php
                    $kategoriList = ['Semua', 'Pertanian', 'Pemerintahan', 'Ekonomi', 'Kesehatan', 'Tersimpan'];
                    ?>
                    <?php foreach ($kategoriList as $i => $tab): ?>
                        <button
                            type="button"
                            onclick="filterByTab('<?= $tab ?>')"
                            data-tab-name="<?= $tab ?>"
                            class="beranda-tab-btn pb-2 text-[14px] whitespace-nowrap transition-colors cursor-pointer border-b-2 <?= $i === 0 ? 'border-ink text-ink font-semibold' : 'border-transparent text-tertiary hover:text-ink font-medium' ?>"
                        >
                            <?= $tab ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 3-Column Editorial Grid -->
            <div id="beranda-kabar-grid" class="reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
                <?php foreach ($kabar as $art): ?>
                    <article
                        data-kategori="<?= e($art['kategori']) ?>"
                        data-slug="<?= e($art['slug']) ?>"
                        onclick="openArticleModal('<?= e($art['slug']) ?>', <?= htmlspecialchars(json_encode($art['judul']), ENT_QUOTES) ?>, '<?= e($art['kategori']) ?>', '<?= e(tanggal_id($art['terbit_at'])) ?> · <?= e($art['penulis']) ?>', <?= htmlspecialchars(json_encode($art['ringkasan']), ENT_QUOTES) ?>, '<?= e(media($art['gambar'])) ?>')"
                        class="kabar-kartu-item group flex flex-col cursor-pointer"
                    >
                        <div class="relative w-full aspect-[16/10] rounded-2xl overflow-hidden bg-subtle mb-4">
                            <img
                                src="<?= e(media($art['gambar'])) ?>"
                                alt="<?= e($art['judul']) ?>"
                                loading="lazy"
                                class="w-full h-full object-cover photo-zoom"
                                onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'"
                            >
                            <button
                                type="button"
                                data-bookmark-btn="<?= e($art['slug']) ?>"
                                onclick="toggleBookmark('<?= e($art['slug']) ?>', event)"
                                aria-label="Simpan artikel"
                                class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-ink flex items-center justify-center shadow-sm opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity cursor-pointer"
                            >
                                <svg class="w-4 h-4 fill-none text-current" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                            </button>
                        </div>

                        <div class="flex flex-col gap-2">
                            <div class="flex items-center gap-2 text-[13px] text-tertiary">
                                <span class="font-semibold text-ink"><?= e($art['kategori']) ?></span>
                                <span>&middot;</span>
                                <span><?= e(tanggal_id($art['terbit_at'])) ?></span>
                                <span>&middot;</span>
                                <span><?= e($art['penulis']) ?></span>
                            </div>
                            <h3 class="font-display text-[20px] font-bold tracking-[-0.02em] leading-[1.25] text-ink group-hover:text-secondary transition-colors clamp-2">
                                <?= e($art['judul']) ?>
                            </h3>
                            <p class="text-[14.5px] leading-relaxed text-secondary clamp-2">
                                <?= e($art['ringkasan']) ?>
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- View All Button -->
            <div class="reveal mt-14 flex justify-center">
                <a
                    href="<?= url('/kabar') ?>"
                    class="inline-flex items-center gap-2 border border-ink text-ink hover:bg-ink hover:text-white rounded-full px-7 py-3 text-[14px] font-medium transition-colors cursor-pointer"
                >
                    <span>Lihat seluruh arsip kabar desa</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- ==================== 5. SALURAN WARGA & GALERI FOTO ==================== -->
    <section class="w-full px-5 sm:px-8 pb-20 sm:pb-24">
        <div class="max-w-[1280px] mx-auto flex flex-col gap-16">

            <!-- High-Contrast Minimalist Newsletter Banner -->
            <div class="reveal bg-ink text-white rounded-2xl p-8 sm:p-12 lg:p-16">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                    <div class="lg:col-span-7 flex flex-col gap-3">
                        <h2 class="font-display text-[28px] sm:text-[36px] lg:text-[42px] font-bold tracking-[-0.03em] leading-[1.1] text-white">
                            Tetap terhubung dengan kabar dan keputusan desa.
                        </h2>
                        <p class="text-[15px] sm:text-[16px] leading-relaxed text-neutral-400 max-w-[500px]">
                            Dapatkan pengumuman penting, jadwal musyawarah, penyaluran bantuan, dan agenda posyandu langsung ke kontak Anda.
                        </p>
                    </div>

                    <form onsubmit="handleVillageSubscribe(event)" class="lg:col-span-5 flex flex-col gap-4">
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center bg-white/10 border border-white/15 rounded-2xl sm:rounded-full p-2 sm:p-1.5 sm:pl-5 focus-within:border-white/50 transition-colors gap-2 sm:gap-0">
                            <input
                                type="text"
                                id="village-newsletter-contact"
                                required
                                placeholder="Masukkan email atau WhatsApp Anda"
                                class="w-full bg-transparent text-[14px] text-white placeholder:text-neutral-400 focus:outline-none px-3 sm:px-0 sm:pr-3 py-1 sm:py-0"
                            >
                            <button
                                type="submit"
                                class="bg-white text-ink hover:bg-neutral-200 rounded-xl sm:rounded-full px-5 py-2.5 text-[13px] font-semibold shrink-0 transition-colors cursor-pointer text-center"
                            >
                                Langganan
                            </button>
                        </div>

                        <label class="flex items-start gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" id="village-newsletter-consent" required class="clean-check">
                            <span class="text-[12px] leading-[1.5] text-neutral-400">
                                Saya menyetujui kontak digunakan untuk pengumuman resmi sesuai
                                <button type="button" onclick="openInfoModal('Kebijakan Privasi Data')" class="text-white underline underline-offset-2 cursor-pointer">Kebijakan Privasi</button>
                                Desa Marga Mulya.
                            </span>
                        </label>

                        <div id="village-newsletter-feedback" class="hidden text-[13px] font-medium px-4 py-2.5 rounded-xl"></div>
                    </form>
                </div>
            </div>

            <!-- Clean Photo Gallery Showcase -->
            <div class="reveal">
                <div class="flex items-end justify-between gap-4 mb-6">
                    <div>
                        <h3 class="font-display text-[24px] sm:text-[28px] font-bold tracking-[-0.02em] text-ink">
                            Keseharian Desa Marga Mulya
                        </h3>
                    </div>
                    <a
                        href="<?= url('/galeri') ?>"
                        class="inline-flex items-center gap-1.5 text-[14px] font-medium text-secondary hover:text-ink transition-colors"
                    >
                        Lihat galeri lengkap
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/>
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                    <?php if (!empty($galeriFoto)): ?>
                        <?php foreach ($galeriFoto as $g): ?>
                            <figure class="group relative aspect-square rounded-2xl overflow-hidden bg-subtle cursor-pointer"
                                    data-galeri="<?= e(media($g['gambar'])) ?>"
                                    data-alt="<?= e($g['judul']) ?>"
                                    data-keterangan="<?= e($g['judul'] . '. ' . $g['keterangan']) ?>">
                                <img
                                    src="<?= e(media($g['gambar'])) ?>"
                                    alt="<?= e($g['judul']) ?>"
                                    loading="lazy"
                                    class="w-full h-full object-cover photo-zoom"
                                    onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'"
                                >
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-colors flex items-end p-4">
                                    <span class="text-white text-[13px] font-medium opacity-0 group-hover:opacity-100 transition-opacity drop-shadow-sm truncate">
                                        <?= e($g['judul']) ?>
                                    </span>
                                </div>
                            </figure>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="aspect-square rounded-2xl bg-subtle border border-line flex items-center justify-center p-6 text-center text-[13px] text-tertiary">Foto kegiatan gotong royong</div>
                        <div class="aspect-square rounded-2xl bg-subtle border border-line flex items-center justify-center p-6 text-center text-[13px] text-tertiary">Musyawarah pembangunan</div>
                        <div class="aspect-square rounded-2xl bg-subtle border border-line flex items-center justify-center p-6 text-center text-[13px] text-tertiary">Posyandu balita & lansia</div>
                        <div class="aspect-square rounded-2xl bg-subtle border border-line flex items-center justify-center p-6 text-center text-[13px] text-tertiary">Kerajinan anyaman bambu</div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>

</div>

<!-- Beranda Carousel & Filter Script -->
<script>
    let currentHeroSlide = 0;
    const totalHeroSlides = <?= count($slidesKabar) ?>;
    let heroAutoInterval = null;

    function updateHeroSlide() {
        const track = document.getElementById('hero-slides-track');
        if (!track) return;
        track.style.transform = `translateX(-${currentHeroSlide * 100}%)`;
        const dots = document.querySelectorAll('.hero-dot');
        dots.forEach((dot, idx) => {
            if (idx === currentHeroSlide) {
                dot.className = 'hero-dot h-1.5 rounded-full transition-all duration-300 cursor-pointer w-6 bg-white';
            } else {
                dot.className = 'hero-dot h-1.5 rounded-full transition-all duration-300 cursor-pointer w-1.5 bg-white/45';
            }
        });
    }

    function nextHeroSlide() {
        if (totalHeroSlides <= 1) return;
        currentHeroSlide = (currentHeroSlide + 1) % totalHeroSlides;
        updateHeroSlide();
        resetHeroAutoSlide();
    }

    function prevHeroSlide() {
        if (totalHeroSlides <= 1) return;
        currentHeroSlide = (currentHeroSlide - 1 + totalHeroSlides) % totalHeroSlides;
        updateHeroSlide();
        resetHeroAutoSlide();
    }

    function goToHeroSlide(idx) {
        currentHeroSlide = idx;
        updateHeroSlide();
        resetHeroAutoSlide();
    }

    function startHeroAutoSlide() {
        clearInterval(heroAutoInterval);
        if (totalHeroSlides > 1) {
            heroAutoInterval = setInterval(() => {
                currentHeroSlide = (currentHeroSlide + 1) % totalHeroSlides;
                updateHeroSlide();
            }, 6000);
        }
    }

    function resetHeroAutoSlide() {
        clearInterval(heroAutoInterval);
        startHeroAutoSlide();
    }

    // Mobile Touch Swipe for Hero Slider
    (function initHeroSwipe() {
        const slider = document.getElementById('hero-slider');
        if (!slider) return;
        let startX = 0;
        let startY = 0;
        let distX = 0;
        let distY = 0;

        slider.addEventListener('touchstart', (e) => {
            const touch = e.touches[0];
            startX = touch.clientX;
            startY = touch.clientY;
            distX = 0;
            distY = 0;
        }, { passive: true });

        slider.addEventListener('touchmove', (e) => {
            if (!startX || !startY) return;
            const touch = e.touches[0];
            distX = touch.clientX - startX;
            distY = touch.clientY - startY;
        }, { passive: true });

        slider.addEventListener('touchend', () => {
            if (Math.abs(distX) > 45 && Math.abs(distX) > Math.abs(distY) * 1.3) {
                if (distX < 0) {
                    nextHeroSlide();
                } else {
                    prevHeroSlide();
                }
            }
            startX = 0;
            startY = 0;
            distX = 0;
            distY = 0;
        }, { passive: true });
    })();

    // Tab Filtering on Homepage
    let activeTabFilter = 'Semua';

    window.filterByTab = function (tabName) {
        activeTabFilter = tabName;
        const badge = document.getElementById('active-filter-badge');
        const badgeLabel = document.getElementById('active-filter-label');
        const tabs = document.querySelectorAll('.beranda-tab-btn');

        tabs.forEach(btn => {
            if (btn.dataset.tabName === tabName) {
                btn.className = 'beranda-tab-btn pb-2 text-[14px] whitespace-nowrap transition-colors cursor-pointer border-b-2 border-ink text-ink font-semibold';
            } else {
                btn.className = 'beranda-tab-btn pb-2 text-[14px] whitespace-nowrap transition-colors cursor-pointer border-b-2 border-transparent text-tertiary hover:text-ink font-medium';
            }
        });

        if (tabName !== 'Semua') {
            badge.classList.remove('hidden');
            badge.classList.add('inline-flex');
            badgeLabel.textContent = tabName;
        } else {
            badge.classList.add('hidden');
            badge.classList.remove('inline-flex');
        }

        window.renderFilteredLatestPosts();
    };

    window.clearBerandaFilter = function () {
        window.filterByTab('Semua');
    };

    window.renderFilteredLatestPosts = function () {
        const items = document.querySelectorAll('.kabar-kartu-item');
        let visibleCount = 0;

        let saved = new Set();
        try {
            const raw = localStorage.getItem('desa_saved_kabar');
            if (raw) saved = new Set(JSON.parse(raw));
        } catch (e) {}

        items.forEach(el => {
            const cat = el.dataset.kategori;
            const slug = el.dataset.slug;

            let show = false;
            if (activeTabFilter === 'Semua') {
                show = true;
            } else if (activeTabFilter === 'Tersimpan') {
                show = saved.has(slug);
            } else {
                show = (cat && cat.toLowerCase() === activeTabFilter.toLowerCase());
            }

            if (show) {
                el.style.display = 'flex';
                visibleCount++;
            } else {
                el.style.display = 'none';
            }
        });

        const grid = document.getElementById('beranda-kabar-grid');
        let emptyNotice = document.getElementById('beranda-empty-notice');
        if (visibleCount === 0) {
            if (!emptyNotice) {
                emptyNotice = document.createElement('div');
                emptyNotice.id = 'beranda-empty-notice';
                emptyNotice.className = 'col-span-full bg-subtle rounded-2xl p-12 text-center flex flex-col items-center gap-3 border border-line';
                grid.appendChild(emptyNotice);
            }
            emptyNotice.innerHTML = `
                <p class="font-display text-[20px] font-bold text-ink">${activeTabFilter === 'Tersimpan' ? 'Belum ada kabar yang tersimpan' : 'Tidak ada kabar pada kategori ini'}</p>
                <p class="text-[14px] text-secondary max-w-md">${activeTabFilter === 'Tersimpan' ? 'Ketuk ikon simpan pada kartu kabar mana pun untuk menyimpannya di sini.' : 'Jelajahi kategori lain atau lihat seluruh arsip kabar desa.'}</p>
                <button type="button" onclick="clearBerandaFilter()" class="mt-2 bg-ink text-white px-5 py-2.5 rounded-xl text-[13px] font-medium cursor-pointer hover:bg-neutral-800">
                    Tampilkan semua kabar
                </button>
            `;
            emptyNotice.style.display = 'flex';
        } else if (emptyNotice) {
            emptyNotice.style.display = 'none';
        }
    };

    window.addEventListener('DOMContentLoaded', () => {
        const slider = document.getElementById('hero-slider');
        if (slider) {
            let touchStartX = 0;
            slider.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
            slider.addEventListener('touchend', (e) => {
                const diff = touchStartX - e.changedTouches[0].screenX;
                if (Math.abs(diff) > 45) {
                    diff > 0 ? nextHeroSlide() : prevHeroSlide();
                }
            }, { passive: true });
            slider.addEventListener('mouseenter', () => clearInterval(heroAutoInterval));
            slider.addEventListener('mouseleave', () => startHeroAutoSlide());
        }
        startHeroAutoSlide();
    });
</script>
