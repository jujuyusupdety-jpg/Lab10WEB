<?php

// Memulai session sebelum ada output HTML

ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/class/Auth.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memanggil konfigurasi dan class Auth
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/class/Auth.php';

// Mengambil alamat halaman
$mod = isset($_GET['mod']) ? $_GET['mod'] : '';

// Menentukan halaman yang boleh dibuka
$routes = [
    '' => 'home',

    // ARTIKEL
    'artikel' => 'module/artikel/index.php',
    'artikel/tambah' => 'module/artikel/tambah.php',
    'artikel/ubah' => 'module/artikel/ubah.php',
    'artikel/api-demo' => 'module/artikel/api-demo.php',

    // KATEGORI
    'kategori' => 'module/kategori/index.php',
    'kategori/tambah' => 'module/kategori/tambah.php',
    'kategori/ubah' => 'module/kategori/ubah.php',

    // USER
    'user' => 'module/user/index.php',
    'user/tambah' => 'module/user/tambah.php',
    'user/ubah' => 'module/user/ubah.php',
    'user/hapus' => 'module/user/hapus.php',

    // AUTENTIKASI PRAKTIKUM 11
    'auth/login' => 'module/auth/login.php',
    'auth/register' => 'module/auth/register.php',
    'auth/logout' => 'module/auth/logout.php',

    // DASHBOARD
    'dashboard' => 'module/dashboard/index.php'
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

    if (file_exists($page)) {
        include $page;
    } else {
        echo "<h2>Halaman belum dibuat</h2>";
        echo "<p>File halaman belum tersedia.</p>";
    }
}

// Memanggil template bagian bawah
include 'template/footer.php';

?>