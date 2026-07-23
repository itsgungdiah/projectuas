<?php

include 'middleware.php';
include '../config/koneksi.php';

$queryKategoriFilter = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$batas = 5;

$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
if($halaman < 1){
    $halaman = 1;
}
$mulai = ($halaman-1)*$batas;
$where = "WHERE 1=1";
if($cari != ""){
    $where .= " AND (
        nama_produk LIKE '%$cari%'
        OR brand LIKE '%$cari%'
    )";
}
if($kategori != ""){
    $where .= " AND produk.id_kategori='$kategori'";
}
$query = mysqli_query($koneksi,"
    SELECT *
    FROM produk
    INNER JOIN kategori
    ON produk.id_kategori = kategori.id_kategori
    $where
    LIMIT $mulai,$batas
");
$queryJumlah = mysqli_query($koneksi,"
    SELECT COUNT(*) AS total
    FROM produk
    $where
");
$dataJumlah = mysqli_fetch_assoc($queryJumlah);
$totalData = $dataJumlah['total'];
$totalHalaman = ceil($totalData/$batas); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <div class="sidebar">
        <h2>Gung Diah's Cosmetics</h2>
        <div class="user-card">
            <div class="user-avatar">
                👤
            </div>
            <div class="user-detail">
                <h3><?= $_SESSION['nama']; ?></h3>
                <span><?= $_SESSION['role']; ?></span>
            </div>
        </div>
        <ul>
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="produk.php"> 📦 Produk</a></li>
            <?php if($_SESSION['role']=="Admin"): ?>
            <li>
                <a href="users.php">
                    👥 Kelola User
                </a>
            </li>
            <?php endif; ?> 
            <li><a href="logout.php">🚪Logout</a></li>
        </ul>
        <button id="darkModeBtn" class="dark-btn">
            🌙 Dark Mode
        </button>
    </div>
    <div class="content">
        <div class="topbar">
            <button id="menu-toggle">&#9776;</button>
        </div>
        <div class="header-produk">
            <div class="header-top">
                <h1>Data Produk</h1>
                <div class="header-button">
                    <?php if($_SESSION['role'] == "Admin") : ?>
                        <a href="tambah_produk.php" class="btn-tambah">
                            + Tambah Produk
                        </a>
                    <?php endif; ?>
                    <?php if($_SESSION['role'] == "Admin") : ?>
                        <a href="export_pdf.php" class="btn-pdf">
                            📄 PDF
                        </a>
                    <?php endif; ?>
                    <?php if($_SESSION['role'] == "Admin") : ?>
                        <a href="export_excel.php" class="btn-excel">
                            📊 Excel
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="header-bottom">
                <form method="GET" class="form-search" id="form-search">
                    <input
                        type="search"
                        id="cari"
                        name="cari"
                        placeholder="Cari nama atau brand..."
                        value="<?= isset($_GET['cari']) ? $_GET['cari'] : ''; ?>"
                        autocomplete="off"
                    >
                    <select name="kategori" onchange="this.form.submit()">
                        <option value=""> Semua Kategori </option>
                        <?php while($kat = mysqli_fetch_assoc($queryKategoriFilter)) : ?>
                            <option value="<?= $kat['id_kategori']; ?>"
                                    <?= ($kategori == $kat['id_kategori']) ? 'selected' : ''; ?>>
                                    <?= $kat['nama_kategori']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </form>
            </div> 
        </div>
        <div class="table-responsive">
            <table class="table-produk">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Brand</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Expired</th>
                    <th>Aksi</th>
                </tr>
                <?php
                $no = $mulai + 1;
                while($produk = mysqli_fetch_assoc($query)) :
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>
                        <img
                            src="../uploads/<?= $produk['foto']; ?>"
                            alt="<?= $produk['nama_produk']; ?>"
                            class="foto-produk"
                        >
                    </td>
                    <td><?= $produk['nama_produk']; ?></td>
                    <td><?= $produk['brand']; ?></td>
                    <td><?= $produk['nama_kategori']; ?></td>
                    <td class="harga">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></td>
                    <td><?= $produk['stok']; ?></td>
                    <td class="expired"><?= date('d-m-Y', strtotime($produk['expired_date'])); ?></td>
                    <td>
                        <?php if($_SESSION['role'] == "Admin") : ?>
                        <div class="aksi">
                            <a href="edit_produk.php?id=<?= $produk['id_produk']; ?>" class="btn-edit">
                                Edit
                            </a>
                            <a href="hapus_produk.php?id=<?= $produk['id_produk']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                Hapus
                            </a>
                        </div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
            <div class="pagination">
                <?php if($halaman > 1) : ?>
                <a href="?halaman=<?= $halaman-1 ?>&cari=<?= $cari ?>&kategori=<?= $kategori ?>">&laquo; Prev</a>
                <?php endif; ?>

                <?php for($i=1; $i<=$totalHalaman; $i++) : ?>
                <a href="?halaman=<?= $i ?>&cari=<?= $cari ?>&kategori=<?= $kategori ?>" class="<?= ($i==$halaman) ? 'active' : '' ?>"> <?= $i ?></a>
                <?php endfor; ?>

                <?php if($halaman < $totalHalaman) : ?>
                <a href="?halaman=<?= $halaman+1 ?>&cari=<?= $cari ?>&kategori=<?= $kategori ?>"> Next &raquo;</a>
                <?php endif; ?>
            </div>
        </div>
        <footer class="footer">
            <p>&copy; 2026 Gung Diah's Cosmetics | UAS Pemrograman Web</p>
        </footer>
    </div>
</div>
<script src="../js/script.js"></script>
</body>
</html>