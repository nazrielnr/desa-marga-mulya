<?php
declare(strict_types=1);

/**
 * Penyimpanan berkas unggahan.
 *
 * Di server biasa berkas ditulis ke public/uploads. Pada hosting tanpa disk
 * tulis (serverless, misalnya Vercel) berkas disimpan ke tabel `berkas` dan
 * disajikan lewat rute /berkas/<id>, sehingga CMS tetap berfungsi.
 */

const MIME_IZIN = [
    'image/jpeg'    => 'jpg',
    'image/png'     => 'png',
    'image/webp'    => 'webp',
    'image/svg+xml' => 'svg',
];

/** Menyimpan berkas unggahan; mengembalikan path relatif atau pesan galat. */
function simpan_berkas(array $berkas, string $awalan): array
{
    if (($berkas['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return [null, 'Berkas gagal diunggah.'];
    }
    if ($berkas['size'] > 3 * 1024 * 1024) {
        return [null, 'Ukuran berkas maksimal 3 MB.'];
    }

    // SVG tidak dikenali getimagesize(), jadi deteksi memakai finfo lebih dulu.
    $mime = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? (string) finfo_file($finfo, $berkas['tmp_name']) : '';
        if ($finfo) {
            finfo_close($finfo);
        }
    }
    if (!isset(MIME_IZIN[$mime])) {
        $info = @getimagesize($berkas['tmp_name']);
        $mime = $info['mime'] ?? $mime;
    }
    if (!isset(MIME_IZIN[$mime])) {
        return [null, 'Berkas harus berupa JPG, PNG, WebP, atau SVG.'];
    }
    // SVG diperiksa agar tidak membawa skrip.
    if ($mime === 'image/svg+xml') {
        $isi = (string) file_get_contents($berkas['tmp_name']);
        if (preg_match('/<\s*(script|foreignObject|iframe|object|embed)/i', $isi)
            || preg_match('/\son[a-z]+\s*=/i', $isi)
            || preg_match('/javascript:/i', $isi)) {
            return [null, 'Berkas SVG mengandung skrip dan ditolak.'];
        }
    }

    $ekstensi = MIME_IZIN[$mime];
    $nama = $awalan . '-' . bin2hex(random_bytes(6)) . '.' . $ekstensi;
    $folder = APP_ROOT . '/public/uploads';

    if (!is_dir($folder)) {
        @mkdir($folder, 0775, true);
    }

    if (is_dir($folder) && is_writable($folder) && @move_uploaded_file($berkas['tmp_name'], $folder . '/' . $nama)) {
        return ['uploads/' . $nama, null];
    }

    // Cadangan: simpan ke basis data.
    $isi = (string) file_get_contents($berkas['tmp_name']);
    $stmt = db()->prepare('INSERT INTO berkas (nama, mime, ukuran, isi) VALUES (?, ?, ?, ?)');
    $stmt->bindValue(1, $nama);
    $stmt->bindValue(2, $mime);
    $stmt->bindValue(3, strlen($isi), PDO::PARAM_INT);
    $stmt->bindValue(4, $isi, PDO::PARAM_LOB);
    $stmt->execute();
    return ['berkas/' . db()->lastInsertId(), null];
}

/** Menyajikan berkas dari basis data. */
function sajikan_berkas(int $id): void
{
    $stmt = db()->prepare('SELECT nama, mime, ukuran, isi FROM berkas WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $berkas = $stmt->fetch();
    if (!$berkas) {
        http_response_code(404);
        exit('Berkas tidak ditemukan.');
    }
    header('Content-Type: ' . $berkas['mime']);
    header('Content-Length: ' . strlen($berkas['isi']));
    header('Cache-Control: public, max-age=31536000, immutable');
    header('X-Content-Type-Options: nosniff');
    echo $berkas['isi'];
    exit;
}

/** Menghapus berkas unggahan bila tidak lagi dipakai. */
function hapus_berkas(string $jalur): void
{
    if (str_starts_with($jalur, 'uploads/')) {
        @unlink(APP_ROOT . '/public/' . $jalur);
        return;
    }
    if (preg_match('#^berkas/(\d+)$#', $jalur, $m)) {
        db()->prepare('DELETE FROM berkas WHERE id = ?')->execute([(int) $m[1]]);
    }
}
