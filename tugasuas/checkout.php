<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['keranjang']) || count($_SESSION['keranjang']) == 0) {
    echo "<script>
        alert('Keranjang masih kosong!');
        window.location='produk.php';
    </script>";
    exit;
}

$total = 0;

foreach ($_SESSION['keranjang'] as $item) {
    $total += $item['harga'] * $item['jumlah'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout | Ruang Kaos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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
    font-weight:bold;
}

.navbar-brand span{
    color:#d9534f;
}

.card{
    border:none;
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

</div>

</nav>

<div class="container py-5">

<div class="row">

<div class="col-lg-7">

<div class="card p-4">

<h3 class="mb-4">

Data Pembeli

</h3>

<form action="proses_checkout.php" method="POST">

<div class="mb-3">

<label>Nama</label>

<input type="text"
class="form-control"
name="nama"
value="<?= $_SESSION['nama']; ?>"
readonly>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control"
required></textarea>

</div>

<div class="mb-3">

<label>No HP</label>

<input type="text"
name="telepon"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Metode Pembayaran</label>

<select
name="metode"
class="form-select">

<option>Transfer Bank</option>
<option>QRIS</option>
<option>COD</option>

</select>

</div>

<button class="btn btn-dark w-100">

Buat Pesanan

</button>

</form>

</div>

</div>

<div class="col-lg-5">

<div class="card p-4">

<h3>

Ringkasan Pesanan

</h3>

<hr>

<?php
foreach($_SESSION['keranjang'] as $item){
?>

<div class="d-flex justify-content-between mb-2">

<span>

<?= $item['nama_produk']; ?>

x<?= $item['jumlah']; ?>

</span>

<span>

Rp <?= number_format($item['harga'] * $item['jumlah'],0,",","."); ?>

</span>

</div>

<?php
}
?>

<hr>

<h4 class="text-danger">

Total :
Rp <?= number_format($total,0,",","."); ?>

</h4>

</div>

</div>

</div>

</div>

</body>
</html>