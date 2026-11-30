<?php

class Produk
{
    // Property private (tidak bisa diakses langsung dari luar class)
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    // Constructor
    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    // Mengubah harga produk
    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) {
            $this->harga = $hargaBaru;
            echo "Harga berhasil diubah.<br>";
        } else {
            echo "Harga tidak boleh negatif.<br>";
        }
    }

    // Menambah stok produk
    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += $jumlah;
            echo "Stok berhasil ditambahkan.<br>";
        } else {
            echo "Jumlah stok harus lebih dari 0.<br>";
        }
    }

    // Menampilkan informasi produk
    public function tampilkanInfo()
    {
        echo "<h3>Informasi Produk</h3>";
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . "<br>";
    }
}

?>

?>