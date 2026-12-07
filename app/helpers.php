<?php
declare(strict_types=1);

// ------------------------------------------------------------- keluaran & URL
function e(?string $teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(): string
{
    global $config;
    if ($config['base_url'] !== '') {
        return rtrim($config['base_url'], '/');
    }
    if (PHP_SAPI === 'cli') {
        return '';
    }
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $dir = rtrim(str_replace('\\', '/', dirname($script)), '/');
    return $dir === '/' ? '' : $dir;
}

function url(string $jalur = ''): string
{
    $jalur = '/' . ltrim($jalur, '/');
    return base_url() . ($jalur === '/' ? '/' : rtrim($jalur, '/'));
}

/** Mengubah path aset relatif ("assets/img/x.svg") atau URL absolut menjadi URL siap pakai. */
function media(?string $berkas, string $fallback = 'assets/img/tanpa-gambar.svg'): string
{
    $berkas = trim((string) $berkas);
    if ($berkas === '') {
        $berkas = $fallback;
    }
    if (preg_match('#^(https?:)?//#', $berkas) || str_starts_with($berkas, 'data:')) {
        return $berkas;
    }
    if (str_starts_with($berkas, 'uploads/') || str_starts_with($berkas, 'berkas/')) {
        return url($berkas);
    }
    return url(ltrim($berkas, '/'));
}

function redirect(string $tujuan): never
{
    header('Location: ' . (preg_match('#^https?://#', $tujuan) ? $tujuan : url($tujuan)));
    exit;
}

// ----------------------------------------------------------------- pengaturan
function pengaturan(?string $kunci = null, string $bawaan = ''): array|string
{
    static $semua = null;
    if ($semua === null) {
        $semua = [];
        foreach (db()->query('SELECT kunci, nilai FROM pengaturan') as $baris) {
            $semua[$baris['kunci']] = $baris['nilai'];
        }
    }
    if ($kunci === null) {
        return $semua;
    }
    return $semua[$kunci] ?? $bawaan;
}

// -------------------------------------------------------------------- format
function angka(float|int|string $nilai, int $desimal = 0): string
{
    return number_format((float) $nilai, $desimal, ',', '.');
}

function persen(float|int|string $bagian, float|int|string $total, int $desimal = 0): string
{
    $total = (float) $total;
    if ($total <= 0) {
        return '0';
    }
    return number_format(((float) $bagian / $total) * 100, $desimal, ',', '.');
}

/** Persentase untuk nilai CSS: pemisah desimal titik, bukan koma. */
function persen_css(float|int|string $bagian, float|int|string $total, int $desimal = 1): string
{
    $total = (float) $total;
    if ($total <= 0) {
        return '0';
    }
    return number_format(((float) $bagian / $total) * 100, $desimal, '.', '');
}

function tanggal_id(string $tanggal, bool $dengan_hari = false): string
{
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $ts = strtotime($tanggal);
    if ($ts === false) {
        return $tanggal;
    }
    $teks = (int) date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    return $dengan_hari ? $hari[(int) date('w', $ts)] . ', ' . $teks : $teks;
}

function tanggal_singkat(string $tanggal): string
{
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $ts = strtotime($tanggal);
    return $ts ? (int) date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts) : $tanggal;
}

function potong(?string $teks, int $panjang = 160): string
{
    $teks = trim(strip_tags((string) $teks));
    if (mb_strlen($teks) <= $panjang) {
        return $teks;
    }
    $potong = mb_substr($teks, 0, $panjang);
    $spasi = mb_strrpos($potong, ' ');
    return rtrim($spasi !== false ? mb_substr($potong, 0, $spasi) : $potong, ' ,.;:') . '…';
}

function slugify(string $teks): string
{
    $teks = mb_strtolower(trim($teks));
    $teks = preg_replace('/[^a-z0-9]+/u', '-', $teks) ?? '';
    return trim($teks, '-') ?: 'entri';
}

