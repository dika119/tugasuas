<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['nama'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: produk.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($koneksi,"SELECT * FROM produk WHERE id_produk='$id'");
$produk = mysqli_fetch_assoc($data);

if(!$produk){
    echo "Produk tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $produk['nama_produk']; ?> | Ruang Kaos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f7f3ea;
    font-family:Arial, Helvetica, sans-serif;
}

.navbar{
    background:#f7f3ea;
    border-bottom:2px solid #222;
}

.navbar-brand{
    font-size:36px;
    font-weight:bold;
    color:#111;
}

.navbar-brand span{
    color:#d73b35;
}

.detail{
    padding:70px 0;
}

.gambar{
    background:#fff;
    border:2px solid #222;
    border-radius:20px;
    padding:40px;
    text-align:center;
}

.gambar img{
    max-width:100%;
    height:380px;
    object-fit:contain;
}

.info h2{
    font-size:42px;
    font-weight:bold;
}

.info h4{
    margin:20px 0;
    font-size:30px;
}

.ukuran{
    margin:20px 0;
}

.ukuran span{
    display:inline-block;
    border:2px solid #222;
    padding:10px 18px;
    margin-right:10px;
    border-radius:8px;
    font-weight:bold;
}

.btn-dark{
    padding:12px 30px;
    font-weight:bold;
}

.btn-outline-dark{
    padding:12px 30px;
    font-weight:bold;
}

</style>

</head>
<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand" href="home.php">
RUANG <span>KAOS</span>
</a>

<div class="ms-auto">

<a href="produk.php" class="btn btn-outline-dark me-2">
<i class="bi bi-arrow-left"></i>
Produk
</a>

<a href="keranjang.php" class="btn btn-dark">
<i class="bi bi-cart3"></i>
Keranjang
</a>

</div>

</div>

</nav>


<section class="detail">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<div class="gambar">

<img src="images/<?php echo $produk['gambar']; ?>" class="img-fluid">

</div>

</div>


<div class="col-lg-6 info">

<p class="text-secondary">
DISTRO ORIGINAL
</p>

<h2>

<?= $produk['nama_produk']; ?>

</h2>

<h4>

Rp <?= number_format($produk['harga'],0,",","."); ?>

</h4>

<p>

<?= $produk['deskripsi']; ?>

</p>

<div class="ukuran">

<?php

$ukuran = explode(",",$produk['ukuran']);

foreach($ukuran as $u){

?>

<span><?= $u; ?></span>

<?php } ?>

</div>

<br>

<a href="tambah_keranjang.php?id=<?= $produk['id_produk']; ?>"
class="btn btn-dark">

<i class="bi bi-cart-plus"></i>

Tambah ke Keranjang

</a>

<a href="produk.php"
class="btn btn-outline-dark">

Kembali

</a>

</div>

</div>

</div>

</section>

</body>
</html>