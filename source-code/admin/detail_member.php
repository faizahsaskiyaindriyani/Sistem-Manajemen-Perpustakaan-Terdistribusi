<?php
require_once "auth.php";
require_once "koneksi_cabang.php";
include "../layout/header.php";

$id_member = $_GET['id_member'] ?? null;

if(!$id_member){
    echo "<script>alert('ID member tidak ditemukan'); window.location='member.php';</script>";
    exit;
}

$query = mysqli_query($conn,
"SELECT * FROM member 
 LEFT JOIN detail_member USING(id_member)
 WHERE id_member='$id_member'");

$data = mysqli_fetch_assoc($query);

if(!$data){
    echo "<script>alert('Data member tidak ditemukan'); window.location='member.php';</script>";
    exit;
}
?>

<h4 class="mb-4">Detail Member</h4>

<div class="card shadow-sm p-4">

    <h5 class="mb-3"><?= $data['id_member']; ?> - <?= $data['nama']; ?></h5>

    <table class="table table-bordered table-striped align-middle">
        <tbody>
            <tr>
                <th width="200">Alamat</th>
                <td><?= htmlspecialchars ($data['alamat']) ?? '-'; ?></td>
            </tr>
            <tr>
                <th>Riwayat Peminjaman</th>
                <td><?= htmlspecialchars ($data['riwayat_peminjaman']) ?? '-'; ?></td>
            </tr>
            <tr>
                <th>Preferensi</th>
                <td><?= htmlspecialchars ($data['preferensi']) ?? '-'; ?></td>
            </tr>
        </tbody>
    </table>

    <div class="mt-4">
        <a href="member.php" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<?php include "../layout/footer.php"; ?>
