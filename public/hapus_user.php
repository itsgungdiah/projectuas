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

if($id == $_SESSION['id_user']){
    echo "
    <script>
        alert('Tidak dapat menghapus akun yang sedang digunakan!');
        window.location='users.php';
    </script>
    ";
    exit;
}

$hapus = mysqli_query($koneksi, "DELETE FROM users WHERE id_user='$id'");
if($hapus){
    echo "
    <script>
        alert('User berhasil dihapus!');
        window.location='users.php';
    </script>
    ";
}else{
    echo "
    <script>
        alert('Gagal menghapus user!');
        window.location='users.php';
    </script>
    ";
}
?>