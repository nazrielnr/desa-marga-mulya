<?php
/** @var array $layanan */
/** @var string|null $galat */
/** @var array $lama */

$diajukan   = isset($_GET['diajukan']) && $_GET['diajukan'] === '1';
$galat      = $galat ?? null;
$lama       = $lama ?? [];
$jamLayanan = pengaturan('jam_layanan', '');
$alamat     = pengaturan('alamat', '');
$nomorWa    = preg_replace('/[^0-9]/', '', (string) pengaturan('whatsapp', ''));
if (str_starts_with($nomorWa, '0')) {
    $nomorWa = '62' . substr($nomorWa, 1);
}
$urlWa = $nomorWa !== '' ? 'https://wa.me/' . $nomorWa : '';

// Daftar syarat dipecah per baris agar bisa dicentang satu-satu.
$daftarLayanan = [];
foreach ($layanan as $l) {
    $baris = array_values(array_filter(array_map('trim', explode("\n", (string) $l['syarat']))));
    $daftarLayanan[] = [
        'nama'   => $l['nama'],
        'syarat' => $baris,
        'jumlah' => count($baris),
        'durasi' => $l['durasi'],
        'biaya'  => $l['biaya'],
    ];
}
$jumlahSurat = count($daftarLayanan);
?>

<div class="ly">

    <!-- ==================== KEPALA ==================== -->
    <header class="mm-wadah ly-kepala">
        <div class="ly-kepala__teks">
            <p class="dt-kecil" data-naik>Layanan surat desa</p>
            <h1 class="dt-judul" data-split>Layanan Surat.</h1>
            <p class="dt-pengantar mm-scrub" data-scrub>Cari nama surat yang Anda butuhkan, lalu centang berkas yang sudah disiapkan sebelum datang ke kantor desa.</p>
            <div class="ly-kepala__aksi" data-naik>
                <a href="#cek-berkas" data-gulir-ke="#cek-berkas" class="mm-btn mm-btn--gelap" data-magnet>Cari &amp; cek surat
                    <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M6 13l6 6 6-6"/></svg>
                </a>
                <a href="#perjalanan" data-gulir-ke="#perjalanan" class="mm-btn mm-btn--garis" data-magnet>Lihat alurnya</a>
            </div>
        </div>

        <div class="ly-berkas" aria-hidden="true">
            <svg viewBox="0 0 360 320">
                <ellipse cx="180" cy="296" rx="130" ry="12" fill="#14301F" opacity=".1"/>
                <g class="ly-berkas__kertas">
                    <rect x="70" y="50" width="220" height="236" rx="18" fill="#fff" stroke="#14301F" stroke-opacity=".18" stroke-width="2"/>
                    <rect x="94" y="76" width="96" height="14" rx="7" fill="#2E7D4F"/>
                    <g fill="none" stroke="#14301F" stroke-opacity=".28" stroke-width="5" stroke-linecap="round">
                        <path class="ly-garis" style="--k:0" d="M94 112 H266" pathLength="1"/>
                        <path class="ly-garis" style="--k:1" d="M94 134 H240" pathLength="1"/>
                        <path class="ly-garis" style="--k:2" d="M94 156 H258" pathLength="1"/>
                    </g>
                    <g class="ly-centang" style="--k:0"><rect x="94" y="184" width="22" height="22" rx="7" fill="#2E7D4F"/><path d="M99 195 l4 4 8-9" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="126" y="190" width="100" height="10" rx="5" fill="#14301F" opacity=".18"/></g>
                    <g class="ly-centang" style="--k:1"><rect x="94" y="218" width="22" height="22" rx="7" fill="#2E7D4F"/><path d="M99 229 l4 4 8-9" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="126" y="224" width="76" height="10" rx="5" fill="#14301F" opacity=".18"/></g>
                    <g class="ly-jejak"><circle cx="232" cy="240" r="34" fill="none" stroke="#2E7D4F" stroke-width="5"/><circle cx="232" cy="240" r="26" fill="none" stroke="#2E7D4F" stroke-width="2"/><path d="M232 222 l4 9 10 1-7.5 6.5 2.5 10-9-5.5-9 5.5 2.5-10-7.5-6.5 10-1z" fill="#2E7D4F"/></g>
                </g>
                <g class="ly-cap">
                    <rect x="212" y="40" width="40" height="18" rx="9" fill="#B98A5A"/>
                    <rect x="224" y="52" width="16" height="54" rx="6" fill="#8A6B45"/>
                    <rect x="200" y="104" width="64" height="16" rx="6" fill="#14301F"/>
                    <rect x="204" y="120" width="56" height="10" rx="4" fill="#E5774A"/>
                </g>
                <g class="ly-klip"><path d="M300 70 v-34 a12 12 0 0 1 24 0 v58 a18 18 0 0 1 -36 0 v-48" fill="none" stroke="#9AA9B2" stroke-width="5" stroke-linecap="round"/></g>
                <g class="ly-pena"><rect x="26" y="150" width="14" height="84" rx="7" fill="#F2B544" transform="rotate(18 33 192)"/><path d="M26 232 l7 18 7-18z" fill="#14301F" transform="rotate(18 33 192)"/></g>
            </svg>
        </div>
    </header>

    <ul class="mm-wadah dt-ringkas ly-info">
        <li data-naik style="--d: 0"><strong class="ly-info__teks"><?= e($jamLayanan) ?></strong><span>jam layanan</span></li>
        <li data-naik style="--d: 1"><strong class="ly-info__teks"><?= e($alamat) ?></strong><span>kantor desa</span></li>
    </ul>

    <!-- ==================== CEK BERKAS ==================== -->
    <?php if ($jumlahSurat > 0): ?>
    <section class="mm-wadah ly-cek" id="cek-berkas" data-cek aria-labelledby="judul-cek">
        <div class="ly-cek__bingkai">
            <div class="ly-cek__kepala">
                <h2 class="dt-h2" id="judul-cek" data-split>Cari surat &amp; siapkan berkas</h2>
                <p class="dt-lead" data-naik>Ketik nama surat di kolom pencarian, pilih suratnya, lalu klik kotak di samping setiap syarat untuk menandai berkas yang sudah ada.</p>
            </div>

            <div class="mb-6 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                <label for="ly-cari-surat" class="sr-only">Cari nama surat</label>
                <div class="relative flex-1">
                    <svg class="w-5 h-5 text-[#2E7D4F] absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2"/></svg>
                    <input
                        type="search"
                        id="ly-cari-surat"
                        placeholder="Ketik nama surat yang dicari (contoh: Domisili, Usaha, SKTM)..."
                        class="w-full min-h-[52px] pl-12 pr-4 py-3 rounded-2xl bg-[#FBFDF7] border-2 border-[#14301F]/20 text-[#14301F] text-base font-medium placeholder:text-[#4F6356] focus:outline-none focus:border-[#2E7D4F]"
                    >
                </div>
                <button type="button" id="ly-reset-cari" class="hidden min-h-[52px] px-5 rounded-2xl border-2 border-[#14301F]/20 bg-white text-[#14301F] font-semibold text-base hover:bg-[#F2F6EA]">
                    Tampilkan Semua
                </button>
            </div>
            <p id="ly-cari-kosong" class="hidden mb-4 p-4 rounded-2xl bg-[#FFF8E6] border border-[#E0A526]/40 text-[#14301F] text-base font-medium">
                Surat yang Anda cari belum ada di daftar. Silakan tekan tombol <strong>Tanya petugas</strong> di bawah untuk bertanya langsung ke kantor desa.
            </p>

            <div class="ly-cek__grid">
                <div class="ly-tabs" role="tablist" aria-label="Jenis surat">
                    <?php foreach ($daftarLayanan as $i => $l): ?>
                    <button type="button" class="ly-tab <?= $i === 0 ? 'is-aktif' : '' ?>" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" data-cek-tab="<?= $i ?>" data-nama-surat="<?= e(mb_strtolower($l['nama'])) ?>" style="min-height: 54px; font-size: 1rem;">
                        <span><?= e($l['nama']) ?></span>
                        <small><?= $l['jumlah'] ?> berkas</small>
                    </button>
                    <?php endforeach; ?>
                </div>

                <div class="ly-panel-wadah">
                    <?php foreach ($daftarLayanan as $i => $l): ?>
                    <section class="ly-panel <?= $i === 0 ? 'is-aktif' : '' ?>" data-cek-panel="<?= $i ?>" data-nama="<?= e($l['nama']) ?>" role="tabpanel">
                        <header class="ly-panel__kepala">
                            <h3><?= e($l['nama']) ?></h3>
                            <div class="ly-cincin" data-cek-cincin data-total="<?= $l['jumlah'] ?>">
                                <svg viewBox="0 0 64 64" aria-hidden="true">
                                    <circle cx="32" cy="32" r="26" fill="none" stroke="rgba(20,48,31,.12)" stroke-width="6"/>
                                    <circle class="ly-cincin__isi" cx="32" cy="32" r="26" fill="none" stroke="#2E7D4F" stroke-width="6" stroke-linecap="round" stroke-dasharray="163.4" stroke-dashoffset="163.4" transform="rotate(-90 32 32)"/>
                                </svg>
                                <b data-cek-hitung>0/<?= $l['jumlah'] ?></b>
                            </div>
                        </header>

                        <ul class="ly-syarat">
                            <?php foreach ($l['syarat'] as $k => $s): ?>
                            <li>
                                <label>
                                    <input type="checkbox" data-cek-kotak>
                                    <span class="ly-kotak" aria-hidden="true"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10.5l4 4 8-9"/></svg></span>
                                    <span class="ly-syarat__teks"><?= e($s) ?></span>
                                </label>
                            </li>
                            <?php endforeach; ?>
                        </ul>

                        <p class="ly-selesai">Berkas lengkap. Silakan lanjutkan pengajuan lewat formulir online di bawah atau bawa berkas ke kantor desa.</p>

                        <div style="margin-top: 1.15rem; padding: 1rem 1.15rem; border-radius: 16px; background-color: #F2F6EA; border: 1px solid rgba(20,48,31,.14);">
                            <p style="margin: 0; font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #2E7D4F;">Langkah Lanjutan Setelah Syarat Lengkap</p>
                            <ol style="margin: .45rem 0 0; padding-left: 1.15rem; font-size: .88rem; line-height: 1.6; color: #374151;">
                                <li>Isi formulir <strong>Ajukan Surat Online</strong> di bawah agar petugas langsung memproses permohonan Anda, atau datang langsung ke <?= e($alamat) ?> (<?= e($jamLayanan) ?>).</li>
                                <li>Tunjukkan berkas asli saat pengambilan surat di loket kantor desa (<?= e($l['biaya']) ?>).</li>
                            </ol>
                        </div>

                        <dl class="ly-meta">
                            <div><dt>Lama proses</dt><dd><?= e($l['durasi']) ?></dd></div>
                            <div><dt>Biaya</dt><dd><?= e($l['biaya']) ?></dd></div>
                        </dl>

                        <div class="ly-aksi">
                            <a href="#ajukan-surat" data-gulir-ke="#ajukan-surat" class="mm-btn mm-btn--gelap" data-pilih-surat="<?= e($l['nama']) ?>">
                                Ajukan surat ini online
                            </a>
                            <button type="button" class="mm-btn mm-btn--garis" data-cek-salin>
                                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
                                Salin daftar berkas
                            </button>
                            <a class="mm-btn mm-btn--garis" data-cek-wa data-wa-nomor="<?= e($nomorWa) ?>" href="<?= e($urlWa !== '' ? $urlWa : 'https://wa.me/') ?>" target="_blank" rel="noopener noreferrer">
                                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1.4-4.2A8 8 0 1 1 8.4 18.6z"/></svg>
                                Kirim lewat WhatsApp
                            </a>
                        </div>
                    </section>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ==================== AJUKAN SURAT ONLINE ==================== -->
    <section class="mm-wadah" id="ajukan-surat" aria-labelledby="judul-ajukan" style="margin-top: 2.5rem; margin-bottom: 2.5rem;">
        <style>
        .ly-ajukan-box { background: #FFFFFF; border: 1.5px solid rgba(20,48,31,.16); border-radius: 28px; padding: clamp(1.5rem, 3.5vw, 2.5rem); box-shadow: 0 18px 40px -28px rgba(20,48,31,.25); }
        .ly-ajukan-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1rem; margin-top: 1.25rem; }
        @media (min-width: 768px) { .ly-ajukan-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .ly-ajukan-full { grid-column: 1 / -1; }
        .ly-ajukan-label { display: block; font-size: .82rem; font-weight: 700; color: #171717; margin-bottom: .35rem; }
        .ly-ajukan-input { width: 100%; padding: .78rem 1rem; border-radius: 12px; border: 1.5px solid rgba(20,48,31,.2); background: #FBFCF7; color: #171717; font-size: .95rem; font-family: inherit; }
        .ly-ajukan-input:focus { outline: none; border-color: #2E7D4F; background: #FFFFFF; }
        </style>
        <div class="ly-ajukan-box">
            <div style="max-width: 62ch;">
                <p class="dt-kecil" style="margin-bottom: .4rem;">Pengajuan Online</p>
                <h2 class="dt-h2" id="judul-ajukan">Ajukan Surat Melalui Website</h2>
                <p class="dt-lead" style="margin-top: .5rem;">Isi data di bawah untuk mendaftarkan permohonan surat. Petugas desa akan menerima pengajuan Anda di sistem dan menghubungi via WhatsApp saat surat siap diambil.</p>
            </div>

            <?php if ($diajukan): ?>
            <div role="status" style="margin-top: 1.25rem; padding: 1rem 1.25rem; border-radius: 16px; background-color: #ECFDF5; border: 1.5px solid #2E7D4F; color: #14532D; font-size: .95rem; font-weight: 600;">
                Permohonan surat Anda berhasil dikirim ke petugas desa. Silakan siapkan berkas asli sesuai daftar syarat untuk verifikasi saat pengambilan di kantor desa.
            </div>
            <?php endif; ?>

            <?php if ($galat): ?>
            <div role="alert" style="margin-top: 1.25rem; padding: 1rem 1.25rem; border-radius: 16px; background-color: #FEF2F2; border: 1.5px solid #DC2626; color: #991B1B; font-size: .95rem; font-weight: 600;">
                <?= e($galat) ?>
            </div>
            <?php endif; ?>

            <form action="<?= url('/layanan/ajukan') ?>" method="post" class="ly-ajukan-grid">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <div style="position:absolute;left:-9999px;opacity:0"><input type="text" name="jebakan" tabindex="-1" autocomplete="off"></div>

                <div class="ly-ajukan-full">
                    <label for="aj-jenis" class="ly-ajukan-label">Jenis Surat yang Diajukan</label>
                    <select id="aj-jenis" name="jenis_surat" required class="ly-ajukan-input">
                        <option value="">-- Pilih jenis surat --</option>
                        <?php foreach ($daftarLayanan as $l): $sel = (($lama['jenisSurat'] ?? '') === $l['nama']) ? ' selected' : ''; ?>
                        <option value="<?= e($l['nama']) ?>"<?= $sel ?>><?= e($l['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="aj-nama" class="ly-ajukan-label">Nama Lengkap Pemohon</label>
                    <input id="aj-nama" type="text" name="nama" required value="<?= e($lama['nama'] ?? '') ?>" placeholder="Sesuai KTP" class="ly-ajukan-input">
                </div>

                <div>
                    <label for="aj-nik" class="ly-ajukan-label">NIK (Opsional)</label>
                    <input id="aj-nik" type="text" name="nik" maxlength="20" value="<?= e($lama['nik'] ?? '') ?>" placeholder="16 digit NIK" class="ly-ajukan-input">
                </div>

                <div>
                    <label for="aj-telp" class="ly-ajukan-label">Nomor WhatsApp / Telepon Aktif</label>
                    <input id="aj-telp" type="tel" name="telepon" required value="<?= e($lama['telepon'] ?? '') ?>" placeholder="Contoh: 0812xxxxxxxx" class="ly-ajukan-input">
                </div>

                <div>
                    <label for="aj-rt" class="ly-ajukan-label">Alamat / Kampung &amp; RT/RW</label>
                    <input id="aj-rt" type="text" name="alamat_rt" value="<?= e($lama['alamatRt'] ?? '') ?>" placeholder="Contoh: Kp. Bebulak RT 003/RW 003" class="ly-ajukan-input">
                </div>

                <div class="ly-ajukan-full">
                    <label for="aj-keperluan" class="ly-ajukan-label">Keperluan Surat</label>
                    <textarea id="aj-keperluan" name="keperluan" rows="3" required placeholder="Jelaskan singkat keperluan surat (contoh: syarat melamar kerja / pengajuan rekening / izin usaha)" class="ly-ajukan-input"><?= e($lama['keperluan'] ?? '') ?></textarea>
                </div>

                <div class="ly-ajukan-full" style="margin-top: .25rem;">
                    <button type="submit" class="mm-btn mm-btn--gelap" data-magnet>Kirim Pengajuan Surat</button>
                </div>
            </form>
        </div>
    </section>

    <!-- ==================== PERJALANAN SURAT (gulir mengikuti kertas) ==================== -->
    <section class="sj" id="perjalanan" data-surat aria-label="Perjalanan sebuah surat">
        <div class="sj__stick">
            <div class="mm-wadah sj__grid">
                <div class="sj__teks">
                    <h2 class="dt-h2" data-split>Perjalanan sebuah surat</h2>
                    <div class="sj__panel-wadah">
                        <article class="sj__panel is-aktif" data-sj-panel>
                            <span class="hr__waktu">Langkah pertama</span>
                            <h3>Kumpulkan berkas di rumah</h3>
                            <p>Siapkan berkas sesuai daftar syarat jenis surat yang kamu pilih di atas.</p>
                        </article>
                        <article class="sj__panel" data-sj-panel>
                            <span class="hr__waktu">Langkah kedua</span>
                            <h3>Mampir ke RT dan RW</h3>
                            <p>Beberapa surat meminta surat pengantar RT/RW. Cek daftar syaratnya supaya tidak perlu bolak-balik.</p>
                        </article>
                        <article class="sj__panel" data-sj-panel>
                            <span class="hr__waktu">Langkah ketiga</span>
                            <h3>Datang ke kantor desa</h3>
                            <p><?= e($alamat) ?>. Jam layanan: <?= e($jamLayanan) ?>.</p>
                        </article>
                        <article class="sj__panel" data-sj-panel>
                            <span class="hr__waktu">Selesai</span>
                            <h3>Berkas diperiksa, surat diproses</h3>
                            <p>Lama proses dan biaya tertera di setiap jenis surat, dan bisa berbeda tiap hari.</p>
                        </article>
                    </div>
                    <div class="sj__titik" aria-hidden="true"><i class="is-aktif"></i><i></i><i></i><i></i></div>
                </div>

                <div class="sj__peta">
                    <?php require APP_ROOT . '/app/views/partials/perjalanan-surat.php'; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== TANYA ==================== -->
    <section class="mm-wadah ly-tanya">
        <div class="ly-tanya__kotak" data-naik>
            <h2 class="dt-h2">Masih ragu soal berkasnya?</h2>
            <p class="mm-p">Tulis pertanyaanmu untuk petugas desa. Konfirmasi dulu supaya tidak bolak-balik ke kantor.</p>
            <div class="ly-tanya__aksi">
                <button type="button" class="mm-btn mm-btn--terang" onclick="openContactModal()" data-magnet>Tanya petugas</button>
                <?php if ($urlWa !== ''): ?>
                <a class="mm-btn mm-btn--kaca" href="<?= e($urlWa) ?>" target="_blank" rel="noopener noreferrer" data-magnet>WhatsApp kantor desa</a>
                <?php else: ?>
                <a class="mm-btn mm-btn--kaca" href="<?= url('/kontak') ?>" data-magnet>Halaman kontak</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('ly-cari-surat');
    var resetBtn = document.getElementById('ly-reset-cari');
    var kosongMsg = document.getElementById('ly-cari-kosong');
    var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-cek-tab]'));
    var panels = Array.prototype.slice.call(document.querySelectorAll('[data-cek-panel]'));
    if (!input || !tabs.length) return;

    function saringSurat() {
        var q = input.value.trim().toLowerCase();
        if (resetBtn) resetBtn.classList.toggle('hidden', q === '');
        var cocokPertama = null;
        var jumlahCocok = 0;

        tabs.forEach(function (tab) {
            var idx = tab.getAttribute('data-cek-tab');
            var nama = tab.getAttribute('data-nama-surat') || '';
            var panel = panels.find(function (p) { return p.getAttribute('data-cek-panel') === idx; });
            var isiPanel = panel ? panel.textContent.toLowerCase() : '';
            var cocok = !q || nama.indexOf(q) !== -1 || isiPanel.indexOf(q) !== -1;

            tab.style.display = cocok ? '' : 'none';
            if (cocok) {
                jumlahCocok++;
                if (!cocokPertama) cocokPertama = tab;
            }
        });

        if (kosongMsg) kosongMsg.classList.toggle('hidden', jumlahCocok > 0);
        if (cocokPertama) {
            var aktifSekarang = tabs.find(function (t) { return t.classList.contains('is-aktif') && t.style.display !== 'none'; });
            if (!aktifSekarang) cocokPertama.click();
        }
    }

    input.addEventListener('input', saringSurat);
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            input.value = '';
            saringSurat();
            input.focus();
        });
    }

    var selectSurat = document.getElementById('aj-jenis');
    document.querySelectorAll('[data-pilih-surat]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (selectSurat) {
                selectSurat.value = btn.getAttribute('data-pilih-surat') || '';
            }
        });
    });
});
</script>