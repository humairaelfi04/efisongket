<?php
// Fungsi autoloader untuk memuat file berdasarkan nama kelas
spl_autoload_register(function ($class) {
    // Definisikan base directory untuk namespace Anda
    $baseDir = __DIR__ . '/src/';

    // Ganti namespace dengan path folder
    $file = $baseDir . str_replace('\\', '/', $class) . '.php';

    // Jika file ada, require file tersebut
    if (file_exists($file)) {
        require $file;
    }
});
