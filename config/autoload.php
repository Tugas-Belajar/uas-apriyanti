<?php
// Pertemuan 3: autoload class otomatis tanpa require_once manual.
spl_autoload_register(function ($namacontroller) {
    $root  = dirname(__DIR__) . '/';
    $paths = ['controller/', 'model/', 'config/', 'core/', 'controller/c_master/'];

    foreach ($paths as $path) {
        foreach ([$namacontroller, strtolower($namacontroller)] as $nama) {
            $file = $root . $path . $nama . '.php';
            if (file_exists($file)) {
                require_once $file;
                return;
            }
        }
    }
    // Class tidak ditemukan: index.php yang menampilkan pesan "Controller tidak ditemukan."
});
