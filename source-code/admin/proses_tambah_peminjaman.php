<?php
require_once "auth.php";           
require_once "koneksi_cabang.php"; 

// Ambil data POST
$id_member = $_POST['id_member'];
$id_buku = $_POST['id_buku'];
$tgl_pinjam = $_POST['tgl_pinjam'];
$status = $_POST['status'];
$tgl_kembali = $_POST['tgl_kembali'];
$denda = $_POST['denda'];
$catatan = $_POST['catatan'];

// 1. Insert ke tabel peminjaman
$stmt = mysqli_prepare($conn, "INSERT INTO peminjaman (id_member, id_buku, tgl_pinjam, status) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iiss", $id_member, $id_buku, $tgl_pinjam, $status);
if(mysqli_stmt_execute($stmt)){
    $id_pinjam = mysqli_insert_id($conn);

    // 2. Insert ke tabel detail_peminjaman
    $stmt2 = mysqli_prepare($conn, "INSERT INTO detail_peminjaman (id_pinjam, tgl_kembali, denda, catatan) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt2, "isds", $id_pinjam, $tgl_kembali, $denda, $catatan);
    mysqli_stmt_execute($stmt2);
    mysqli_stmt_close($stmt2);

    // Redirect setelah sukses
    header("Location: peminjaman.php");
    exit;
} else {
    echo "Error: ".mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
