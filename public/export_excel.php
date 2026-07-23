<?php 

include 'middleware.php';
if($_SESSION['role'] != "Admin"){
    header("Location: dashboard.php");
    exit;
}
include '../config/koneksi.php';

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attechment; filename=Data_Produk.xls");

$query = mysqli_query($koneksi, "SELECT * FROM produk INNER JOIN kategori ON produk.id_kategori = kategori.id_kategori");

?>

<table border="1">
    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Brand</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Expired</th>
    </tr>
    <?php
        $no = 1;
        while($produk = mysqli_fetch_assoc($query)) :
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $produk['nama_produk']; ?></td>
        <td><?= $produk['brand']; ?></td>
        <td><?= $produk['nama_kategori']; ?></td>
        <td><?= $produk['harga']; ?></td>
        <td><?= $produk['stok']; ?></td>
        <td><?= $produk['expired_date']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>