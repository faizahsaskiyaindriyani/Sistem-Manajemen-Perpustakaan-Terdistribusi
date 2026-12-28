<?php
require_once "auth.php";           // start session + cek login
require_once "koneksi_cabang.php"; // pakai id_cabang
include "../layout/header.php";    // baru tampilkan UI


// Pencarian
$keyword = $_GET['keyword'] ?? '';

$query = "SELECT * FROM peminjaman";

if($keyword != ''){
    $query .= " WHERE judul LIKE '%$keyword%' 
                OR penulis LIKE '%$keyword%'";
}

$data = mysqli_query($conn, $query);
?>


<h4>Daftar Peminjaman</h4>

<form method="get" class="mb-3">
    <div class="input-group">
        <input type="text" name="keyword"
               class="form-control"
               placeholder="Cari judul / penulis..."
               value="<?= $keyword ?>">
        <button class="btn btn-info"><i class="fa-solid fa-magnifying-glass"></i></button>
    </div>
</form>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="tambah_peminjaman.php" class="btn btn-primary">
        <i class="fa fa-plus"></i> Tambah Peminjaman
    </a>
</div>

<div class="card shadow-sm p-3">
<table class="table table-bordered table-hover text-center">
    <thead>
        <tr>
            <th>ID peminjaman</th>
            <th>ID Member</th>
            <th>ID Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = mysqli_fetch_assoc($data)){ ?>
        <tr>
            <td><?= $row['id_pinjam']; ?></td>
            <td><?= $row['id_member']; ?></td>
            <td><?= $row['id_buku']; ?></td>
            <td><?= $row['tgl_pinjam']; ?></td>
            <td><?= $row['status']; ?></td>
            <td>
                <a href="edit_peminjaman.php?id_pinjam=<?= $row['id_pinjam']; ?>" class="btn btn-warning btn-sm">
                    <i class="fa fa-edit"></i> Edit
                </a>
                <a href="detail_peminjaman.php?id_pinjam=<?= $row['id_pinjam']; ?>" class="btn btn-success btn-sm">
                    <i class="fa-solid fa-list"></i> Detail
                </a>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>

<?php include "../layout/footer.php"; ?>
