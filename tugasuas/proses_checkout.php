<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

// Cek keranjang
if (!isset($_SESSION['keranjang']) || count($_SESSION['keranjang']) == 0) {
    echo "<script>
            alert('Keranjang masih kosong!');
            window.location='produk.php';
          </script>";
    exit;
}

// Ambil data dari form
$nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$telepon  = mysqli_real_escape_string($koneksi, $_POST['telepon']);
$metode   = mysqli_real_escape_string($koneksi, $_POST['metode']);

// Hitung total
$total = 0;

foreach ($_SESSION['keranjang'] as $item) {
    $total += $item['harga'] * $item['jumlah'];
}

// Simpan ke database
$query = mysqli_query($koneksi,"
INSERT INTO checkout
(nama_pembeli, alamat, telepon, metode_pembayaran, total)
VALUES
('$nama','$alamat','$telepon','$metode','$total')
");

// Jika berhasil
if($query){

    // Kosongkan keranjang
    unset($_SESSION['keranjang']);

    echo "<script>
            alert('Pesanan berhasil dibuat!');
            window.location='pesanan_berhasil.php';
          </script>";

}else{

    echo "<script>
            alert('Pesanan gagal disimpan!');
            window.location='checkout.php';
          </script>";

}
?>