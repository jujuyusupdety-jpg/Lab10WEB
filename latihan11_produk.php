<?php

require_once 'class/Produk.php';

// Membuat object produk
$produk = new Produk("P001", "Laptop", 7500000, 10);

echo "<h2>Data Awal Produk</h2>";
$produk->tampilkanInfo();

// Mengubah harga
echo "<hr>";
$produk->ubahHarga(7000000);

// Menambah stok
$produk->tambahStok(5);

// Menampilkan data setelah perubahan
echo "<h2>Data Setelah Perubahan</h2>";
$produk->tampilkanInfo();

?>