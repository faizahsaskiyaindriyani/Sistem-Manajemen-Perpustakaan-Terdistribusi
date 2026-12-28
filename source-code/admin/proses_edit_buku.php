<?php
require_once "auth.php";
require_once "koneksi_cabang.php";

/* WAJIB CEK DARI POST, BUKAN GET */
if (!isset($_POST['id_buku']) || $_POST['id_buku'] == '') {
    die("ID buku tidak ditemukan");
}

$id_buku     = $_POST['id_buku'];
$judul       = $_POST['judul'];
$penulis     = $_POST['penulis'];
$isbn        = $_POST['isbn'];
$tahun       = $_POST['tahun_terbit'];
$halaman     = $_POST['jumlah_halaman'];
$sinopsis    = $_POST['sinopsis'];
$id_kategori = $_POST['id_kategori'];
$stok        = $_POST['stok'];

/* UPDATE TABEL BUKU */
mysqli_query($conn, "
    UPDATE buku SET
        judul = '$judul',
        penulis = '$penulis',
        isbn = '$isbn',
        tahun_terbit = '$tahun',
        id_kategori = '$id_kategori',
        stok = '$stok'
    WHERE id_buku = '$id_buku'
");

/* UPDATE DETAIL BUKU */
mysqli_query($conn, "
    UPDATE detail_buku SET
        sinopsis = '$sinopsis',
        jumlah_halaman = '$halaman'
    WHERE id_buku = '$id_buku'
");

/* REDIRECT — WAJIB KIRIM id_buku */
header("Location: detail_buku.php?id_buku=$id_buku");
exit;
