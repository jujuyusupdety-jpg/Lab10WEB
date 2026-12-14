<?php

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Auth.php';
require_once __DIR__ . '/../class/database.php';

header('Content-Type: application/json; charset=utf-8');

// GET: Mengambil data artikel
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $db = new Database();
        $data = $db->getArticles();

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Data artikel berhasil diambil',
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

    } catch (Throwable $e) {
        error_log($e->getMessage());

        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Terjadi kesalahan pada server'
        ]);
    }

    exit;
}

// POST: Menambahkan artikel
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Memastikan pengguna sudah login
    if (!Auth::check()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }

    // Memastikan pengguna adalah admin
    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Hanya admin yang boleh menambahkan artikel'
        ]);
        exit;
    }

    // Membaca data JSON
    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Format JSON tidak valid'
        ]);
        exit;
    }

    $judul = trim($input['judul'] ?? '');
    $kategori = trim($input['kategori'] ?? '');
    $status = trim($input['status'] ?? '');
    $tag = trim($input['tag'] ?? '');
    $isi = trim($input['isi'] ?? '');

    // Validasi data
    if (
        $judul === '' ||
        $kategori === '' ||
        $status === '' ||
        $isi === ''
    ) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Judul, kategori, status, dan isi wajib diisi'
        ]);
        exit;
    }

    if (
        strlen($judul) > 255 ||
        strlen($kategori) > 100 ||
        strlen($status) > 50 ||
        strlen($tag) > 255
    ) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Ada data yang melebihi batas karakter'
        ]);
        exit;
    }

    try {
        $db = new Database();

        $berhasil = $db->insertArticle(
            $judul,
            $kategori,
            $status,
            $tag,
            $isi
        );

        if (!$berhasil) {
            throw new RuntimeException('Gagal menyimpan artikel');
        }

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan'
        ], JSON_UNESCAPED_UNICODE);

    } catch (Throwable $e) {
        error_log($e->getMessage());

        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal menyimpan artikel'
        ]);
    }

    exit;
}


// PUT: Mengubah artikel
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {

    if (!Auth::check()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }

    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Hanya admin yang boleh mengubah artikel'
        ]);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Format JSON tidak valid'
        ]);
        exit;
    }

    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    $judul = trim($input['judul'] ?? '');
    $kategori = trim($input['kategori'] ?? '');
    $status = trim($input['status'] ?? '');
    $tag = trim($input['tag'] ?? '');
    $isi = trim($input['isi'] ?? '');

    if (
        !$id || $id <= 0 ||
        $judul === '' ||
        $kategori === '' ||
        $status === '' ||
        $isi === ''
    ) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID, judul, kategori, status, dan isi wajib diisi'
        ]);
        exit;
    }

    if (
        strlen($judul) > 255 ||
        strlen($kategori) > 100 ||
        strlen($status) > 50 ||
        strlen($tag) > 255
    ) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Ada data yang melebihi batas karakter'
        ]);
        exit;
    }

    try {
        $db = new Database();

        if (!$db->getArticleById($id)) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ]);
            exit;
        }

        $berhasil = $db->updateArticle(
            $id,
            $judul,
            $kategori,
            $status,
            $tag,
            $isi
        );

        if (!$berhasil) {
            throw new RuntimeException('Gagal mengubah artikel');
        }

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Artikel berhasil diubah'
        ]);

    } catch (Throwable $e) {
        error_log($e->getMessage());

        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal mengubah artikel'
        ]);
    }

    exit;
}

// DELETE: Menghapus artikel
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {

    if (!Auth::check()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }

    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Hanya admin yang boleh menghapus artikel'
        ]);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    $id = filter_var(
        $input['id'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID artikel tidak valid'
        ]);
        exit;
    }

    try {
        $db = new Database();

        $berhasil = $db->deleteArticle($id);

        if (!$berhasil) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ]);
            exit;
        }

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Artikel berhasil dihapus'
        ]);

    } catch (Throwable $e) {
        error_log($e->getMessage());

        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal menghapus artikel'
        ]);
    }

    exit;
}

// Method selain GET, POST, PUT, dan DELETE
http_response_code(405);
echo json_encode([
    'success' => false,
    'message' => 'Method tidak diizinkan'
]);
