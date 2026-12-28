<?php
require_once "auth.php";
include "../layout/header.php";
?>

<h4>Tambah Cabang</h4>

<form action="proses_tambah_cabang.php" method="post">
    <div class="mb-3">
        <label>Nama Cabang</label>
        <input type="text" name="nama_cabang" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control"></textarea>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="data_cabang.php" class="btn btn-secondary">Kembali</a>
</form>

<?php include "../layout/footer.php"; ?>
