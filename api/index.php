<?php
declare(strict_types=1);

/**
 * Titik masuk untuk hosting serverless (Vercel).
 * Semua permintaan diteruskan ke pengendali depan di public/index.php.
 */

$_SERVER['SCRIPT_NAME'] = '/index.php';

require __DIR__ . '/../public/index.php';
