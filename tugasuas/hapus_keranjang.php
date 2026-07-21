<?php
session_start();

if(isset($_GET['id'])){

$id = (int)$_GET['id'];

unset($_SESSION['keranjang'][$id]);

}

header("Location: keranjang.php");
exit;
?>

// Cek apakah ada parameter id
if (isset($_GET['id'])) {

    $id = (int)$_GET['id'];

    // Hapus data dari tabel keranjang
    $hapus = mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_keranjang='$id'");

    if ($hapus) {

        echo "<script>
                alert('Produk berhasil dihapus dari keranjang!');
                window.location='keranjang.php';
              </script>";

    } else {

        echo "<script>
                alert('Gagal menghapus produk!');
                window.location='keranjang.php';
              </script>";

    }

} else {

    header("Location: keranjang.php");

}
?>