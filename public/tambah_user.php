<?php

include 'middleware.php';
if($_SESSION['role'] != "Admin"){
    header("Location: dashboard.php");
    exit;
}

include '../config/koneksi.php';

if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($cek) > 0){
        echo "
        <script>
            alert('Username sudah digunakan!');
            window.location='tambah_user.php';
        </script>
        ";
    }else{
        $query = mysqli_query($koneksi,"
            INSERT INTO users(nama, username, password, role)
            VALUES('$nama','$username','$password','$role')
        ");
        if($query){
            echo "
            <script>
                alert('User berhasil ditambahkan!');
                window.location='users.php';
            </script>
            ";
        }else{
            echo "
            <script>
                alert('Gagal menambahkan user!');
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
    <title>Tambah User</title>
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
            <h1>Tambah User</h1>
            <form action="" method="POST" class="form-produk">
                <label>Nama</label>
                <input type="text" name="nama" required>

                <label>Username</label>
                <input type="text" name="username" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <label>Role</label>
                <select name="role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="Admin">Admin</option>
                    <option value="Staff">Staff</option>
                </select>

                <button type="submit" name="simpan" class="btn-simpan">
                    Simpan User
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