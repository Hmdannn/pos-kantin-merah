<?php

use CodeIgniter\Boot;
use Config\Paths;

/*
 *---------------------------------------------------------------
 * CHECK PHP VERSION
 *---------------------------------------------------------------
 */

$minPhpVersion = '8.2'; // If you update this, don't forget to update `spark`.
if (version_compare(PHP_VERSION, $minPhpVersion, '<')) {
    $message = sprintf(
        'Your PHP version must be %s or higher to run CodeIgniter. Current version: %s',
        $minPhpVersion,
        PHP_VERSION,
    );

    header('HTTP/1.1 503 Service Unavailable.', true, 503);
    echo $message;

    exit(1);
}

/*
 *---------------------------------------------------------------
 * SET THE CURRENT DIRECTORY
 *---------------------------------------------------------------
 */

// Path to the front controller (this file)
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// Ensure the current directory is pointing to the front controller's directory
if (getcwd() . DIRECTORY_SEPARATOR !== FCPATH) {
    chdir(FCPATH);
}

/*
 *---------------------------------------------------------------
 * BOOTSTRAP THE APPLICATION
 *---------------------------------------------------------------
 * This process sets up the path constants, loads and registers
 * our autoloader, along with Composer's, loads our constants
 * and fires up an environment-specific bootstrapping.
 */

// LOAD OUR PATHS CONFIG FILE
// Mendukung berbagai struktur folder: default CI4 (public/), root htdocs, maupun subfolder core
$pathsCandidates = [
    FCPATH . '../app/Config/Paths.php',                  // Struktur standar: saat index.php berada di public/
    FCPATH . 'pos-app/app/Config/Paths.php',             // Struktur InfinityFree FTP: public/* di htdocs/, core di htdocs/pos-app/
    FCPATH . 'app/Config/Paths.php',                     // Saat isi public/ ditaruh langsung di root htdocs berdampingan dengan app/
    FCPATH . 'pos-kantin-merah/app/Config/Paths.php',    // Saat core project berada di subfolder htdocs/pos-kantin-merah/
    FCPATH . '../pos-kantin-merah/app/Config/Paths.php', // Saat core project berada di luar htdocs
    FCPATH . '../pos-app/app/Config/Paths.php',          // Struktur custom luar htdocs
];

$pathsPath = null;
foreach ($pathsCandidates as $candidate) {
    if (is_file($candidate)) {
        $pathsPath = $candidate;
        break;
    }
}

if ($pathsPath === null) {
    header('HTTP/1.1 503 Service Unavailable.', true, 503);
    echo 'CodeIgniter Config/Paths.php file was not found. Please verify folder structure and $pathsPath in index.php.';
    exit(3); // EXIT_CONFIG
}

require $pathsPath;

$paths = new Paths();

// LOAD THE FRAMEWORK BOOTSTRAP FILE
require $paths->systemDirectory . '/Boot.php';

exit(Boot::bootWeb($paths));
