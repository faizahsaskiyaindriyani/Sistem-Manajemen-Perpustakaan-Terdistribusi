<?php
require_once "auth.php";
require_once "../config/db_pusat.php";

// Ambil data dari form
$id_cabang = $_POST['id_cabang'] ?? null;
$nama      = $_POST['nama'] ?? '';
$alamat    = $_POST['alamat'] ?? '';

if(!$id_cabang || $nama == '' || $alamat == ''){
    echo "<script>alert('Data tidak lengkap'); window.location='data_cabang.php';</script>";
    exit;
}

// Update data cabang
$update = mysqli_query($conn,
    "UPDATE cabang 
     SET nama_cabang='$nama', alamat='$alamat'
     WHERE id_cabang='$id_cabang'"
);

if($update){
    echo "<script>alert('Data cabang berhasil diubah'); window.location='data_cabang.php';</script>";
}else{
    echo "<script>alert('Gagal mengubah data cabang'); window.location='data_cabang.php';</script>";
}
