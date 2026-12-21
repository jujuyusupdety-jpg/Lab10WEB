# Praktikum PHP OOP – Lab 10 dan Latihan 11

## Identitas

- **Nama:** Deti Kurnia
- **NIM:** 312510283
- **Nama Project:** `lab10_php_oop`
- **Bahasa Pemrograman:** PHP
- **Database:** MySQL
- **Tools:** Visual Studio Code, XAMPP, phpMyAdmin

---

## 1. Deskripsi Praktikum

Praktikum ini bertujuan mempelajari konsep Object Oriented Programming (OOP) menggunakan PHP serta penerapannya dalam membangun aplikasi web sederhana.

Materi yang dipelajari meliputi class, object, constructor, encapsulation, form dinamis, koneksi database, CRUD, prepared statement, modularisasi aplikasi, routing, template, dan debugging.

Pada praktikum ini, aplikasi dikembangkan secara bertahap melalui Latihan 10 dan Latihan 11.

---

## 2. Tujuan Praktikum

1. Memahami konsep dasar OOP dalam PHP.
2. Membuat class dan object.
3. Memahami penggunaan constructor dan method.
4. Menerapkan encapsulation menggunakan access modifier.
5. Membuat form dinamis menggunakan class.
6. Menghubungkan PHP dengan database MySQL.
7. Melakukan operasi CRUD.
8. Menggunakan prepared statement untuk keamanan query.
9. Membuat aplikasi modular menggunakan module dan template.
10. Menerapkan routing menggunakan front controller dan whitelist.
11. Memahami debugging dan menangani kesalahan program.

---

## 3. Persiapan dan Konfigurasi

### Tools yang digunakan

- Visual Studio Code untuk menulis dan mengedit kode.
- XAMPP untuk menjalankan Apache dan MySQL.
- phpMyAdmin untuk mengelola database.

### Menjalankan aplikasi

1. Buka XAMPP Control Panel.
2. Start Apache.
3. Start MySQL.
4. Buka folder project melalui Visual Studio Code.
5. Jalankan aplikasi melalui browser menggunakan localhost.

Alamat project:

`http://localhost/lab10_php_oop/`

---

## 4. Struktur Folder Project

Struktur project yang digunakan:

```text
lab10_php_oop/
│
├── config.php
├── index.php
├── .htaccess
│
├── latihan3.php
├── latihan6.php
│
├── latihan11_produk.php
├── latihan11_form.php
├── latihan11_database.php
├── latihan11_update.php
├── latihan11_delete.php
│
├── class/
│   ├── database.php
│   ├── form_input.php
│   ├── Form.php
│   └── Produk.php
│
├── config/
│   └── config.php
│
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   │
│   ├── user/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   │
│   └── kategori/
│       ├── index.php
│       ├── tambah.php
│       └── ubah.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
└── README.md
```

---

# 5. Latihan 10 – Modularisasi dan CRUD

## A. Modularisasi Aplikasi

Modularisasi adalah proses membagi aplikasi menjadi beberapa bagian atau modul agar kode lebih terstruktur, mudah dikelola, dan dapat dikembangkan.

Pada praktikum ini aplikasi dibagi menjadi beberapa bagian:

- `config.php` untuk konfigurasi aplikasi dan database.
- `class/` untuk menyimpan class.
- `module/` untuk menyimpan fitur aplikasi.
- `template/` untuk menyimpan tampilan umum.
- `index.php` sebagai front controller dan router.

## B. CRUD User

CRUD merupakan operasi dasar pengelolaan data yang terdiri dari:

- **Create:** menambahkan data.
- **Read:** menampilkan data.
- **Update:** mengubah data.
- **Delete:** menghapus data.

Pada modul User, fitur yang dibuat meliputi:

1. Menampilkan daftar user.
2. Menambahkan user.
3. Mengubah data user.
4. Menghapus user.

Data user disimpan ke dalam database MySQL.

## C. Database

Database yang digunakan adalah:

`latihan_oop`

Tabel yang digunakan dalam Latihan 10:

`users`

Tabel users berisi data user, seperti ID, nama, email, dan umur.

---

# 6. Latihan 11 A – Class Produk

## Tujuan

Mempelajari pembuatan class, object, constructor, atribut, method, dan encapsulation.

## Implementasi

Membuat class `Produk` di dalam file:

`class/Produk.php`

Class Produk memiliki atribut:

- Kode produk.
- Nama produk.
- Harga produk.
- Stok produk.

Atribut menggunakan access modifier `private` agar tidak dapat diakses secara langsung dari luar class.

Method yang dibuat:

- `__construct()` untuk mengisi nilai awal atribut.
- `ubahHarga()` untuk mengubah harga produk.
- `tambahStok()` untuk menambahkan jumlah stok.
- `tampilkanInfo()` untuk menampilkan informasi produk.

## Pengujian

Object Produk dibuat dengan data:

- Kode: P001
- Nama: Laptop
- Harga awal: Rp7.500.000
- Stok awal: 10

Kemudian dilakukan perubahan:

- Harga menjadi Rp7.000.000.
- Stok bertambah menjadi 15.

## Hasil

Class Produk berhasil dibuat dan diuji. Object dapat dibuat, harga dapat diubah, stok dapat ditambah, dan informasi produk dapat ditampilkan.

---

# 7. Latihan 11 B – Form Dinamis

## Tujuan

Membuat form menggunakan class serta menerapkan validasi input pada PHP.

## Implementasi

File yang digunakan:

- `latihan11_form.php`
- Class form yang terdapat pada folder `class/`

Form artikel memiliki field:

1. Judul.
2. Kategori.
3. Status.
4. Tag.
5. Isi artikel.

Validasi dilakukan menggunakan PHP pada sisi server.

Ketentuan validasi:

- Judul wajib diisi.
- Kategori wajib diisi.
- Status wajib dipilih.
- Tag wajib diisi.
- Isi artikel wajib diisi.

