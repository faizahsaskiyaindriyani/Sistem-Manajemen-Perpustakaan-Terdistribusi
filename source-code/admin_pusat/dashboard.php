<?php
require_once "auth.php";            
require_once "../config/db_pusat.php";
include "../layout/header.php";

// Mapping ID cabang ke database
$cabang_db = [
    10120251 => "db_perpus_cabang_a",
    10120252 => "db_perpus_cabang_b",
    10120253 => "db_perpus_cabang_c"
];

// Hitung total cabang
$total_cabang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total_cabang FROM cabang"))['total_cabang'] ?? 0;

// Hitung total admin
$total_admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total_admin FROM admin"))['total_admin'] ?? 0;

// Hitung total buku, member, dan peminjaman dari semua cabang
$total_buku = $total_member = $total_peminjaman = 0;
foreach($cabang_db as $id => $db_name){
    $conn_cabang = mysqli_connect("localhost","root","",$db_name);
    if($conn_cabang){
        $total_buku += mysqli_fetch_assoc(mysqli_query($conn_cabang, "SELECT COUNT(*) AS total FROM buku"))['total'] ?? 0;
        $total_member += mysqli_fetch_assoc(mysqli_query($conn_cabang, "SELECT COUNT(*) AS total FROM member"))['total'] ?? 0;
        $total_peminjaman += mysqli_fetch_assoc(mysqli_query($conn_cabang, "SELECT COUNT(*) AS total FROM peminjaman"))['total'] ?? 0;
        mysqli_close($conn_cabang);
    }
}
?>

<h4>Dashboard Super Admin</h4>

<div class="row mt-4">
    <!-- Jumlah Cabang -->
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCabang" style="cursor:pointer;">
            <div class="card-body text-center">
                <h5 class="card-title">Jumlah Cabang</h5>
                <p class="card-text display-6"><?= $total_cabang ?></p>
                <small>Klik untuk detail</small>
            </div>
        </div>
    </div>

    <!-- Jumlah Admin -->
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-success shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAdmin" style="cursor:pointer;">
            <div class="card-body text-center">
                <h5 class="card-title">Jumlah Admin</h5>
                <p class="card-text display-6"><?= $total_admin ?></p>
                <small>Klik untuk detail</small>
            </div>
        </div>
    </div>

    <!-- Total Buku -->
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-warning shadow-sm" data-bs-toggle="modal" data-bs-target="#modalBuku" style="cursor:pointer;">
            <div class="card-body text-center">
                <h5 class="card-title">Total Buku</h5>
                <p class="card-text display-6"><?= $total_buku ?></p>
                <small>Klik untuk detail</small>
            </div>
        </div>
    </div>

    <!-- Total Member -->
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-info shadow-sm" data-bs-toggle="modal" data-bs-target="#modalMember" style="cursor:pointer;">
            <div class="card-body text-center">
                <h5 class="card-title">Total Member</h5>
                <p class="card-text display-6"><?= $total_member ?></p>
                <small>Klik untuk detail</small>
            </div>
        </div>
    </div>

    <!-- Total Buku Dipinjam -->
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-danger shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPeminjaman" style="cursor:pointer;">
            <div class="card-body text-center">
                <h5 class="card-title">Total Buku Dipinjam</h5>
                <p class="card-text display-6"><?= $total_peminjaman ?></p>
                <small>Klik untuk detail</small>
            </div>
        </div>
    </div>
</div>

