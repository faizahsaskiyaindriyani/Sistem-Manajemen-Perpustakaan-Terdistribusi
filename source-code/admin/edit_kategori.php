<?php
require_once "auth.php";             // session admin cabang
include "koneksi_cabang.php";        // koneksi sesuai cabang
include "../layout/header.php";

$id_kategori = $_GET['id_kategori'] ?? null;

if(!$id_kategori){
    echo "<script>alert('ID kategori tidak ditemukan'); window.location='kategori.php';</script>";
    exit;
}

// Ambil data kategori
$q = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori='$id_kategori'");
$kategori = mysqli_fetch_assoc($q);

if(!$kategori){
    echo "<script>alert('kategori tidak ditemukan'); window.location='kategori.php';</script>";
    exit;
}

?>

<h4>Edit Kategori</h4>

<div class="card shadow-sm p-4">
    <form method="post" action="proses_edit_kategori.php">
        <input type="hidden" name="id_kategori" value="<?= $kategori['id_kategori']; ?>">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nama kategori</label>
                <input type="text" name="nama_kategori" class="form-control" value="<?= $kategori['nama_kategori'] ?? ''; ?>" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Lokasi Rak</label>
                <input type="text" name="lokasi_rak" class="form-control" value="<?= $kategori['lokasi_rak'] ?? ''; ?>" required>
            </div>
        </div>

        <button class="btn btn-success"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
        <a href="kategori.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include "../layout/footer.php"; ?>
