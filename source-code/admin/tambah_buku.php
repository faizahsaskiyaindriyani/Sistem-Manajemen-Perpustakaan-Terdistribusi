<?php
require_once "auth.php";
require_once "koneksi_cabang.php";
include "../layout/header.php";

$qKategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<h4>Tambah Buku</h4>

<div class="card shadow-sm p-4">
<form method="post" action="proses_tambah_buku.php">

    <div class="mb-3">
        <label>Judul Buku</label>
        <input type="text" name="judul" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="penulis" class="form-control">
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label>ISBN</label>
            <input type="text" name="isbn" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
            <label>Tahun Terbit</label>
            <select name="tahun_terbit" class="form-control">
                <?php
                for ($y = date('Y'); $y >= 1900; $y--) {
                    echo "<option value='$y'>$y</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-4 mb-3">
            <label>Jumlah Halaman</label>
            <input type="number" name="jumlah_halaman" class="form-control">
        </div>

        <div class="col-md-4 mb-3">
            <label>Kategori</label>
            <select name="id_kategori" id="kategori" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php while ($k = mysqli_fetch_assoc($qKategori)) { ?>
                    <option value="<?= $k['id_kategori']; ?>"
                            data-rak="<?= $k['lokasi_rak']; ?>">
                        <?= $k['nama_kategori']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-4 mb-3">
            <label>Lokasi Rak</label>
            <input type="text" id="rak" class="form-control" readonly>
        </div>

        <div class="col-md-4 mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control">
        </div>
    </div>

    <div class="mb-3">
        <label>Sinopsis</label>
        <textarea name="sinopsis" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="daftar_buku.php" class="btn btn-secondary">Kembali</a>

</form>
</div>

<script>
document.getElementById('kategori').addEventListener('change', function () {
    let rak = this.options[this.selectedIndex].getAttribute('data-rak');
    document.getElementById('rak').value = rak ?? '';
});
</script>

<?php include "../layout/footer.php"; ?>
