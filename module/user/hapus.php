<?php
require_once __DIR__ . '/../../class/database.php';

$db = new Database();

$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($id > 0) {
    $hasil = $db->deleteUser($id);

    if ($hasil) {
        echo "<p>Data user berhasil dihapus!</p>";
    } else {
        echo "<p>Data user gagal dihapus atau tidak ditemukan.</p>";
    }
} else {
    echo "<p>ID user tidak valid.</p>";
}
?>

<p>
    <a href="<?= BASE_URL ?>user">Kembali ke daftar user</a>
</p>