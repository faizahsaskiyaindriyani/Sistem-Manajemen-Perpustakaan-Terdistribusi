<?php
require_once "auth.php";
require_once "koneksi_cabang.php";

$judul       = $_POST['judul'];
$penulis     = $_POST['penulis'];
$isbn        = $_POST['isbn'];
$tahun       = $_POST['tahun_terbit'];
$halaman     = $_POST['jumlah_halaman'];
$sinopsis    = $_POST['sinopsis'];
$id_kategori = $_POST['id_kategori'];
$stok        = $_POST['stok'];

// ================= SIMPAN BUKU =================
$qBuku = mysqli_query($conn,
"INSERT INTO buku (judul, penulis, isbn, tahun_terbit, id_kategori, stok)
 VALUES ('$judul','$penulis','$isbn','$tahun','$id_kategori', '$stok')");

if (!$qBuku) {
    die("Gagal insert buku: " . mysqli_error($conn));
}

$id_buku = mysqli_insert_id($conn);

// ================= SIMPAN DETAIL =================
$qDetail = mysqli_query($conn,
"INSERT INTO detail_buku (id_buku, sinopsis, jumlah_halaman)
 VALUES ('$id_buku','$sinopsis','$halaman')");

if (!$qDetail) {
    die("Gagal insert detail buku: " . mysqli_error($conn));
}

header("location:daftar_buku.php");
