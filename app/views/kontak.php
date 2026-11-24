<?php
/** @var string|null $galat */
/** @var array $lama */
$terkirim = isset($_GET['terkirim']) && $_GET['terkirim'] === '1';
?>

<div class="w-full px-5 sm:px-8 py-8 sm:py-12">
    <div class="max-w-[1280px] mx-auto flex flex-col gap-10 sm:gap-14">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-8 border-b border-line">
            <div class="max-w-2xl flex flex-col gap-3">
                <h1 class="font-display text-[32px] sm:text-[44px] lg:text-[48px] font-bold tracking-[-0.03em] leading-[1.1] text-ink">
                    Bicara dengan kantor desa.
                </h1>
                <p class="text-[16px] sm:text-[17px] leading-relaxed text-secondary">
                    Sampaikan pertanyaan seputar surat, usulan pembangunan, atau laporan fasilitas umum. Pesan akan diverifikasi dan ditindaklanjuti oleh sekretariat desa pada hari kerja.
                </p>
            </div>

            <div class="shrink-0 flex flex-col sm:items-end gap-1 pb-1">
                <div class="font-display text-[17px] font-bold text-ink leading-snug">
                    <?= e(pengaturan('jam_layanan')) ?>
                </div>
                <div class="text-[13px] text-tertiary">
                    <?= e(pengaturan('alamat')) ?>
                </div>
            </div>
        </header>

        <!-- ==================== DUA KOLOM: INFO & FORMULIR ==================== -->
        <div class="reveal grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

            <!-- Left: Kontak Informasi & Sketsa Peta -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <div>
                    <h2 class="font-display text-[24px] sm:text-[28px] font-bold text-ink leading-tight">
                        Informasi Kantor
                    </h2>
                </div>

                <div class="flex flex-col gap-3">
                    <div class="bg-subtle border border-line rounded-xl p-4 flex items-start gap-4">
                        <span class="w-8 h-8 rounded-lg bg-white border border-line flex items-center justify-center text-ink shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <div>
                            <span class="text-[12px] text-tertiary font-medium block">Alamat Kantor</span>
                            <span class="font-display text-[14.5px] font-semibold text-ink leading-snug block mt-0.5">
                                <?= e(pengaturan('alamat')) ?><br>
                                Kecamatan <?= e(pengaturan('kecamatan')) ?>, Kabupaten <?= e(pengaturan('kabupaten')) ?> <?= e(pengaturan('kode_pos')) ?>
                            </span>
                        </div>
                    </div>

                    <div class="bg-subtle border border-line rounded-xl p-4 flex items-start gap-4">
                        <span class="w-8 h-8 rounded-lg bg-white border border-line flex items-center justify-center text-ink shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div>
                            <span class="text-[12px] text-tertiary font-medium block">Jam Pelayanan Loket</span>
                            <span class="font-display text-[14.5px] font-semibold text-ink block mt-0.5">
                                <?= e(pengaturan('jam_layanan')) ?>
                            </span>
                        </div>
                    </div>

                    <?php if (pengaturan('email') !== ''): ?>
                        <div class="bg-subtle border border-line rounded-xl p-4 flex items-start gap-4">
                            <span class="w-8 h-8 rounded-lg bg-white border border-line flex items-center justify-center text-ink shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <div>
                                <span class="text-[12px] text-tertiary font-medium block">Surel Resmi</span>
                                <a href="mailto:<?= e(pengaturan('email')) ?>" class="font-display text-[14.5px] font-semibold text-ink hover:underline block mt-0.5 break-all">
                                    <?= e(pengaturan('email')) ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (pengaturan('situs_resmi') !== ''): ?>
                        <div class="bg-subtle border border-line rounded-xl p-4 flex items-start gap-4">
                            <span class="w-8 h-8 rounded-lg bg-white border border-line flex items-center justify-center text-ink shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a15 15 0 010 18 15 15 0 010-18z"/></svg>
                            </span>
                            <div>
                                <span class="text-[12px] text-tertiary font-medium block">Situs Resmi Desa</span>
                                <a href="https://<?= e(pengaturan('situs_resmi')) ?>" target="_blank" rel="noopener noreferrer" class="font-display text-[14.5px] font-semibold text-ink hover:underline block mt-0.5">
                                    <?= e(pengaturan('situs_resmi')) ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (pengaturan('instagram') !== ''): ?>
                        <div class="bg-subtle border border-line rounded-xl p-4 flex items-start gap-4">
                            <span class="w-8 h-8 rounded-lg bg-white border border-line flex items-center justify-center text-ink shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                            </span>
                            <div>
                                <span class="text-[12px] text-tertiary font-medium block">Instagram</span>
                                <a href="https://instagram.com/<?= e(pengaturan('instagram')) ?>" target="_blank" rel="noopener noreferrer" class="font-display text-[14.5px] font-semibold text-ink hover:underline block mt-0.5">
                                    @<?= e(pengaturan('instagram')) ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <p class="text-[12.5px] leading-relaxed text-tertiary px-1">
                        Nomor telepon kantor belum dipublikasikan. Untuk urusan mendesak, datang langsung ke kantor desa
                        pada hari kerja atau hubungi akun resmi di atas.
                    </p>
                </div>

                <!-- Posisi Kantor -->
                <div class="bg-white border border-line rounded-2xl p-4 overflow-hidden shadow-sm flex flex-col gap-3">
                    <span class="text-[12px] text-tertiary font-medium block">Posisi Kantor Desa</span>
                    <svg viewBox="0 0 520 300" role="img" class="w-full h-auto rounded-xl" aria-label="Diagram posisi kantor desa terhadap jalan raya dan Kecamatan Mauk">
                        <rect width="520" height="300" fill="#F6F6F5"/>
                        <g stroke="#0F0F0F" stroke-opacity=".07" stroke-width="1">
                            <?php for ($i = 0; $i <= 520; $i += 40): ?><line x1="<?= $i ?>" y1="0" x2="<?= $i ?>" y2="300"/><?php endfor; ?>
                            <?php for ($i = 0; $i <= 300; $i += 40): ?><line x1="0" y1="<?= $i ?>" x2="520" y2="<?= $i ?>"/><?php endfor; ?>
                        </g>

                        <!-- Jalan Raya Tanjung Kait - Mauk -->
                        <path d="M-10 196 C 110 186, 210 208, 300 196 S 440 176, 530 190" stroke="#0F0F0F" stroke-width="16" stroke-opacity=".12" fill="none"/>
                        <path d="M-10 196 C 110 186, 210 208, 300 196 S 440 176, 530 190" stroke="#FFFFFF" stroke-width="2" stroke-dasharray="10 12" fill="none"/>
                        <text x="14" y="182" font-family="Inter, sans-serif" font-size="11" font-weight="500" fill="#737373">Jl. Raya Tanjung Kait – Mauk</text>

                        <!-- Arah laut di utara -->
                        <path d="M0 0 H520 V54 C 400 66, 260 42, 120 60 S 20 54, 0 60 Z" fill="#E4E9EA"/>
                        <text x="14" y="34" font-family="Inter, sans-serif" font-size="11" font-weight="500" fill="#525252">Laut Jawa (utara)</text>

                        <!-- Kantor desa -->
                        <g transform="translate(232 118)">
                            <circle cx="28" cy="28" r="30" fill="#10564F" fill-opacity=".12"/>
                            <circle cx="28" cy="28" r="9" fill="#10564F"/>
                            <text x="28" y="76" text-anchor="middle" font-family="Inter, sans-serif" font-size="12" font-weight="700" fill="#0F0F0F">Kantor Desa</text>
                        </g>

                        <!-- Kecamatan Mauk di barat -->
                        <g transform="translate(60 240)">
                            <circle cx="0" cy="0" r="5" fill="#0F0F0F" fill-opacity=".45"/>
                            <text x="12" y="4" font-family="Inter, sans-serif" font-size="11" font-weight="500" fill="#525252">4 km ke ibu kota kecamatan</text>
                        </g>
                    </svg>
                    <p class="text-[12.5px] leading-relaxed text-tertiary">
                        Diagram posisi relatif, bukan peta skala. Koordinat kantor desa
                        <span class="text-secondary font-medium"><?= e(pengaturan('koordinat')) ?></span>.
                    </p>
                </div>
            </div>

            <!-- Right: Formulir Kontak -->
            <div class="lg:col-span-7 flex flex-col gap-6">
                <div>
                    <h2 class="font-display text-[24px] sm:text-[28px] font-bold text-ink leading-tight">
                        Kirimkan Pesan Anda
                    </h2>
                </div>

                <?php if ($terkirim): ?>
                    <div class="bg-subtle border border-line text-ink rounded-2xl p-5 flex items-center gap-3">
                        <svg class="w-5 h-5 text-ink shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <div class="text-[14px]">
                            <strong class="font-semibold">Pesan Anda berhasil terkirim.</strong> Terima kasih telah menyampaikan aspirasi ke Pemerintah Desa Marga Mulya.
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($galat): ?>
                    <div class="bg-red-50 border border-red-200 text-red-900 rounded-2xl p-5 flex items-center gap-3">
                        <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div class="text-[14px]">
                            <?= e($galat) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <form class="formulir flex flex-col gap-4 bg-white border border-line rounded-2xl p-6 sm:p-8 shadow-sm" action="<?= url('/kontak/kirim') ?>" method="post">
                    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                    <div class="formulir__jebakan" style="position:absolute;left:-9999px;opacity:0"><input type="text" name="jebakan" tabindex="-1" autocomplete="off"></div>

                    <div>
                        <label for="nama" class="block text-[13px] font-semibold text-ink mb-1.5">Nama Lengkap *</label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            required
                            placeholder="Contoh: Budi Santoso"
                            value="<?= e($lama['nama'] ?? '') ?>"
                            class="w-full bg-subtle rounded-xl px-4 py-3 text-[14px] text-ink placeholder:text-tertiary focus:outline-none focus:ring-1 focus:ring-ink border border-line/60"
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-[13px] font-semibold text-ink mb-1.5">Alamat Surel (Email)</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="nama@domain.com"
                                value="<?= e($lama['email'] ?? '') ?>"
                                class="w-full bg-subtle rounded-xl px-4 py-3 text-[14px] text-ink placeholder:text-tertiary focus:outline-none focus:ring-1 focus:ring-ink border border-line/60"
                            >
                        </div>
                        <div>
                            <label for="telepon" class="block text-[13px] font-semibold text-ink mb-1.5">No. Telepon / WhatsApp</label>
                            <input
                                type="tel"
                                id="telepon"
                                name="telepon"
                                placeholder="08123456789"
                                value="<?= e($lama['telepon'] ?? '') ?>"
                                class="w-full bg-subtle rounded-xl px-4 py-3 text-[14px] text-ink placeholder:text-tertiary focus:outline-none focus:ring-1 focus:ring-ink border border-line/60"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="subjek" class="block text-[13px] font-semibold text-ink mb-1.5">Perihal Pesan *</label>
                        <input
                            type="text"
                            id="subjek"
                            name="subjek"
                            required
                            placeholder="Contoh: Pertanyaan jadwal posyandu balita"
                            value="<?= e($lama['subjek'] ?? '') ?>"
                            class="w-full bg-subtle rounded-xl px-4 py-3 text-[14px] text-ink placeholder:text-tertiary focus:outline-none focus:ring-1 focus:ring-ink border border-line/60"
                        >
                    </div>

                    <div>
                        <label for="isi" class="block text-[13px] font-semibold text-ink mb-1.5">Isi Pesan / Laporan *</label>
                        <textarea
                            id="isi"
                            name="isi"
                            rows="5"
                            required
                            placeholder="Tuliskan keterangan lengkap atau permohonan informasi Anda..."
                            class="w-full bg-subtle rounded-xl px-4 py-3 text-[14px] text-ink placeholder:text-tertiary focus:outline-none focus:ring-1 focus:ring-ink border border-line/60 resize-none"
                        ><?= e($lama['isi'] ?? '') ?></textarea>
                    </div>

                    <button
                        type="submit"
                        class="bg-ink hover:bg-neutral-800 text-white rounded-full py-3.5 text-[14px] font-medium transition-colors cursor-pointer mt-2"
                    >
                        Kirim Pesan Resmi
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
