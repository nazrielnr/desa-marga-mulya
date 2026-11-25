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
    header('Content-Type: ' . ASET_MIME[$ext]);
    header('Content-Length: ' . filesize($berkas));
    header('Cache-Control: public, max-age=604800');
    header('X-Content-Type-Options: nosniff');
    readfile($berkas);
    return true;
}
