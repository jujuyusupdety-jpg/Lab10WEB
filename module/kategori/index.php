<?php

// Memastikan pengguna sudah login
Auth::requireLogin();

require_once __DIR__ . '/../../class/database.php';

$db = new Database();
$categories = $db->getCategories();

?>

<h2>Daftar Kategori</h2>

<p>
    <a href="<?= BASE_URL ?>kategori/tambah">+ Tambah Kategori</a>
</p>

<table border="1" cellpadding="8" cellspacing="0">

    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php if (!empty($categories)): ?>

        <?php $no = 1; ?>

        <?php foreach ($categories as $category): ?>

            <tr>
                <td><?= $no++ ?></td>

                <td>
                    <?= htmlspecialchars($category['nama']) ?>
                </td>

                <td>
                    <a href="<?= BASE_URL ?>kategori/ubah?id=<?= $category['id'] ?>">
                        Ubah
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="3">Belum ada kategori.</td>
        </tr>

    <?php endif; ?>

</table>