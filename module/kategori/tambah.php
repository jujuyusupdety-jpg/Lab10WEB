<?php

// Memastikan pengguna sudah login
Auth::requireLogin();

require_once __DIR__ . '/../../class/database.php';

$db = new Database();
$error = '';
$nama = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');

    if ($nama === '') {

        $error = 'Nama kategori wajib diisi.';

    } else {

        if ($db->insertCategory($nama)) {
            echo '<p style="color:green">Kategori berhasil ditambahkan!</p>';
            echo '<p><a href="' . BASE_URL . 'kategori">Kembali ke daftar kategori</a></p>';
            exit;
        }
    }
}
?>

<h2>Tambah Kategori</h2>

<?php if ($error !== ''): ?>
    <p style="color:red">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Nama Kategori</label><br>

    <input type="text" name="nama" value="<?= htmlspecialchars($nama, ENT_QUOTES) ?>" required>

    <br><br>

    <button type="submit">Simpan</button>

</form>

<p>
    <a href="<?= BASE_URL ?>kategori">Kembali</a>
</p>