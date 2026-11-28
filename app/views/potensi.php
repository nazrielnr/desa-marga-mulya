<?php
/** @var array $potensi, $umkm */

// ---------- Direktori usaha ----------
$jenisDari = static function (string $kategori): string {
    $n = mb_strtolower($kategori);
    foreach (['tani' => ['tani', 'pertanian', 'bumi', 'ternak', 'ikan', 'perikanan', 'beras', 'jagung'],
              'makanan' => ['makan', 'kuliner', 'olahan', 'kue', 'warung'],
              'kerajinan' => ['kerajinan', 'anyam', 'kriya', 'fashion', 'jahit', 'konveksi'],
              'minuman' => ['minum', 'kopi', 'teh', 'jamu'],
              'jasa' => ['jasa', 'bengkel', 'servis']] as $jenis => $kata) {
        foreach ($kata as $k) {
            if (str_contains($n, $k)) {
                return $jenis;
            }
        }
    }
    return 'umum';
};
$warnaJenis = ['tani' => '#E7F1CF', 'makanan' => '#FBE2CC', 'kerajinan' => '#F1E3C7', 'minuman' => '#FBEFC8', 'jasa' => '#DCE6EC', 'umum' => '#E1EED6'];
$palet = ['#E5774A', '#2B8A96', '#E0A526', '#6E9A3C', '#C25B7A', '#5C7380'];
$namaBaris = static function (string $nama): array {
    $b = explode("\n", wordwrap($nama, 17, "\n", true));
    $atas = $b[0] ?? '';
    $bawah = $b[1] ?? '';
    if (count($b) > 2) {
        $bawah = rtrim($bawah) . '...';
    }
    return [$atas, $bawah];
};

$nomorDesa = preg_replace('/[^0-9]/', '', (string) pengaturan('whatsapp', ''));
$daftarUmkm = [];
foreach ($umkm as $i => $u) {
    $nomor = preg_replace('/[^0-9]/', '', trim((string) ($u['kontak'] !== '' ? $u['kontak'] : $nomorDesa)));
    if (str_starts_with($nomor, '0')) {
        $nomor = '62' . substr($nomor, 1);
    }
    $teks = 'Halo ' . $u['nama'] . ', saya melihat usaha Anda di situs Desa Marga Mulya.';
    $punya = $nomor !== '';
    $jenis = $jenisDari((string) $u['kategori']);
    $daftarUmkm[] = [
        'id'        => $i + 1,
        'nama'      => $u['nama'],
        'pemilik'   => $u['pemilik'],
        'kategori'  => $u['kategori'],
        'kunci'     => mb_strtolower($u['kategori']),
        'jenis'     => $jenis,
        'warna'     => $warnaJenis[$jenis],
        'deskripsi' => $u['deskripsi'],
        'harga'     => $u['harga'],
        'alamat'    => $u['alamat'],
        'gambar'    => (string) $u['gambar'],
        'unggulan'  => (int) $u['unggulan'],
        'url'       => $punya ? 'https://wa.me/' . $nomor . '?text=' . urlencode($teks) : url('/kontak'),
        'luar'      => $punya,
        'aksi'      => $punya ? 'Hubungi lewat WhatsApp' : 'Tanya lewat kontak desa',
    ];
}
$kategoriUmkm = array_values(array_unique(array_filter(array_column($umkm, 'kategori'))));
$kategoriKunci = array_map('mb_strtolower', $kategoriUmkm);
$jumlahUsaha = count($daftarUmkm);

// Lapak di pasar: satu lapak per usaha (maksimal 8), sisanya lapak kosong sebagai ajakan mendaftar.
$slot = [];
foreach (array_slice($daftarUmkm, 0, 8) as $i => $u) {
    $slot[] = [
        'id'     => $u['id'],
        'jenis'  => $u['jenis'],
        'warna'  => $palet[$i % 6],
        'tautan' => '#usaha-' . $u['id'],
        'label'  => $u['nama'] . ', ' . $u['kategori'],
        'baris'  => $namaBaris($u['nama']),
    ];
}
$terisi = count($slot);
for ($k = $terisi; $k < max(5, $terisi + 2); $k++) {
    $slot[] = [
        'id'     => 0,
        'jenis'  => 'kosong',
        'warna'  => '#9AA9B0',
        'tautan' => url('/kontak'),
        'label'  => 'Lapak kosong. Hubungi kantor desa untuk menampilkan usahamu',
        'baris'  => ['Lapak kosong', 'Buka lapakmu'],
    ];
}
$jumlahLapak = count($slot);
$lebarDunia = $jumlahLapak * 470 + 700;
?>

