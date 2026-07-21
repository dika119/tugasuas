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
<title>Pesanan Berhasil | Ruang Kaos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f5f1e8;
    font-family:Arial, Helvetica, sans-serif;
}

.success-box{
    max-width:600px;
    margin:100px auto;
    background:#fff;
    padding:50px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,.1);
}

.success-icon{
    font-size:90px;
    color:#198754;
}

h2{
    font-weight:bold;
    margin-top:20px;
}

.btn-dark{
    margin-top:30px;
}

</style>

</head>
<body>

<div class="success-box">

<i class="bi bi-check-circle-fill success-icon"></i>

<h2>Pesanan Berhasil!</h2>

<p class="mt-3">
Terima kasih <b><?= htmlspecialchars($_SESSION['nama']); ?></b>, pesanan kamu berhasil dibuat.
</p>

<p>
Admin akan segera memproses pesanan kamu.
</p>

<a href="home.php" class="btn btn-dark btn-lg">
<i class="bi bi-house-fill"></i>
Kembali ke Beranda
</a>

</div>

</body>
</html>