<h2>Daftar Artikel dari API</h2>

<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<hr>

<h2>Tambah Artikel</h2>

<form id="form-artikel">

    <p>
        <label>Judul Artikel</label><br>
        <input type="text" name="judul" required>
    </p>

    <p>
        <label>Kategori</label><br>
        <input type="text" name="kategori" required>
    </p>

    <p>
        <label>Status</label><br>
        <select name="status" required>
            <option value="">Pilih Status</option>
            <option value="draft">Draft</option>
            <option value="publish">Publish</option>
        </select>
    </p>

    <p>
        <label>Tag</label><br>
        <input type="text" name="tag">
    </p>

    <p>
        <label>Isi Artikel</label><br>
        <textarea name="isi" rows="5" cols="40" required></textarea>
    </p>

    <button type="submit">Simpan Artikel</button>

</form>

<p id="pesan-artikel" aria-live="polite"></p>

<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>