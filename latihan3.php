<?php

require_once 'class/database.php';

$db = new Database();

// 1. Tes koneksi
$conn = $db->connect();

if ($conn) {
    echo "Koneksi database berhasil!<br><br>";
}

// 2. Tambahkan data
$tambah = $db->insertUser(
    "Deti Kurnia",
    "deti@gmail.com",
    19
);

if ($tambah) {
    echo "Data berhasil ditambahkan!<br><br>";
}

// 3. Tampilkan seluruh data
$data = $db->getUsers();

echo "<h3>Data User</h3>";

echo "<table border='1' cellpadding='8'>";
echo "<tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Umur</th>
      </tr>";

foreach ($data as $user) {
    echo "<tr>";
    echo "<td>" . $user['id'] . "</td>";
    echo "<td>" . $user['nama'] . "</td>";
    echo "<td>" . $user['email'] . "</td>";
    echo "<td>" . $user['umur'] . "</td>";
    echo "</tr>";
}

echo "</table>";

// 4. Tes hapus data
$hapus = $db->deleteUser(1);

if ($hapus) {
    echo "<br>Data berhasil dihapus!";
} else {
    echo "<br>Data gagal dihapus atau ID tidak ditemukan!";
}
?>