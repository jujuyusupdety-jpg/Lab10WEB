<?php

// Memastikan pengguna sudah login
Auth::requireRole('admin');

require_once __DIR__ . '/../../class/Form.php';
require_once __DIR__ . '/../../class/database.php';

$db = new Database();

if (isset($_POST['submit'])) {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $umur = $_POST['umur'] ?? '';

    if ($nama === '' || $email === '' || $umur === '') {
        echo "<p style='color:red;'>Semua kolom wajib diisi!</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p style='color:red;'>Format email tidak valid!</p>";
    } else {

        $hasil = $db->insertUser($nama, $email, $umur);

        if ($hasil) {
            echo "<p style='color:green;'>Data user berhasil ditambahkan!</p>";
            echo '<a href="' . BASE_URL . 'user">Kembali ke daftar user</a>';
            exit;
        } else {
            echo "<p style='color:red;'>Data user gagal ditambahkan!</p>";
        }
    }
}

$form = new Form();
$form->addField("nama", "Nama", "text");
$form->addField("email", "Email", "email");
$form->addField("umur", "Umur", "number");

?>

<h2>Tambah User</h2>

<form method="POST">
    <?php $form->render(); ?>
    <button type="submit" name="submit">Simpan</button>
</form>

<p>
    <a href="<?= BASE_URL ?>user">Kembali</a>
</p>