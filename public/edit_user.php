<?php

include 'middleware.php';
if($_SESSION['role'] != "Admin"){
    header("Location: dashboard.php");
    exit;
}
include '../config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user='$id'");
$user = mysqli_fetch_assoc($query);
if(!$user){
    header("Location: users.php");
    exit;
}

if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $role = $_POST['role'];
    $password = $_POST['password'];
    $cek = mysqli_query($koneksi,"
        SELECT *
        FROM users
        WHERE username='$username'
        AND id_user!='$id'
    ");
    if(mysqli_num_rows($cek) > 0){
        echo "
        <script>
            alert('Username sudah digunakan!');
        </script>
        ";
    }else{
        if(!empty($password)){
            $password = password_hash($password, PASSWORD_DEFAULT);
            $update = mysqli_query($koneksi,"
                UPDATE users
                SET
                    nama='$nama',
                    username='$username',
                    password='$password',
                    role='$role'
                WHERE id_user='$id'
            ");
        }else{
            $update = mysqli_query($koneksi,"
                UPDATE users
                SET
                    nama='$nama',
                    username='$username',
                    role='$role'
                WHERE id_user='$id'
            ");
        }

        if($update){
            echo "
            <script>
                alert('User berhasil diubah!');
                window.location='users.php';
            </script>
            ";
        }else{
            echo "
            <script>
                alert('Gagal mengubah user!');
            </script>
            ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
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
            <h1>Edit User</h1>
            <form method="POST" class="form-produk">

            <label>Nama</label>
            <input type="text" name="nama" value="<?= $user['nama']; ?>"required>

            <label>Username</label>
            <input type="text" name="username" value="<?= $user['username']; ?>" required>

            <label>Password Baru</label>
            <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">

            <label>Role</label>
            <select name="role">
                <option value="Admin"
                    <?= ($user['role']=="Admin") ? "selected" : ""; ?>>
                    Admin
                </option>
                <option value="Staff"
                    <?= ($user['role']=="Staff") ? "selected" : ""; ?>>
                    Staff
                </option>
            </select>
            <button type="submit" name="simpan" class="btn-simpan">
                Simpan 
            </button>
            <button class="btn-kembali">
                <a href="users.php" class="btn-kembali">Kembali</a>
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