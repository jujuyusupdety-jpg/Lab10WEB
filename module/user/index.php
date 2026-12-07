<?php

// Memastikan pengguna sudah login
Auth::requireRole('admin');

require_once __DIR__ . '/../../class/database.php';

$db = new Database();
$users = $db->getUsers();

?>

<h2>Daftar User</h2>

<p>
    <a href="<?= BASE_URL ?>user/tambah">+ Tambah User</a>
</p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Umur</th>
        <th>Aksi</th>
    </tr>

    <?php if (!empty($users)): ?>
        <?php $no = 1; ?>

        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($user['nama']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['umur']) ?></td>
                <td>
                    <a href="<?= BASE_URL ?>user/ubah?id=<?= $user['id'] ?>">Ubah</a> |

                    <a href="<?= BASE_URL ?>user/hapus?id=<?= $user['id'] ?>"
                        onclick="return confirm('Yakin ingin menghapus user ini?')">
                        Hapus
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>

    <?php else: ?>
        <tr>
            <td colspan="5">Belum ada data user.</td>
        </tr>
    <?php endif; ?>
</table>