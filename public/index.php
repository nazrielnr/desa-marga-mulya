<?php
declare(strict_types=1);

/**
 * Pengendali depan situs publik.
 * Semua permintaan diarahkan ke sini lewat .htaccess atau router bawaan PHP.
 */

require __DIR__ . '/../app/bootstrap.php';

$jalurMentah = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basis = base_url();
if ($basis !== '' && str_starts_with($jalurMentah, $basis)) {
    $jalurMentah = substr($jalurMentah, strlen($basis));
}
$jalur = '/' . trim($jalurMentah, '/');
$metode = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if (preg_match('#^/berkas/(\d+)$#', $jalur, $mb)) {
    sajikan_berkas((int) $mb[1]);
}

// Aset statis: disajikan PHP bila server belum menanganinya sendiri.
if (str_starts_with($jalur, '/assets/') || str_starts_with($jalur, '/uploads/')) {
    if (sajikan_aset($jalur)) {
        exit;
    }
    http_response_code(404);
    exit('Aset tidak ditemukan.');
}

if (str_starts_with($jalur, '/admin')) {
    // Perubahan dari CMS harus langsung terlihat di halaman publik.
    if ($metode !== 'GET') {
        register_shutdown_function('cache_halaman_bersihkan');
    }
    require APP_ROOT . '/app/admin/router.php';
    exit;
}

// -------------------------------------------------------------- cache halaman
// Pengunjung anonim (tanpa cookie) pada halaman publik dilayani dari berkas
// cache selama 5 menit. Lewati bila ada query selain paginasi/saringan.
$bolehCache = $metode === 'GET'
    && !isset($_COOKIE[session_name()])
    && !isset($_GET['terkirim'])
    && array_diff(array_keys($_GET), ['halaman', 'kategori']) === [];
if ($bolehCache) {
    $kunciCache = hash('sha256', $jalur . '?' . ($_SERVER['QUERY_STRING'] ?? ''));
    $berkasCache = cache_halaman_dir() . '/' . $kunciCache . '.html';
    $kirimCache = static function (string $html) {
        $etag = '"' . md5($html) . '"';
        header('Content-Type: text/html; charset=UTF-8');
        header('Cache-Control: public, max-age=60, s-maxage=300, stale-while-revalidate=600');
        header('ETag: ' . $etag);
        if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
            http_response_code(304);
            return;
        }
        echo $html;
    };
    if (is_file($berkasCache) && time() - filemtime($berkasCache) < 300) {
        $kirimCache((string) file_get_contents($berkasCache));
        exit;
    }
    header('Cache-Control: public, max-age=60, s-maxage=300, stale-while-revalidate=600');
    ob_start(static function (string $html) use ($berkasCache) {
        if (http_response_code() !== 200 || $html === '') {
            return $html;
        }
        $dir = dirname($berkasCache);
        if (!is_dir($dir)) {
            @mkdir($dir, 0700, true);
        }
        @file_put_contents($berkasCache . '.tmp', $html, LOCK_EX);
        @rename($berkasCache . '.tmp', $berkasCache);
        return $html;
    });
}

/** Menampilkan view publik dengan kerangka halaman. */
function tampilkan(string $view, array $data = [], int $status = 200, array $meta = []): void
{
    http_response_code($status);
    $data['meta'] = $meta;
    $data['view'] = $view;
    extract($data, EXTR_SKIP);
    require APP_ROOT . '/app/views/layout.php';
}

