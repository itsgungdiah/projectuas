<?php

include 'middleware.php';
if($_SESSION['role'] != "Admin"){
    header("Location: dashboard.php");
    exit;
}
include '../config/koneksi.php';

$idProduk = $_GET['id'];

$query = mysqli_query($koneksi,"SELECT * FROM produk WHERE id_produk = '$idProduk'");
$produk = mysqli_fetch_assoc($query);
$queryKategori = mysqli_query($koneksi,"SELECT * FROM kategori ORDER BY nama_kategori ASC");

if(isset($_POST['simpan'])){
    $namaProduk = $_POST['nama_produk'];
    $brand = $_POST['brand'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $expiredDate = $_POST['expired_date'];
    $idKategori = $_POST['id_kategori'];
    //cek foto
    if($_FILES['foto']['error'] == 4){
        $namaFotoBaru = $produk['foto']; 
    } else {
        $namaFoto = $_FILES['foto']['name'];
        $tmpFoto  = $_FILES['foto']['tmp_name'];
        $ukuranFoto = $_FILES['foto']['size'];
        $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensiFoto = strtolower(pathinfo($namaFoto, PATHINFO_EXTENSION));
        if(!in_array($ekstensiFoto, $ekstensiValid)){
        echo "<script>
                alert('Format foto harus JPG, JPEG, PNG atau WEBP!');
              </script>";
        exit;
        }
        if($ukuranFoto > 2 * 1024 * 1024){
        echo "<script>
                alert('Ukuran foto maksimal 2 MB!');
              </script>";
        exit;
        }
        $namaFotoBaru = time() . "_" . $namaFoto;
        $upload = move_uploaded_file($tmpFoto,"../uploads/" . $namaFotoBaru);
        if(!$upload){
        echo "<script>
                alert('Upload foto gagal!');
            </script>";
            exit;
        }
    }
    $queryUpdate = mysqli_query(
    $koneksi,
    "UPDATE produk SET
        nama_produk = '$namaProduk',
        brand = '$brand',
        harga = '$harga',
        stok = '$stok',
        expired_date = '$expiredDate',
        foto = '$namaFotoBaru',
        id_kategori = '$idKategori'
    WHERE id_produk = '$idProduk'"
    );
    if($queryUpdate){
        if($_FILES['foto']['error'] != 4 && !empty($produk['foto']) && file_exists("../uploads/". $produk['foto'])){
            unlink("../uploads/".$produk['foto']);
        }
        echo "<script>
                alert('Produk berhasil diupdate!');
                window.location='produk.php';
            </script>";
    }else{
    echo "<script>
            alert('Produk gagal diupdate!');
          </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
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
            <h1>Edit Produk</h1>
            <form action="" method="POST" enctype="multipart/form-data">
                <p>Nama Produk</p>
                <input type="text" name="nama_produk" value="<?= $produk['nama_produk']; ?>">            
                <br><br>
                <p>Brand</p>
                <input type="text" name="brand" value="<?= $produk['brand']; ?>">
                <br><br>
                <p>Harga</p>
                <input type="number" name="harga" value="<?= $produk['harga']; ?>">
                <br><br>
                <p>Stok</p>
                <input type="number" name="stok" value="<?= $produk['stok']; ?>">
                <br><br>
                <p>Expired Date</p>
                <input type="date" name="expired_date" value="<?= $produk['expired_date']; ?>">
                <br><br>
                <p>Kategori</p>
                <select name="id_kategori">
                    <?php while($kategori = mysqli_fetch_assoc($queryKategori)) : ?>
                        <option value="<?= $kategori['id_kategori']; ?>"
                            <?= ($kategori['id_kategori'] == $produk['id_kategori']) ? 'selected' : ''; ?>>
                            <?= $kategori['nama_kategori']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <br><br>
                <p>Foto Produk</p>
                <p>Foto Saat Ini</p>
                <img src="../uploads/<?= $produk['foto']; ?>" alt="" width="150" class="preview-foto">
                <br><br>
                <p>Foto Baru (Opsional)</p>
                <input type="file" name="foto">
                <br><br>
                <button type="submit" name="simpan" class="btn-simpan">
                    Simpan Produk
                </button>
                <button class="btn-kembali">
                    <a href="produk.php" class="btn-kembali">Kembali</a>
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