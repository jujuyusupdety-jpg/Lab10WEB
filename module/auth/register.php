<?php

require_once __DIR__ . '/../../class/database.php';

$db = new Database();

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        $pesan = 'Semua kolom wajib diisi.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Format email tidak valid.';

    } elseif ($password !== $konfirmasi) {
        $pesan = 'Konfirmasi password tidak sama.';

    } elseif (strlen($password) < 6) {
        $pesan = 'Password minimal 6 karakter.';

    } elseif ($db->findUserByEmail($email)) {
        $pesan = 'Email sudah terdaftar.';

    } else {

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $db->registerUser($nama, $email, $passwordHash);

            echo "<p style='color:green;'>Pendaftaran berhasil!</p>";
            echo "<p><a href='?mod=auth/login'>Silakan login</a></p>";
            return;

        } catch (PDOException $e) {
            $pesan = 'Pendaftaran gagal. Silakan coba lagi.';
        }
    }
}
?>

<div style="max-width:450px; margin:30px auto; padding:25px; background:#f4f7fb; border-radius:12px;">

    <h2 style="text-align:center;">Buat Akun Baru</h2>

    <?php if ($pesan !== ''): ?>
        <p style="color:red; text-align:center;">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Lengkap</label>
        <input type="text" name="nama" required style="width:100%; padding:10px; margin:8px 0 15px;">

        <label>Email</label>
        <input type="email" name="email" required style="width:100%; padding:10px; margin:8px 0 15px;">

        <label>Password</label>
        <input type="password" name="password" required style="width:100%; padding:10px; margin:8px 0 15px;">

        <label>Konfirmasi Password</label>
        <input type="password" name="konfirmasi" required style="width:100%; padding:10px; margin:8px 0 15px;">

        <button type="submit"
            style="width:100%; padding:12px; background:#1769aa; color:white; border:0; border-radius:6px;">
            Daftar Sekarang
        </button>

    </form>

    <p style="text-align:center;">
        Sudah punya akun?
        <a href="?mod=auth/login">Login di sini</a>
    </p>

</div>