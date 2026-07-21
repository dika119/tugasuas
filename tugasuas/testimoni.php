<?php
session_start();

if(!isset($_SESSION['nama'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Testimoni | Ruang Kaos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f5f1e8;
    font-family:Arial, Helvetica, sans-serif;
}

.navbar{
    background:#f5f1e8;
    border-bottom:2px solid #222;
}

.navbar-brand{
    font-size:32px;
    font-weight:800;
}

.navbar-brand span{
    color:#d9534f;
}

.judul{
    padding:60px 0 30px;
    text-align:center;
}

.card-testimoni{
    background:#fff;
    border-radius:20px;
    padding:30px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    margin-bottom:30px;
}

.bintang{
    color:#ffc107;
    font-size:20px;
}

.nama{
    font-weight:bold;
    margin-top:15px;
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

<a href="home.php" class="btn btn-outline-dark">
<i class="bi bi-house"></i>
Beranda
</a>

</div>

</div>

</nav>

<section class="judul">

<div class="container">

<h1>Testimoni Pelanggan</h1>

<p>Kepuasan pelanggan adalah prioritas kami.</p>

</div>

</section>

<div class="container pb-5">

<div class="row">

<div class="col-md-4">

<div class="card-testimoni">

<div class="bintang">
★★★★★
</div>

<p class="mt-3">
"Bahannya sangat nyaman dipakai, jahitannya rapi dan pengirimannya cepat."
</p>

<p class="nama">
Andi Saputra
</p>

</div>

</div>

<div class="col-md-4">

<div class="card-testimoni">

<div class="bintang">
★★★★★
</div>

<p class="mt-3">
"Kaos sesuai gambar, kualitas premium dan harganya terjangkau."
</p>

<p class="nama">
Rina Amelia
</p>

</div>

</div>

<div class="col-md-4">

<div class="card-testimoni">

<div class="bintang">
★★★★★
</div>

<p class="mt-3">
"Sudah beberapa kali beli di Ruang Kaos, selalu puas dengan produknya."
</p>

<p class="nama">
Budi Santoso
</p>

</div>

</div>

</div>

</div>

</body>
</html>