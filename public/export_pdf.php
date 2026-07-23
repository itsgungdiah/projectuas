<?php

require('../fpdf186/fpdf.php');
include 'middleware.php';
if($_SESSION['role'] != "Admin"){
    header("Location: dashboard.php");
    exit;
}
include '../config/koneksi.php';

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(190,10,'Data Produk',0,1,'C');
$pdf->Ln(5);
$pdf->SetFont('Arial','B',10);

$pdf->Cell(10,10,'No',1);
$pdf->Cell(60,10,'Produk',1);
$pdf->Cell(35,10,'Brand',1);
$pdf->Cell(30,10,'Kategori',1);
$pdf->Cell(25,10,'Harga',1);
$pdf->Cell(15,10,'Stok',1);
$pdf->Ln();

$query = mysqli_query($koneksi,"
    SELECT *
    FROM produk
    INNER JOIN kategori
    ON produk.id_kategori = kategori.id_kategori
");

$no = 1;
$pdf->SetFont('Arial','',9);
while($produk = mysqli_fetch_assoc($query)){
    $pdf->Cell(10,10,$no++,1);
    $pdf->Cell(60,10,$produk['nama_produk'],1);
    $pdf->Cell(35,10,$produk['brand'],1);
    $pdf->Cell(30,10,$produk['nama_kategori'],1);
    $pdf->Cell(25,10,$produk['harga'],1);
    $pdf->Cell(15,10,$produk['stok'],1);
    $pdf->Ln();

}

$pdf->Output();