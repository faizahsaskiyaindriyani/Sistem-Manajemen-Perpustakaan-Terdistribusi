<?php
require_once "auth.php";           // cek login admin pusat
require_once "../config/db_pusat.php";
include "../layout/header.php";

// Pencarian admin
$keyword = $_GET['keyword'] ?? '';

$query = "SELECT a.id_admin, a.nama, a.username, a.password, c.id_cabang 
          FROM admin a 
          JOIN cabang c ON a.id_cabang = c.id_cabang";

if($keyword != ''){
    $keyword_safe = mysqli_real_escape_string($conn, $keyword);
    $query .= " WHERE a.nama LIKE '%$keyword_safe%' OR a.username LIKE '%$keyword_safe%'";
}

$data = mysqli_query($conn, $query);
?>

<h4 class="mb-4">Daftar Admin Cabang</h4>

<!-- Form Pencarian -->
<form method="get" class="mb-3">
    <div class="input-group">
        <input type="text" name="keyword"
               class="form-control"
               placeholder="Cari nama / username..."
               value="<?= htmlspecialchars($keyword) ?>">
        <button class="btn btn-info"><i class="fa-solid fa-magnifying-glass"></i></button>
    </div>
</form>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="tambah_admin.php" class="btn btn-primary">
        <i class="fa fa-plus"></i> Tambah Admin
    </a>
</div>

<div class="card shadow-sm p-3">
    <table class="table table-bordered table-hover text-center">
        <thead class="table-light">
            <tr>
                <th>ID Admin</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Password</th>
                <th>ID Cabang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if($data && mysqli_num_rows($data) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $row['id_admin']; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['username']; ?></td>
                        <td><?= $row['password']; ?></td>
                        <td><?= $row['id_cabang']; ?></td>
                        <td>
                            <a href="edit_admin.php?id_admin=<?= $row['id_admin']; ?>" class="btn btn-warning btn-sm">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a href="hapus_admin.php?id_admin=<?= $row['id_admin']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus admin ini?');">
                               <i class="fa fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Data admin tidak ditemukan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "../layout/footer.php"; ?>
