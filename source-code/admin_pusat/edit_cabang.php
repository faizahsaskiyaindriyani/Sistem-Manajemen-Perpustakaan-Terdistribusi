<?php
require_once "auth.php";
require_once "../config/db_pusat.php";
include "../layout/header.php";

// Ambil ID cabang dari URL
$id_cabang = $_GET['id_cabang'] ?? null;

if(!$id_cabang){
    echo "<script>alert('ID cabang tidak ditemukan'); window.location='data_cabang.php';</script>";
    exit;
}

// Ambil data cabang
$query = mysqli_query($conn, "SELECT * FROM cabang WHERE id_cabang='$id_cabang'");
$cabang = mysqli_fetch_assoc($query);

if(!$cabang){
    echo "<script>alert('Cabang tidak ditemukan'); window.location='data_cabang.php';</script>";
    exit;
}
?>

<h4>Edit Data Cabang</h4>

<form action="proses_edit_cabang.php" method="post">
    <input type="hidden" name="id_cabang" value="<?= $cabang['id_cabang'] ?>">

    <div class="mb-3">
        <label>Nama Cabang</label>
        <input type="text" name="nama" class="form-control" value="<?= $cabang['nama_cabang'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" required><?= $cabang['alamat'] ?></textarea>
    </div>

    <button class="btn btn-primary">
        <i class="fa fa-save"></i> Simpan Perubahan
    </button>
    <a href="data_cabang.php" class="btn btn-secondary">Batal</a>
</form>

<?php include "../layout/footer.php"; ?>