<!-- Modal Cabang -->
<div class="modal fade" id="modalCabang" tabindex="-1" aria-labelledby="modalCabangLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCabangLabel">Detail Cabang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th>ID Cabang</th>
                            <th>Nama Cabang</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM cabang");
                        while($row = mysqli_fetch_assoc($res)){
                            echo "<tr>
                                    <td>{$row['id_cabang']}</td>
                                    <td>{$row['nama_cabang']}</td>
                                    <td>{$row['alamat']}</td>
                                </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Admin -->
<div class="modal fade" id="modalAdmin" tabindex="-1" aria-labelledby="modalAdminLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAdminLabel">Detail Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Nama Admin</th>
                            <th>ID Cabang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM admin");
                        while($row = mysqli_fetch_assoc($res)){
                            echo "<tr>
                                    <td>{$row['username']}</td>
                                    <td>{$row['nama']}</td>
                                    <td>{$row['id_cabang']}</td>
                                </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Buku -->
<div class="modal fade" id="modalBuku" tabindex="-1" aria-labelledby="modalBukuLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalBukuLabel">Detail Total Buku per Cabang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th>ID Cabang</th>
                            <th>Nama Cabang</th>
                            <th>Jumlah Buku</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach($cabang_db as $id => $db_name){
                            $res_cabang = mysqli_query($conn, "SELECT nama_cabang FROM cabang WHERE id_cabang='$id'");
                            $nama_cabang = mysqli_fetch_assoc($res_cabang)['nama_cabang'] ?? $db_name;

                            $conn_cabang = mysqli_connect("localhost","root","",$db_name);
                            $jumlah = 0;
                            if($conn_cabang){
                                $res = mysqli_query($conn_cabang, "SELECT COUNT(*) AS total FROM buku");
                                $jumlah = mysqli_fetch_assoc($res)['total'] ?? 0;
                                mysqli_close($conn_cabang);
                            }
                            echo "<tr><td>$id</td><td>$nama_cabang</td><td>$jumlah</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Member -->
<div class="modal fade" id="modalMember" tabindex="-1" aria-labelledby="modalMemberLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalMemberLabel">Detail Total Member per Cabang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th>ID Cabang</th>
                            <th>Nama Cabang</th>
                            <th>Total Member</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach($cabang_db as $id => $db_name){
                            $res_cabang = mysqli_query($conn, "SELECT nama_cabang FROM cabang WHERE id_cabang='$id'");
                            $nama_cabang = mysqli_fetch_assoc($res_cabang)['nama_cabang'] ?? $db_name;

                            $conn_cabang = mysqli_connect("localhost","root","",$db_name);
                            $jumlah_member = 0;
                            if($conn_cabang){
                                $res = mysqli_query($conn_cabang, "SELECT COUNT(*) AS total FROM member");
                                $jumlah_member = mysqli_fetch_assoc($res)['total'] ?? 0;
                                mysqli_close($conn_cabang);
                            }
                            echo "<tr><td>$id</td><td>$nama_cabang</td><td>$jumlah_member</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Peminjaman -->
<div class="modal fade" id="modalPeminjaman" tabindex="-1" aria-labelledby="modalPeminjamanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPeminjamanLabel">Detail Total Peminjaman per Cabang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th>ID Cabang</th>
                            <th>Nama Cabang</th>
                            <th>Total Peminjaman</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach($cabang_db as $id => $db_name){
                            $res_cabang = mysqli_query($conn, "SELECT nama_cabang FROM cabang WHERE id_cabang='$id'");
                            $nama_cabang = mysqli_fetch_assoc($res_cabang)['nama_cabang'] ?? $db_name;

                            $conn_cabang = mysqli_connect("localhost","root","",$db_name);
                            $jumlah_pinjam = 0;
                            if($conn_cabang){
                                $res = mysqli_query($conn_cabang, "SELECT COUNT(*) AS total FROM peminjaman");
                                $jumlah_pinjam = mysqli_fetch_assoc($res)['total'] ?? 0;
                                mysqli_close($conn_cabang);
                            }
                            echo "<tr><td>$id</td><td>$nama_cabang</td><td>$jumlah_pinjam</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

        <div class="mt-5">
            <h5>Menu</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card text-info bg-white shadow-sm">
                        <div class="card-body text-center">
                            <a href="data_cabang.php" class="btn btn-lg w-100">
                                <i class="fa-solid fa-book"></i> Data Cabang
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-info bg-white shadow-sm">
                        <div class="card-body text-center">
                            <a href="data_admin.php" class="btn btn-lg w-100">
                                <i class="fa-solid fa-building"></i> Data Admin
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<?php include "../layout/footer.php"; ?>
