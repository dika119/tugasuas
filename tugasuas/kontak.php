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
<title>Kontak | Ruang Kaos</title>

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
    text-align:center;
    padding:60px 0 30px;
}

.card-kontak{
    background:#fff;
    border-radius:20px;
    padding:30px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    transition:.3s;
    height:100%;
}

.card-kontak:hover{
    transform:translateY(-8px);
}

.icon{
    font-size:45px;
    color:#d9534f;
    margin-bottom:15px;
}

.footer{
    text-align:center;
    margin-top:50px;
    color:#777;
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

<h1>Hubungi Kami</h1>

<p>Kami siap membantu jika ada pertanyaan mengenai produk atau pesanan.</p>

</div>

</section>

<div class="container pb-5">

<div class="row g-4">

<div class="col-md-3">

<div class="card-kontak">

<div class="icon">
<i class="bi bi-geo-alt-fill"></i>
</div>

<h4>Alamat</h4>

<p>
Jl. raya mataram<br>
bayan
</p>

</div>

</div>

<div class="col-md-3">

<div class="card-kontak">

<div class="icon">
<i class="bi bi-telephone-fill"></i>
</div>

<h4>Telepon</h4>

<p>
0812-3456-7890
</p>

</div>

</div>

<div class="col-md-3">

<div class="card-kontak">

<div class="icon">
<i class="bi bi-envelope-fill"></i>
</div>

<h4>Email</h4>

<p>
ruangkaos@gmail.com
</p>

</div>

</div>

<div class="col-md-3">

<div class="card-kontak">

<div class="icon">
<i class="bi bi-instagram"></i>
</div>

<h4>Instagram</h4>

<p>
@ruangkaos.id
</p>

</div>

</div>

</div>

<div class="row mt-5">

<div class="col-lg-8 mx-auto">

<div class="card-kontak">

<h3 class="mb-4">Kirim Pesan</h3>

<form>

<div class="mb-3">

<input type="text"
class="form-control"
placeholder="Nama">

</div>

<div class="mb-3">

<input type="email"
class="form-control"
placeholder="Email">

</div>

<div class="mb-3">

<textarea
class="form-control"
rows="5"
placeholder="Tulis pesan..."></textarea>

</div>

<button class="btn btn-dark">
Kirim Pesan
</button>

</form>

</div>

</div>

</div>

<div class="footer">

<p>© 2026 Ruang Kaos. All Rights Reserved.</p>

</div>

</div>

</body>
</html>