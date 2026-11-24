<?php
// Router untuk server bawaan PHP: berkas statis disajikan apa adanya.
$jalur = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$berkas = __DIR__ . $jalur;
if ($jalur !== '/' && is_file($berkas)) {
    return false;
}
require __DIR__ . '/index.php';
