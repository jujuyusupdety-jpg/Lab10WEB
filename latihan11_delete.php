<?php
require_once 'class/database.php';

$db = new Database();

$pesan = '';

if (isset($_POST['hapus'])) {

    $id = $_POST['id'];

    if ($db->deleteArticle($id)) {
        $pesan = "Artikel berhasil dihapus!";
    } else {
        $pesan = "Artikel gagal dihapus atau tidak ditemukan.";
    }
}

$articles = $db->getArticles();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Delete Artikel</title>
</head>

<body>

    <h2>Delete Artikel</h2>

    <?php if ($pesan != ''): ?>
        <p style="color:green;">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <h3>Daftar Artikel</h3>

    <?php if (!empty($articles)): ?>

        <?php foreach ($articles as $article): ?>

            <div style="border:1px solid black; padding:10px; margin-bottom:10px;">

                <h3>
                    <?= htmlspecialchars($article['judul']) ?>
                </h3>

                <p>ID Artikel:
                    <?= $article['id'] ?>
                </p>

                <p>
                    Kategori:
                    <?= htmlspecialchars($article['kategori']) ?>
                </p>

                <form method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">

                    <input type="hidden" name="id" value="<?= $article['id'] ?>">

                    <button type="submit" name="hapus">
                        Hapus Artikel
                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Belum ada artikel.</p>

    <?php endif; ?>

</body>

</html>