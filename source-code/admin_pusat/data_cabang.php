<?php
require_once "auth.php";
require_once "../config/db_pusat.php";
include "../layout/header.php";

// Pencarian cabang
$keyword = $_GET['keyword'] ?? '';

$query = "SELECT * FROM cabang";

if($keyword != ''){
    $keyword_safe = mysqli_real_escape_string($conn, $keyword);
    $query .= " WHERE nama_cabang LIKE '%$keyword_safe%' OR alamat LIKE '%$keyword_safe%'";
}

$data = mysqli_query($conn, $query);
?>

<h4 class="mb-4">Daftar Cabang</h4>

<!-- Form Pencarian -->
<form method="get" class="mb-3">
    <div class="input-group">
        <input type="text" name="keyword"
               class="form-control"
               placeholder="Cari nama cabang / alamat..."
               value="<?= htmlspecialchars($keyword) ?>">
        <button class="btn btn-info"><i class="fa-solid fa-magnifying-glass"></i></button>
    </div>
</form>

<div class="card shadow-sm p-3">
    <table class="table table-bordered table-hover text-center">
        <thead class="table-light">
            <tr>
                <th>ID Cabang</th>
                <th>Nama Cabang</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if($data && mysqli_num_rows($data) > 0): ?>
                <?php while($c = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $c['id_cabang']; ?></td>
                        <td><?= $c['nama_cabang']; ?></td>
                        <td><?= $c['alamat']; ?></td>
                        <td>
                            <a href="edit_cabang.php?id_cabang=<?= $c['id_cabang']; ?>" class="btn btn-warning btn-sm">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a href="hapus_cabang.php?id_cabang=<?= $c['id_cabang']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus cabang ini?');">
                               <i class="fa fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Data cabang tidak ditemukan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "../layout/footer.php"; ?>
