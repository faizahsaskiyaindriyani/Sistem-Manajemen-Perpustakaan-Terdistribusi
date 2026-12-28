<?php
require_once "auth.php";             // session admin cabang
include "koneksi_cabang.php";        // koneksi sesuai cabang
include "../layout/header.php";

$id_pinjam = $_GET['id_pinjam'] ?? null;

if(!$id_pinjam){
    echo "<script>alert('ID peminjaman tidak ditemukan'); window.location='peminjaman.php';</script>";
    exit;
}

// Ambil data peminjaman
$q = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_pinjam='$id_pinjam'");
$peminjaman = mysqli_fetch_assoc($q);

// Ambil data detail peminjaman jika ada
$c = mysqli_query($conn, "SELECT * FROM detail_peminjaman WHERE id_pinjam='$id_pinjam'");
$detail = mysqli_fetch_assoc($c);

// Gabungkan array
if($detail){
    $peminjaman = array_merge($peminjaman, $detail);
}

if(!$peminjaman){
    echo "<script>alert('peminjaman tidak ditemukan'); window.location='peminjaman.php';</script>";
    exit;
}

?>

<h4>Edit Peminjaman</h4>

<div class="card shadow-sm p-4">
    <form method="post" action="proses_edit_peminjaman.php">
        <input type="hidden" name="id_pinjam" value="<?= $id_pinjam ?>">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>ID Member</label>
                <select name="id_member" class="form-control" required>
                    <option value="">-- Pilih Member --</option>
                    <?php
                    $member = mysqli_query($conn, "SELECT * FROM member");
                    while($row = mysqli_fetch_assoc($member)){
                        $selected = ($row['id_member'] == $peminjaman['id_member']) ? "selected" : "";
                        echo "<option value='{$row['id_member']}' $selected>
                                {$row['id_member']} - {$row['nama']}
                            </option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>ID Buku</label>
                <select name="id_buku" class="form-control" required>
                    <option value="">-- Pilih Buku --</option>
                    <?php
                    $Buku = mysqli_query($conn, "SELECT * FROM buku");
                    while($row = mysqli_fetch_assoc($Buku)){
                        $selected = ($row['id_buku'] == $peminjaman['id_buku']) ? "selected" : "";
                        echo "<option value='{$row['id_buku']}' $selected>
                                {$row['id_buku']} - {$row['judul']}
                            </option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tgl_pinjam" class="form-control" value="<?= $peminjaman['tgl_pinjam'] ?>">
            </div>

            <div class="col-md-4 mb-3">
                <label>Tanggal Kembali</label>
                <input type="date" name="tgl_kembali" class="form-control" value="<?= $peminjaman['tgl_kembali'] ?>">
            </div>

            <div class="col-md-4 mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="Dipinjam" <?= (strcasecmp(trim($peminjaman['status']), 'Dipinjam') === 0) ? 'selected' : '' ?>>Dipinjam</option>
                    <option value="Dikembalikan" <?= (strcasecmp(trim($peminjaman['status']), 'Dikembalikan') === 0) ? 'selected' : '' ?>>Dikembalikan</option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Denda</label>
                <input type="text"
                    name="denda"
                    id="denda"
                    class="form-control"
                    value="<?= number_format($peminjaman['denda'] ?? 0, 0, ',', '.') ?>">
            </div>
        </div>

        <div class="mb-3">
            <label>Catatan</label>
            <textarea name="catatan" class="form-control"><?= $peminjaman['catatan'] ?></textarea>
        </div>

        <button class="btn btn-success"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
    </form>

</div>

<script>
document.getElementById('denda').addEventListener('input', function (e) {
    let value = this.value.replace(/\D/g, '');
    this.value = new Intl.NumberFormat('id-ID').format(value);
});
</script>

<?php include "../layout/footer.php"; ?>
