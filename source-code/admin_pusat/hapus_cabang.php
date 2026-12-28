<?php
require_once "auth.php";           // Cek login super admin
require_once "../config/db_pusat.php"; // Koneksi database pusat

// Ambil ID cabang dari URL
$id_cabang = $_GET['id_cabang'] ?? null;

if(!$id_cabang){
    echo "<script>alert('ID cabang tidak ditemukan'); window.location='data_cabang.php';</script>";
    exit;
}

// Hapus data cabang
$hapus = mysqli_query($conn, "DELETE FROM cabang WHERE id_cabang='$id_cabang'");

if($hapus){
    echo "<script>
            alert('Cabang berhasil dihapus');
            window.location='data_cabang.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus cabang');
            window.location='data_cabang.php';
          </script>";
}
