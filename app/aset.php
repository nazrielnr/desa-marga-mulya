<?php
declare(strict_types=1);

/**
 * Penyajian aset statis lewat PHP.
 *
 * Dipakai bila server tidak menyajikan berkas langsung (misalnya hosting
 * serverless). Pada Apache/Nginx, .htaccess lebih dulu menyajikan berkas asli,
 * sehingga jalur ini jarang terpakai.
 */

const ASET_MIME = [
    'css'   => 'text/css; charset=utf-8',
    'js'    => 'application/javascript; charset=utf-8',
    'svg'   => 'image/svg+xml',
    'png'   => 'image/png',
    'jpg'   => 'image/jpeg',
    'jpeg'  => 'image/jpeg',
    'webp'  => 'image/webp',
    'ico'   => 'image/x-icon',
    'woff2' => 'font/woff2',
    'webm'  => 'video/webm',
    'mp4'   => 'video/mp4',
];

function sajikan_aset(string $jalur): bool
{
    $jalur = ltrim($jalur, '/');
    if (str_contains($jalur, '..') || str_starts_with($jalur, '.')) {
        return false;
    }
    if (!preg_match('#^(assets|uploads)/[A-Za-z0-9._/-]+$#', $jalur)) {
        return false;
    }
    $berkas = APP_ROOT . '/public/' . $jalur;
    if (!is_file($berkas)) {
        return false;
    }
    $ext = strtolower(pathinfo($berkas, PATHINFO_EXTENSION));
    if (!isset(ASET_MIME[$ext])) {
        return false;
    }
    $mtime = (int) filemtime($berkas);
    $ukuran = (int) filesize($berkas);
    $etag = '"' . dechex($mtime) . '-' . dechex($ukuran) . '"';
    // Berkas ber-versi (?v=) tidak berubah untuk URL yang sama: cache setahun.
    $bersversi = isset($_GET['v']);
    header('Content-Type: ' . ASET_MIME[$ext]);
    header('Cache-Control: public, max-age=' . ($bersversi ? '31536000, immutable' : '604800, stale-while-revalidate=86400'));
    header('ETag: ' . $etag);
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');
    header('X-Content-Type-Options: nosniff');
    if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
        http_response_code(304);
        return true;
    }
    header('Accept-Ranges: bytes');
    // Dukungan Range agar video bisa diputar dan digeser tanpa mengunduh semuanya.
    $awal = 0;
    $akhir = $ukuran - 1;
    if (isset($_SERVER['HTTP_RANGE']) && preg_match('/^bytes=(\d*)-(\d*)$/', trim($_SERVER['HTTP_RANGE']), $m) && ($m[1] !== '' || $m[2] !== '')) {
        if ($m[1] === '') {
            $awal = max(0, $ukuran - (int) $m[2]);
        } else {
            $awal = (int) $m[1];
            $akhir = $m[2] !== '' ? min((int) $m[2], $ukuran - 1) : $ukuran - 1;
        }
        if ($awal > $akhir || $awal >= $ukuran) {
            http_response_code(416);
            header('Content-Range: bytes */' . $ukuran);
            return true;
        }
        http_response_code(206);
        header('Content-Range: bytes ' . $awal . '-' . $akhir . '/' . $ukuran);
    }
    $panjang = $akhir - $awal + 1;
    header('Content-Length: ' . $panjang);
    if ($_SERVER['REQUEST_METHOD'] === 'HEAD') {
        return true;
    }
    $fh = fopen($berkas, 'rb');
    fseek($fh, $awal);
    while ($panjang > 0 && !feof($fh)) {
        $baca = min(262144, $panjang);
        echo fread($fh, $baca);
        $panjang -= $baca;
        flush();
    }
    fclose($fh);
    return true;
}
