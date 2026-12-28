<?php
require_once "auth.php";           // start session + cek login
require_once "koneksi_cabang.php"; // pakai id_cabang
include "../layout/header.php";    // baru tampilkan UI
?>

<h4>Tambah Kategori</h4>

<div class="card shadow-sm p-4">
<form method="post" action="proses_tambah_kategori.php">

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" required>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Lokasi Rak</label>
            <input type="text" name="lokasi_rak" class="form-control" required>
        </div>
    </div>

    <button class="btn btn-success"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
    <a href="kategori.php" class="btn btn-secondary">Kembali</a>

</form>
</div>

<?php include "../layout/footer.php"; ?>
