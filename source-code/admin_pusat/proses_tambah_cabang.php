<?php
require_once "auth.php";
require_once "../config/db_pusat.php";

// Ambil data dari form
$nama = $_POST['nama_cabang'] ?? '';
$alamat = $_POST['alamat'] ?? '';

if($nama == ''){
    echo "<script>alert('Nama cabang wajib diisi'); window.location='tambah_cabang.php';</script>";
    exit;
}

// Insert cabang
$insert = mysqli_query($conn,
    "INSERT INTO cabang (nama_cabang, alamat) VALUES ('$nama', '$alamat')"
);

if($insert){
    echo "<script>alert('Cabang berhasil ditambahkan'); window.location='data_cabang.php';</script>";
}else{
    echo "<script>alert('Gagal menambahkan cabang'); window.location='tambah_cabang.php';</script>";
}
