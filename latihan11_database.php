<?php
require_once 'class/database.php';

$db = new Database();

$pesan = '';

if (isset($_POST['simpan'])) {

    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $status = $_POST['status'];
    $tag = $_POST['tag'];
    $isi = $_POST['isi'];

    if ($db->insertArticle($judul, $kategori, $status, $tag, $isi)) {
        $pesan = "Artikel berhasil disimpan!";
    }
}

// Membaca data artikel
$articles = $db->getArticles();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Uji Database Artikel</title>
</head>

<body>

    <h2>Uji Insert Artikel</h2>

    <?php if ($pesan != ''): ?>
        <p style="color:green;">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <p>
            Judul:<br>
            <input type="text" name="judul" value="Artikel PHP's & OOP" required>
        </p>

        <p>
            Kategori:<br>
            <input type="text" name="kategori" value="Teknologi" required>
        </p>

        <p>
            Status:<br>
            <select name="status">
                <option value="Draft">Draft</option>
                <option value="Publish">Publish</option>
            </select>
        </p>

        <p>
            Tag:<br>
            <input type="text" name="tag" value="PHP, OOP & Database" required>
        </p>

        <p>
            Isi Artikel:<br>
            <textarea name="isi" rows="5" cols="40" required>Belajar PHP's prepared statement & database.</textarea>
        </p>

        <button type="submit" name="simpan">Simpan Artikel</button>

    </form>

    <hr>

    <h2>Daftar Artikel</h2>

    <?php if (!empty($articles)): ?>

        <?php foreach ($articles as $article): ?>

            <div style="border:1px solid black; padding:10px; margin-bottom:10px;">

                <h3>
                    <?= htmlspecialchars($article['judul']) ?>
                </h3>

                <p>
                    Kategori:
                    <?= htmlspecialchars($article['kategori']) ?>
                </p>

                <p>
                    Status:
                    <?= htmlspecialchars($article['status']) ?>
                </p>

                <p>
                    Tag:
                    <?= htmlspecialchars($article['tag']) ?>
                </p>

                <p>
                    Isi:
                    <?= nl2br(htmlspecialchars($article['isi'])) ?>
                </p>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Belum ada artikel.</p>

    <?php endif; ?>

</body>

</html>