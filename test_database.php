<?php

require_once __DIR__ . '/class/database.php';

$db = new Database();
$conn = $db->connect();

if ($conn) {
    echo "Koneksi database berhasil!";
}

?>