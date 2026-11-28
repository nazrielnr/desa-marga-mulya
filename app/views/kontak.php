<?php
/** @var string|null $galat */
/** @var array $lama */
$terkirim   = isset($_GET['terkirim']) && $_GET['terkirim'] === '1';
$alamat     = pengaturan('alamat', 'Jl. Raya Tanjung Kait, Kampung Bebulak');
$kecamatan  = pengaturan('kecamatan', 'Mauk');
$kabupaten  = pengaturan('kabupaten', 'Tangerang');
$kodePos    = pengaturan('kode_pos', '15530');
$jamLayanan = pengaturan('jam_layanan', 'Senin–Jumat, jam kerja');
$email      = pengaturan('email', '');
$whatsapp   = pengaturan('whatsapp', '');
$koordinat  = pengaturan('koordinat', '-6.0345, 106.5258');
?>

<style>
body.hal-kontak {
  background: var(--mm-kabut);
  color: var(--mm-ink);
}
.ktk-wrap {
  padding-bottom: clamp(4rem, 8vw, 6.5rem);
}
.ktk-label {
  display: inline-flex;
  align-items: center;
  gap: .45rem;
  padding: .35rem .85rem;
  border-radius: 999px;
  background: rgba(46, 125, 79, .1);
  color: var(--mm-padi-gelap);
  font: 600 .78rem/1 var(--mm-sans);
  letter-spacing: .04em;
  text-transform: uppercase;
}
.ktk-kartu {
  background: var(--mm-kertas);
  border: 1px solid var(--mm-garis);
  border-radius: 28px;
  padding: clamp(1.35rem, 3vw, 2.2rem);
  transition: transform .4s var(--mm-ease), box-shadow .4s var(--mm-ease), border-color .3s;
}
.ktk-kartu:hover {
  border-color: rgba(20, 48, 31, .24);
  box-shadow: 0 22px 44px -26px rgba(20, 48, 31, .24);
}
.ktk-kartu--gelap {
  background: var(--mm-ink);
  color: #FFFFFF;
  border-color: rgba(255, 255, 255, .12);
}
.ktk-kartu--gelap .ktk-putih { color: #FFFFFF !important; }
.ktk-kartu--gelap .ktk-redup { color: rgba(255, 255, 255, .78) !important; }
.ktk-input {
  width: 100%;
  background: var(--mm-kabut);
  border: 1px solid rgba(20, 48, 31, .16);
  border-radius: 16px;
  padding: .85rem 1.1rem;
  font-size: 1rem;
  color: var(--mm-ink);
  transition: border-color .25s, background-color .25s, box-shadow .25s;
}
@media (min-width: 768px) {
  .ktk-input { font-size: .92rem; }
}
.ktk-input:focus {
  outline: none;
  background: #FFFFFF;
  border-color: var(--mm-padi);
  box-shadow: 0 0 0 3px rgba(46, 125, 79, .12);
}
.ktk-topik-chip {
  display: inline-flex;
  align-items: center;
  padding: .42rem .9rem;
  border-radius: 999px;
  background: var(--mm-kabut);
  border: 1px solid rgba(20, 48, 31, .16);
  color: var(--mm-ink2);
  font: 600 .78rem/1 var(--mm-sans);
  cursor: pointer;
  transition: all .22s var(--mm-ease);
}
.ktk-topik-chip:hover,
.ktk-topik-chip.is-aktif {
  background: var(--mm-ink);
  border-color: var(--mm-ink);
  color: #FFFFFF !important;
}
</style>

<div class="ktk-wrap px-4 sm:px-8 pt-4 sm:pt-8">
    <div class="mm-wadah flex flex-col gap-12 sm:gap-16">

        <!-- ==================== 1. HEADER EDITORIAL KONTAK ==================== -->
        <header class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center pb-8 border-b border-[#14301F]/12">
            <div class="lg:col-span-8 flex flex-col gap-4">
                <span class="ktk-label w-fit" data-naik>
                    <span class="w-2 h-2 rounded-full bg-[#2E7D4F]"></span>
                    Kanal Aspirasi, Kerja Sama &amp; Layanan
                </span>

                <h1 class="mm-serif text-[clamp(2.2rem,5vw,4rem)] leading-[1.06] text-[#14301F]" data-split>
                    Hubungi Pemerintah Desa Marga Mulya.
                </h1>

                <p class="mm-p mm-scrub text-[1.05rem] sm:text-[1.12rem]" data-scrub>
                    Sampaikan pertanyaan seputar layanan surat, usulan pembangunan, pendaftaran UMKM warga, maupun penjajakan kerja sama langsung ke sekretariat desa.
                </p>
            </div>

            <div class="lg:col-span-4" data-naik style="--d: 1">
                <div class="ktk-kartu ktk-kartu--gelap flex flex-col gap-3">
                    <span class="inline-block w-fit px-3 py-1 rounded-full bg-[#F2B544] text-[#14301F] text-[11px] font-bold uppercase tracking-wider">
                        Jam Pelayanan
                    </span>
                    <div class="mm-serif ktk-putih text-[1.45rem] leading-snug">
                        <?= e($jamLayanan) ?>
                    </div>
                    <p class="text-[12.5px] ktk-redup pt-2 border-t border-white/15">
                        Kantor Desa Marga Mulya · Kec. <?= e($kecamatan) ?>, Kab. <?= e($kabupaten) ?>
                    </p>
                </div>
            </div>
        </header>

        <!-- ==================== 2. DUA KOLOM: INFO KANTOR & FORMULIR ==================== -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

            <!-- Kolom Kiri: Info & Foto Kantor Desa -->
            <div class="lg:col-span-5 flex flex-col gap-5">
                <div class="ktk-kartu !p-0 overflow-hidden" data-naik>
                    <div class="mm-foto aspect-[16/10]" data-tirai>
                        <img
                            src="<?= url('assets/foto/kantor-desa-marga-mulya.jpg') ?>"
                            alt="Kantor Desa Marga Mulya"
                            onerror="this.src='<?= url('assets/img/og.svg') ?>'"
                        >
                        <?= foto_sumber_badge('assets/foto/kantor-desa-marga-mulya.jpg') ?>
                    </div>
                    <div class="p-6 flex flex-col gap-4">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#2E7D4F]">Kantor Kepala Desa</span>
                            <h2 class="mm-serif text-[1.4rem] text-[#14301F] mt-0.5">Balai Desa Marga Mulya</h2>
                        </div>

                        <div class="flex flex-col gap-3 text-[13.5px] text-[#3E5446]">
                            <div class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-xl bg-[#F2F6EA] text-[#14301F] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><circle cx="12" cy="11" r="3"/></svg>
                                </span>
                                <span><?= e($alamat) ?>, Kec. <?= e($kecamatan) ?>, Kab. <?= e($kabupaten) ?> <?= e($kodePos) ?></span>
                            </div>

                            <?php if ($email !== ''): ?>
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-xl bg-[#F2F6EA] text-[#14301F] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </span>
                                    <a href="mailto:<?= e($email) ?>" class="font-semibold text-[#2E7D4F] hover:underline"><?= e($email) ?></a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="pt-3 border-t border-[#14301F]/10 flex flex-wrap gap-2.5">
                            <a
                                href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($koordinat) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mm-btn mm-btn--garis !min-h-[40px] !py-1.5 !px-4 !text-[12.5px]"
                                data-magnet
                            >
                                Buka Google Maps &nearr;
                            </a>
                            <?php if ($whatsapp !== ''): ?>
                                <a
                                    href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', $whatsapp)) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mm-btn mm-btn--gelap !min-h-[40px] !py-1.5 !px-4 !text-[12.5px]"
                                    data-magnet
                                >
                                    WhatsApp Desa &nearr;
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Formulir Aspirasi & Kerja Sama -->
            <div class="lg:col-span-7 ktk-kartu" data-naik style="--d: 1">
                <div class="mb-6">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#2E7D4F]">Formulir Resmi</span>
                    <h2 class="mm-serif text-[1.6rem] sm:text-[1.9rem] text-[#14301F] mt-0.5">Kirim Pesan ke Kantor Desa</h2>
                </div>

                <?php if ($terkirim): ?>
                    <div class="p-5 rounded-2xl bg-[#2E7D4F]/10 border border-[#2E7D4F]/30 text-[#14301F] text-[13.5px] mb-6 flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#2E7D4F] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <div>
                            <strong class="font-bold block">Pesan Anda Berhasil Terkirim!</strong>
                            Terima kasih telah menghubungi Pemerintah Desa Marga Mulya. Pesan Anda telah dicatat untuk ditindaklanjuti.
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($galat): ?>
                    <div class="p-4 rounded-2xl bg-red-500/10 border border-red-500/30 text-red-800 text-[13.5px] mb-6">
                        <?= e($galat) ?>
                    </div>
                <?php endif; ?>

                <!-- Pilihan Topik Cepat -->
                <div class="mb-5">
                    <span class="block text-[11.5px] font-semibold uppercase tracking-wider text-[#66796D] mb-2">Pilih Topik Cepat (Opsional):</span>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="ktk-topik-chip" data-topik="Pertanyaan Syarat Layanan Surat">Layanan Surat</button>
                        <button type="button" class="ktk-topik-chip" data-topik="Pendaftaran & Promosi UMKM Warga">Daftar UMKM</button>
                        <button type="button" class="ktk-topik-chip" data-topik="Penjajakan Kerja Sama & Kemitraan Desa">Kerja Sama</button>
                        <button type="button" class="ktk-topik-chip" data-topik="Usulan & Aspirasi Pembangunan Desa">Aspirasi Warga</button>
                    </div>
                </div>

                <form action="<?= url('/kontak/kirim') ?>" method="post" class="flex flex-col gap-4">
                    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                    <div style="position:absolute;left:-9999px;opacity:0"><input type="text" name="jebakan" tabindex="-1" autocomplete="off"></div>

                    <div>
                        <label for="ktk-nama" class="block text-[12px] font-semibold text-[#3E5446] uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                        <input id="ktk-nama" type="text" name="nama" required value="<?= e($lama['nama'] ?? '') ?>" placeholder="Nama Anda atau Instansi" class="ktk-input">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="ktk-telp" class="block text-[12px] font-semibold text-[#3E5446] uppercase tracking-wider mb-1.5">Nomor Telepon / WhatsApp</label>
                            <input id="ktk-telp" type="tel" name="telepon" value="<?= e($lama['telepon'] ?? '') ?>" placeholder="08xxxxxxxxxx" class="ktk-input">
                        </div>
                        <div>
                            <label for="ktk-email" class="block text-[12px] font-semibold text-[#3E5446] uppercase tracking-wider mb-1.5">Alamat Surel (Opsional)</label>
                            <input id="ktk-email" type="email" name="email" value="<?= e($lama['email'] ?? '') ?>" placeholder="nama@email.com" class="ktk-input">
                        </div>
                    </div>

                    <div>
                        <label for="ktk-subjek" class="block text-[12px] font-semibold text-[#3E5446] uppercase tracking-wider mb-1.5">Perihal / Subjek</label>
                        <input id="ktk-subjek" type="text" name="subjek" required value="<?= e($lama['subjek'] ?? '') ?>" placeholder="Contoh: Pendaftaran UMKM Warga / Kerja Sama" class="ktk-input">
                    </div>

                    <div>
                        <label for="ktk-isi" class="block text-[12px] font-semibold text-[#3E5446] uppercase tracking-wider mb-1.5">Rincian Pesan</label>
                        <textarea id="ktk-isi" name="isi" rows="4" required placeholder="Tuliskan pertanyaan, detail produk UMKM, atau maksud kerja sama Anda..." class="ktk-input resize-none"><?= e($lama['isi'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="mm-btn mm-btn--gelap w-full sm:w-fit mt-2" data-magnet>
                        Kirim Pesan Resmi
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </button>
                </form>
            </div>

        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var chips = document.querySelectorAll('.ktk-topik-chip');
    var inputSubjek = document.getElementById('ktk-subjek');
    if (!chips.length || !inputSubjek) return;

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            chips.forEach(function (c) { c.classList.remove('is-aktif'); });
            chip.classList.add('is-aktif');
            inputSubjek.value = chip.getAttribute('data-topik') || '';
            inputSubjek.focus();
        });
    });
});
</script>
