<?php
require_once __DIR__ . '/../../class/Form.php';
require_once __DIR__ . '/../../class/database.php';

$db = new Database();

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $umur = $_POST['umur'];

    $hasil = $db->insertUser($nama, $email, $umur);

    if ($hasil) {
        echo "<p>Data user berhasil ditambahkan!</p>";
        echo '<a href="' . BASE_URL . 'user">Kembali ke daftar user</a>';
        exit;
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