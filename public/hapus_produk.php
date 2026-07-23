<?php

include 'middleware.php';
if($_SESSION['role'] != "Admin"){
    header("Location: dashboard.php");
    exit;
}
include '../config/koneksi.php';

$idProduk = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$idProduk'");
$produk = mysqli_fetch_assoc($query);

$queryHapus = mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk = '$idProduk'");
if($queryHapus){
    if(!empty($produk['foto']) && file_exists("../uploads/".$produk['foto'])){
        unlink("../uploads/".$produk['foto']);
    }
    echo "<script>
            alert('Produk berhasil dihapus!');
            window.location='produk.php';
        </script>";
} else {
    echo "<script>
            alert('Produk gagal dihapus!');
            window.location='produk.php';
        </script>";
}

?>