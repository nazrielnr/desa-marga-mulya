<?php
/** @var array $potensi, $umkm */
$kategoriUmkm = array_values(array_unique(array_column($umkm, 'kategori')));
?>

<div class="w-full px-4 sm:px-8 py-8 sm:py-16">
    <div class="max-w-[1360px] mx-auto flex flex-col gap-14 sm:gap-20">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-10 border-b border-white/10">
            <div class="max-w-3xl flex flex-col gap-4">
                <div class="badge-pill border-emerald-500/30 text-emerald-300 w-fit">
                    Pemberdayaan Ekonomi Desa
                </div>
                <h1 class="font-display text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                    Komoditas Pangan & <span class="text-gradient-emerald">UMKM Marga Mulya.</span>
                </h1>
                <p class="text-base sm:text-lg text-gray-300 leading-relaxed">
                    Menghubungkan hasil jerih payah petani, petambak, dan perajin lokal dengan pasar yang lebih luas. Didukung BUMDes Cipta Mulya Bersih dan kemitraan strategis penyerapan panen.
                </p>
            </div>

            <div class="shrink-0 flex lg:flex-col items-start lg:items-end gap-2 glass-panel p-5 rounded-3xl border border-white/10">
                <div class="font-display text-3xl sm:text-4xl font-extrabold text-white">
                    <?= count($potensi) ?> <span class="text-sm font-semibold text-emerald-400">Komoditas Inti</span>
                </div>
                <div class="text-xs text-gray-400">
                    <?= count($umkm) ?> Unit Usaha Warga Terdaftar
                </div>
            </div>
        </header>

        <!-- ==================== 1. KOMODITAS & SUMBER DAYA UNGGULAN ==================== -->
        <section class="reveal flex flex-col gap-8" aria-labelledby="judul-potensi">
            <div>
                <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Sektor Primer</span>
                <h2 class="font-display text-2xl sm:text-4xl font-bold text-white mt-1" id="judul-potensi">
                    Komoditas Utama Desa
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php foreach ($potensi as $p): ?>
                    <article class="glass-panel glass-panel-hover rounded-3xl p-6 sm:p-8 border border-white/10 flex flex-col sm:flex-row gap-6 items-start group">
                        <div class="w-full sm:w-48 aspect-[4/3] sm:aspect-square rounded-2xl overflow-hidden bg-dark-surface shrink-0 relative">
                            <img
                                src="<?= e(media($p['gambar'])) ?>"
                                alt="<?= e($p['nama']) ?>"
                                loading="lazy"
                                class="w-full h-full object-cover photo-zoom-cinematic"
                                onerror="this.src='<?= url('assets/img/tanpa-gambar.svg') ?>'"
                            >
                            <span class="absolute top-3 left-3 badge-pill bg-black/60 border-white/20 text-white text-[10px]">
                                <?= e($p['kategori']) ?>
                            </span>
                        </div>
                        <div class="flex-1 min-w-0 flex flex-col justify-between h-full gap-3">
                            <div>
                                <h3 class="font-display text-xl sm:text-2xl font-bold text-white group-hover:text-emerald-400 transition-colors">
                                    <?= e($p['nama']) ?>
                                </h3>
                                <div class="font-display text-2xl font-extrabold text-emerald-400 my-1">
                                    <?= e($p['angka']) ?> <span class="text-xs font-normal text-gray-400"><?= e($p['satuan']) ?></span>
                                </div>
                                <p class="text-xs sm:text-sm leading-relaxed text-gray-300 mt-2 line-clamp-3">
                                    <?= e($p['deskripsi']) ?>
                                </p>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- ==================== 2. DIREKTORI UMKM WARGA DESA ==================== -->
        <section class="reveal flex flex-col gap-8 pt-10 border-t border-white/10" aria-labelledby="judul-umkm">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Wirausaha Komunitas</span>
                    <h2 class="font-display text-2xl sm:text-4xl font-bold text-white mt-1" id="judul-umkm">
                        Direktori UMKM & Usaha Mikro Warga
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-400 mt-1">
                        Dukung usaha tetangga dan belanja produk olahan asli Desa Marga Mulya.
                    </p>
                </div>
            </div>

            <!-- Grid UMKM Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                <?php foreach ($umkm as $u): ?>
                    <article class="glass-panel glass-panel-hover rounded-3xl p-6 sm:p-7 border border-white/10 flex flex-col justify-between gap-6 group">
                        <div class="flex flex-col gap-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="badge-pill border-white/15 text-gray-300 text-[10px]">
                                    <?= e($u['kategori']) ?>
                                </span>
                                <?php if ($u['unggulan']): ?>
                                    <span class="px-2.5 py-0.5 rounded-full bg-gold-500/20 text-gold-300 border border-gold-500/30 text-[10px] font-bold uppercase tracking-wider">
                                        Unggulan
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h3 class="font-display text-lg sm:text-xl font-bold text-white group-hover:text-emerald-400 transition-colors mt-1">
                                <?= e($u['nama']) ?>
                            </h3>

                            <div class="text-xs text-emerald-400 font-medium">
                                Pengelola: <?= e($u['pemilik']) ?>
                            </div>

                            <p class="text-xs sm:text-sm text-gray-300 leading-relaxed line-clamp-3">
                                <?= e($u['deskripsi']) ?>
                            </p>
                        </div>

                        <div class="pt-4 border-t border-white/10 flex items-center justify-between">
                            <div class="text-xs text-gray-400 font-display">
                                <?= e($u['harga'] ?: 'Harga Terjangkau') ?>
                            </div>
                            <?php if ($u['kontak']): ?>
                                <a
                                    href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', $u['kontak'])) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-600/30 hover:bg-emerald-600 text-emerald-300 hover:text-white border border-emerald-500/40 text-xs font-semibold transition-all"
                                >
                                    <span>Pesan via WA</span>
                                    <span>&rarr;</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

    </div>
</div>
