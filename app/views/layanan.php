<?php
/** @var array $layanan */
?>

<div class="w-full px-4 sm:px-8 py-8 sm:py-16">
    <div class="max-w-[1360px] mx-auto flex flex-col gap-12 sm:gap-20">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-10 border-b border-white/10">
            <div class="max-w-3xl flex flex-col gap-4">
                <div class="badge-pill border-emerald-500/30 text-emerald-300 w-fit">
                    Pelayanan Administrasi Warga
                </div>
                <h1 class="font-display text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                    Layanan Surat Pengantar & <span class="text-gradient-emerald">Kependudukan.</span>
                </h1>
                <p class="text-base sm:text-lg text-gray-300 leading-relaxed">
                    Seluruh proses pelayanan permohonan surat keterangan di Kantor Desa Marga Mulya tidak dipungut biaya (100% Bebas Pungli). Lengkapi persyaratan untuk pemrosesan cepat.
                </p>
            </div>

            <div class="shrink-0 flex lg:flex-col items-start lg:items-end gap-2 glass-panel p-5 rounded-3xl border border-white/10">
                <div class="font-display text-3xl sm:text-4xl font-extrabold text-emerald-400">
                    Bebas Biaya
                </div>
                <div class="text-xs text-gray-400">
                    Pelayanan: <?= e(pengaturan('jam_layanan')) ?>
                </div>
            </div>
        </header>

        <!-- ==================== 1. ALUR PENGURUSAN 4 LANGKAH ==================== -->
        <section class="reveal flex flex-col gap-8" aria-labelledby="judul-alur">
            <div>
                <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Alur Pelayanan</span>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1" id="judul-alur">
                    Tahapan Pengurusan Surat
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="glass-panel rounded-3xl p-6 sm:p-7 border border-white/10 flex flex-col justify-between gap-6">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center font-display font-bold text-base">
                        01
                    </div>
                    <div>
                        <h3 class="font-display text-lg font-bold text-white mb-2">Pengantar RT/RW</h3>
                        <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">
                            Minta surat pengantar awal dari Ketua RT atau Ketua RW di lingkungan domisili Anda.
                        </p>
                    </div>
                </div>

                <div class="glass-panel rounded-3xl p-6 sm:p-7 border border-white/10 flex flex-col justify-between gap-6">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center font-display font-bold text-base">
                        02
                    </div>
                    <div>
                        <h3 class="font-display text-lg font-bold text-white mb-2">Pemeriksaan Berkas</h3>
                        <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">
                            Bawa KTP asli, KK, dan syarat khusus ke Loket Pelayanan Balai Desa Marga Mulya.
                        </p>
                    </div>
                </div>

                <div class="glass-panel rounded-3xl p-6 sm:p-7 border border-white/10 flex flex-col justify-between gap-6">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center font-display font-bold text-base">
                        03
                    </div>
                    <div>
                        <h3 class="font-display text-lg font-bold text-white mb-2">Verifikasi Data</h3>
                        <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">
                            Petugas memverifikasi kelengkapan identitas pada buku register desa dan mencetak surat resmi.
                        </p>
                    </div>
                </div>

                <div class="glass-panel rounded-3xl p-6 sm:p-7 border border-white/10 flex flex-col justify-between gap-6">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center font-display font-bold text-base">
                        04
                    </div>
                    <div>
                        <h3 class="font-display text-lg font-bold text-white mb-2">Pengesahan Kades</h3>
                        <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">
                            Penandatanganan dan pembubuhan stempel resmi kantor kepala desa. Dokumen siap digunakan.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== 2. DAFTAR JENIS SURAT & PERSYARATAN ==================== -->
        <section class="reveal flex flex-col gap-8 pt-10 border-t border-white/10" aria-labelledby="judul-daftar">
            <div>
                <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Katalog Layanan</span>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1" id="judul-daftar">
                    Persyaratan Dokumen & Surat Keterangan
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php foreach ($layanan as $l): ?>
                    <div id="layanan-<?= e($l['id']) ?>" class="glass-panel glass-panel-hover rounded-3xl p-6 sm:p-8 border border-white/10 flex flex-col justify-between gap-6 scroll-mt-28">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="badge-pill border-emerald-500/30 text-emerald-300 text-[10px]">
                                    Biaya: <?= e($l['biaya']) ?>
                                </span>
                                <span class="text-xs text-gray-400">
                                    Durasi: <strong><?= e($l['durasi']) ?></strong>
                                </span>
                            </div>
                            <h3 class="font-display text-xl font-bold text-white mt-1">
                                <?= e($l['nama']) ?>
                            </h3>
                            <div class="mt-4 pt-4 border-t border-white/10">
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-2">Dokumen Persyaratan:</span>
                                <div class="text-xs sm:text-sm text-gray-300 leading-relaxed space-y-1">
                                    <?= nl2br(e($l['syarat'])) ?>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs">
                            <span class="text-gray-400">Tempat: Loket Pelayanan Desa</span>
                            <button type="button" onclick="openContactModal()" class="text-emerald-400 hover:text-emerald-300 font-bold inline-flex items-center gap-1 cursor-pointer">
                                Tanyakan Berkas &rarr;
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

    </div>
</div>
