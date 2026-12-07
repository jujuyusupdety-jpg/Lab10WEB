<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Modular PHP</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f1f5f9;
            color: #243247;
        }

        .top-header {
            background: linear-gradient(120deg, #102a43, #1769aa);
            color: white;
            padding: 25px 35px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-icon {
            background: rgba(255, 255, 255, 0.15);
            width: 48px;
            height: 48px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .brand h1 {
            margin: 0;
            font-size: 23px;
        }

        .brand p {
            margin: 5px 0 0;
            color: #c9e7ff;
            font-size: 13px;
        }

        .header-label {
            background: rgba(255, 255, 255, 0.13);
            padding: 9px 16px;
            border-radius: 20px;
            font-size: 13px;
        }

        .main-nav {
            background: white;
            padding: 15px 35px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            border-bottom: 1px solid #e2e8f0;
        }

        .main-nav a {
            color: #40546b;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .main-nav a:hover {
            background: #e5f3ff;
            color: #1769aa;
        }

        .main-container {
            max-width: 1450px;
            margin: 25px auto;
            padding: 0 25px;
        }

        @media (max-width: 600px) {
            .top-header {
                padding: 20px;
            }

            .main-nav {
                padding: 12px 15px;
                gap: 5px;
            }

            .main-container {
                padding: 0 12px;
            }
        }
    </style>
</head>

<body>

    <header class="top-header">
        <div class="header-content">

            <div class="brand">
                <div class="brand-icon">📘</div>

                <div>
                    <h1>Aplikasi Modular PHP</h1>
                    <p>Management System</p>
                </div>
            </div>

            <div class="header-label">
                ✨ Web Application
            </div>

        </div>
    </header>

    <nav class="main-nav">
        <a href="<?= BASE_URL ?>">⌂ Home</a>
        <a href="<?= BASE_URL ?>artikel">▤ Artikel</a>
        <a href="<?= BASE_URL ?>artikel/tambah">＋ Tambah Artikel</a>
    </nav>

    <div class="main-container">