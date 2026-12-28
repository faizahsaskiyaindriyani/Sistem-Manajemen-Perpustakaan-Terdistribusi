<?php
require_once "auth.php";           // start session + cek login
require_once "koneksi_cabang.php"; // pakai id_cabang
include "../layout/header.php";    // baru tampilkan UI
?>

<h4>Tambah Member</h4>

<div class="card shadow-sm p-4">
<form method="post" action="proses_tambah_member.php">

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="col-md-6 mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="col-md-6 mb-3">
            <label>No HP</label>
            <input type="tel" name="no_hp" class="form-control" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>

        <div class="col-md-3 mb-3">
            <label>Riwayat Peminjaman</label>
            <input type="text" name="riwayat_peminjaman" class="form-control">
        </div>

        <div class="col-md-3 mb-3">
            <label>Preferensi</label>
            <input type="text" name="preferensi" class="form-control">
        </div>
    </div>

    <button class="btn btn-success"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>

</form>
</div>

<?php include "../layout/footer.php"; ?>
