<?php
// Menyiapkan data input
$data = [
    'judul' => '',
    'kategori' => '',
    'status' => '',
    'tag' => '',
    'isi' => ''
];

// Menyiapkan pesan kesalahan
$error = [];

// Jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Mengambil data dari form
    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    // Validasi server-side
    foreach ($data as $key => $value) {
        if ($value === '') {
            $error[$key] = ucfirst($key) . ' wajib diisi.';
        }
    }

    // Jika tidak ada error
    if (empty($error)) {
        echo "<h2>Form berhasil dikirim!</h2>";
        echo "<h3>Data Artikel</h3>";
        echo "Judul: " . htmlspecialchars($data['judul']) . "<br>";
        echo "Kategori: " . htmlspecialchars($data['kategori']) . "<br>";
        echo "Status: " . htmlspecialchars($data['status']) . "<br>";
        echo "Tag: " . htmlspecialchars($data['tag']) . "<br>";
        echo "Isi: " . nl2br(htmlspecialchars($data['isi'])) . "<br>";

        echo '<p><a href="latihan11_form.php">Tambah artikel lagi</a></p>';
        exit;
    }
}

// Fungsi untuk mempertahankan input
function nilai($data, $field)
{
    return htmlspecialchars($data[$field], ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Artikel Dinamis</title>
</head>

<body>

    <h2>Form Artikel</h2>

    <form method="POST">

        <p>
            <label>Judul Artikel</label><br>
            <input type="text" name="judul" value="<?= nilai($data, 'judul') ?>">
            <?php if (isset($error['judul'])): ?>
                <span style="color:red"><?= $error['judul'] ?></span>
            <?php endif; ?>
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="kategori">
                <option value="">-- Pilih Kategori --</option>
                <option value="Teknologi" <?= $data['kategori'] == 'Teknologi' ? 'selected' : '' ?>>Teknologi</option>
                <option value="Pendidikan" <?= $data['kategori'] == 'Pendidikan' ? 'selected' : '' ?>>Pendidikan</option>
                <option value="Berita" <?= $data['kategori'] == 'Berita' ? 'selected' : '' ?>>Berita</option>
            </select>
            <?php if (isset($error['kategori'])): ?>
                <span style="color:red"><?= $error['kategori'] ?></span>
            <?php endif; ?>
        </p>

        <p>
            <label>Status</label><br>
            <select name="status">
                <option value="">-- Pilih Status --</option>
                <option value="Draft" <?= $data['status'] == 'Draft' ? 'selected' : '' ?>>Draft</option>
                <option value="Publish" <?= $data['status'] == 'Publish' ? 'selected' : '' ?>>Publish</option>
            </select>
            <?php if (isset($error['status'])): ?>
                <span style="color:red"><?= $error['status'] ?></span>
            <?php endif; ?>
        </p>

        <p>
            <label>Tag</label><br>
            <input type="text" name="tag" value="<?= nilai($data, 'tag') ?>" placeholder="Contoh: PHP, OOP">
            <?php if (isset($error['tag'])): ?>
                <span style="color:red"><?= $error['tag'] ?></span>
            <?php endif; ?>
        </p>

        <p>
            <label>Isi Artikel</label><br>
            <textarea name="isi" rows="5" cols="40"><?= nilai($data, 'isi') ?></textarea>
            <?php if (isset($error['isi'])): ?>
                <span style="color:red"><?= $error['isi'] ?></span>
            <?php endif; ?>
        </p>

        <button type="submit">Kirim</button>

    </form>

</body>

</html>