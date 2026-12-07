<?php

// Memastikan pengguna sudah login
Auth::requireLogin();

echo "<h2>Daftar Artikel</h2>";

echo "<p>Halaman ini menampilkan daftar artikel.</p>";

echo "<p>Belum ada artikel yang ditambahkan.</p>";

echo '<a href="' . BASE_URL . 'artikel/tambah">Tambah Artikel</a>';

?>