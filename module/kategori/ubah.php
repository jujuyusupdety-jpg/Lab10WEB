<?php

// Memastikan pengguna sudah login
Auth::requireLogin();

require_once __DIR__ . '/../../class/database.php';

$db = new Database();

$id = $_GET['id'] ?? 0;
$category = $db->getCategoryById($id);

if (!$category) {
    echo '<h2>Kategori tidak ditemukan.</h2>';
    echo '<p><a href="' . BASE_URL . 'kategori">Kembali</a></p>';
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');

    if ($nama === '') {

        $error = 'Nama kategori wajib diisi.';

    } else {

        if ($db->updateCategory($id, $nama)) {
            echo '<p style="color:green">Kategori berhasil diubah!</p>';
            echo '<p><a href="' . BASE_URL . 'kategori">Kembali ke daftar kategori</a></p>';
            exit;
        }
    }
}
?>

<h2>Ubah Kategori</h2>

<?php if ($error !== ''): ?>
    <p style="color:red">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Nama Kategori</label><br>

    <input type="text" name="nama" value="<?= htmlspecialchars($_POST['nama'] ?? $category['nama'], ENT_QUOTES) ?>"
        required>

    <br><br>

    <button type="submit">Update</button>

</form>

<p>
    <a href="<?= BASE_URL ?>kategori">Kembali</a>
</p>