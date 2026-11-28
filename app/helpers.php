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

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf'];
}

function csrf_valid(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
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

/** Teks ringkas sumber foto untuk label pojok kanan bawah. */
function foto_sumber(?string $jalur, string $kreditDb = ''): string
{
    $info = foto_info($jalur);
    if ($info['sumber_tampil'] !== '') {
        return 'Sumber: ' . $info['sumber_tampil'];
    }
    $k = trim($kreditDb);
    if ($k === '') {
        return '';
    }
    $k = (string) preg_replace('/^(Foto ilustrasi|Foto peristiwa|Foto):\s*/i', '', $k);
    $k = (string) preg_replace('/,\s*CC\s+BY[^,]*$/i', '', $k);
    return $k !== '' ? 'Sumber: ' . $k : '';
}

/** Merender badge kecil sumber foto di pojok kanan bawah bingkai foto. */
function foto_sumber_badge(?string $jalur, string $kreditDb = '', string $kelas = ''): string
{
    $teks = foto_sumber($jalur, $kreditDb);
    if ($teks === '') {
        return '';
    }
    $cls = 'mm-sumber-foto' . ($kelas !== '' ? ' ' . $kelas : '');
    return '<span class="' . e($cls) . '">' . e($teks) . '</span>';
}
