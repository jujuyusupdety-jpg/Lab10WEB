<?php

require_once 'config.php';

// Mengambil alamat halaman
$mod = isset($_GET['mod']) ? $_GET['mod'] : '';

// Menentukan halaman yang boleh dibuka
$routes = [
    $routes = [
        '' => 'home',

        'artikel' => 'module/artikel/index.php',
        'artikel/tambah' => 'module/artikel/tambah.php',
        'artikel/ubah' => 'module/artikel/ubah.php',

        'kategori' => 'module/kategori/index.php',
        'kategori/tambah' => 'module/kategori/tambah.php',
        'kategori/ubah' => 'module/kategori/ubah.php',

        'user' => 'module/user/index.php',
        'user/tambah' => 'module/user/tambah.php',
        'user/ubah' => 'module/user/ubah.php',
        'user/hapus' => 'module/user/hapus.php'
    ]
];


// Memeriksa halaman
if (array_key_exists($mod, $routes)) {
    $page = $routes[$mod];
} else {
    $page = '404';
}

// Memanggil template bagian atas
include 'template/header.php';

include 'template/sidebar.php';

// Menampilkan halaman
if ($page == 'home') {
    echo "<h2>Selamat Datang</h2>";
    echo "<p>Ini adalah aplikasi modular PHP.</p>";

} elseif ($page == '404') {
    echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
    echo "<p>Halaman yang kamu cari tidak tersedia.</p>";

} else {
    include $page;
}

// Memanggil template bagian bawah
include 'template/footer.php';

?>