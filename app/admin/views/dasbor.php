<?php
declare(strict_types=1);

/** @var array $jumlah, $terbaru, $pesanBaru */
/** @var array|null $agendaMendatang */
/** @var int $belumDibaca, $draf */

$u = pengguna();
$agendaMendatang = $agendaMendatang ?? [];
$namaDesa = pengaturan('nama_desa', 'Desa Marga Mulya');
?>
<div class="space-y-8">

    <!-- ==================== 1. HEADER DASBOR ==================== -->
    <div class="relative overflow-hidden rounded-3xl border border-ink/15 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-5 text-white shadow-sm" style="background-image: linear-gradient(125deg, rgba(20,48,31,0.92), rgba(30,72,46,0.78)), url('<?= url('assets/foto/kantor-desa-marga-mulya.jpg') ?>'); background-size: cover; background-position: center;">
        <div>
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-[#CFE5B8] text-xs font-semibold uppercase tracking-wider mb-2">Panel Pengelolaan Desa</span>
            <h1 class="font-display text-[28px] sm:text-[34px] font-bold tracking-tight text-white">
                Dasbor Pengelolaan
            </h1>
            <p class="text-[15px] text-white/90 mt-1.5 max-w-2xl">
                Kelola kabar desa, syarat surat, direktori UMKM warga, agenda kegiatan, dan pesan masuk <?= e($namaDesa) ?>.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a
                href="<?= url('/admin/berita/baru') ?>"
                data-cms-modal="<?= url('/admin/berita/baru?fragmen=1') ?>"
                data-cms-title="Tulis Kabar Desa Baru"
                class="inline-flex items-center gap-2 bg-[#F4B836] hover:bg-[#e5aa2b] text-ink rounded-xl px-5 py-3 text-[14px] font-bold transition-colors cursor-pointer shadow-sm"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Tulis Kabar</span>
            </a>
            <a
                href="<?= url('/admin/agenda/baru') ?>"
                data-cms-modal="<?= url('/admin/agenda/baru?fragmen=1') ?>"
                data-cms-title="Tambah Agenda Kegiatan Desa"
                class="inline-flex items-center gap-2 border border-white/30 bg-white/15 hover:bg-white/25 text-white rounded-xl px-5 py-3 text-[14px] font-semibold transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Tambah Agenda</span>
            </a>
        </div>
    </div>

    <!-- ==================== 2. STATISTIK UTAMA (5 KARTU) ==================== -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        <!-- Stat 1: Kabar Desa -->
        <a
            href="<?= url('/admin/berita') ?>"
            class="bg-white border border-line hover:border-ink rounded-2xl p-5 transition-all flex flex-col justify-between gap-3 group shadow-xs cursor-pointer"
        >
            <div class="flex items-center justify-between">
                <span class="text-[12.5px] font-medium text-tertiary">Kabar Desa</span>
                <svg class="w-4 h-4 text-neutral-300 group-hover:text-ink transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </div>
            <div class="font-display text-[32px] font-bold text-ink leading-none tabular-nums">
                <?= e((string) $jumlah['berita']) ?>
            </div>
            <div class="text-[12px] text-secondary">
                <?= e((string) ($jumlah['berita'] - $draf)) ?> terbit &middot; <?= e((string) $draf) ?> draf
            </div>
        </a>

        <!-- Stat 2: Pesan Warga -->
        <a
            href="<?= url('/admin/pesan') ?>"
            class="bg-white border <?= $belumDibaca > 0 ? 'border-amber-400 bg-amber-50/20' : 'border-line hover:border-ink' ?> rounded-2xl p-5 transition-all flex flex-col justify-between gap-3 group shadow-xs cursor-pointer"
        >
            <div class="flex items-center justify-between">
                <span class="text-[12.5px] font-medium text-tertiary">Pesan Warga</span>
                <?php if ($belumDibaca > 0): ?>
                    <span class="text-[11px] font-bold text-amber-800 bg-amber-100 border border-amber-200 px-1.5 py-0.5 rounded-md">
                        <?= $belumDibaca ?> baru
                    </span>
                <?php else: ?>
                    <svg class="w-4 h-4 text-neutral-300 group-hover:text-ink transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                <?php endif; ?>
            </div>
            <div class="font-display text-[32px] font-bold text-ink leading-none tabular-nums">
                <?= e((string) $jumlah['pesan']) ?>
            </div>
            <div class="text-[12px] text-secondary">
                <?= $belumDibaca > 0 ? $belumDibaca . ' belum ditanggapi' : 'Semua telah ditinjau' ?>
            </div>
        </a>

        <!-- Stat 3: UMKM Warga -->
        <a
            href="<?= url('/admin/umkm') ?>"
            class="bg-white border border-line hover:border-ink rounded-2xl p-5 transition-all flex flex-col justify-between gap-3 group shadow-xs cursor-pointer"
        >
            <div class="flex items-center justify-between">
                <span class="text-[12.5px] font-medium text-tertiary">UMKM Warga</span>
                <svg class="w-4 h-4 text-neutral-300 group-hover:text-ink transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </div>
            <div class="font-display text-[32px] font-bold text-ink leading-none tabular-nums">
                <?= e((string) $jumlah['umkm']) ?>
            </div>
            <div class="text-[12px] text-secondary">
                Usaha lokal terdaftar
            </div>
        </a>

        <!-- Stat 4: Galeri Foto -->
        <a
            href="<?= url('/admin/galeri') ?>"
            class="bg-white border border-line hover:border-ink rounded-2xl p-5 transition-all flex flex-col justify-between gap-3 group shadow-xs cursor-pointer"
        >
            <div class="flex items-center justify-between">
                <span class="text-[12.5px] font-medium text-tertiary">Galeri Foto</span>
                <svg class="w-4 h-4 text-neutral-300 group-hover:text-ink transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </div>
            <div class="font-display text-[32px] font-bold text-ink leading-none tabular-nums">
                <?= e((string) $jumlah['galeri']) ?>
            </div>
            <div class="text-[12px] text-secondary">
                Dokumentasi terbit
            </div>
        </a>

        <!-- Stat 5: Layanan Surat -->
        <a
            href="<?= url('/admin/layanan') ?>"
            class="col-span-2 sm:col-span-1 bg-white border border-line hover:border-ink rounded-2xl p-5 transition-all flex flex-col justify-between gap-3 group shadow-xs cursor-pointer"
        >
            <div class="flex items-center justify-between">
                <span class="text-[12.5px] font-medium text-tertiary">Layanan Surat</span>
                <svg class="w-4 h-4 text-neutral-300 group-hover:text-ink transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </div>
            <div class="font-display text-[32px] font-bold text-ink leading-none tabular-nums">
                <?= e((string) ($jumlah['layanan'] ?? 6)) ?>
            </div>
            <div class="text-[12px] text-secondary">
                SOP surat resmi desa
            </div>
        </a>
    </div>

    <!-- ==================== 3. KONTEN DUA KOLOM UTAMA ==================== -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Kolom Kiri (7 Kolom): Kabar Terbaru & Agenda Mendatang -->
        <div class="lg:col-span-7 space-y-8">

            <!-- Bagian: Kabar Terbaru -->
            <section class="bg-white border border-line rounded-2xl shadow-xs overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-line flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-display font-bold text-[17px] tracking-tight text-ink">
                            Kabar Terbaru
                        </h2>
                        <p class="text-[13px] text-secondary mt-0.5">
                            Tulisan yang tercatat pada sistem publikasi desa
                        </p>
                    </div>
                    <a
                        href="<?= url('/admin/berita') ?>"
                        class="text-[13px] font-medium text-secondary hover:text-ink flex items-center gap-1 transition-colors shrink-0"
                    >
                        <span>Kelola Semua</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <?php if ($terbaru === []): ?>
                    <div class="p-8 text-center text-sm text-tertiary">
                        Belum ada tulisan kabar. Gunakan tombol "Tulis Kabar" untuk mulai membuat tulisan.
                    </div>
                <?php else: ?>
                    <div class="divide-y divide-line/60">
                        <?php foreach ($terbaru as $b): ?>
                            <?php $isTerbit = ($b['status'] === 'terbit'); ?>
                            <div class="p-4 sm:p-5 flex items-center justify-between gap-4 hover:bg-neutral-50/70 transition-colors">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    <div class="w-12 h-12 rounded-xl bg-subtle overflow-hidden shrink-0 border border-line">
                                        <?php if (!empty($b['gambar'])): ?>
                                            <img src="<?= e(media($b['gambar'])) ?>" alt="" class="w-full h-full object-cover" onerror="this.style.display='none'">
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center text-tertiary">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="min-w-0">
                                        <a href="<?= url('/admin/berita/' . $b['id'] . '/ubah') ?>" class="font-display font-semibold text-[14.5px] text-ink hover:underline line-clamp-1 transition-colors">
                                            <?= e($b['judul']) ?>
                                        </a>
                                        <div class="flex flex-wrap items-center gap-2 mt-1 text-[12px] text-tertiary">
                                            <span class="font-medium text-secondary">
                                                <?= e($b['kategori'] ?? 'Kabar') ?>
                                            </span>
                                            <span>&middot;</span>
                                            <span><?= e(tanggal_id($b['terbit_at'])) ?></span>
                                            <span>&middot;</span>
                                            <span><?= e($b['penulis']) ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 shrink-0">
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded <?= $isTerbit ? 'bg-emerald-50 text-emerald-800 border border-emerald-200/60' : 'bg-subtle text-secondary border border-line' ?>">
                                        <?= $isTerbit ? 'Terbit' : 'Draf' ?>
                                    </span>
                                    <a
                                        href="<?= url('/admin/berita/' . $b['id'] . '/ubah') ?>"
                                        data-cms-drawer="<?= url('/admin/berita/' . $b['id'] . '/ubah?fragmen=1') ?>"
                                        data-cms-title="Ubah Tulisan: <?= e($b['judul']) ?>"
                                        class="p-2 rounded-lg text-secondary hover:text-ink hover:bg-neutral-100 transition-colors cursor-pointer"
                                        title="Ubah Tulisan"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Bagian: Agenda Kegiatan Mendatang -->
            <section class="bg-white border border-line rounded-2xl shadow-xs overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-line flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-display font-bold text-[17px] tracking-tight text-ink">
                            Agenda Kegiatan Desa
                        </h2>
                        <p class="text-[13px] text-secondary mt-0.5">
                            Jadwal musyawarah dusun, posyandu, dan rapat balai desa
                        </p>
                    </div>
                    <a
                        href="<?= url('/admin/agenda') ?>"
                        class="text-[13px] font-medium text-secondary hover:text-ink flex items-center gap-1 transition-colors shrink-0"
                    >
                        <span>Kelola Agenda</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <?php if (empty($agendaMendatang)): ?>
                    <div class="p-8 text-center text-sm text-tertiary">
                        Belum ada agenda kegiatan yang tercatat. Tambahkan jadwal kegiatan untuk ditampilkan di portal.
                    </div>
                <?php else: ?>
                    <div class="divide-y divide-line/60">
                        <?php foreach ($agendaMendatang as $ag): ?>
                            <div class="p-4 sm:p-5 flex items-center justify-between gap-4 hover:bg-neutral-50/70 transition-colors">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    <div class="w-12 h-12 rounded-xl bg-subtle border border-line text-ink flex flex-col items-center justify-center shrink-0">
                                        <span class="text-[10px] font-bold uppercase text-tertiary leading-none"><?= date('M', strtotime($ag['tanggal'])) ?></span>
                                        <span class="font-display text-[16px] font-bold leading-tight mt-0.5"><?= date('d', strtotime($ag['tanggal'])) ?></span>
                                    </div>
                                    <div class="min-w-0">
                                        <a href="<?= url('/admin/agenda/' . $ag['id'] . '/ubah') ?>" class="font-display font-semibold text-[14.5px] text-ink hover:underline line-clamp-1 transition-colors">
                                            <?= e($ag['judul']) ?>
                                        </a>
                                        <div class="flex flex-wrap items-center gap-2 mt-1 text-[12px] text-tertiary">
                                            <?php if (!empty($ag['waktu'])): ?>
                                                <span>Pukul <?= e($ag['waktu']) ?></span>
                                                <span>&middot;</span>
                                            <?php endif; ?>
                                            <span><?= e($ag['lokasi'] ?? 'Balai Desa') ?></span>
                                        </div>
                                    </div>
                                </div>
                                <a
                                    href="<?= url('/admin/agenda/' . $ag['id'] . '/ubah') ?>"
                                    data-cms-drawer="<?= url('/admin/agenda/' . $ag['id'] . '/ubah?fragmen=1') ?>"
                                    data-cms-title="Ubah Agenda: <?= e($ag['judul']) ?>"
                                    class="p-2 rounded-lg text-secondary hover:text-ink hover:bg-neutral-100 transition-colors shrink-0 cursor-pointer"
                                    title="Ubah Agenda"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <!-- Kolom Kanan (5 Kolom): Pesan Warga & Profil Wilayah -->
        <div class="lg:col-span-5 space-y-8">

            <!-- Card: Pesan Masuk -->
            <section class="bg-white border border-line rounded-2xl shadow-xs overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-line flex items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-display font-bold text-[17px] tracking-tight text-ink">
                                Pesan Masuk
                            </h2>
                            <?php if ($belumDibaca > 0): ?>
                                <span class="text-[11px] font-bold text-amber-800 bg-amber-100 border border-amber-200 px-1.5 py-0.5 rounded-md">
                                    <?= $belumDibaca ?> baru
                                </span>
                            <?php endif; ?>
                        </div>
                        <p class="text-[13px] text-secondary mt-0.5">
                            Aspirasi dan pengaduan dari formulir kontak publik
                        </p>
                    </div>
                    <a
                        href="<?= url('/admin/pesan') ?>"
                        class="text-[13px] font-medium text-secondary hover:text-ink flex items-center gap-1 transition-colors shrink-0"
                    >
                        <span>Semua Pesan</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <?php if ($pesanBaru === []): ?>
                    <div class="p-8 text-center text-sm text-tertiary">
                        Belum ada pesan masuk dari masyarakat.
                    </div>
                <?php else: ?>
                    <div class="divide-y divide-line/60">
                        <?php foreach ($pesanBaru as $p): ?>
                            <?php $isBaru = empty($p['dibaca']); ?>
                            <a
                                href="<?= url('/admin/pesan') ?>#pesan-<?= e((string) $p['id']) ?>"
                                class="p-4 sm:p-5 block hover:bg-neutral-50/70 transition-colors <?= $isBaru ? 'bg-amber-50/30' : '' ?>"
                            >
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <?php if ($isBaru): ?>
                                            <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                                        <?php endif; ?>
                                        <span class="font-semibold text-[13px] text-ink truncate"><?= e($p['nama']) ?></span>
                                    </div>
                                    <span class="text-[11.5px] text-tertiary shrink-0"><?= e(tanggal_id($p['dibuat_at'])) ?></span>
                                </div>
                                <div class="text-[13px] font-medium text-ink mt-1 truncate">
                                    <?= e($p['subjek']) ?>
                                </div>
                                <p class="text-[12.5px] text-secondary mt-1 line-clamp-1">
                                    <?= e($p['isi']) ?>
                                </p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Card: Profil & Informasi Wilayah -->
            <section class="bg-white border border-line rounded-2xl p-5 sm:p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-line">
                    <div>
                        <h3 class="font-display font-bold text-[16px] tracking-tight text-ink">
                            Profil & Wilayah Desa
                        </h3>
                        <p class="text-[12.5px] text-secondary mt-0.5">Parameter utama yang ditampilkan pada portal publik</p>
                    </div>
                    <a
                        href="<?= url('/admin/pengaturan') ?>"
                        class="p-1.5 rounded-lg text-secondary hover:text-ink hover:bg-subtle transition-colors"
                        title="Pengaturan"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </a>
                </div>

                <div class="space-y-3 text-[13px]">
                    <div class="flex items-center justify-between py-1 border-b border-line/40">
                        <span class="text-tertiary">Kepala Desa</span>
                        <span class="font-medium text-ink"><?= e(pengaturan('kepala_desa', 'Nama Kepala Desa')) ?></span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-line/40">
                        <span class="text-tertiary">Kecamatan / Kab.</span>
                        <span class="font-medium text-ink"><?= e(pengaturan('kecamatan', 'Mauk')) ?>, <?= e(pengaturan('kabupaten', 'Tangerang')) ?></span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-line/40">
                        <span class="text-tertiary">Luas Wilayah</span>
                        <span class="font-medium text-ink"><?= e(pengaturan('luas_km2', '6,14')) ?> km&sup2;</span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-line/40">
                        <span class="text-tertiary">Pembagian Wilayah</span>
                        <span class="font-medium text-ink"><?= e(pengaturan('jumlah_rw', '6')) ?> RW &middot; <?= e(pengaturan('jumlah_rt', '25')) ?> RT</span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-line/40">
                        <span class="text-tertiary">Jam Pelayanan</span>
                        <span class="font-medium text-ink"><?= e(pengaturan('jam_layanan', 'Senin - Jumat 08.00 - 15.00')) ?></span>
                    </div>
                    <div class="flex items-center justify-between py-1">
                        <span class="text-tertiary"><?= pengaturan('whatsapp') !== '' ? 'WhatsApp Kantor' : 'Surel Resmi' ?></span>
                        <span class="font-medium text-ink break-all text-right max-w-[60%]"><?= e(pengaturan('whatsapp') !== '' ? pengaturan('whatsapp') : pengaturan('email')) ?></span>
                    </div>
                </div>

                <div class="pt-2">
                    <a
                        href="<?= url('/admin/pengaturan') ?>"
                        class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl border border-line bg-subtle hover:bg-neutral-100 text-[13px] font-medium text-ink transition-colors"
                    >
                        <span>Sesuaikan Pengaturan Desa</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </section>

        </div>
    </div>

</div>
