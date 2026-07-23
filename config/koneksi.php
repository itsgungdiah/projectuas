<?php
$koneksi = mysqli_connect("localhost","root","gungdiah2007","projectuas");
if (!$koneksi) {
    die("Koneksi Gagal : " . mysqli_connect_error());
}
?>