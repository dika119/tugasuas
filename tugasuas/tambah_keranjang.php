<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

// Cek ID produk
if (!isset($_GET['id'])) {
    header("Location: produk.php");
    exit;
}

$id = (int)$_GET['id'];

// Ambil data produk
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
$produk = mysqli_fetch_assoc($query);

if (!$produk) {
    echo "<script>
        alert('Produk tidak ditemukan!');
        window.location='produk.php';
    </script>";
    exit;
}

// Jika keranjang belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Jika produk sudah ada di keranjang
if (isset($_SESSION['keranjang'][$id])) {

    $_SESSION['keranjang'][$id]['jumlah']++;

} else {

    $_SESSION['keranjang'][$id] = [
        "id_produk"   => $produk['id_produk'],
        "nama_produk" => $produk['nama_produk'],
        "harga"       => $produk['harga'],
        "gambar"      => $produk['gambar'],
        "jumlah"      => 1
    ];

}

// Pindah ke halaman keranjang
header("Location: keranjang.php");
exit;
?>