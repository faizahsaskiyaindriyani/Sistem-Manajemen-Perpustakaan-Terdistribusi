<?php
require_once "auth.php";
include "koneksi_cabang.php";

// Ambil data dari form
$id_member = $_POST['id_member'] ?? null;
$nama = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
$email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
$no_hp = mysqli_real_escape_string($conn, $_POST['no_hp'] ?? '');
$alamat = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');
$riwayat_peminjaman = mysqli_real_escape_string($conn, $_POST['riwayat_peminjaman'] ?? '');
$preferensi = mysqli_real_escape_string($conn, $_POST['preferensi'] ?? '');

// Validasi wajib
if(!$id_member || $nama=='' || $email==''){
    echo "<script>alert('Data tidak lengkap'); window.location='member.php';</script>";
    exit;
}

// Update tabel member
$update_member = mysqli_query($conn, "
    UPDATE member SET 
        nama='$nama',
        email='$email',
        no_hp='$no_hp'
    WHERE id_member='$id_member'
");

// Cek apakah ada record di tabel detail_member
$cek_detail = mysqli_query($conn, "SELECT * FROM detail_member WHERE id_member='$id_member'");

if($cek_detail && mysqli_num_rows($cek_detail) > 0){
    // Update jika sudah ada
    $update_detail = mysqli_query($conn, "
        UPDATE detail_member SET
            alamat='$alamat',
            riwayat_peminjaman='$riwayat_peminjaman',
            preferensi='$preferensi'
        WHERE id_member='$id_member'
    ");
}else{
    // Insert jika belum ada
    $insert_detail = mysqli_query($conn, "
        INSERT INTO detail_member (id_member, alamat, riwayat_peminjaman, preferensi)
        VALUES ('$id_member', '$alamat', '$riwayat_peminjaman', '$preferensi')
    ");
}

// Redirect
if($update_member){
    echo "<script>
            alert('Data member berhasil diperbarui');
            window.location='member.php';
          </script>";
}else{
    echo "<script>
            alert('Gagal memperbarui data member');
            window.location='member.php';
          </script>";
}
?>
