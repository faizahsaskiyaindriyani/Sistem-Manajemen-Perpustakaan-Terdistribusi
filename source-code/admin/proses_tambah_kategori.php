<?php
require_once "auth.php";           
require_once "koneksi_cabang.php"; 

// Ambil data POST
$nama_kategori = $_POST['nama_kategori'] ?? '';
$lokasi_rak = $_POST['lokasi_rak'] ?? '';

// Validasi wajib
if(empty($nama_kategori) || empty($lokasi_rak)){
    echo "<script>alert('nama_kategori dan lokasi_rak wajib diisi'); window.location='tambah_kategori.php';</script>";
    exit;
}

// Insert ke tabel kategori
$stmt = mysqli_prepare($conn, "INSERT INTO kategori (nama_kategori, lokasi_rak) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "ss", $nama_kategori, $lokasi_rak);

if(mysqli_stmt_execute($stmt)){
    header("Location: kategori.php");
    exit;
} else {
    echo "Error insert kategori: ".mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
