<?php
require_once "auth.php";
require_once "../config/db_pusat.php";

$id_admin = $_GET['id_admin'] ?? null;

if(!$id_admin){
    echo "<script>alert('ID admin tidak ditemukan'); window.location='data_admin.php';</script>";
    exit;
}

$hapus = mysqli_query($conn, "DELETE FROM admin WHERE id_admin='$id_admin'");

if($hapus){
    echo "<script>alert('Admin berhasil dihapus'); window.location='data_admin.php';</script>";
}else{
    echo "<script>alert('Gagal menghapus admin'); window.location='data_admin.php';</script>";
}
