<?php

/**
 * Front Controller Fallback di Root Directory
 * 
 * Jika Anda mengunggah seluruh folder project ke root htdocs InfinityFree,
 * file ini memastikan request ke domain utama langsung mengeksekusi
 * bootstrap CodeIgniter 4 di public/index.php tanpa error 403 Forbidden.
 */

if (is_file(__DIR__ . '/public/index.php')) {
    require __DIR__ . '/public/index.php';
} else {
    // Fallback jika file index.php berada langsung di root berdampingan dengan app/
    define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
    if (getcwd() . DIRECTORY_SEPARATOR !== FCPATH) {
        chdir(FCPATH);
    }
    require __DIR__ . '/app/Config/Paths.php';
    $paths = new \Config\Paths();
    require $paths->systemDirectory . '/Boot.php';
    exit(\CodeIgniter\Boot::bootWeb($paths));
}
