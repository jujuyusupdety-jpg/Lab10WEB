<?php

Auth::requireLogin();
$user = Auth::user();

$nama = htmlspecialchars($user['nama']);
$email = htmlspecialchars($user['email']);
$role = htmlspecialchars($user['role']);

$isAdmin = $user['role'] === 'admin';

?>

<style>
    .dashboard {
        padding: 25px;
        color: #243247;
    }

    .welcome-box {
        background: linear-gradient(120deg, #1769aa, #48a9e0);
        padding: 30px;
        border-radius: 15px;
        color: white;
        margin-bottom: 25px;
    }

    .welcome-box h2 {
        margin-top: 0;
        font-size: 27px;
    }

    .welcome-box p {
        margin-bottom: 0;
        opacity: 0.9;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .info-card {
        background: white;
        padding: 22px;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        border: 1px solid #e8eef5;
    }

    .info-card h4 {
        color: #718096;
        margin: 0 0 12px;
        font-size: 14px;
    }

    .info-card h3 {
        color: #1769aa;
        margin: 0;
        font-size: 21px;
    }

    .profile-box {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        border: 1px solid #e8eef5;
    }

    .profile-box h3 {
        margin-top: 0;
        color: #1769aa;
        margin-bottom: 20px;
    }

    .profile-row {
        padding: 13px 0;
        border-bottom: 1px solid #edf1f5;
    }

    .profile-row:last-child {
        border-bottom: none;
    }

    .profile-row strong {
        display: inline-block;
        width: 100px;
        color: #718096;
    }

    .role-admin {
        background: #e1f3ff;
        color: #1769aa;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .role-user {
        background: #e8f7ed;
        color: #23834b;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .logout-button {
        display: inline-block;
        margin-top: 20px;
        padding: 11px 22px;
        background: #e74c3c;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        transition: 0.2s;
    }

    .logout-button:hover {
        background: #c0392b;
    }

    @media (max-width: 600px) {
        .dashboard {
            padding: 12px;
        }

        .welcome-box {
            padding: 22px;
        }

        .profile-row strong {
            display: block;
            margin-bottom: 5px;
        }
    }
</style>

<div class="dashboard">

    <div class="welcome-box">
        <h2>Selamat Datang, <?= $nama ?>! 👋</h2>
        <p>Senang melihat kamu kembali. Selamat beraktivitas di aplikasi.</p>
    </div>

    <div class="dashboard-cards">

        <div class="info-card">
            <h4>👤 Nama Pengguna</h4>
            <h3><?= $nama ?></h3>
        </div>

        <div class="info-card">
            <h4>✉️ Email</h4>
            <h3 style="font-size:16px;"><?= $email ?></h3>
        </div>

        <div class="info-card">
            <h4>🔐 Status Akun</h4>
            <h3>Aktif</h3>
        </div>

    </div>

    <div class="profile-box">

        <h3>Informasi Akun</h3>

        <div class="profile-row">
            <strong>Nama</strong>
            <?= $nama ?>
        </div>

        <div class="profile-row">
            <strong>Email</strong>
            <?= $email ?>
        </div>

        <div class="profile-row">
            <strong>Role</strong>

            <?php if ($isAdmin): ?>
                <span class="role-admin">ADMIN</span>
            <?php else: ?>
                <span class="role-user">USER</span>
            <?php endif; ?>

        </div>

        <a href="<?= BASE_URL ?>auth/logout" class="logout-button">
            Logout
        </a>

    </div>

</div>