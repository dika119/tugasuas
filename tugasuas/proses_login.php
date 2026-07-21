<?php
session_start();
include "koneksi.php";

$nama = $_POST['nama'];
$password = $_POST['password'];

$data = mysqli_query($koneksi,
"SELECT * FROM users WHERE nama='$nama' AND password='$password'");

if(mysqli_num_rows($data) > 0){

    $_SESSION['nama'] = $nama;

    header("Location: home.php");
    exit;

}else{

    echo "<script>
    alert('Nama atau Password salah!');
    window.location='login.php';
    </script>";

}
?>