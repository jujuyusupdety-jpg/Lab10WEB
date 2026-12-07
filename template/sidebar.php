<?php
$login = Auth::check();
$user = Auth::user();
?>

<style>
    .app-layout {
        display: flex;
        align-items: flex-start;
        gap: 25px;
        min-height: 550px;
    }

    .sidebar-menu {
        width: 245px;
        min-width: 245px;
        background: #102a43;
        color: white;
        padding: 25px 17px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .sidebar-title {
        font-size: 19px;
        margin: 0 0 8px;
    }

    .sidebar-subtitle {
        color: #a9c9e5;
        font-size: 12px;
        margin-bottom: 22px;
    }

    .sidebar-user {
        background: rgba(255, 255, 255, 0.09);
        padding: 14px;
        border-radius: 10px;
        margin-bottom: 22px;
        overflow-wrap: anywhere;
    }

    .sidebar-user strong {
        display: block;
        margin-bottom: 7px;
    }

    .sidebar-user span {
        font-size: 12px;
        color: #b9d9f3;
    }

    .menu-label {
        color: #8eacc7;
        font-size: 11px;
        font-weight: bold;
        letter-spacing: 1px;
        margin: 20px 10px 9px;
    }

    .sidebar-menu a {
        display: block;
        padding: 11px 13px;
        color: #e4eff9;
        text-decoration: none;
        border-radius: 8px;
        font-size: 14px;
        margin-bottom: 5px;
        transition: 0.2s;
    }

    .sidebar-menu a:hover {
        background: #1769aa;
        color: white;
        padding-left: 18px;
    }

    .sidebar-menu .logout-link {
        color: #ffb4b4;
        margin-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
        padding-top: 17px;
    }

    .content-area {
        flex: 1;
        min-width: 0;
        background: white;
        padding: 28px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        min-height: 550px;
    }

    @media (max-width: 750px) {
        .app-layout {
            flex-direction: column;
        }

        .sidebar-menu {
            width: 100%;
            min-width: 0;
        }

        .content-area {
            width: 100%;
            padding: 18px;
        }
    }
</style>

<div class="app-layout">

    <aside class="sidebar-menu">

        <h3 class="sidebar-title">📚 Menu Aplikasi</h3>
        <div class="sidebar-subtitle">NAVIGASI UTAMA</div>

        <?php if ($login): ?>

            <div class="sidebar-user">
                <strong>👤 <?= htmlspecialchars($user['nama']) ?></strong>
                <span>Role: <?= htmlspecialchars($user['role']) ?></span>
            </div>

            <div class="menu-label">MENU UTAMA</div>

            <a href="<?= BASE_URL ?>">⌂ Home</a>
            <a href="<?= BASE_URL ?>dashboard">▦ Dashboard</a>

            <div class="menu-label">ARTIKEL</div>

            <a href="<?= BASE_URL ?>artikel">▤ Daftar Artikel</a>
            <a href="<?= BASE_URL ?>artikel/tambah">＋ Tambah Artikel</a>

            <div class="menu-label">KATEGORI</div>

            <a href="<?= BASE_URL ?>kategori">▤ Daftar Kategori</a>
            <a href="<?= BASE_URL ?>kategori/tambah">＋ Tambah Kategori</a>

            <?php if (($user['role'] ?? '') === 'admin'): ?>

                <div class="menu-label">MANAJEMEN USER</div>

                <a href="<?= BASE_URL ?>user">👥 Daftar User</a>
                <a href="<?= BASE_URL ?>user/tambah">＋ Tambah User</a>

            <?php endif; ?>

            <a href="<?= BASE_URL ?>auth/logout" class="logout-link">
                ↪ Logout
            </a>

        <?php else: ?>

            <div class="menu-label">AKUN</div>

            <a href="<?= BASE_URL ?>">⌂ Home</a>
            <a href="<?= BASE_URL ?>auth/login">⇥ Login</a>
            <a href="<?= BASE_URL ?>auth/register">＋ Register</a>

        <?php endif; ?>

    </aside>

    <main class="content-area">