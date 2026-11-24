<?php
/** @var array $layanan */
?>

<div class="w-full px-5 sm:px-8 py-8 sm:py-12">
    <div class="max-w-[1280px] mx-auto flex flex-col gap-10 sm:gap-14">

        <!-- ==================== HEADER HALAMAN ==================== -->
        <header class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-8 border-b border-line">
            <div class="max-w-2xl flex flex-col gap-3">
                <h1 class="font-display text-[32px] sm:text-[44px] lg:text-[48px] font-bold tracking-[-0.03em] leading-[1.1] text-ink">
                    Layanan pengurusan surat desa.
                </h1>
                <p class="text-[16px] sm:text-[17px] leading-relaxed text-secondary">
                    Seluruh kepengurusan surat keterangan dan pengantar di Kantor Desa Marga Mulya tidak dipungut biaya. Bawa dokumen persyaratan lengkap agar dapat diproses pada hari kerja yang sama.
                </p>
            </div>

            <div class="shrink-0 flex flex-col sm:items-end gap-1 pb-1">
                <div class="font-display text-[28px] sm:text-[36px] font-extrabold text-ink leading-none">
                    <?= count($layanan) ?> <span class="text-[15px] font-medium text-secondary">Layanan</span>
                </div>
                <div class="text-[13px] text-tertiary">
                    Bebas biaya &middot; Jam kerja
                </div>
            </div>
        </header>

        <!-- ==================== 1. ALUR PENGURUSAN ==================== -->
        <section class="reveal flex flex-col gap-6" aria-labelledby="judul-alur">
            <div>
                <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink leading-tight" id="judul-alur">
                    Alur Pengurusan Dokumen
                </h2>
                <p class="text-[14.5px] text-secondary mt-1">
                    Empat langkah dari tingkat dusun hingga penandatanganan kepala desa.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <div class="bg-subtle border border-line rounded-2xl p-6 flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <span class="w-8 h-8 rounded-full bg-ink text-white text-[13px] font-bold flex items-center justify-center">01</span>
                        <span class="text-[12px] text-tertiary font-medium">Tingkat Dusun</span>
                    </div>
                    <div>
                        <h3 class="font-display text-[18px] font-bold text-ink mb-1.5">Minta Pengantar Dusun</h3>
                        <p class="text-[13.5px] leading-relaxed text-secondary">
                            Temui kepala dusun atau RT setempat dengan membawa KTP dan Kartu Keluarga. Surat pengantar diterbitkan pada hari yang sama.
                        </p>
                    </div>
                </div>

                <div class="bg-subtle border border-line rounded-2xl p-6 flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <span class="w-8 h-8 rounded-full bg-ink text-white text-[13px] font-bold flex items-center justify-center">02</span>
                        <span class="text-[12px] text-tertiary font-medium">Loket Kantor</span>
                    </div>
                    <div>
                        <h3 class="font-display text-[18px] font-bold text-ink mb-1.5">Serahkan Berkas</h3>
                        <p class="text-[13.5px] leading-relaxed text-secondary">
                            Datang ke kantor desa pada jam pelayanan. Petugas loket memeriksa kelengkapan identitas dan dokumen pendukung di hadapan Anda.
                        </p>
                    </div>
                </div>

                <div class="bg-subtle border border-line rounded-2xl p-6 flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <span class="w-8 h-8 rounded-full bg-ink text-white text-[13px] font-bold flex items-center justify-center">03</span>
                        <span class="text-[12px] text-tertiary font-medium">Sekretariat</span>
                    </div>
                    <div>
                        <h3 class="font-display text-[18px] font-bold text-ink mb-1.5">Pencocokan Register</h3>
                        <p class="text-[13.5px] leading-relaxed text-secondary">
                            Petugas memverifikasi kesesuaian data dengan buku induk kependudukan desa. Apabila terdapat ketidaksesuaian, pemohon akan dihubungi.
                        </p>
                    </div>
                </div>

                <div class="bg-subtle border border-line rounded-2xl p-6 flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <span class="w-8 h-8 rounded-full bg-ink text-white text-[13px] font-bold flex items-center justify-center">04</span>
                        <span class="text-[12px] text-tertiary font-medium">Pengesahan</span>
                    </div>
                    <div>
                        <h3 class="font-display text-[18px] font-bold text-ink mb-1.5">Pengambilan Surat</h3>
                        <p class="text-[13.5px] leading-relaxed text-secondary">
                            Surat yang telah ditandatangani dan dicap resmi dapat langsung diambil di loket pada hari kerja yang sama atau hari berikutnya.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== 2. JENIS LAYANAN & PERSYARATAN ==================== -->
        <section class="reveal flex flex-col gap-6 pt-6 border-t border-line" aria-labelledby="judul-jenis">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-[26px] sm:text-[30px] font-bold text-ink leading-tight" id="judul-jenis">
                        Jenis Layanan dan Syarat
                    </h2>
                    <p class="text-[14.5px] text-secondary mt-1">
                        Pilih jenis surat untuk melihat kelengkapan berkas yang harus disiapkan.
                    </p>
                </div>
                <div class="text-[13px] text-secondary">
                    Total: <strong class="text-ink font-semibold"><?= count($layanan) ?> jenis surat</strong>
                </div>
            </div>

            <!-- Accordion List -->
            <div class="flex flex-col gap-3.5">
                <?php foreach ($layanan as $i => $l): ?>
                    <?php
                    $id = 'layanan-' . $l['id'];
                    $barisSyarat = array_filter(array_map('trim', explode("\n", $l['syarat'])));
                    ?>
                    <div class="layanan-butir" id="item-<?= e($id) ?>">
                        <button
                            class="layanan-butir__tombol"
                            type="button"
                            data-akordeon
                            aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>"
                            aria-controls="<?= e($id) ?>"
                        >
                            <div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 sm:gap-4 min-w-0 pr-2">
                                <span class="layanan-butir__nama"><?= e($l['nama']) ?></span>
                                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                                    <span class="layanan-butir__durasi"><?= e($l['durasi']) ?></span>
                                    <span class="layanan-butir__biaya"><?= e($l['biaya']) ?></span>
                                </div>
                            </div>
                            <span class="layanan-butir__tanda" aria-hidden="true"></span>
                        </button>

                        <div class="layanan-butir__isi" id="<?= e($id) ?>"<?= $i > 0 ? ' hidden' : '' ?>>
                            <div class="pt-2 flex flex-col gap-3">
                                <h4 class="text-[13px] font-semibold text-ink">Dokumen Persyaratan:</h4>
                                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[14px] text-secondary">
                                    <?php foreach ($barisSyarat as $s): ?>
                                        <li class="flex items-start gap-2.5">
                                            <svg class="w-4 h-4 text-ink shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            <span><?= e($s) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                <div class="pt-3 border-t border-line/60 flex flex-wrap items-center justify-between gap-4 text-[13px] text-tertiary">
                                    <span>Lokasi pengurusan: Kantor Desa Marga Mulya</span>
                                    <button type="button" onclick="openContactModal()" class="text-ink font-medium hover:underline cursor-pointer">
                                        Ada pertanyaan tentang syarat ini?
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- ==================== 3. BANNER BANTUAN LAYANAN ==================== -->
        <section class="reveal bg-subtle border border-line rounded-2xl p-6 sm:p-10 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex flex-col gap-2 max-w-xl text-center sm:text-left">
                <h3 class="font-display text-[20px] sm:text-[24px] font-bold text-ink">
                    Butuh bantuan atau informasi surat lainnya?
                </h3>
                <p class="text-[14.5px] text-secondary leading-relaxed">
                    Petugas loket siap membantu pengecekan berkas dan konsultasi administrasi warga melalui WhatsApp resmi kantor desa.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a
                    href="https://wa.me/<?= e(pengaturan('whatsapp')) ?>?text=Halo%20Kantor%20Desa%20Marga%20Mulya,%20saya%20ingin%20bertanya%20syarat%20pengurusan%20surat"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="bg-ink hover:bg-neutral-800 text-white rounded-full px-6 py-3 text-[14px] font-medium transition-colors inline-flex items-center gap-2"
                >
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    <span>Hubungi Loket WA</span>
                </a>
            </div>
        </section>

    </div>
</div>
