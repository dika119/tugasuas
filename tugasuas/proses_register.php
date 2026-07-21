<?php
include "koneksi.php";

$nama = $_POST['nama'];
$password = $_POST['password'];

mysqli_query($koneksi, "INSERT INTO users(nama,password)
VALUES('$nama','$password')");

header("Location: login.php");
?>