<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Ruang Kaos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="css/home.css">

</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg fixed-top">

<div class="container">

<a class="navbar-brand fw-bold" href="home.php">

RUANG <span>KAOS</span>

</a>

<button class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
id="menu">

<ul class="navbar-nav mx-auto">

<li class="nav-item">

<a class="nav-link active"
href="home.php">

Beranda

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="produk.php">

Produk

</a>

</li>

<li class="nav-item">
    <a class="nav-link" href="testimoni.php">
        Testimoni
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="kontak.php">
        Kontak
    </a>
</li>

</ul>

<div class="d-flex align-items-center">

<a href="keranjang.php"
class="btn btn-light me-3">

<i class="bi bi-cart3"></i>

</a>

<span class="me-3">

Halo,

<b><?= htmlspecialchars($_SESSION['nama']); ?></b>

</span>

<a href="logout.php"
class="btn btn-dark">

Logout

</a>

</div>

</div>

</div>

</nav>

<!-- ================= RUNNING TEXT ================= -->

<div class="marquee">

<div class="track">

<span>

🔥 GRATIS ONGKIR SELURUH INDONESIA •

DISKON 20% UNTUK PEMBELIAN PERTAMA •

BAHAN COTTON COMBED 30s PREMIUM •

LIMITED EDITION •

</span>

<span>

🔥 GRATIS ONGKIR SELURUH INDONESIA •

DISKON 20% UNTUK PEMBELIAN PERTAMA •

BAHAN COTTON COMBED 30s PREMIUM •

LIMITED EDITION •

</span>

</div>

</div>

<!-- ================= HERO ================= -->

<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<span class="badge-distro">

DISTRO LOKAL SEJAK 2019

</span>

<h1>

KAOS

<br>

BUAT

<br>

YANG

<span>

PUNYA

</span>

<br>

CERITA.

</h1>

<p>

Kaos premium dengan desain original,
nyaman dipakai sehari-hari,
cocok untuk semua gaya.

</p>

<div class="mt-4">

<a href="produk.php"
class="btn btn-dark btn-lg">

Belanja Sekarang

</a>

<a href="produk.php"
class="btn btn-outline-dark btn-lg ms-2">

Lihat Produk

</a>

</div>

</div>

<div class="col-lg-6 text-center">

<img src="images/Hero.png" class="img-fluid" alt="Hero">
</div>

</div>

</div>

</section>
<!-- ================= PRODUK PILIHAN ================= -->

<section class="produk py-5">

<div class="container">

<div class="text-center mb-5">

<h2>Produk Pilihan</h2>

<p>
Temukan koleksi kaos terbaik dengan desain original.
</p>

</div>

<div class="row g-4">

<div class="col-lg-4 col-md-6">

<div class="card produk-card">

<img src="images/kaos1.png"
class="card-img-top"
alt="Kaos 1">

<div class="card-body text-center">

<h5>KAOS GRID HITAM</h5>

<p class="harga">

Rp55.000

</p>

<div class="ukuran">

<span>S</span>

<span>M</span>

<span>L</span>

<span>XL</span>

</div>

<a href="detail.php?id=1" class="btn btn-dark w-100 mt-3">
    Lihat Detail
</a>

</div>

</div>

</div>

<div class="col-lg-4 col-md-6">

<div class="card produk-card">

<img src="images/kaos2.png"
class="card-img-top"
alt="Kaos 2">

<div class="card-body text-center">

<h5>KAOS SINYAL HIJAU</h5>

<p class="harga">

Rp65.000

</p>

<div class="ukuran">

<span>S</span>

<span>M</span>

<span>L</span>

<span>XL</span>

</div>

<a href="detail.php?id=2" class="btn btn-dark w-100 mt-3">
    Lihat Detail
</a>

</div>

</div>

</div>

<div class="col-lg-4 col-md-6">

<div class="card produk-card">

<img src="images/kaos3.png"
class="card-img-top"
alt="Kaos 3">

<div class="card-body text-center">

<h5>KAOS OMBAK BIRU</h5>

<p class="harga">

Rp70.000

</p>

<div class="ukuran">

<span>S</span>

<span>M</span>

<span>L</span>

<span>XL</span>

</div>

<a href="detail.php?id=3" class="btn btn-dark w-100 mt-3">
    Lihat Detail
</a>
</div>

</div>

</div>

</div>

</div>

</section>

<!-- ================= PROMO ================= -->

<section class="promo">

<div class="container">

<div class="promo-box">

<h2>

🔥 Diskon 20% Untuk Pembelian Pertama

</h2>

<p>

Gunakan kode promo

<b>RUANG20</b>

saat checkout.

</p>

<a href="produk.php"
class="btn btn-light">

Belanja Sekarang

</a>

</div>

</div>

</section>

<!-- ================= KEUNGGULAN ================= -->

<section class="py-5">

<div class="container">

<div class="row text-center">

<div class="col-md-4">

<h1>🚚</h1>

<h4>Gratis Ongkir</h4>

<p>

Gratis ongkir ke seluruh Indonesia.

</p>

</div>

<div class="col-md-4">

<h1>⭐</h1>

<h4>Kualitas Premium</h4>

<p>

Menggunakan Cotton Combed 30s.

</p>

</div>

<div class="col-md-4">

<h1>🔒</h1>

<h4>Pembayaran Aman</h4>

<p>

Transaksi aman dan terpercaya.

</p>

</div>

</div>

</div>

</section>

<!-- ================= FOOTER ================= -->

<footer id="kontak">

<div class="container">

<div class="row">

<div class="col-md-4">

<h3>

RUANG <span>KAOS</span>

</h3>

<p>

Kaos lokal dengan desain original
untuk semua kalangan.

</p>

</div>

<div class="col-md-4">

<h5>

Kontak

</h5>

<p>

📞 0812-3456-7890

</p>

<p>

📧 info@ruangkaos.com

</p>

</div>

<div class="col-md-4">

<h5>

Alamat

</h5>

<p>

Jl. raya mataram
bayan

</p>

</div>

</div>

<hr>

<p class="text-center">

© 2026 Ruang Kaos |
Dibuat oleh Handika Putra

</p>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>