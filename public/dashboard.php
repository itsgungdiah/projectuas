<?php

include 'middleware.php';
include '../config/koneksi.php';

//KATEGORI
$queryKategori = mysqli_query($koneksi, "SELECT COUNT(*) AS total_kategori FROM kategori");
$totalKategori = mysqli_fetch_assoc($queryKategori);

//PRODUK
$queryProduk = mysqli_query($koneksi,"SELECT COUNT(*) AS total_produk FROM produk");
$totalProduk = mysqli_fetch_assoc($queryProduk);

//STOK MENIPIS
$queryStok = mysqli_query($koneksi, "SELECT COUNT(*) AS stok_menipis FROM produk WHERE stok < 5");
$stokMenipis = mysqli_fetch_assoc($queryStok);

//EXPIRED
$queryExpired = mysqli_query($koneksi, "SELECT COUNT(*) AS expired FROM produk WHERE expired_date < CURDATE()");
$expired = mysqli_fetch_assoc($queryExpired);

//CHART
$queryChart = mysqli_query($koneksi, "SELECT kategori.nama_kategori, COUNT(produk.id_produk) AS jumlah FROM kategori LEFT JOIN produk ON kategori.id_kategori = produk.id_kategori GROUP BY kategori.id_kategori");
$kategori = [];
$jumlah = [];
while($data = mysqli_fetch_assoc($queryChart)){
    $kategori[] = $data['nama_kategori'];
    $jumlah[] = $data['jumlah'];
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Gung Diah Cosmetics</title>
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
            <h1>Dashboard</h1>
            <p>
                Selamat Datang,
                <b><?= $_SESSION['nama']; ?></b> 👋
            </p>
            <hr>
            <div class="card-container">
                <div class="card">
                    <h3>Total Produk</h3>
                    <h2><?= $totalProduk['total_produk']; ?></h2>
                </div>
                <div class="card">
                    <h3>Total Kategori</h3>
                    <h2><?= $totalKategori['total_kategori']; ?></h2>
                </div>
                <div class="card">
                    <h3>Stok Menipis</h3>
                    <h2><?= $stokMenipis['stok_menipis']; ?></h2>
                </div>
                <div class="card">
                    <h3>Expired</h3>
                    <h2><?= $expired['expired']; ?></h2>
                </div>
            </div>
            <div class="chart-box">
                <h2>Statistik Produk Berdasarkan Kategori</h2>
                <canvas id="chartKategori"></canvas>
            </div>
            <footer class="footer">
                <p>&copy; 2026 Gung Diah's Cosmetics | UAS Pemrograman Web</p>
            </footer>
        </div>
    </div>
    <script>
        const kategori = <?= json_encode($kategori); ?>;
        const jumlah = <?= json_encode($jumlah); ?>;
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../js/script.js"></script>
</body>
</html>