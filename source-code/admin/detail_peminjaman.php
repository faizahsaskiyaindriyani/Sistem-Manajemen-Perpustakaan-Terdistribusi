<?php
require_once "auth.php";           // start session + cek login
require_once "koneksi_cabang.php"; // pakai id_cabang
include "../layout/header.php";    // baru tampilkan UI

$id_pinjam = $_GET['id_pinjam'];

$query = mysqli_query($conn,
"SELECT * FROM peminjaman 
 JOIN detail_peminjaman USING(id_pinjam)
 WHERE id_pinjam='$id_pinjam'");

$data = mysqli_fetch_assoc($query);
?>

<h4 class="mb-4">Detail Peminjaman</h4>

<div class="card shadow-sm p-4">

    <h5 class="mb-3"><?= $data['id_member']; ?></h5>

    <table class="table table-bordered table-striped align-middle">
        <tbody>
            <tr>
                <th width="20%">Tanggal Kembali</th>
                <td><?= htmlspecialchars($data['tgl_kembali']); ?></td>
            </tr>
            <tr>
                <th>Denda</th>
                <td>
                    <span class="badge bg-danger fs-6">
                        Rp. <?= number_format($data['denda'] ?? 0, 0, ',', '.'); ?>
                    </span>
                </td>
            </tr>


            <tr>
                <th>Catatan</th>
                <td><?= htmlspecialchars($data['catatan']); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="mt-4">
        <a href="peminjaman.php" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<?php include "../layout/footer.php"; ?>
