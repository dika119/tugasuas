<?php
session_start();
include "koneksi.php";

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
<title>Keranjang | Ruang Kaos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f5f1e8;
    font-family:'Poppins',sans-serif;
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

.card{
    border:none;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.table img{
    width:80px;
}

.total-box{
    background:#fff;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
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

<a href="produk.php" class="btn btn-outline-dark">

<i class="bi bi-arrow-left"></i>

Lanjut Belanja

</a>

</div>

</div>

</nav>

<div class="container py-5">

<h2 class="mb-4">

Keranjang Belanja

</h2>

<div class="card p-4">

<div class="table-responsive">

<table class="table align-middle">

<thead>

<tr>

<th>Produk</th>

<th>Nama</th>

<th>Harga</th>

<th>Jumlah</th>

<th>Subtotal</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$total = 0;

if(isset($_SESSION['keranjang']) && count($_SESSION['keranjang']) > 0){

foreach($_SESSION['keranjang'] as $id => $row){

$subtotal = $row['harga'] * $row['jumlah'];

$total += $subtotal;

?>

<tr>

<td>

<img src="images/<?php echo $row['gambar']; ?>" width="80">

</td>

<td>

<?php echo $row['nama_produk']; ?>

</td>

<td>

Rp <?php echo number_format($row['harga'],0,",","."); ?>

</td>

<td>

<?php echo $row['jumlah']; ?>

</td>

<td>

Rp <?php echo number_format($subtotal,0,",","."); ?>

</td>

<td>

<a href="hapus_keranjang.php?id=<?php echo $id; ?>" class="btn btn-danger btn-sm">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6" class="text-center">

Keranjang masih kosong.

</td>

</tr>

<?php

}

?>

</tbody>
</table>

</div>

</div>

<div class="row mt-4">

<div class="col-lg-4 ms-auto">

<div class="total-box">

<h4>Total Belanja</h4>

<hr>

<h3 class="text-danger">

Rp <?php echo number_format($total,0,",","."); ?>

</h3>

<a href="checkout.php"

class="btn btn-dark w-100 mt-3">

Checkout

</a>

</div>

</div>

</div>

</div>

</body>

</html>