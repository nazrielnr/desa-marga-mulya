<?php
// Router untuk server bawaan PHP. Aset statis juga lewat index.php agar
// mendapat header cache, ETag, dan respons 304 (server bawaan tidak
// memberikannya). Pada Apache/Nginx berkas statis disajikan langsung.
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/index.php';
