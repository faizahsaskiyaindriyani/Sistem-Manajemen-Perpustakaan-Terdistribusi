<?php
require_once "auth.php";           
require_once "koneksi_cabang.php"; 

// Ambil data POST
$nama = $_POST['nama'] ?? '';
$email = $_POST['email'] ?? '';
$no_hp = $_POST['no_hp'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$riwayat_peminjaman = $_POST['riwayat_peminjaman'] ?? '';
$preferensi = $_POST['preferensi'] ?? '';

// Validasi wajib
if(empty($nama) || empty($email) || empty($no_hp)){
    echo "<script>alert('Nama, Email, dan No HP wajib diisi'); window.location='tambah_member.php';</script>";
    exit;
}

// 1. Insert ke tabel member
$stmt = mysqli_prepare($conn, "INSERT INTO member (nama, email, no_hp) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $no_hp);

if(mysqli_stmt_execute($stmt)){
    $id_member = mysqli_insert_id($conn);

    // 2. Insert ke tabel detail_member
    $stmt2 = mysqli_prepare($conn, "INSERT INTO detail_member (id_member, alamat, riwayat_peminjaman, preferensi) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt2, "isss", $id_member, $alamat, $riwayat_peminjaman, $preferensi);
    
    if(!mysqli_stmt_execute($stmt2)){
        echo "Error insert detail_member: ".mysqli_error($conn);
        exit;
    }

    mysqli_stmt_close($stmt2);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // Redirect setelah sukses
    header("Location: member.php");
    exit;
} else {
    echo "Error insert member: ".mysqli_error($conn);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
