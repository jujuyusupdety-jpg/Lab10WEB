<?php

// Memastikan pengguna sudah login
Auth::requireLogin();

echo "<h2>Ubah Artikel</h2>";

if (isset($_POST['submit'])) {

    $judul = htmlspecialchars($_POST['judul']);
    $isi = htmlspecialchars($_POST['isi']);

    echo "<p>Artikel berhasil diubah!</p>";
    echo "<p><strong>Judul:</strong> $judul</p>";
    echo "<p><strong>Isi:</strong> $isi</p>";

} else {
    ?>

    <form method="POST">

        <p>
            <label>Judul Artikel</label><br>
            <input type="text" name="judul" placeholder="Masukkan judul artikel" required>
        </p>

        <p>
            <label>Isi Artikel</label><br>
            <textarea name="isi" rows="5" cols="40" placeholder="Masukkan isi artikel" required></textarea>
        </p>

        <button type="submit" name="submit">Ubah Artikel</button>

    </form>

    <?php
}
?>