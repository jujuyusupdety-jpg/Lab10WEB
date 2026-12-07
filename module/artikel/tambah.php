<?php

// Memastikan pengguna sudah login
Auth::requireLogin();

echo "<h2>Tambah Artikel</h2>";

if (isset($_POST['submit'])) {

    $judul = htmlspecialchars($_POST['judul']);
    $isi = htmlspecialchars($_POST['isi']);

    echo "<p>Artikel berhasil ditambahkan!</p>";
    echo "<p><strong>Judul:</strong> $judul</p>";
    echo "<p><strong>Isi:</strong> $isi</p>";

} else {
    ?>

    <form method="POST">

        <p>
            <label>Judul Artikel</label><br>
            <input type="text" name="judul" required>
        </p>

        <p>
            <label>Isi Artikel</label><br>
            <textarea name="isi" rows="5" cols="40" required></textarea>
        </p>

        <button type="submit" name="submit">Simpan Artikel</button>

    </form>

    <?php
}
?>