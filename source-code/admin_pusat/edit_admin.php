<?php
require_once "auth.php";
require_once "../config/db_pusat.php";
include "../layout/header.php";

$id_admin = $_GET['id_admin'] ?? null;

if(!$id_admin){
    echo "<script>alert('ID admin tidak ditemukan'); window.location='data_admin.php';</script>";
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM admin WHERE id_admin='$id_admin'");
$admin = mysqli_fetch_assoc($query);

if(!$admin){
    echo "<script>alert('Admin tidak ditemukan'); window.location='data_admin.php';</script>";
    exit;
}
?>

<h4>Edit Admin Cabang</h4>

<form action="proses_edit_admin.php" method="post">
    <input type="hidden" name="id_admin" value="<?= $admin['id_admin']; ?>">

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="<?= $admin['nama']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" value="<?= $admin['username']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Password (Kosongkan jika tidak ingin diganti)</label>
        <input type="password" name="password" class="form-control">
    </div>
    <div class="mb-3">
        <label>Cabang</label>
        <select name="id_cabang" class="form-control" required>
            <option value="">-- Pilih Cabang --</option>
            <?php
            $cabang = mysqli_query($conn, "SELECT * FROM cabang");
            while($c = mysqli_fetch_assoc($cabang)){
                $selected = $c['id_cabang']==$admin['id_cabang'] ? 'selected' : '';
                echo "<option value='{$c['id_cabang']}' $selected>{$c['nama_cabang']}</option>";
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
