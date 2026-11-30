<?php
require_once __DIR__ . '/../../class/Form.php';
require_once __DIR__ . '/../../class/database.php';

$db = new Database();

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$user = $db->getUserById($id);

if (!$user) {
    echo "<p>Data user tidak ditemukan.</p>";
    echo '<a href="' . BASE_URL . 'user">Kembali</a>';
    exit;
}

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $umur = $_POST['umur'];

    $hasil = $db->updateUser($id, $nama, $email, $umur);

    if ($hasil) {
        echo "<p>Data user berhasil diubah!</p>";
        echo '<a href="' . BASE_URL . 'user">Kembali ke daftar user</a>';
        exit;
    }
}

$form = new Form();
$form->addField("nama", "Nama", "text", $user['nama']);
$form->addField("email", "Email", "email", $user['email']);
$form->addField("umur", "Umur", "number", $user['umur']);
?>

<h2>Ubah User</h2>

<form method="POST">
    <?php $form->render(); ?>
    <button type="submit" name="submit">Simpan Perubahan</button>
</form>

<p>
    <a href="<?= BASE_URL ?>user">Kembali</a>
</p>