// --------------------------------------------------------------------- sesi
function masuk(): bool
{
    return isset($_SESSION['pengguna']['id']);
}

function pengguna(): ?array
{
    return $_SESSION['pengguna'] ?? null;
}

function wajib_masuk(): void
{
    if (!masuk()) {
        redirect('/admin/masuk?lanjut=' . urlencode($_SERVER['REQUEST_URI'] ?? '/admin'));
    }
}

/** Token CSRF tanpa sesi (HMAC per hari) agar halaman publik tidak perlu cookie dan bisa di-cache. */
function csrf_tanpa_sesi(string $hari): string
{
    global $config;
    return hash_hmac('sha256', 'csrf|' . $hari, $config['db_pass'] . '|' . $config['db_name'] . '|' . $config['db_host']);
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return csrf_tanpa_sesi(date('Y-m-d'));
    }
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf'];
}

function csrf_valid(?string $token): bool
{
    if (!is_string($token) || $token === '') {
        return false;
    }
    if (!empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token)) {
        return true;
    }
    foreach ([date('Y-m-d'), date('Y-m-d', strtotime('-1 day'))] as $hari) {
        if (hash_equals(csrf_tanpa_sesi($hari), $token)) {
            return true;
        }
    }
    return false;
}

/** Versi aset berdasarkan waktu ubah berkas, agar cache browser aman dibuat lama. */
function aset_v(string $jalur): string
{
    return (string) (@filemtime(APP_ROOT . '/public/' . ltrim($jalur, '/')) ?: APP_VERSION);
}

// ----------------------------------------------------------------- cache halaman
function cache_halaman_dir(): string
{
    return sys_get_temp_dir() . '/desa-mm-cache';
}

function cache_halaman_bersihkan(): void
{
    foreach (glob(cache_halaman_dir() . '/*.html') ?: [] as $f) {
        @unlink($f);
    }
}

function kilat(string $pesan, string $jenis = 'sukses'): void
{
    $_SESSION['kilat'] = ['pesan' => $pesan, 'jenis' => $jenis];
}

function ambil_kilat(): ?array
{
    $k = $_SESSION['kilat'] ?? null;
    unset($_SESSION['kilat']);
    return $k;
}

// ---------------------------------------------------------------- potongan view
function bagian(string $nama, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require APP_ROOT . '/app/views/partials/' . $nama . '.php';
}

function halaman_aktif(string $awalan): string
{
    $jalur = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $jalur = preg_replace('#^' . preg_quote(base_url(), '#') . '#', '', $jalur) ?: '/';
    if ($awalan === '/') {
        return $jalur === '/' ? ' aria-current="page"' : '';
    }
    return str_starts_with($jalur, $awalan) ? ' aria-current="page"' : '';
}

/**
 * Daftar sumber unik dari sekumpulan baris statistik, untuk catatan kaki tabel.
 * Urutan mengikuti kemunculan pertama agar catatan stabil antar-render.
 */
function sumber_unik(array $baris): array
{
    $hasil = [];
    foreach ($baris as $b) {
        $s = trim((string) ($b['sumber'] ?? ''));
        if ($s !== '' && !in_array($s, $hasil, true)) {
            $hasil[] = $s;
        }
    }
    return $hasil;
}

/** Mencetak catatan kaki sumber untuk satu tabel data. */
function catatan_sumber(array $baris, string $kelas = ''): string
{
    $daftar = sumber_unik($baris);
    if ($daftar === []) {
        return '';
    }
    $isi = '<span class="sumber__label">Sumber</span>';
    foreach ($daftar as $s) {
        $isi .= '<span class="sumber__butir">' . e($s) . '</span>';
    }
    return '<p class="sumber' . ($kelas !== '' ? ' ' . $kelas : '') . '">' . $isi . '</p>';
}

