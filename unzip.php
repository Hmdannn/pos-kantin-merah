<?php
$zip = new ZipArchive();
if ($zip->open(__DIR__ . '/pos-app/vendor/vendor.zip') === true) {
    $zip->extractTo(__DIR__ . '/pos-app/vendor');
    $zip->close();
    @unlink(__DIR__ . '/pos-app/vendor/vendor.zip');
    @unlink(__FILE__);
    echo 'SELESAI! Vendor berhasil diekstrak.';
} else {
    echo 'Gagal membuka vendor.zip';
}