<style>
body.hal-potensi {
  background-image: linear-gradient(180deg, rgba(242,246,234,0.87), rgba(242,246,234,0.96)), url('<?= e(url('assets/foto/bgumkm.jpeg')) ?>');
  background-size: cover;
  background-attachment: fixed;
  background-position: center;
}
[data-usaha].is-sembunyi { display: none !important; }
</style>
<div class="pt">

    <!-- ==================== USAHA WARGA (LANGSUNG DI ATAS, TAMPIL BANYAK) ==================== -->
    <section class="mm-wadah us pt-4 sm:pt-8" id="usaha" aria-labelledby="judul-usaha">
        <?php require APP_ROOT . '/app/views/partials/usaha-art.php'; ?>

        <div class="us-kepala">
            <div style="flex: 1 1 560px; max-width: 100%;">
                <p class="dt-kecil" data-naik>Usaha warga</p>
                <h1 class="dt-judul" id="judul-usaha" data-split>Usaha Warga Desa.</h1>
                <p class="dt-pengantar text-base sm:text-lg" style="max-width: min(100%, 72ch);" data-naik>Mengeksplor lebih dalam usaha lokal Desa Marga Mulya yang belum banyak dikenal, agar produk warga makin mudah ditemukan dan langsung terhubung dengan pembeli.</p>
            </div>
            <?php if (count($kategoriUmkm) > 1): ?>
            <div class="pt-filter" role="group" aria-label="Saring usaha menurut kategori" data-naik>
                <button type="button" class="mm-chip is-aktif min-h-[44px] text-sm sm:text-base" data-filter="semua">Semua</button>
                <?php foreach ($kategoriUmkm as $i => $kat): ?>
                <button type="button" class="mm-chip min-h-[44px] text-sm sm:text-base" data-filter="<?= e($kategoriKunci[$i]) ?>"><?= e($kat) ?></button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($jumlahUsaha > 0): ?>
        <div class="mb-6" data-naik>
            <label for="umkm-cari" class="sr-only">Cari usaha warga</label>
            <input
                type="search"
                id="umkm-cari"
                placeholder="Ketik nama usaha, produk, atau pemilik..."
                class="w-full min-h-[50px] px-5 py-3 rounded-2xl bg-[#FBFDF7] border-2 border-[#14301F]/20 text-[#14301F] text-base font-medium placeholder:text-[#4F6356] focus:outline-none focus:border-[#2E7D4F]"
            >
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" data-filter-daftar>
            <?php foreach ($daftarUmkm as $i => $u): ?>
            <article
                class="rounded-3xl border border-[#14301F]/12 overflow-hidden flex flex-col justify-between transition-transform duration-300 hover:-translate-y-1 shadow-sm"
                id="usaha-<?= $u['id'] ?>"
                data-usaha
                data-kategori="<?= e($u['kunci']) ?>"
                data-cari="<?= e(mb_strtolower($u['nama'] . ' ' . $u['pemilik'] . ' ' . $u['kategori'] . ' ' . $u['deskripsi'] . ' ' . $u['alamat'])) ?>"
                data-naik
                style="--d: <?= $i % 3 ?>; background: <?= e($u['warna']) ?>;"
            >
                <div>
                    <div class="aspect-[16/10] bg-white/55 relative overflow-hidden flex items-center justify-center">
                        <?php if ($u['gambar'] !== ''): ?>
                        <img src="<?= e(media($u['gambar'])) ?>" alt="<?= e($u['nama']) ?>" class="w-full h-full object-cover" loading="lazy" onerror="this.style.display='none'">
                        <?php else: ?>
                        <svg class="w-28 h-28" viewBox="0 0 240 240" aria-hidden="true"><use href="#ua-<?= e($u['jenis']) ?>"/></svg>
                        <?php endif; ?>
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#14301F] text-xs sm:text-sm font-semibold" style="color: #FFFFFF !important;">
                            <?= e($u['kategori']) ?>
                        </span>
                    </div>

                    <div class="p-5 sm:p-6 flex flex-col gap-1.5">
                        <h2 class="mm-serif text-[1.4rem] sm:text-[1.55rem] text-[#14301F] leading-snug"><?= e($u['nama']) ?></h2>
                        <p class="text-[15px] font-semibold text-[#1E5635]"><?= e($u['pemilik']) ?><?= $u['alamat'] !== '' ? ' · ' . e($u['alamat']) : '' ?></p>
                        <?php if ($u['harga'] !== ''): ?><p class="text-base font-bold text-[#14301F] mt-0.5"><?= e($u['harga']) ?></p><?php endif; ?>
                        <p class="text-[15px] text-[#22362A] leading-relaxed mt-1"><?= e($u['deskripsi']) ?></p>
                    </div>
                </div>

                <div class="p-5 pt-0">
                    <a class="mm-btn mm-btn--gelap w-full min-h-[48px] justify-center text-base" href="<?= e($u['url']) ?>"<?= $u['luar'] ? ' target="_blank" rel="noopener noreferrer"' : '' ?> data-magnet>
                        <?= e($u['aksi']) ?>
                        <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <p id="umkm-kosong" class="hidden mt-5 p-4 rounded-2xl bg-[#FFF8E6] border border-[#E0A526]/40 text-[#14301F] text-base font-medium text-center">
            Usaha yang Anda cari tidak ditemukan. Coba kata kunci lain atau pilih <strong>Semua</strong>.
        </p>
        <?php else: ?>
        <p class="mm-p text-base">Belum ada usaha yang terdaftar.</p>
        <?php endif; ?>
    </section>

    <!-- ==================== PASAR DESA (ANIMASI TETAP ADA DI BAWAH) ==================== -->
    <section class="lp" id="pasar" data-pasar style="--w: <?= $lebarDunia ?>px" aria-label="Animasi pasar desa">
        <div class="lp__stick">
            <div class="lp__kaca">
                <div class="lp__gulir" data-lp-gulir>
                    <?php require APP_ROOT . '/app/views/partials/pasar-desa.php'; ?>
                </div>
                <div class="lp__atas">
                    <h2 class="lp__judul" data-split>Lapak-lapak usaha warga</h2>
                    <p class="lp__ket">Gulir untuk berjalan menyusuri pasar. Ketuk sebuah lapak untuk melihat usahanya.</p>
                </div>
                <div class="lp__bawah" aria-hidden="true">
                    <span class="lp__hitung"><b data-lp-hitung>0</b> dari <?= $jumlahLapak ?> lapak dibuka</span>
                    <span class="lp__bar"><i data-lp-bar></i></span>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== AJAKAN MENDAFTAR ==================== -->
    <section class="us-ajak" aria-labelledby="judul-ajak">
        <div class="us-ajak__kotak">
            <div class="us-ajak__jalan" aria-hidden="true">
                <div class="us-ajak__lajur"><span>Hasil tani</span><span>Olahan</span><span>Kerajinan</span><span>Minuman</span><span>Jasa</span><span>Kuliner</span><span>Hasil tani</span><span>Olahan</span><span>Kerajinan</span><span>Minuman</span><span>Jasa</span><span>Kuliner</span></div>
            </div>
            <div class="us-ajak__isi">
                <h2 class="dt-h2" id="judul-ajak" data-split>Punya usaha di Marga Mulya?</h2>
                <p class="mm-p" data-naik>Kirim pesan ke petugas desa untuk menanyakan cara menampilkan usahamu di halaman ini. Lapak kosong di pasar tadi menunggumu.</p>
                <div class="us-ajak__aksi" data-naik>
                    <button type="button" class="mm-btn mm-btn--terang min-h-[48px] text-base" onclick="openContactModal()" data-magnet>Tulis pesan ke petugas</button>
                    <a class="mm-btn mm-btn--kaca min-h-[48px] text-base" href="<?= url('/kontak') ?>" data-magnet>Halaman kontak</a>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var inputCari = document.getElementById('umkm-cari');
    var chips = Array.prototype.slice.call(document.querySelectorAll('[data-filter]'));
    var cards = Array.prototype.slice.call(document.querySelectorAll('[data-usaha]'));
    var kosong = document.getElementById('umkm-kosong');
    var aktifKat = 'semua';
    if (!cards.length) return;

    function saringSemua() {
        var q = inputCari ? inputCari.value.trim().toLowerCase() : '';
        var tampil = 0;
        cards.forEach(function (c) {
            var kat = c.getAttribute('data-kategori') || '';
            var teks = c.getAttribute('data-cari') || '';
            var cocokKat = (aktifKat === 'semua' || kat === aktifKat);
            var cocokTeks = (!q || teks.indexOf(q) !== -1);
            var ok = cocokKat && cocokTeks;
            c.classList.toggle('is-sembunyi', !ok);
            c.style.display = ok ? '' : 'none';
            if (ok) tampil++;
        });
        if (kosong) kosong.classList.toggle('hidden', tampil > 0);
    }

    if (inputCari) inputCari.addEventListener('input', saringSemua);
    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            aktifKat = chip.getAttribute('data-filter') || 'semua';
            saringSemua();
        });
    });
});
</script>