/** Membaca indeks kredit foto dari public/assets/foto/manifest.json. */
function foto_manifest(): array
{
    static $peta = null;
    if ($peta === null) {
        $peta = [];
        $berkas = APP_ROOT . '/public/assets/foto/manifest.json';
        if (is_file($berkas)) {
            $baris = json_decode((string) file_get_contents($berkas), true);
            foreach (is_array($baris) ? $baris : [] as $b) {
                if (isset($b['berkas'])) {
                    $peta[(string) $b['berkas']] = $b;
                }
            }
        }
    }
    return $peta;
}

/** Informasi lengkap kredit foto untuk lightbox / rincian. */
function foto_info(?string $jalur): array
{
    $nama = basename((string) $jalur);
    $m = foto_manifest()[$nama] ?? null;
    if ($m === null) {
        return ['asli' => false, 'kredit' => '', 'lisensi' => '', 'tautan' => '', 'sumber_tampil' => ''];
    }
    $lokasi = strtolower((string) ($m['catatan_lokasi'] ?? ''));
    return [
        'asli'          => str_starts_with($lokasi, 'lokasi persis'),
        'kredit'        => (string) ($m['penulis'] ?? ''),
        'lisensi'       => (string) ($m['lisensi'] ?? ''),
        'tautan'        => (string) ($m['halaman'] ?? ''),
        'sumber_tampil' => (string) ($m['sumber_tampil'] ?? ($m['penulis'] ?? '')),
    ];
}

/** Teks ringkas sumber foto untuk label pojok kanan bawah (dinonaktifkan). */
function foto_sumber(?string $jalur, string $kreditDb = ''): string
{
    return '';
}

/** Merender badge kecil sumber foto di pojok kanan bawah bingkai foto (dinonaktifkan). */
function foto_sumber_badge(?string $jalur, string $kreditDb = '', string $kelas = ''): string
{
    return '';
}

/** Membuat tautan Tambah ke Google Calendar untuk satu item agenda. */
function agenda_google_calendar_url(array $a): string
{
    $ts = strtotime((string) ($a['tanggal'] ?? 'now'));
    $waktu = trim((string) ($a['waktu'] ?? ''));
    $dates = date('Ymd', $ts) . '/' . date('Ymd', strtotime('+1 day', $ts));
    if (preg_match('/(\d{1,2})[.:](\d{2})\s*[–\-]\s*(\d{1,2})[.:](\d{2})/', $waktu, $m)) {
        $mulai = date('Ymd', $ts) . 'T' . sprintf('%02d%02d00', (int) $m[1], (int) $m[2]);
        $selesai = date('Ymd', $ts) . 'T' . sprintf('%02d%02d00', (int) $m[3], (int) $m[4]);
        $dates = $mulai . '/' . $selesai;
    }

    $lokasi = trim((string) ($a['lokasi'] ?? ''));
    if ($lokasi !== '' && stripos($lokasi, 'Marga Mulya') === false) {
        $lokasi .= ', Desa Marga Mulya, Kec. Mauk, Kab. Tangerang';
    }
    $detail = trim((string) ($a['deskripsi'] ?? ''));
    if ($waktu !== '') {
        $detail = 'Waktu: ' . $waktu . ($detail !== '' ? "\n" . $detail : '');
    }
    return 'https://calendar.google.com/calendar/render?' . http_build_query([
        'action'   => 'TEMPLATE',
        'text'     => (string) ($a['judul'] ?? 'Agenda Desa Marga Mulya'),
        'dates'    => $dates,
        'ctz'      => 'Asia/Jakarta',
        'details'  => $detail,
        'location' => $lokasi !== '' ? $lokasi : 'Desa Marga Mulya, Kec. Mauk, Kab. Tangerang',
    ]);
}

/** Membuat tautan Google Maps untuk lokasi satu item agenda. */
function agenda_google_maps_url(array $a): string
{
    $lokasi = trim((string) ($a['lokasi'] ?? ''));
    $q = $lokasi !== '' ? $lokasi . ', Desa Marga Mulya, Mauk, Kabupaten Tangerang' : pengaturan('koordinat', '-6.0364, 106.5317');
    return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($q);
}
