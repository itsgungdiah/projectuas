<?php
session_start();
include '../config/koneksi.php';

if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit();
}
$error = "";
if (isset($_POST['login'])) { 
    $username = $_POST['username']; 
    $password = $_POST['password'];
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'"); 
    $user = mysqli_fetch_assoc($query); 
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Gung Diah Cosmetics</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="login-box">
        <h1>Gung Diah's Cosmetics</h1>
        <p>Silakan login untuk melanjutkan</p>
        <?php if ($error != "") : ?>
        <p style="color:red;">
            <?= $error; ?>
        </p>
        <?php endif; ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit" name="login" class="btn-login">
                Login
            </button>
        </form>
    </div>
</div>
</body>
</html>