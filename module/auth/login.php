<?php

require_once __DIR__ . '/../../class/database.php';

$db = new Database();
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $pesan = 'Email dan password wajib diisi.';

    } else {

        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user['password_hash'])) {

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => $user['id'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'role' => $user['role']
            ];

            header('Location: ?mod=dashboard');
            exit;

        } else {
            $pesan = 'Email atau password salah.';
        }
    }
}
?>

<div style="max-width:450px; margin:30px auto; padding:25px; background:#f4f7fb; border-radius:12px;">

    <h2 style="text-align:center;">Login</h2>

    <?php if ($pesan !== ''): ?>
        <p style="color:red; text-align:center;">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Email</label>
        <input type="email" name="email" required style="width:100%; padding:10px; margin:8px 0 15px;">

        <label>Password</label>
        <input type="password" name="password" required style="width:100%; padding:10px; margin:8px 0 15px;">

        <button type="submit"
            style="width:100%; padding:12px; background:#1769aa; color:white; border:0; border-radius:6px;">
            Login
        </button>

    </form>

    <p style="text-align:center;">
        Belum punya akun?
        <a href="?mod=auth/register">Daftar di sini</a>
    </p>

</div>