switch (true) {
    case $jalur === '/':
        tampilkan('beranda', [
            'judul'    => 'Beranda',
            'wilayahDesa' => statistik_grup('wilayah'),
            'penduduk' => statistik_grup('penduduk'),
            'pekerjaan'=> statistik_grup('pekerjaan'),
            'potensi'  => semua_potensi(),
            'kabar'    => semua_berita(8),
            'agenda'   => agenda_mendatang(4),
            'galeri'   => array_slice(semua_galeri(), 0, 8),
            'kartu'    => semua_kartu(),
        ], 200, ['deskripsi' => 'Situs resmi Desa Marga Mulya, Kecamatan Marga Sekampung, Lampung Timur. Data desa, layanan surat, kabar, dan potensi warga.']);
        break;

    case $jalur === '/profil':
        tampilkan('profil', [
            'judul'     => 'Profil Desa',
            'sejarah'   => halaman_slug('sejarah'),
            'aparatur'  => semua_aparatur(),
            'fasilitas' => statistik_grup('fasilitas'),
            'agenda'    => agenda_mendatang(4),
        ], 200, ['deskripsi' => 'Sejarah, visi dan misi, batas wilayah, peta fasilitas, serta susunan pemerintahan Desa Marga Mulya.']);
        break;

    case $jalur === '/informasi':
        tampilkan('informasi', [
            'judul'     => 'Informasi Desa',
            'statistik' => statistik_semua(),
            'agenda'    => semua_agenda(),
        ], 200, ['deskripsi' => 'Data kependudukan, pendidikan, kesehatan, pertanian, ekonomi, dan infrastruktur Desa Marga Mulya tahun 2026.']);
        break;

    case $jalur === '/layanan':
        tampilkan('layanan', [
            'judul'   => 'Layanan Surat',
            'layanan' => db()->query('SELECT * FROM layanan ORDER BY urutan ASC, id ASC')->fetchAll(),
            'galat'   => $_SESSION['layanan_galat'] ?? null,
            'lama'    => $_SESSION['layanan_lama'] ?? [],
        ], 200, ['deskripsi' => 'Persyaratan, pengajuan online, dan alur pengurusan surat di kantor Desa Marga Mulya.']);
        unset($_SESSION['layanan_galat'], $_SESSION['layanan_lama']);
        break;

    case $jalur === '/layanan/ajukan' && $metode === 'POST':
        if (!csrf_valid($_POST['csrf'] ?? null)) {
            $_SESSION['layanan_galat'] = 'Sesi kedaluwarsa. Muat ulang halaman lalu kirim lagi.';
            redirect('/layanan#ajukan-surat');
        }
        if (trim((string) ($_POST['jebakan'] ?? '')) !== '') {
            redirect('/layanan#ajukan-surat');
        }
        $jenisSurat = trim((string) ($_POST['jenis_surat'] ?? ''));
        $nama       = trim((string) ($_POST['nama'] ?? ''));
        $nik        = trim((string) ($_POST['nik'] ?? ''));
        $telepon    = trim((string) ($_POST['telepon'] ?? ''));
        $alamatRt   = trim((string) ($_POST['alamat_rt'] ?? ''));
        $keperluan  = trim((string) ($_POST['keperluan'] ?? ''));

        $galat = [];
        if ($jenisSurat === '') {
            $galat[] = 'Pilih jenis surat yang ingin diajukan.';
        }
        if (mb_strlen($nama) < 3) {
            $galat[] = 'Nama lengkap minimal 3 huruf.';
        }
        if (mb_strlen(preg_replace('/\D+/', '', $telepon)) < 8) {
            $galat[] = 'Isi nomor telepon / WhatsApp yang aktif.';
        }
        if (mb_strlen($keperluan) < 8) {
            $galat[] = 'Isi keperluan surat minimal 8 huruf.';
        }
        if ($galat !== []) {
            $_SESSION['layanan_galat'] = implode(' ', $galat);
            $_SESSION['layanan_lama'] = compact('jenisSurat', 'nama', 'nik', 'telepon', 'alamatRt', 'keperluan');
            redirect('/layanan#ajukan-surat');
        }
        $subjek = 'Pengajuan Surat: ' . $jenisSurat;
        $isi = "Jenis Surat: {$jenisSurat}\n"
            . "Nama Pemohon: {$nama}\n"
            . ($nik !== '' ? "NIK: {$nik}\n" : '')
            . "No. WhatsApp/Telp: {$telepon}\n"
            . ($alamatRt !== '' ? "Alamat / RT-RW: {$alamatRt}\n" : '')
            . "Keperluan: {$keperluan}";
        $stmt = db()->prepare('INSERT INTO pesan (nama, email, telepon, subjek, isi) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$nama, '', $telepon, $subjek, $isi]);
        redirect('/layanan?diajukan=1#ajukan-surat');
        break;

    case $jalur === '/kabar':
        $kategori = isset($_GET['kategori']) && $_GET['kategori'] !== '' ? (string) $_GET['kategori'] : null;
        $halaman = max(1, (int) ($_GET['halaman'] ?? 1));
        $perHalaman = 6;
        $total = hitung_berita($kategori);
        $daftar = semua_berita($perHalaman, ($halaman - 1) * $perHalaman, $kategori);
        $kategoriAda = db()->query("SELECT kategori, COUNT(*) AS jumlah FROM berita WHERE status = 'terbit' GROUP BY kategori ORDER BY jumlah DESC")->fetchAll();
        tampilkan('kabar', [
            'judul'       => 'Kabar Desa',
            'daftar'      => $daftar,
            'kategori'    => $kategori,
            'kategoriAda' => $kategoriAda,
            'halaman'     => $halaman,
            'totalHalaman'=> max(1, (int) ceil($total / $perHalaman)),
            'total'       => $total,
        ], 200, ['deskripsi' => 'Kabar, kegiatan, dan pengumuman terbaru dari Desa Marga Mulya.']);
        break;

    case (bool) preg_match('#^/kabar/([a-z0-9\-]+)$#', $jalur, $m):
        $berita = berita_slug($m[1]);
        if ($berita === null) {
            tampilkan('404', ['judul' => 'Kabar tidak ditemukan'], 404);
            break;
        }
        tampilkan('kabar-detail', [
            'judul'   => $berita['judul'],
            'berita'  => $berita,
            'lainnya' => berita_sekitar($berita, 3),
        ], 200, ['deskripsi' => $berita['ringkasan'], 'gambar' => $berita['gambar']]);
        break;

    case $jalur === '/potensi':
        tampilkan('potensi', [
            'judul'   => 'Potensi dan UMKM',
            'potensi' => semua_potensi(),
            'umkm'    => semua_umkm(),
        ], 200, ['deskripsi' => 'Pertanian, perkebunan, kerajinan, dan usaha warga Desa Marga Mulya.']);
        break;

    case $jalur === '/galeri':
        tampilkan('galeri', [
            'judul'  => 'Galeri',
            'galeri' => semua_galeri(),
        ], 200, ['deskripsi' => 'Dokumentasi kegiatan dan keseharian warga Desa Marga Mulya.']);
        break;

    case $jalur === '/kontak':
        tampilkan('kontak', [
            'judul' => 'Kontak',
            'galat' => $_SESSION['kontak_galat'] ?? null,
            'lama'  => $_SESSION['kontak_lama'] ?? [],
        ], 200, ['deskripsi' => 'Alamat, jam layanan, dan formulir pesan untuk Pemerintah Desa Marga Mulya.']);
        unset($_SESSION['kontak_galat'], $_SESSION['kontak_lama']);
        break;

    case $jalur === '/kontak/kirim' && $metode === 'POST':
        if (!csrf_valid($_POST['csrf'] ?? null)) {
            $_SESSION['kontak_galat'] = 'Sesi kedaluwarsa. Muat ulang halaman lalu kirim lagi.';
            redirect('/kontak');
        }
        if (trim((string) ($_POST['jebakan'] ?? '')) !== '') {
            redirect('/kontak');
        }
        $nama   = trim((string) ($_POST['nama'] ?? ''));
        $email  = trim((string) ($_POST['email'] ?? ''));
        $telepon= trim((string) ($_POST['telepon'] ?? ''));
        $subjek = trim((string) ($_POST['subjek'] ?? ''));
        $isi    = trim((string) ($_POST['isi'] ?? ''));

        $galat = [];
        if (mb_strlen($nama) < 3) {
            $galat[] = 'Nama minimal 3 huruf.';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $galat[] = 'Alamat surel tidak valid.';
        }
        if ($email === '' && $telepon === '') {
            $galat[] = 'Isi surel atau nomor telepon agar kami bisa membalas.';
        }
        if (mb_strlen($subjek) < 4) {
            $galat[] = 'Subjek minimal 4 huruf.';
        }
        if (mb_strlen($isi) < 20) {
            $galat[] = 'Isi pesan minimal 20 huruf.';
        }
        if ($galat !== []) {
            $_SESSION['kontak_galat'] = implode(' ', $galat);
            $_SESSION['kontak_lama'] = compact('nama', 'email', 'telepon', 'subjek', 'isi');
            redirect('/kontak');
        }
        $stmt = db()->prepare('INSERT INTO pesan (nama, email, telepon, subjek, isi) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$nama, $email, $telepon, $subjek, $isi]);
        redirect('/kontak?terkirim=1');
        break;

    default:
        tampilkan('404', ['judul' => 'Halaman tidak ditemukan'], 404);
}
