<?php
require_once "auth.php";
require_once "../config/db_pusat.php";
include "../layout/header.php";
?>

<h4>Tambah Admin Cabang</h4>

<form action="proses_tambah_admin.php" method="post">
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>ID Cabang</label>
        <select name="id_cabang" class="form-control" required>
            <option value="">-- Pilih Cabang --</option>
            <?php
            $cabang = mysqli_query($conn, "SELECT * FROM cabang");
            while($c = mysqli_fetch_assoc($cabang)){
                echo "<option value='{$c['id_cabang']}'>{$c['nama_cabang']}</option>";
            }
            ?>
        </select>
    </div>
    <button class="btn btn-primary">
        <i class="fa fa-save"></i> Simpan
    </button>
    <a href="data_admin.php" class="btn btn-secondary">Batal</a>
</form>

<?php include "../layout/footer.php"; ?>
