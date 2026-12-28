<?php
require_once "auth.php";
include "koneksi_cabang.php";

// Ambil data dari form
$id_pinjam       = $_POST['id_pinjam'] ?? null;
$id_member         = mysqli_real_escape_string($conn, $_POST['id_member'] ?? '');
$id_buku       = mysqli_real_escape_string($conn, $_POST['id_buku'] ?? '');
$tgl_pinjam  = mysqli_real_escape_string($conn, $_POST['tgl_pinjam'] ?? '');
$status = mysqli_real_escape_string($conn, $_POST['status'] ?? '');
$tgl_kembali    = mysqli_real_escape_string($conn, $_POST['tgl_kembali'] ?? '');
$denda = str_replace('.', '', $_POST['denda']); 
$catatan      = mysqli_real_escape_string($conn, $_POST['catatan'] ?? '');

// Validasi wajib
if(!$id_pinjam || $id_member=='' || $id_buku==''){
    echo "<script>alert('Data tidak lengkap'); window.location='peminjaan.php';</script>";
    exit;
}

// Update tabel peminjaman
$update_peminjaman = mysqli_query($conn, "
    UPDATE peminjaman SET 
        id_member='$id_member',
        id_buku='$id_buku',
        tgl_pinjam='$tgl_pinjam',
        status='$status'
    WHERE id_pinjam='$id_pinjam'
");

// Cek apakah ada record di tabel detail_peminjaman
$cek_detail = mysqli_query($conn, "SELECT * FROM detail_peminjaman WHERE id_pinjam='$id_pinjam'");

if($cek_detail && mysqli_num_rows($cek_detail) > 0){
    // Update jika sudah ada
    $update_detail = mysqli_query($conn, "
        UPDATE detail_peminjaman SET
            tgl_kembali='$tgl_kembali',
            denda='$denda',
            catatan='$catatan'
        WHERE id_pinjam='$id_pinjam'
    ");
}else{
    // Insert jika belum ada
    $insert_detail = mysqli_query($conn, "
        INSERT INTO detail_peminjaman (id_pinjam, tgl_kembali, denda, catatan)
        VALUES ('$id_pinjam', '$tgl_kembali', '$denda', '$catatan')
    ");
}




// Redirect
if($update_peminjaman){
    echo "<script>
            alert('Data peminjaman berhasil diperbarui');
            window.location='peminjaman.php';
          </script>";
}else{
    echo "<script>
            alert('Gagal memperbarui data peminjaman');
            window.location='peminjaman.php';
          </script>";
}
?>