Jika terdapat input yang kosong, sistem menampilkan pesan kesalahan.

Data input yang sudah dimasukkan tetap ditampilkan kembali ketika validasi gagal sehingga pengguna tidak perlu mengisi ulang seluruh form.

## Pengujian

Pengujian dilakukan dengan beberapa kondisi:

1. Mengirim form dalam keadaan kosong.
2. Mengisi sebagian field.
3. Mengisi seluruh field dengan benar.

## Hasil

Form dinamis berhasil dijalankan. Validasi input berjalan, pesan kesalahan ditampilkan, input tetap dipertahankan ketika validasi gagal, dan data dapat ditampilkan ketika seluruh field telah diisi dengan benar.

---

# 8. Latihan 11 C – Database Artikel

## Tujuan

Menerapkan koneksi database, operasi CRUD, dan prepared statement menggunakan PDO.

## Implementasi

Class Database terdapat pada:

`class/database.php`

Class Database bertanggung jawab untuk:

- Membuat koneksi ke database.
- Membaca data user.
- Menambahkan data user.
- Mengubah data user.
- Menghapus data user.
- Membaca data artikel.
- Menambahkan data artikel.
- Mengubah data artikel.
- Menghapus data artikel.

Koneksi database menggunakan PDO.

Query SQL menggunakan prepared statement untuk operasi yang menerima input pengguna.

## Operasi Artikel

### Read

Menampilkan seluruh data artikel dari database.

### Create

Menambahkan artikel dengan data:

- Judul.
- Kategori.
- Status.
- Tag.
- Isi.

### Update

Mengubah data artikel berdasarkan ID.

### Delete

Menghapus artikel berdasarkan ID.

## Pengujian

Pengujian dilakukan terhadap operasi:

1. Membaca data artikel.
2. Menambahkan artikel.
3. Mengubah artikel.
4. Menghapus artikel.
5. Menguji input yang mengandung tanda kutip dan karakter khusus.

## Hasil

Class Database berhasil digunakan untuk operasi CRUD artikel. Prepared statement digunakan untuk menjalankan query dengan parameter sehingga input pengguna tidak langsung digabungkan ke query SQL.

---

# 9. Latihan 11 D – Routing dan Template

## Tujuan

Menerapkan modularisasi aplikasi, routing, template, front controller, dan whitelist route.

## A. Front Controller

File `index.php` utama berfungsi sebagai front controller.

Front controller menjadi pintu masuk utama aplikasi. Setiap request diarahkan melalui index.php untuk menentukan module yang akan ditampilkan.

## B. Routing

Routing digunakan untuk menentukan halaman berdasarkan URL.

Route yang telah didaftarkan:

| Route           | File                       |
| --------------- | -------------------------- |
| Home            | Home                       |
| artikel         | module/artikel/index.php   |
| artikel/tambah  | module/artikel/tambah.php  |
| artikel/ubah    | module/artikel/ubah.php    |
| kategori        | module/kategori/index.php  |
| kategori/tambah | module/kategori/tambah.php |
| kategori/ubah   | module/kategori/ubah.php   |
| user            | module/user/index.php      |
| user/tambah     | module/user/tambah.php     |
| user/ubah       | module/user/ubah.php       |
| user/hapus      | module/user/hapus.php      |

## C. Whitelist Route

Router menggunakan whitelist untuk membatasi route yang dapat diakses.

Jika route tersedia di dalam daftar, router akan memanggil file module yang sesuai.

Jika route tidak terdaftar, aplikasi menampilkan halaman:

`404 - Halaman Tidak Ditemukan`

Whitelist membantu mencegah pemanggilan file yang tidak diizinkan.

## D. Template

Template digunakan untuk menyimpan tampilan yang digunakan secara bersama-sama.

Template yang dibuat:

- `header.php`
- `sidebar.php`
- `footer.php`

Header digunakan untuk bagian atas halaman.

Sidebar digunakan untuk navigasi aplikasi.

Footer digunakan untuk bagian bawah halaman.

## E. Menu Sidebar

Menu yang tersedia:

- Home.
- Daftar Artikel.
- Tambah Artikel.
- Daftar Kategori.
- Tambah Kategori.
- Daftar User.
- Tambah User.

## F. Modul Kategori

Modul Kategori dibuat dengan tiga halaman:

- `module/kategori/index.php` untuk menampilkan daftar kategori.
- `module/kategori/tambah.php` untuk menambahkan kategori.
- `module/kategori/ubah.php` untuk mengubah kategori.

Tabel kategori dibuat pada database `latihan_oop`.

Struktur tabel:

```sql
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
);
```

Class Database ditambahkan method:

- `getCategories()`
- `getCategoryById()`
- `insertCategory()`
- `updateCategory()`

---

# 10. Konfigurasi Database

File konfigurasi database:

`config.php`

Konfigurasi yang digunakan:

```php
<?php
define('BASE_URL', '/lab10_php_oop/');
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'latihan_oop');
?>
```

Konfigurasi dipisahkan agar pengaturan database dan URL aplikasi lebih mudah dikelola.

---

# 11. Konfigurasi .htaccess

File `.htaccess` digunakan untuk mengatur URL routing melalui Apache.

```apache
Options -Indexes
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?mod=$1 [QSA,L]
```

Penjelasan:

- `Options -Indexes` mencegah directory listing.
- `RewriteEngine On` mengaktifkan URL rewrite.
- `RewriteCond %{REQUEST_FILENAME} !-f` memeriksa bahwa request bukan file yang sudah ada.
- `RewriteCond %{REQUEST_FILENAME} !-d` memeriksa bahwa request bukan direktori yang sudah ada.
- `RewriteRule` meneruskan URL ke index.php dengan parameter mod.
- `QSA` mempertahankan parameter query tambahan.
- `L` menghentikan proses rewrite setelah aturan tersebut diterapkan.

