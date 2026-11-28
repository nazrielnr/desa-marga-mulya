<?php
declare(strict_types=1);

/**
 * Titik masuk aplikasi: konfigurasi, koneksi basis data, dan fungsi bantu.
 * Semua halaman publik membaca data dari MySQL melalui repo.php.
 */

const APP_ROOT = __DIR__ . '/..';
const APP_VERSION = '1.0.0';

// ---------------------------------------------------------------- konfigurasi
// Variabel lingkungan dari berkas .env dipakai bila ada (lokal); di Vercel
// nilai dibaca langsung dari environment variables.
$envFile = APP_ROOT . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $baris) {
        if ($baris === '' || $baris[0] === '#' || !str_contains($baris, '=')) {
            continue;
        }
        [$k, $v] = explode('=', $baris, 2);
        $k = trim($k);
        if ($k !== '' && getenv($k) === false) {
            putenv($k . '=' . trim($v, " \t\"'"));
        }
    }
}

$configFile = APP_ROOT . '/config.local.php';
$config = [
    'db_host' => '127.0.0.1',
    'db_port' => '3306',
    'db_name' => 'desa_marga_mulya',
    'db_user' => 'desa',
    'db_pass' => 'desa',
    'base_url' => '',
    'timezone' => 'Asia/Jakarta',
];
if (is_file($configFile)) {
    $config = array_merge($config, require $configFile);
}

// Variabel lingkungan diterapkan terakhir agar menang atas config.local.php.
// Tanpa urutan ini, berkas konfigurasi lokal yang ikut terunggah akan menimpa
// kredensial basis data dari environment variables di Vercel.
foreach (['db_host' => 'DB_HOST', 'db_port' => 'DB_PORT', 'db_name' => 'DB_NAME',
          'db_user' => 'DB_USER', 'db_pass' => 'DB_PASS', 'base_url' => 'BASE_URL'] as $kunci => $env) {
    $nilai = getenv($env);
    if ($nilai !== false && $nilai !== '') {
        $config[$kunci] = $nilai;
    }
}

date_default_timezone_set($config['timezone']);
mb_internal_encoding('UTF-8');

/**
 * Sesi disimpan di tabel `sesi`, bukan di sistem berkas.
 * Di Vercel setiap permintaan bisa dilayani instance berbeda dengan /tmp sendiri,
 * sehingga sesi berbasis berkas membuat login CMS hilang di tengah jalan.
 */
final class SesiBasisData implements SessionHandlerInterface
{
    public function __construct(private PDO $pdo)
    {
    }

    public function open(string $jalur, string $nama): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        $stmt = $this->pdo->prepare('SELECT data FROM sesi WHERE id = ? AND diperbarui >= ?');
        $stmt->execute([$id, time() - (int) ini_get('session.gc_maxlifetime')]);
        $data = $stmt->fetchColumn();
        return $data === false ? '' : (string) $data;
    }

    public function write(string $id, string $data): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO sesi (id, data, diperbarui) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE data = VALUES(data), diperbarui = VALUES(diperbarui)'
        );
        return $stmt->execute([$id, $data, time()]);
    }

    public function destroy(string $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM sesi WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function gc(int $maks): int|false
    {
        $stmt = $this->pdo->prepare('DELETE FROM sesi WHERE diperbarui < ?');
        $stmt->execute([time() - $maks]);
        return $stmt->rowCount();
    }
}

/**
 * Sesi dimulai hanya bila perlu: area admin, permintaan POST, atau pengunjung
 * yang sudah membawa cookie sesi. Pengunjung biasa tidak memicu tulis ke basis
 * data dan tidak menerima cookie, sehingga halaman publik bisa di-cache.
 */
function mulai_sesi(): void
{
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
            || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https',
    ]);
    // Bila tabel sesi belum ada (misalnya saat pemasangan awal), PHP memakai
    // penyimpanan berkas bawaan agar instalasi tetap bisa berjalan.
    $siap = false;
    try {
        db()->query('SELECT 1 FROM sesi LIMIT 1');
        $siap = true;
    } catch (Throwable) {
        $siap = false;
    }
    if ($siap) {
        session_set_save_handler(new SesiBasisData(db()), true);
    }
    session_start();
}

if (PHP_SAPI === 'cli'
    || isset($_COOKIE[session_name()])
    || !in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)
    || str_starts_with(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/admin')
    || str_starts_with(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/berkas/')) {
    mulai_sesi();
}

// -------------------------------------------------------------------- koneksi
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    global $config;
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $config['db_host'],
        $config['db_port'],
        $config['db_name']
    );
    try {
        $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        $pesan = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        exit('<h1>Basis data belum tersambung</h1>'
            . '<p>Periksa <code>config.local.php</code> lalu jalankan <code>php bin/install.php</code>.</p>'
            . '<pre>' . $pesan . '</pre>');
    }
    return $pdo;
}

require_once APP_ROOT . '/app/helpers.php';
require_once APP_ROOT . '/app/repo.php';
require_once APP_ROOT . '/app/map.php';
require_once APP_ROOT . '/app/berkas.php';
require_once APP_ROOT . '/app/aset.php';
