<?php
require_once "auth.php";
require_once "../config/db_pusat.php";

$nama  = $_POST['nama'] ?? '';
$username    = $_POST['username'] ?? '';
$password    = md5($_POST['password'] ?? '');
$id_cabang   = $_POST['id_cabang'] ?? '';

if($nama=='' || $username=='' || $password=='' || $id_cabang==''){
    echo "<script>alert('Data tidak lengkap'); window.location='tambah_admin.php';</script>";
    exit;
}

// Insert admin
$insert = mysqli_query($conn,
    "INSERT INTO admin (nama, username, password, id_cabang)
     VALUES ('$nama', '$username', '$password', '$id_cabang')"
);

if($insert){
    echo "<script>alert('Admin berhasil ditambahkan'); window.location='data_admin.php';</script>";
}else{
    echo "<script>alert('Gagal menambahkan admin'); window.location='tambah_admin.php';</script>";
}
