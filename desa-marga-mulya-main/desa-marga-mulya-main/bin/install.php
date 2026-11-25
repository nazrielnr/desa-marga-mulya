<?php
declare(strict_types=1);

/**
 * Pemasangan awal: memuat skema, data contoh, dan akun admin.
 * Jalankan: php bin/install.php [--ulang]
 */

require __DIR__ . '/../app/bootstrap.php';

$ulang = in_array('--ulang', $argv ?? [], true);

$pdo = db();
$jumlah = (int) $pdo->query('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()')->fetchColumn();

if ($jumlah > 0 && !$ulang) {
    echo "Basis data sudah berisi {$jumlah} tabel. Gunakan --ulang untuk memasang ulang (data akan dihapus).\n";
    exit(1);
}

$skema = file_get_contents(APP_ROOT . '/database/schema.sql');
$seed = file_get_contents(APP_ROOT . '/database/seed.sql');

// Buang pernyataan USE ... agar mengikuti basis data pada konfigurasi.
$bersihkan = static fn (string $sql): string => preg_replace('/^\s*USE\s+\w+\s*;/mi', '', $sql) ?? $sql;

if ($jumlah > 0) {
    // Pasang ulang: hapus seluruh tabel lebih dulu, karena schema.sql memakai
    // CREATE TABLE tanpa IF NOT EXISTS.
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
    foreach ($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $tabel) {
        $pdo->exec('DROP TABLE `' . str_replace('`', '', (string) $tabel) . '`');
    }
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
}

$pdo->exec($bersihkan($skema));
$pdo->exec($bersihkan($seed));

// Akun admin bawaan.
$email = 'admin@margamulya.desa.id';
$sandi = 'margamulya2026';
$stmt = $pdo->prepare('INSERT INTO users (nama, email, password_hash, peran) VALUES (?, ?, ?, ?)');
$stmt->execute(['Administrator Desa', $email, password_hash($sandi, PASSWORD_DEFAULT), 'admin']);

echo "Pemasangan selesai.\n";
echo "  Masuk CMS : " . url('/admin/masuk') . "\n";
echo "  Surel     : {$email}\n";
echo "  Sandi     : {$sandi}\n";
