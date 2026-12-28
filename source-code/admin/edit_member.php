<?php
require_once "auth.php";             // session admin cabang
include "koneksi_cabang.php";        // koneksi sesuai cabang
include "../layout/header.php";

$id_member = $_GET['id_member'] ?? null;

if(!$id_member){
    echo "<script>alert('ID Member tidak ditemukan'); window.location='member.php';</script>";
    exit;
}

// Ambil data member
$q = mysqli_query($conn, "SELECT * FROM member WHERE id_member='$id_member'");
$member = mysqli_fetch_assoc($q);

// Ambil data detail member jika ada
$c = mysqli_query($conn, "SELECT * FROM detail_member WHERE id_member='$id_member'");
$detail = mysqli_fetch_assoc($c);

// Gabungkan array
if($detail){
    $member = array_merge($member, $detail);
}

if(!$member){
    echo "<script>alert('Member tidak ditemukan'); window.location='member.php';</script>";
    exit;
}

?>

<h4>Edit Member</h4>

<div class="card shadow-sm p-4">
    <form method="post" action="proses_edit_member.php">
        <input type="hidden" name="id_member" value="<?= $id_member ?>">
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= $member['nama'] ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="text" name="email" class="form-control" value="<?= $member['email'] ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label>No HP</label>
                <input type="number" name="no_hp" class="form-control" value="<?= $member['no_hp'] ?>">
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control"><?= $member['alamat'] ?></textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label>Riwayat Peminjaman</label>
                <input type="text" name="riwayat_peminjaman" class="form-control" value="<?= $member['riwayat_peminjaman'] ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label>Preferensi</label>
                <input type="text" name="preferensi" class="form-control" value="<?= $member['preferensi'] ?>">
            </div>
        </div>
        
        <button class="btn btn-success"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
        <a href="member.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include "../layout/footer.php"; ?>
