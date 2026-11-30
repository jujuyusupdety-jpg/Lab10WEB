<?php

require_once __DIR__ . '/../config.php';

class Database
{
    private $conn;

    // Koneksi database
    public function connect()
    {
        if ($this->conn === null) {
            try {
                $this->conn = new PDO(
                    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                    DB_USER,
                    DB_PASS
                );

                $this->conn->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );

            } catch (PDOException $e) {
                die("Koneksi gagal: " . $e->getMessage());
            }
        }

        return $this->conn;
    }

    // =========================
    // CRUD USER (LATIHAN 10)
    // =========================

    // Menampilkan semua data user
    public function getUsers()
    {
        $conn = $this->connect();

        $sql = "SELECT * FROM users ORDER BY id DESC";

        $stmt = $conn->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil user berdasarkan ID
    public function getUserById($id)
    {
        $conn = $this->connect();

        $sql = "SELECT * FROM users WHERE id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Menambah user
    public function insertUser($nama, $email, $umur)
    {
        $conn = $this->connect();

        $sql = "INSERT INTO users (nama, email, umur)
                VALUES (:nama, :email, :umur)";

        $stmt = $conn->prepare($sql);

        return $stmt->execute([
            ':nama' => $nama,
            ':email' => $email,
            ':umur' => $umur
        ]);
    }

    // Mengubah user
    public function updateUser($id, $nama, $email, $umur)
    {
        $conn = $this->connect();

        $sql = "UPDATE users
            SET nama = :nama,
                    email = :email,
                    umur = :umur
                WHERE id = :id";

        $stmt = $conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':nama' => $nama,
            ':email' => $email,
            ':umur' => $umur
        ]);
    }

    // Menghapus user
    public function deleteUser($id)
    {
        $conn = $this->connect();

        $sql = "DELETE FROM users WHERE id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }


    // =========================
    // CRUD ARTIKEL (LATIHAN 11)
    // =========================

    // Membaca semua data artikel
    public function getArticles()
    {
        $conn = $this->connect();

        $sql = "SELECT * FROM artikel ORDER BY id DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Membaca artikel berdasarkan ID
    public function getArticleById($id)
    {
        $conn = $this->connect();

        $sql = "SELECT * FROM artikel WHERE id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Menambahkan artikel
    public function insertArticle($judul, $kategori, $status, $tag, $isi)
    {
        $conn = $this->connect();

        $sql = "INSERT INTO artikel (judul, kategori, status, tag, isi)
                VALUES (:judul, :kategori, :status, :tag, :isi)";

        $stmt = $conn->prepare($sql);

        return $stmt->execute([
            ':judul' => $judul,
            ':kategori' => $kategori,
            ':status' => $status,
            ':tag' => $tag,
            ':isi' => $isi
        ]);
    }

    // Mengubah artikel
    public function updateArticle($id, $judul, $kategori, $status, $tag, $isi)
    {
        $conn = $this->connect();

        $sql = "UPDATE artikel
                SET judul = :judul,
                    kategori = :kategori,
                    status = :status,
                    tag = :tag,
                    isi = :isi
                WHERE id = :id";

        $stmt = $conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':judul' => $judul,
            ':kategori' => $kategori,
            ':status' => $status,
            ':tag' => $tag,
            ':isi' => $isi
        ]);
    }

    // Menghapus artikel
    public function deleteArticle($id)
    {
        $conn = $this->connect();

        $sql = "DELETE FROM artikel WHERE id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }
    // =========================
    // CRUD KATEGORI
    // =========================

    // Menampilkan semua kategori
    public function getCategories()
    {
        $conn = $this->connect();

        $sql = "SELECT * FROM kategori ORDER BY id DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil kategori berdasarkan ID
    public function getCategoryById($id)
    {
        $conn = $this->connect();

        $sql = "SELECT * FROM kategori WHERE id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Menambahkan kategori
    public function insertCategory($nama)
    {
        $conn = $this->connect();

        $sql = "INSERT INTO kategori (nama) VALUES (:nama)";

        $stmt = $conn->prepare($sql);

        return $stmt->execute([
            ':nama' => $nama
        ]);
    }

    // Mengubah kategori
    public function updateCategory($id, $nama)
    {
        $conn = $this->connect();

        $sql = "UPDATE kategori SET nama = :nama WHERE id = :id";

        $stmt = $conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':nama' => $nama
        ]);
    }
}
?>