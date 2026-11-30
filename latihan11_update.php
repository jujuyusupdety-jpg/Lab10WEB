<?php
require_once 'class/database.php';

$db = new Database();

$id = 1;
$pesan = '';

$artikel = $db->getArticleById($id);

if (!$artikel) {
    die("Artikel tidak ditemukan.");
}

if (isset($_POST['update'])) {

    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $status = $_POST['status'];
    $tag = $_POST['tag'];
    $isi = $_POST['isi'];

    if ($db->updateArticle($id, $judul, $kategori, $status, $tag, $isi)) {
        $pesan = "Artikel berhasil diubah!";
        $artikel = $db->getArticleById($id);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Update Artikel</title>
</head>

<body>

    <h2>Update Artikel</h2>

    <?php if ($pesan != ''): ?>
        <p style="color:green;">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <p>
            Judul:<br>
            <input type="text" name="judul" value="<?= htmlspecialchars($artikel['judul'], ENT_QUOTES) ?>" required>
        </p>

        <p>
            Kategori:<br>
            <input type="text" name="kategori" value="<?= htmlspecialchars($artikel['kategori'], ENT_QUOTES) ?>"
                required>
        </p>

        <p>
            Status:<br>
            <select name="status">
                <option value="Draft" <?= $artikel['status'] == 'Draft' ? 'selected' : '' ?>>Draft</option>
                <option value="Publish" <?= $artikel['status'] == 'Publish' ? 'selected' : '' ?>>Publish</option>
            </select>
        </p>

        <p>
            Tag:<br>
            <input type="text" name="tag" value="<?= htmlspecialchars($artikel['tag'], ENT_QUOTES) ?>" required>
        </p>

        <p>
            Isi Artikel:<br>
            <textarea name="isi" rows="5" cols="40" required><?= htmlspecialchars($artikel['isi']) ?></textarea>
        </p>

        <button type="submit" name="update">Update Artikel</button>

    </form>

</body>

</html>