---

# 12. Debugging dan Permasalahan Umum

| Gejala                  | Kemungkinan Penyebab                    | Pemeriksaan/Perbaikan                       |
| ----------------------- | --------------------------------------- | ------------------------------------------- |
| Class not found         | File class belum dimuat atau path salah | Periksa require_once dan gunakan **DIR**.   |
| Cannot redeclare class  | Class dimuat berulang                   | Gunakan require_once.                       |
| Koneksi database gagal  | Konfigurasi salah atau MySQL mati       | Periksa config.php dan service MySQL.       |
| Unknown table/column    | Skema tidak sesuai query                | Cocokkan nama tabel dan kolom.              |
| Data tidak tersimpan    | Validasi atau query gagal               | Periksa POST, hasil execute, dan error log. |
| 404 dari router         | Route belum terdaftar                   | Periksa segmen URL dan whitelist.           |
| .htaccess tidak bekerja | mod_rewrite atau RewriteBase salah      | Periksa konfigurasi Apache.                 |
| CSS tidak tampil        | Path aset salah                         | Periksa URL aset pada browser.              |

---

# 13. Pertanyaan Pemahaman

### 1. Jelaskan perbedaan class dan object dengan contoh.

Class adalah cetakan atau rancangan untuk membuat object. Object adalah hasil dari class yang memiliki atribut dan method. Contohnya class Produk digunakan untuk membuat object Laptop.

### 2. Apa fungsi constructor dan kapan \_\_construct() dijalankan?

Constructor berfungsi menginisialisasi object, misalnya mengisi nilai awal atribut. Method \_\_construct() dijalankan secara otomatis ketika object dibuat.

### 3. Jelaskan perbedaan public, private, dan protected.

- Public dapat diakses dari mana saja.
- Private hanya dapat diakses dari dalam class itu sendiri.
- Protected dapat diakses dari class itu sendiri dan class turunannya.

### 4. Apa fungsi $this di dalam method class?

$this digunakan untuk merujuk pada object yang sedang digunakan sehingga dapat mengakses atribut dan method milik object tersebut.

### 5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?

Karena class library hanya berisi definisi class, atribut, dan method. Class tersebut tidak menghasilkan tampilan HTML kecuali ada kode yang memanggil method untuk menampilkan halaman.

### 6. Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form.

Class Form dimuat menggunakan require_once, kemudian object dibuat menggunakan new Form(). Setelah itu method pada class dipanggil untuk membuat elemen form seperti input, label, dan tombol.

### 7. Apa tanggung jawab class Database?

Class Database bertanggung jawab mengatur koneksi ke database serta menjalankan operasi CRUD, seperti membaca, menambah, mengubah, dan menghapus data.

### 8. Mengapa konfigurasi koneksi dipisahkan dari class Database?

Agar konfigurasi database lebih mudah dikelola, kode lebih terstruktur, dan perubahan informasi koneksi tidak perlu dilakukan langsung pada class Database.

### 9. Apa perbedaan module dan template?

Module berisi proses dan fungsi utama aplikasi, seperti pengelolaan artikel, user, dan kategori. Template berisi bagian tampilan yang digunakan bersama, seperti header, sidebar, dan footer.

### 10. Apa fungsi index.php sebagai front controller?

index.php berfungsi sebagai pintu masuk utama aplikasi, menerima request, menentukan route, dan memanggil module yang sesuai.

### 11. Bagaimana .htaccess meneruskan URL ke index.php?

.htaccess menggunakan RewriteEngine, RewriteCond, dan RewriteRule untuk mengarahkan URL yang bukan file atau folder langsung ke index.php dengan parameter mod.

### 12. Mengapa router perlu whitelist route?

Whitelist route digunakan untuk membatasi halaman yang boleh diakses, mencegah pemanggilan file sembarangan, dan meningkatkan keamanan aplikasi.

### 13. Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?

SQL injection adalah serangan dengan memasukkan perintah SQL berbahaya melalui input pengguna. Prepared statement memisahkan query SQL dari data input sehingga input tidak mudah dianggap sebagai perintah SQL.

### 14. Jelaskan alur request browser hingga konten modul ditampilkan.

Browser mengirim request ke server Apache. URL diproses oleh .htaccess dan diteruskan ke index.php. Router memeriksa whitelist, kemudian memuat header, sidebar, module yang sesuai, dan footer. Hasilnya dikirim kembali ke browser untuk ditampilkan.

---

## 16. Dokumentasi Hasil Praktikum

Dokumentasi praktikum dilakukan dengan mengambil screenshot kode program pada Visual Studio Code dan hasil pengujian pada browser. Dokumentasi ini digunakan sebagai bukti proses pengerjaan dan hasil dari setiap latihan.

## A. Latihan 10 – Modularisasi dan CRUD User

### 1. Tampilan Daftar User

Menampilkan halaman daftar user yang berhasil dibuka melalui aplikasi.

### 3. Tampilan Tambah User

