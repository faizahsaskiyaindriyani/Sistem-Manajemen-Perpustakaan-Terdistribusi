<?php
require_once "auth.php";
include "koneksi_cabang.php";

// Ambil data dari form
$id_kategori       = $_POST['id_kategori'] ?? null;
$nama_kategori         = mysqli_real_escape_string($conn, $_POST['nama_kategori'] ?? '');
$lokasi_rak       = mysqli_real_escape_string($conn, $_POST['lokasi_rak'] ?? '');

// Validasi wajib
if(!$id_kategori || $nama_kategori=='' || $lokasi_rak==''){
    echo "<script>alert('Data tidak lengkap'); window.location='kategori.php';</script>";
    exit;
}

// Update tabel kategori
$update_kategori = mysqli_query($conn, "
    UPDATE kategori SET 
        nama_kategori='$nama_kategori',
        lokasi_rak='$lokasi_rak'
    WHERE id_kategori='$id_kategori'
");

// Redirect
if($update_kategori){
    echo "<script>
            alert('kategori berhasil diperbarui');
            window.location='kategori.php';
          </script>";
}else{
    echo "<script>
            alert('Gagal memperbarui kategori');
            window.location='kategori.php';
          </script>";
}
?>
