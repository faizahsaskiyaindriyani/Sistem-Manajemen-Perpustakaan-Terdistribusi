<?php
session_start();
require_once "../config/db_pusat.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

/* SUPER ADMIN */
$qPusat = mysqli_query($conn,
    "SELECT * FROM super_admin 
     WHERE username='$username' AND password='$password'"
);

if(mysqli_num_rows($qPusat) > 0){
    $_SESSION['super_admin'] = $username;
    echo "<script>location.href='/perpustakaan/admin_pusat/dashboard.php';</script>";
    exit;
}

/* ADMIN CABANG */
$qAdmin = mysqli_query($conn,
    "SELECT * FROM admin 
     WHERE username='$username' AND password='$password'"
);

if(mysqli_num_rows($qAdmin) > 0){
    $data = mysqli_fetch_assoc($qAdmin);

    $_SESSION['admin'] = $data['username'];
    $_SESSION['id_cabang'] = $data['id_cabang'];

    echo "<script>location.href='/perpustakaan/admin/dashboard.php';</script>";
    exit;
}

echo "<script>alert('Login gagal');location='login.php';</script>";
