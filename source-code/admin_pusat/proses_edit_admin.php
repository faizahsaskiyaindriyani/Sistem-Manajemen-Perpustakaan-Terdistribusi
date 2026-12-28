<?php
require_once "auth.php";
require_once "../config/db_pusat.php";

$id_admin   = $_POST['id_admin'] ?? null;
$nama = $_POST['nama'] ?? '';
$username   = $_POST['username'] ?? '';
$password   = $_POST['password'] ?? '';
$id_cabang  = $_POST['id_cabang'] ?? '';

if(!$id_admin || $username=='' || $nama=='' || $id_cabang==''){
    echo "<script>alert('Data tidak lengkap'); window.location='data_admin.php';</script>";
    exit;
}

if($password != ''){
    $pass_sql = "password='".md5($password)."',";
} else {
    $pass_sql = '';
}

$update = mysqli_query($conn,
    "UPDATE admin SET username='$username', $pass_sql nama='$nama', id_cabang='$id_cabang'
     WHERE id_admin='$id_admin'"
);

if($update){
    echo "<script>alert('Data admin berhasil diubah'); window.location='data_admin.php';</script>";
}else{
    echo "<script>alert('Gagal mengubah data admin'); window.location='data_admin.php';</script>";
}
