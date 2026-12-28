<?php
require_once "auth.php";           // start session + cek login
require_once "koneksi_cabang.php"; // pakai id_cabang
include "../layout/header.php";    // baru tampilkan UI


// Pencarian
$keyword = $_GET['keyword'] ?? '';

$query = "SELECT * FROM kategori";

if($keyword != ''){
    $query .= " WHERE judul LIKE '%$keyword%' 
                OR penulis LIKE '%$keyword%'";
}

$data = mysqli_query($conn, $query);
?>


<h4>Daftar Kategori</h4>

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
    <a href="tambah_kategori.php" class="btn btn-primary">
        <i class="fa fa-plus"></i> Tambah Kategori
    </a>
</div>

<div class="card shadow-sm p-3">
<table class="table table-bordered table-hover text-center">
    <thead>
        <tr>
            <th>ID Kategori</th>
            <th>Nama Kategori</th>
            <th>Lokasi Rak</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = mysqli_fetch_assoc($data)){ ?>
        <tr>
            <td><?= $row['id_kategori']; ?></td>
            <td><?= $row['nama_kategori']; ?></td>
            <td><?= $row['lokasi_rak']; ?></td>
            <td>
                <a href="edit_kategori.php?id_kategori=<?= $row['id_kategori']; ?>" class="btn btn-warning btn-sm">
                    <i class="fa fa-edit"></i> Edit
                </a>

                <a href="hapus_kategori.php?id_kategori=<?= $c['id_kategori']; ?>" class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin ingin menghapus cabang ini?');">
                <i class="fa fa-trash"></i> Hapus
                </a>                 
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>

<?php include "../layout/footer.php"; ?>