Menampilkan form untuk menambahkan data user baru.
![hasil](ss/![alt text](<ss/Screenshot 2026-11-30 201116.png>)

### 4. Tampilan Hasil Tambah User

Menampilkan data user yang berhasil disimpan dan muncul pada daftar user.
![hasil](ss/![alt text](<ss/Screenshot 2026-11-30 201504.png>)

### 5. Tampilan ubah user

Menampilkan form untuk mengubah data user.
![hasil](ss/![alt text](<ss/Screenshot 2026-11-30 202059.png>)

### 6. Tampilan Hasil Ubah User

Menampilkan data user setelah berhasil diperbarui.
![alt text](<ss/Screenshot 2026-11-30 202335.png>)

### 7. Tampilan Hapus User

Menampilkan hasil penghapusan data user dari daftar.
![alt text](<ss/Screenshot 2026-11-30 202735.png>)

---

## B. Latihan 11 A – Class Produk

### 1. Kode Class Produk

Menampilkan implementasi class Produk, atribut private, constructor, dan method.
![alt text](<ss/Screenshot 2026-11-30 203111.png>)

### 2. Hasil Pengujian Class Produk

Menampilkan hasil object Produk berupa informasi laptop, harga, dan stok setelah dilakukan perubahan.
![alt text](<ss/Screenshot 2026-11-30 203316.png>)

---

## C. Latihan 11 B – Form Dinamis

### 1. Kode Form Dinamis

Menampilkan kode pembuatan form artikel menggunakan PHP.

<?php
// Menyiapkan data input
$data = [
    'judul' => '',
    'kategori' => '',
    'status' => '',
    'tag' => '',
    'isi' => ''
];

// Menyiapkan pesan kesalahan
$error = [];

// Jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Mengambil data dari form
    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    // Validasi server-side
    foreach ($data as $key => $value) {
        if ($value === '') {
            $error[$key] = ucfirst($key) . ' wajib diisi.';
        }
    }

    // Jika tidak ada error
    if (empty($error)) {
        echo "<h2>Form berhasil dikirim!</h2>";
        echo "<h3>Data Artikel</h3>";
        echo "Judul: " . htmlspecialchars($data['judul']) . "<br>";
        echo "Kategori: " . htmlspecialchars($data['kategori']) . "<br>";
        echo "Status: " . htmlspecialchars($data['status']) . "<br>";
        echo "Tag: " . htmlspecialchars($data['tag']) . "<br>";
        echo "Isi: " . nl2br(htmlspecialchars($data['isi'])) . "<br>";

        echo '<p><a href="latihan11_form.php">Tambah artikel lagi</a></p>';
        exit;
    }
}

// Fungsi untuk mempertahankan input
function nilai($data, $field)
{
    return htmlspecialchars($data[$field], ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Artikel Dinamis</title>
</head>

<body>

    <h2>Form Artikel</h2>

    <form method="POST">

        <p>
            <label>Judul Artikel</label><br>
            <input type="text" name="judul" value="<?= nilai($data, 'judul') ?>">
            <?php if (isset($error['judul'])): ?>
                <span style="color:red"><?= $error['judul'] ?></span>
            <?php endif; ?>
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="kategori">
                <option value="">-- Pilih Kategori --</option>
                <option value="Teknologi" <?= $data['kategori'] == 'Teknologi' ? 'selected' : '' ?>>Teknologi</option>
                <option value="Pendidikan" <?= $data['kategori'] == 'Pendidikan' ? 'selected' : '' ?>>Pendidikan</option>
                <option value="Berita" <?= $data['kategori'] == 'Berita' ? 'selected' : '' ?>>Berita</option>
            </select>
            <?php if (isset($error['kategori'])): ?>
                <span style="color:red"><?= $error['kategori'] ?></span>
            <?php endif; ?>
        </p>

        <p>
            <label>Status</label><br>
            <select name="status">
                <option value="">-- Pilih Status --</option>
                <option value="Draft" <?= $data['status'] == 'Draft' ? 'selected' : '' ?>>Draft</option>
                <option value="Publish" <?= $data['status'] == 'Publish' ? 'selected' : '' ?>>Publish</option>
            </select>
            <?php if (isset($error['status'])): ?>
                <span style="color:red"><?= $error['status'] ?></span>
            <?php endif; ?>
        </p>

        <p>
            <label>Tag</label><br>
            <input type="text" name="tag" value="<?= nilai($data, 'tag') ?>" placeholder="Contoh: PHP, OOP">
            <?php if (isset($error['tag'])): ?>
                <span style="color:red"><?= $error['tag'] ?></span>
            <?php endif; ?>
        </p>

        <p>
            <label>Isi Artikel</label><br>
            <textarea name="isi" rows="5" cols="40"><?= nilai($data, 'isi') ?></textarea>
            <?php if (isset($error['isi'])): ?>
                <span style="color:red"><?= $error['isi'] ?></span>
            <?php endif; ?>
        </p>

        <button type="submit">Kirim</button>

    </form>

</body>

</html>

### 2. Tampilan Form Artikel

Menampilkan form yang terdiri dari judul, kategori, status, tag, dan isi artikel.
![alt text](<ss/Screenshot 2026-11-30 203641.png>)

### 3. Hasil Validasi Form Kosong

Menampilkan pesan kesalahan ketika form dikirim tanpa mengisi data.
![alt text](<ss/Screenshot 2026-11-30 203939.png>)

### 4. Hasil Validasi Form Sebagian

Menampilkan pesan validasi ketika beberapa field belum diisi dan data yang sudah dimasukkan tetap dipertahankan.
![alt text](<ss/Screenshot 2026-11-30 203939.png>)

### 5. Hasil Pengisian Form Berhasil

Menampilkan hasil ketika seluruh field telah diisi dengan benar.
![alt text](<ss/Screenshot 2026-11-30 204406.png>)

### 6. domentasi

![alt text](<ss/Screenshot 2026-11-30 204716.png>)
![alt text](<ss/Screenshot 2026-11-30 204751.png>)
![alt text](<ss/Screenshot 2026-11-30 204732.png>)

---

## G. Kesimpulan Dokumentasi

Dokumentasi screenshot digunakan untuk menunjukkan proses pengerjaan praktikum secara bertahap, mulai dari penulisan kode, konfigurasi database, pengujian CRUD, pembuatan form, modularisasi, routing, hingga debugging.

Dokumentasi ini menjadi bukti bahwa praktikum telah dilakukan dan hasil program telah diuji sesuai dengan materi yang dipelajari.

# Praktikum 11

# 14. Pengembangan Aplikasi – Autentikasi dan Hak Akses

## A. Sistem Register

Fitur Register digunakan untuk membuat akun pengguna baru.

Pada proses pendaftaran, pengguna mengisi:

- Nama
- Email
- Password
- Konfirmasi Password

Password disimpan menggunakan fungsi `password_hash()` agar tidak disimpan dalam bentuk teks biasa.

## B. Sistem Login

Fitur Login digunakan untuk masuk ke dalam aplikasi menggunakan email dan password yang telah didaftarkan.

Proses login menggunakan:

- `findUserByEmail()` untuk mencari akun berdasarkan email.
- `password_verify()` untuk memeriksa password.
- Session untuk menyimpan informasi pengguna yang sedang login.

Jika login berhasil, pengguna diarahkan menuju Dashboard.

## C. Sistem Logout

Fitur Logout digunakan untuk mengakhiri sesi pengguna.

Proses logout dilakukan dengan menghapus data session dan mengarahkan pengguna kembali ke halaman Login.

## D. Dashboard

Dashboard merupakan halaman utama setelah pengguna berhasil login.

Informasi yang ditampilkan meliputi:

- Nama pengguna.
- Email pengguna.
- Role atau hak akses pengguna.

## E. Hak Akses Admin dan User

Aplikasi menerapkan pembagian hak akses berdasarkan role.

| Role  | Hak Akses                                                   |
| ----- | ----------------------------------------------------------- |
| Admin | Mengakses Dashboard, Artikel, Kategori, dan Manajemen User. |
| User  | Mengakses Dashboard, Artikel, dan Kategori.                 |

Pembatasan hak akses dilakukan menggunakan method:

- `Auth::check()`
- `Auth::user()`
- `Auth::requireLogin()`
- `Auth::requireRole()`

Pengguna yang belum login akan diarahkan ke halaman Login. Pengguna dengan role User tidak dapat mengakses halaman khusus Admin.

## F. Tampilan Aplikasi

Tampilan aplikasi dikembangkan menggunakan HTML dan CSS dengan desain dashboard modern.

Bagian tampilan meliputi:

- Header aplikasi.
- Sidebar navigasi.
- Area konten utama.
- Footer aplikasi.

Desain menggunakan kombinasi warna biru dan putih agar tampilan lebih rapi, nyaman dilihat, dan mudah digunakan.

## G. Keamanan Aplikasi

Beberapa penerapan keamanan yang digunakan:

1. Password disimpan menggunakan `password_hash()`.
2. Password diperiksa menggunakan `password_verify()`.
3. Session digunakan untuk mengelola status login.
4. `session_regenerate_id(true)` digunakan setelah login berhasil.
5. Hak akses diperiksa menggunakan method Auth.
6. Penggunaan `htmlspecialchars()` untuk membantu mencegah output HTML yang tidak aman.

## H. Hasil Pengujian

Pengujian dilakukan dengan beberapa kondisi:

1. Mendaftarkan akun pengguna baru.
2. Login menggunakan akun yang telah terdaftar.
3. Mengakses Dashboard setelah login.
4. Melakukan Logout.
5. Mengakses halaman tanpa login.
6. Menguji akses halaman User menggunakan role Admin.
7. Menguji pembatasan akses menggunakan role User.

Hasil pengujian menunjukkan bahwa sistem autentikasi dan pembagian hak akses dapat berjalan sesuai dengan role pengguna.

---

## Dokumentasi

![alt text](ss/prak11.1.png)
![alt text](ss/prak11.login.png)
![alt text](ss/prak11.register.png)
![alt text](ss/prak11.register2.png)
![alt text](ss/prak11.masuk.png)
![alt text](ss/prak11.admnbsmngbh.png)
![alt text](ss/prak11.nvgsiAdmin.png)

## Sebagai user

![alt text](ss/prak11.user.png)
![alt text](ss/prak11.nvgsiUser.png)

## Kesimpulan Pengembangan

Pengembangan aplikasi berhasil menambahkan sistem autentikasi, dashboard, pengelolaan session, serta pembagian hak akses Admin dan User. Dengan penambahan fitur tersebut, aplikasi modular PHP menjadi lebih lengkap dan memiliki pengelolaan akses pengguna yang lebih terstruktur.

# README – Praktikum Modul 12

## Integrasi API REST, JSON, Fetch, dan AJAX

### Identitas Mahasiswa

- **Nama:** Deti Kurnia
- **NIM:** 312510283
- **Mata Kuliah:** Praktikum Pemrograman Web
- **Modul:** 12 – Integrasi API REST, JSON, Fetch, dan AJAX

---

## 1. Deskripsi Praktikum

Praktikum Modul 12 membahas penerapan REST API menggunakan PHP, JSON, Fetch API, dan AJAX pada project PHP OOP yang telah dibuat pada praktikum sebelumnya.

Pada praktikum ini, aplikasi dikembangkan agar dapat mengambil, menambahkan, mengubah, dan menghapus data artikel melalui API tanpa harus memuat ulang halaman.

API menggunakan database MySQL dengan koneksi PDO.

## 2. Tujuan Praktikum

1. Memahami konsep REST API.
2. Memahami pertukaran data menggunakan format JSON.
3. Mengimplementasikan HTTP method GET, POST, PUT, dan DELETE.
4. Menggunakan Fetch API untuk berkomunikasi dengan server.
5. Mengimplementasikan AJAX tanpa reload halaman.
6. Menerapkan validasi data dan autentikasi pengguna.
7. Menguji API menggunakan browser dan Developer Tools.

## 3. Teknologi yang Digunakan

- PHP 8.3
- MySQL
- phpMyAdmin
- XAMPP
- PDO (PHP Data Objects)
- JavaScript
- Fetch API
- JSON
- HTML

## 4. Struktur File

File dan folder yang digunakan dalam praktikum ini:

```text
lab10_php_oop/
│
├── api/
│   └── artikel.php
│
├── assets/
│   └── js/
│       └── artikel-api.js
│
├── class/
│   ├── Auth.php
│   └── database.php
│
├── module/
│   └── artikel/
│       └── api-demo.php
│
├── config.php
├── index.php
└── README.md
```

## 5. Implementasi Praktikum

### A. Membuat API Artikel

File: `api/artikel.php`

File ini berfungsi sebagai endpoint REST API untuk mengelola data artikel.

API menggunakan beberapa HTTP method:

| Method | Fungsi                           |
| ------ | -------------------------------- |
| GET    | Mengambil seluruh data artikel   |
| POST   | Menambahkan artikel baru         |
| PUT    | Mengubah artikel berdasarkan ID  |
| DELETE | Menghapus artikel berdasarkan ID |

Data yang dikirim dan diterima menggunakan format JSON.

### B. Implementasi GET

GET digunakan untuk mengambil data artikel dari database.

Proses:

1. API menerima permintaan GET.
2. Mengambil data menggunakan fungsi `getArticles()`.
3. Mengubah hasil query menjadi JSON.
4. Mengirimkan respons dengan HTTP status 200.

Contoh respons:

```json
{
  "success": true,
  "message": "Data artikel berhasil diambil",
  "data": []
}
```

### C. Implementasi POST

POST digunakan untuk menambahkan artikel baru.

Data yang dikirim meliputi:

- Judul
- Kategori
- Status
- Tag
- Isi artikel

Sebelum disimpan, API melakukan validasi data dan memeriksa autentikasi serta role admin.

Jika berhasil, API mengirimkan HTTP status 201.

### D. Implementasi PUT

PUT digunakan untuk memperbarui data artikel berdasarkan ID.

Data artikel yang diperbarui meliputi judul, kategori, status, tag, dan isi artikel.

API memeriksa ID artikel, memvalidasi data, serta memastikan pengguna memiliki hak akses admin.

Jika berhasil, API mengirimkan HTTP status 200.

### E. Implementasi DELETE

DELETE digunakan untuk menghapus artikel berdasarkan ID.

API memeriksa autentikasi, hak akses admin, dan validitas ID artikel sebelum melakukan penghapusan melalui fungsi `deleteArticle()`.

Jika berhasil, API mengirimkan HTTP status 200.

### F. Implementasi Fetch API dan AJAX

File: `assets/js/artikel-api.js`

JavaScript menggunakan Fetch API untuk berkomunikasi dengan endpoint `api/artikel.php`.

Fungsi yang diterapkan:

- `loadArtikel()` untuk mengambil dan menampilkan data artikel.
- Event listener form untuk mengirim data artikel menggunakan POST.
- Menampilkan pesan berhasil atau gagal.
- Memperbarui daftar artikel setelah artikel berhasil ditambahkan tanpa reload halaman.

### G. Halaman API Demo

File: `module/artikel/api-demo.php`

Halaman ini digunakan untuk:

- Menampilkan daftar artikel dari API.
- Menyediakan form tambah artikel.
- Menampilkan pesan hasil proses.
- Memanggil file JavaScript `artikel-api.js`.

Halaman dapat diakses melalui:

```text
http://localhost/lab10_php_oop/artikel/api-demo
```

## 6. Pengujian API

Pengujian dilakukan menggunakan Google Chrome Developer Tools pada tab Console.

Hasil pengujian:

| No. | Skenario Pengujian                                               | HTTP Status | Hasil          |
| --- | ---------------------------------------------------------------- | ----------: | -------------- |
| 1   | GET mengambil data artikel                                       |         200 | Berhasil       |
| 2   | POST menambahkan artikel                                         |         201 | Berhasil       |
| 3   | POST dengan data tidak lengkap                                   |         400 | Berhasil diuji |
| 4   | POST tanpa login                                                 |         401 | Berhasil diuji |
| 5   | PUT mengubah artikel                                             |         200 | Berhasil       |
| 6   | DELETE menghapus artikel                                         |         200 | Berhasil       |
| 7   | Menggunakan method tidak didukung (PUT sebelum implementasi PUT) |         405 | Berhasil diuji |

### Hasil Pengujian POST

Artikel berhasil ditambahkan ke database dengan data percobaan:

- Judul: `bljr pemprogram web`
- Kategori: `pendidikan`
- Status: `publish`
- Tag: `php,oop`

Artikel berhasil ditampilkan pada halaman API Demo tanpa memuat ulang halaman.

### Hasil Pengujian PUT

Artikel dengan ID 2 berhasil diperbarui.

Respons:

```json
{
  "success": true,
  "message": "Artikel berhasil diubah"
}
```

### Hasil Pengujian DELETE

Artikel dengan ID 2 berhasil dihapus dari database.

Respons:

```json
{
  "success": true,
  "message": "Artikel berhasil dihapus"
}
```

## 7. Database

Database yang digunakan adalah:

```text
latihan_oop
```

Tabel yang digunakan:

```text
artikel
```

Kolom tabel artikel:

| Nama Kolom | Tipe Data    |
| ---------- | ------------ |
| id         | int(11)      |
| judul      | varchar(255) |
| kategori   | varchar(100) |
| status     | varchar(50)  |
| tag        | varchar(255) |
| isi        | text         |
| created_at | timestamp    |

Pengelolaan database dilakukan menggunakan PDO dengan prepared statement untuk menjalankan query.

## 8. Keamanan API

Beberapa mekanisme keamanan yang diterapkan:

1. Memeriksa status login pengguna untuk operasi POST, PUT, dan DELETE.
2. Memastikan hanya pengguna dengan role `admin` yang dapat mengelola artikel melalui API.
3. Melakukan validasi data sebelum diproses.
4. Menggunakan prepared statement untuk query database.
5. Menggunakan HTTP status code sesuai kondisi permintaan.
6. Mengirimkan respons JSON ketika terjadi kesalahan.

## 9.Dokumentasi

![alt text](ss/prak13.1.png)
![alt text](ss/prak13.2.png)
![alt text](ss/prak13.3.png)
![alt text](ss/13.4.png)
![alt text](ss/prak13.5.png)
![alt text](ss/13.6.png)
![alt text](ss/prak13.7.png)

## 10. Pertanyaan Pemahaman dan Jawaban

### 1. Apa perbedaan API dan REST API?

API (Application Programming Interface) adalah antarmuka yang memungkinkan dua aplikasi atau sistem saling berkomunikasi.

REST API adalah salah satu jenis API yang menggunakan prinsip REST dan HTTP method untuk mengakses serta mengelola resource.

### 2. Apa fungsi endpoint?

Endpoint adalah alamat URL yang digunakan client untuk mengakses resource atau layanan pada server.

Contoh:

```text
http://localhost/lab10_php_oop/api/artikel.php
```

### 3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.

- GET: Mengambil atau membaca data.
- POST: Menambahkan data baru.
- PUT: Memperbarui seluruh data suatu resource.
- PATCH: Memperbarui sebagian data suatu resource.
- DELETE: Menghapus data.

### 4. Mengapa API sering menggunakan JSON?

Karena JSON memiliki format sederhana, ringan, mudah dibaca, dan dapat diproses oleh berbagai bahasa pemrograman. JSON juga cocok digunakan untuk pertukaran data antara frontend dan backend.

### 5. Apa perbedaan request body JSON dengan form-urlencoded?

JSON mengirimkan data dalam format pasangan key dan value yang disusun sebagai objek JSON.

Sementara itu, form-urlencoded mengirimkan data dalam format teks seperti:

```text
judul=Belajar+PHP&isi=Artikel+Percobaan
```

JSON biasanya menggunakan header `Content-Type: application/json`, sedangkan form-urlencoded menggunakan `application/x-www-form-urlencoded`.

### 6. Mengapa response.ok perlu diperiksa sebelum memproses Fetch?

Karena `response.ok` digunakan untuk mengetahui apakah respons HTTP berhasil, yaitu memiliki status dalam rentang 200–299.

Dengan memeriksanya, aplikasi dapat menangani respons gagal seperti 400, 401, atau 500 dengan benar.

### 7. Apa fungsi JSON.stringify() dan response.json()?

- `JSON.stringify()` mengubah objek JavaScript menjadi teks JSON agar dapat dikirim ke server.
- `response.json()` membaca dan mengubah respons JSON dari server menjadi objek JavaScript.

### 8. Mengapa POST harus divalidasi di server?

Karena data yang dikirim dari browser dapat dimanipulasi oleh pengguna. Validasi server memastikan data yang diterima sesuai aturan sebelum disimpan ke database.

### 9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?

Karena browser dapat mengirimkan cookie session secara otomatis ketika melakukan request ke server. Hal ini dapat dimanfaatkan pihak lain untuk mengirimkan request tanpa sepengetahuan pengguna.

Perlindungan CSRF diperlukan agar server dapat memastikan request perubahan data benar-benar berasal dari pengguna atau aplikasi yang sah.

### 10. Apa perbedaan status 401, 403, 404, dan 500?

- 401 Unauthorized: Pengguna belum login atau belum terautentikasi.
- 403 Forbidden: Pengguna sudah terautentikasi tetapi tidak memiliki izin mengakses resource.
- 404 Not Found: Resource atau data yang diminta tidak ditemukan.
- 500 Internal Server Error: Terjadi kesalahan pada server.

---

## 10. Kesimpulan

Berdasarkan praktikum Modul 12, REST API berhasil diimplementasikan pada project PHP OOP menggunakan PHP, MySQL, PDO, JSON, Fetch API, dan AJAX.

Fitur GET, POST, PUT, dan DELETE telah berhasil diuji. Data artikel dapat diambil, ditambahkan, diperbarui, dan dihapus melalui API.

Penggunaan Fetch API memungkinkan komunikasi antara JavaScript dan server tanpa harus melakukan reload halaman.

Dengan demikian, tujuan praktikum untuk memahami integrasi REST API, JSON, Fetch, dan AJAX telah berhasil diterapkan pada aplikasi.

## 11. Kesimpulan

Berdasarkan praktikum Modul 12, REST API berhasil diimplementasikan pada project PHP OOP menggunakan PHP, MySQL, PDO, JSON, Fetch API, dan AJAX.

Fitur GET, POST, PUT, dan DELETE telah berhasil diuji. Data artikel dapat diambil, ditambahkan, diperbarui, dan dihapus melalui API.

Penggunaan Fetch API memungkinkan komunikasi antara JavaScript dan server tanpa harus melakukan reload halaman.

Dengan demikian, tujuan praktikum untuk memahami integrasi REST API, JSON, Fetch, dan AJAX telah berhasil diterapkan pada aplikasi.

# Praktikum PHP OOP – Modul 13

## Testing, Debugging, Evaluasi Performa, dan Usability

### Identitas Mahasiswa

- **Nama:** Deti Kurnia
- **NIM:** 312510283
- **Mata Kuliah:** Pemrograman Web
- **Project:** Aplikasi Manajemen Artikel Berbasis PHP OOP

---

## 1. Deskripsi Project

Project ini merupakan aplikasi web sederhana berbasis PHP dengan konsep Object-Oriented Programming (OOP). Aplikasi digunakan untuk mengelola data artikel melalui fitur autentikasi pengguna, dashboard, serta operasi CRUD (Create, Read, Update, Delete).

Pada Modul 13, project dikembangkan dan diuji untuk memastikan fitur berjalan dengan baik, menemukan kesalahan program, serta mengevaluasi performa dan kemudahan penggunaan aplikasi.

## 2. Teknologi yang Digunakan

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Fetch API
- XAMPP
- Visual Studio Code
- Google Chrome DevTools dan Lighthouse

## 3. Persiapan dan Instalasi

1. Pastikan XAMPP sudah terinstal.
2. Aktifkan Apache dan MySQL melalui XAMPP Control Panel.
3. Letakkan folder project di dalam direktori `htdocs`.
4. Buat database dengan nama `latihan_oop`.
5. Sesuaikan konfigurasi database pada file yang tersedia di folder `class`.
6. Buka browser dan akses:

   `http://localhost/lab10_php_oop/`

## 4. Fitur Aplikasi

### A. Autentikasi

- Login pengguna.
- Validasi username dan password.
- Pembatasan akses halaman untuk pengguna yang belum login.
- Logout pengguna.

### B. Manajemen Artikel

- Menampilkan daftar artikel.
- Menambahkan artikel.
- Mengubah artikel.
- Menghapus artikel.
- Validasi input artikel.

### C. API Artikel

- Mengambil data artikel menggunakan GET.
- Menambahkan data artikel menggunakan POST.
- Mengubah data artikel menggunakan PUT.
- Menghapus data artikel menggunakan DELETE.
- Mengembalikan respons dalam format JSON.

## 5. Struktur Folder Project

```text
lab10_php_oop/
│
├── api/
│   ├── artikel.php
│   └──
│
├── assets/
│   └── js/
│       └── artikel-api.js
│
├── class/
│   ├── database.php
│   └── Auth.php
│
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   ├── hapus.php
│   │   └── api-demo.php
│   │
│   ├── auth/
│   └── dashboard/
│
├── template/
├── config.php
├── index.php
└── README.md
```

_Catatan: Struktur di atas merupakan gambaran folder utama project._

## 6. Hasil Pengujian Modul 13

Pengujian dilakukan untuk memeriksa autentikasi, akses halaman, pengelolaan artikel, dan API.

| Kode  | Skenario Pengujian                              | Hasil |
| ----- | ----------------------------------------------- | ----- |
| TC-01 | Login dengan akun valid                         | PASS  |
| TC-02 | Login dengan password salah                     | PASS  |
| TC-03 | Mengakses dashboard tanpa login                 | PASS  |
| TC-04 | Logout dan mengakses kembali dengan tombol Back | PASS  |
| TC-05 | Mengirim form artikel kosong                    | PASS  |
| TC-06 | Menambahkan artikel baru                        | PASS  |
| TC-07 | Mengubah artikel                                | PASS  |
| TC-08 | Menghapus artikel                               | PASS  |
| TC-09 | Mengambil data melalui API GET                  | PASS  |
| TC-10 | Menguji validasi input API/form                 | PASS  |

## 7. Debugging dan Perbaikan

Selama proses pengujian ditemukan beberapa masalah yang kemudian diperbaiki.

### Masalah 1: Artikel tidak tersimpan ke database

**Penyebab:** Proses penambahan artikel sebelumnya hanya menampilkan pesan berhasil tanpa menjalankan proses penyimpanan ke database.

**Perbaikan:** Menambahkan proses penyimpanan menggunakan method `insertArticle()` pada class Database.

**Hasil:** Artikel berhasil disimpan dan ditampilkan pada halaman daftar artikel.

### Masalah 2: Class Database tidak ditemukan

**Penyebab:** File database.php belum dipanggil pada halaman artikel.

**Perbaikan:** Menambahkan `require_once` dengan path yang sesuai pada file tambah.php dan index.php.

**Hasil:** Class Database dapat digunakan dan halaman artikel berjalan kembali.

## 8. Hasil Audit Performa

Audit dilakukan menggunakan Lighthouse pada Google Chrome.

| Halaman        | Performance | Accessibility | Best Practices | SEO |
| -------------- | ----------: | ------------: | -------------: | --: |
| Login          |         100 |            79 |            100 | 100 |
| Daftar Artikel |         100 |            87 |            100 |  90 |

Hasil menunjukkan bahwa kedua halaman memperoleh skor Performance 100. Masih terdapat peluang peningkatan pada Accessibility dan SEO.

_Catatan: Nilai di atas merupakan hasil audit yang telah diperoleh. Perbandingan sebelum dan sesudah optimasi belum dicatat._

## 9. Evaluasi Usability

Evaluasi usability simulasi dilakukan menggunakan lima skenario tugas.

| Skenario                   | Penilaian |
| -------------------------- | --------: |
| Memahami tampilan dan menu |         4 |
| Menemukan daftar artikel   |         4 |
| Menambahkan artikel        |         4 |
| Mengedit artikel           |         5 |
| Logout                     |         5 |

**Rata-rata nilai: 4,4 dari 5.**

Masukan yang diperoleh:

- Navigasi mudah dipahami karena nama menu tertulis jelas.
- Penambahan artikel terbantu oleh petunjuk yang tersedia.
- Fitur edit dan logout dinilai sangat mudah digunakan.
- Alternatif memasukkan kata sandi secara manual berguna apabila metode autentikasi lain tidak dapat digunakan.

**Catatan:** Penilaian ini merupakan simulasi, bukan hasil pengujian dari tiga responden sungguhan. Evaluasi dengan minimal tiga responden tetap perlu dilakukan untuk memenuhi persyaratan praktikum.

## 10. Kesimpulan

Berdasarkan pengujian yang telah dilakukan, fitur autentikasi, pengelolaan artikel, dan API telah berhasil melewati sepuluh skenario pengujian yang dicatat.

Proses debugging juga berhasil memperbaiki masalah penyimpanan artikel dan pemanggilan class Database. Hasil audit Lighthouse menunjukkan skor Performance 100 pada halaman login dan daftar artikel.

Evaluasi usability simulasi memberikan rata-rata nilai 4,4 dari 5. Namun, pengujian langsung kepada minimal tiga responden masih diperlukan agar evaluasi usability memenuhi ketentuan praktikum.
