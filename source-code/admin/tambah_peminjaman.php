<?php
require_once "auth.php";           // start session + cek login
require_once "koneksi_cabang.php"; // pakai id_cabang
include "../layout/header.php";    // baru tampilkan UI
?>

<h4>Tambah Peminjaman</h4>

<div class="card shadow-sm p-4">
<form method="post" action="proses_tambah_peminjaman.php">

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>ID Member</label>
            <select name="id_member" class="form-control" required>
                <option value="">-- Pilih Member --</option>
                <?php
                $member = mysqli_query($conn, "SELECT * FROM member");
                while($row = mysqli_fetch_assoc($member)){
                    echo "<option value='{$row['id_member']}'>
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
                    echo "<option value='{$row['id_buku']}'>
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
            <input type="date" name="tgl_pinjam" class="form-control">
        </div>

        <div class="col-md-4 mb-3">
            <label>Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" class="form-control">
        </div>

        <div class="col-md-4 mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="">-- Pilih Status --</option>
                <option value="Dipinjam">Dipinjam</option>
                <option value="Dikembalikan">Dikembalikan</option>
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
        <textarea name="catatan" class="form-control"></textarea>
    </div>

    <button class="btn btn-success"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>

</form>
</div>

<?php include "../layout/footer.php"; ?>
