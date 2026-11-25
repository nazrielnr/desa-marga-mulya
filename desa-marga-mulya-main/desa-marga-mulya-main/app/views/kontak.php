<?php
/** @var string|null $galat */
/** @var array $lama */
$terkirim = isset($_GET['terkirim']) && $_GET['terkirim'] === '1';
?>

<div class="w-full px-4 sm:px-8 py-8 sm:py-16">
    <div class="max-w-[1360px] mx-auto flex flex-col gap-12 sm:gap-20">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-10 border-b border-white/10">
            <div class="max-w-3xl flex flex-col gap-4">
                <div class="badge-pill border-emerald-500/30 text-emerald-300 w-fit">
                    Kanal Pengaduan & Aspirasi Warga
                </div>
                <h1 class="font-display text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                    Hubungi & Sampaikan <span class="text-gradient-emerald">Aspirasi Anda.</span>
                </h1>
                <p class="text-base sm:text-lg text-gray-300 leading-relaxed">
                    Kami membuka ruang seluas-luasnya bagi masyarakat untuk menyampaikan usulan pembangunan, pertanyaan persyaratan surat, serta laporan sarana prasarana desa.
                </p>
            </div>

            <div class="shrink-0 flex lg:flex-col items-start lg:items-end gap-2 glass-panel p-5 rounded-3xl border border-white/10">
                <div class="font-display text-xl sm:text-2xl font-bold text-white">
                    Jam Pelayanan Kantor
                </div>
                <div class="text-xs text-emerald-400 font-semibold">
                    <?= e(pengaturan('jam_layanan')) ?>
                </div>
            </div>
        </header>

        <!-- ==================== DUA KOLOM: KONTAK & FORMULIR ==================== -->
        <div class="reveal grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

            <!-- Left: Kontak Informasi & Fasilitas Balai Desa -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <div>
                    <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Informasi Lokasi</span>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1">
                        Kantor Kepala Desa
                    </h2>
                </div>

                <div class="flex flex-col gap-4">
                    <div class="glass-panel rounded-2xl p-5 border border-white/10 flex items-start gap-4">
                        <span class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <div>
                            <span class="text-xs text-gray-400 block font-medium">Alamat Kantor</span>
                            <span class="font-display text-sm sm:text-base font-semibold text-white block mt-0.5 leading-snug">
                                <?= e(pengaturan('alamat')) ?><br>
                                Kec. <?= e(pengaturan('kecamatan')) ?>, Kab. <?= e(pengaturan('kabupaten')) ?> <?= e(pengaturan('kode_pos')) ?>
                            </span>
                        </div>
                    </div>

                    <div class="glass-panel rounded-2xl p-5 border border-white/10 flex items-start gap-4">
                        <span class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div>
                            <span class="text-xs text-gray-400 block font-medium">Waktu Operasional Pelayanan</span>
                            <span class="font-display text-sm sm:text-base font-semibold text-white block mt-0.5">
                                <?= e(pengaturan('jam_layanan')) ?>
                            </span>
                        </div>
                    </div>

                    <?php if (pengaturan('email') !== ''): ?>
                        <div class="glass-panel rounded-2xl p-5 border border-white/10 flex items-start gap-4">
                            <span class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <div>
                                <span class="text-xs text-gray-400 block font-medium">Surel Resmi</span>
                                <a href="mailto:<?= e(pengaturan('email')) ?>" class="font-display text-sm sm:text-base font-semibold text-emerald-400 hover:underline block mt-0.5">
                                    <?= e(pengaturan('email')) ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Foto Gedung Balai Desa -->
                <div class="rounded-3xl overflow-hidden glass-panel border border-white/10 relative h-60">
                    <img 
                        src="<?= url('assets/foto/kantor-desa-marga-mulya.jpg') ?>" 
                        alt="Kantor Desa Marga Mulya" 
                        class="w-full h-full object-cover"
                        onerror="this.src='<?= url('assets/img/og.svg') ?>'"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-dark-surface via-transparent to-transparent"></div>
                    <span class="absolute bottom-4 left-4 text-xs font-semibold text-white bg-black/60 px-3 py-1 rounded-full backdrop-blur-md border border-white/20">
                        Dokumentasi Resmi Kantor Desa
                    </span>
                </div>
            </div>

            <!-- Right: Formulir Aspirasi & Aduan Warga -->
            <div class="lg:col-span-7 glass-panel rounded-3xl p-6 sm:p-10 border border-white/10 shadow-2xl relative">
                <?php if ($terkirim): ?>
                    <div class="p-6 rounded-2xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-sm mb-6 flex items-start gap-3">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <div>
                            <strong class="font-bold block text-white">Pesan Anda Berhasil Terkirim!</strong>
                            Terima kasih telah berpartisipasi membangun Desa Marga Mulya. Aspirasi Anda telah dicatat oleh sekretariat desa untuk ditindaklanjuti.
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($galat): ?>
                    <div class="p-4 rounded-2xl bg-red-500/20 border border-red-500/40 text-red-300 text-sm mb-6">
                        <?= e($galat) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= url('/kontak/kirim') ?>" method="post" class="flex flex-col gap-5">
                    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                    <div style="position:absolute;left:-9999px;opacity:0"><input type="text" name="jebakan" tabindex="-1" autocomplete="off"></div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-2">Nama Lengkap Pemohon / Warga</label>
                        <input type="text" name="nama" required value="<?= e($lama['nama'] ?? '') ?>" class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3 text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-2">Nomor Telepon / WhatsApp</label>
                            <input type="tel" name="telepon" value="<?= e($lama['telepon'] ?? '') ?>" placeholder="08xxxxxxxxxx" class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3 text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-2">Alamat Surel (Opsional)</label>
                            <input type="email" name="email" value="<?= e($lama['email'] ?? '') ?>" placeholder="nama@email.com" class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3 text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-2">Perihal / Kategori Aspirasi</label>
                        <input type="text" name="subjek" required value="<?= e($lama['subjek'] ?? '') ?>" placeholder="Contoh: Usulan Perbaikan Gorong-gorong RW 02" class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3 text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-2">Rincian Pesan atau Laporan</label>
                        <textarea name="isi" rows="5" required placeholder="Tuliskan keterangan lengkap, lokasi, atau pertanyaan Anda..." class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3 text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors resize-none"><?= e($lama['isi'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white rounded-full py-4 text-sm font-bold tracking-wide transition-all shadow-xl hover:shadow-emerald-600/30 cursor-pointer mt-2">
                        Kirim Pesan Resmi ke Kantor Desa &rarr;
                    </button>
                </form>
            </div>

        </div>

    </div>
</div>
