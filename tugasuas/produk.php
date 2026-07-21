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
    <title>Produk | Ruang Kaos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/produk.css">
</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand" href="home.php">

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

<a class="nav-link"
href="home.php">

Beranda

</a>

</li>

<li class="nav-item">

<a class="nav-link active"
href="produk.php">

Produk

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="#">

Testimoni

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="#">

Kontak

</a>

</li>

</ul>

<div class="d-flex align-items-center">

<a href="keranjang.php"
class="btn btn-outline-dark me-3">

<i class="bi bi-cart3"></i>

Keranjang

</a>

<a href="logout.php"
class="btn btn-dark">

Logout

</a>
<script src="js/produk.js"></script>
</div>

</div>

</div>

</nav>

<!-- ================= HEADER ================= -->

<section class="judul">

<div class="container text-center">

<h1>

KOLEKSI KAOS

</h1>

<p>

Temukan kaos original dengan kualitas premium.

</p>

</div>

</section>

<!-- ================= PRODUK ================= -->

<section class="produk">

<?php

$data = mysqli_query($koneksi,"SELECT * FROM produk");

while($d = mysqli_fetch_assoc($data)){

?>

<div class="col-lg-4 col-md-6">

<div class="card-produk">

<div class="gambar">

<img src="images/<?php echo $d['gambar']; ?>" class="img-fluid" alt="<?php echo $d['nama_produk']; ?>">

</div>

<div class="isi">

<p class="kategori">

DISTRO ORIGINAL

</p>

<h3>

<?php echo $d['nama_produk']; ?>

</h3>

<div class="ukuran">

<?php

$ukuran = explode(",",$d['ukuran']);

foreach($ukuran as $u){

?>

<span><?php echo $u; ?></span>

<?php
}
?>

</div>

<div class="bawah">

<h4>

Rp <?php echo number_format($d['harga'],0,",","."); ?>

</h4>

<a href="detail.php?id=<?php echo $d['id_produk']; ?>"

class="plus">

+

</a>

</div>

</div>

</div>

</div>

<?php

}

?>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>