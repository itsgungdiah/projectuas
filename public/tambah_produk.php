<?php

include 'middleware.php';
if($_SESSION['role'] != "Admin"){
    header("Location: dashboard.php");
    exit;
}
include '../config/koneksi.php';


$queryKategori = mysqli_query($koneksi,"SELECT * FROM kategori ORDER BY nama_kategori ASC");

if (isset($_POST['simpan'])) {
    $namaProduk   = $_POST['nama_produk'];
    $brand        = $_POST['brand'];
    $harga        = $_POST['harga'];
    $stok         = $_POST['stok'];
    $expiredDate  = $_POST['expired_date'];
    $idKategori   = $_POST['id_kategori'];
    $namaFoto = $_FILES['foto']['name'];
    $tmpFoto  = $_FILES['foto']['tmp_name'];
    $ukuranFoto = $_FILES['foto']['size'];
    $errorFoto = $_FILES['foto']['error'];
    if ($errorFoto == 4) {
    echo "<script>
            alert('Silakan pilih foto produk!');
          </script>";
    } else {
        $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensiFoto = strtolower(pathinfo($namaFoto, PATHINFO_EXTENSION));
        if (!in_array($ekstensiFoto, $ekstensiValid)) {
            echo "<script>
                    alert('Format foto harus JPG, JPEG, PNG atau WEBP!');
                </script>";
        } else {
            if ($ukuranFoto > 2 * 1024 * 1024) {
                echo "<script>
                        alert('Ukuran foto maksimal 2 MB!');
                    </script>";
            } else {
                $namaFotoBaru = time() . "_" . $namaFoto;
                $upload = move_uploaded_file($tmpFoto,"../uploads/" . $namaFotoBaru);
                if ($upload) {
                $idUser = $_SESSION['id_user'];
                $query = mysqli_query(
                    $koneksi,
                    "INSERT INTO produk (
                        nama_produk,
                        brand,
                        harga,
                        stok,
                        expired_date,
                        foto,
                        id_kategori,
                        id_user
                    ) VALUES (
                        '$namaProduk',
                        '$brand',
                        '$harga',
                        '$stok',
                        '$expiredDate',
                        '$namaFotoBaru',
                        '$idKategori',
                        '$idUser'
                    )"
                );
                if ($query) {
                    echo "<script>
                            alert('Produk berhasil ditambahkan!');
                            window.location='produk.php';
                        </script>";
                } else {
                    echo "<script>
                            alert('Produk gagal ditambahkan!');
                        </script>";
                }
            } else {
                echo "<script>
                        alert('Upload foto gagal!');
                    </script>";
            }
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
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
        <div class="form-container">
            <h1>Tambah Produk</h1>
            <form action="" method="POST" enctype="multipart/form-data">

                <label>Nama Produk</label>
                <input type="text" name="nama_produk" required>

                <label>Brand</label>
                <input type="text" name="brand" required>

                <label>Harga</label>
                <input type="number" name="harga" required>

                <label>Stok</label>
                <input type="number" name="stok" required>

                <label>Expired Date</label>
                <input type="date" name="expired_date" required>

                <label>Kategori</label>
                <select name="id_kategori" required>
                    <?php while($kategori = mysqli_fetch_assoc($queryKategori)) : ?>
                        <option value="<?= $kategori['id_kategori']; ?>">
                            <?= $kategori['nama_kategori']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <label>Foto Produk</label>
                <input type="file" name="foto" required>

                <button type="submit" name="simpan" class="btn-simpan">
                    Simpan Produk
                </button>
            </form>
        </div>
        <footer class="footer">
            <p>&copy; 2026 Gung Diah's Cosmetics | UAS Pemrograman Web</p>
        </footer>
    </div>
</div>
<script src="../js/script.js"></script>
</body>
</html>