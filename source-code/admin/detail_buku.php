<?php
require_once "auth.php";
require_once "koneksi_cabang.php";
include "../layout/header.php";

if (!isset($_GET['id_buku'])) {
    echo "ID buku tidak ditemukan";
    exit;
}

$id_buku = $_GET['id_buku'];

$query = mysqli_query($conn, "
    SELECT 
        b.id_buku,
        b.judul,
        b.penulis,
        b.isbn,
        b.tahun_terbit,
        k.nama_kategori,
        b.stok,
        k.lokasi_rak,
        d.jumlah_halaman,
        d.sinopsis
    FROM buku b
    JOIN detail_buku d ON b.id_buku = d.id_buku
    JOIN kategori k ON b.id_kategori = k.id_kategori
    WHERE b.id_buku = '$id_buku'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<div class='alert alert-warning'>Data buku tidak ditemukan</div>";
    exit;
}

?>


<h4 class="mb-4">Detail Buku</h4>

<div class="card shadow-sm p-4">
    <h5 class="mb-3"><?= $data['id_buku']; ?> - <?= $data['judul']; ?></h5>

    <table class="table table-bordered table-striped align-middle">
        <tbody>
            <tr>
                <th width="20%">Judul</th>
                <td><?= htmlspecialchars($data['judul']); ?></td>
            </tr>
            <tr>
                <th>Penulis</th>
                <td><?= htmlspecialchars($data['penulis']); ?></td>
            </tr>
            <tr>
                <th>ISBN</th>
                <td><?= htmlspecialchars($data['isbn']); ?></td>
            </tr>
            <tr>
                <th>Tahun Terbit</th>
                <td><?= htmlspecialchars($data['tahun_terbit']); ?></td>
            </tr>
            <tr>
                <th>Jumlah Halaman</th>
                <td><?= htmlspecialchars($data['jumlah_halaman']); ?> halaman</td>
            </tr>
            <tr>
                <th>Kategori</th>
                <td>
                    <span class="badge bg-primary">
                        <?= htmlspecialchars($data['nama_kategori']); ?>
                    </span>
                </td>
            </tr>
            <tr>
                <th>Lokasi Rak</th>
                <td>
                    <span class="badge bg-warning">
                        <?= htmlspecialchars($data['lokasi_rak']); ?>
                    </span>
                </td>
            </tr>
            <tr>
                <th>Stok</th>
                <td>
                    <?php if ($data['stok'] > 0): ?>
                        <span class="badge bg-success"><?= $data['stok']; ?> tersedia</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Habis</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>Sinopsis</th>
                <td><?= nl2br(htmlspecialchars($data['sinopsis'])); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="mt-4">
        <a href="daftar_buku.php" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<?php include "../layout/footer.php"; ?>
