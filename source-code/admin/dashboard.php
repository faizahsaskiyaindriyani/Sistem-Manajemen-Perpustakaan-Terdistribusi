<?php
session_start();

/* CEK LOGIN */
if(!isset($_SESSION['admin'])){
    header("Location: ../login/login.php");
    exit;
}

/* AMBIL CABANG DARI LOGIN */
$id_cabang = $_SESSION['id_cabang'];

/* PILIH DATABASE CABANG */
switch($id_cabang){
    case 10120251:
        require_once "../config/db_cabang_a.php";
        $nama_cabang = "Perpustakaan Cabang A";
        break;
    case 10120252:
        require_once "../config/db_cabang_b.php";
        $nama_cabang = "Perpustakaan Cabang B";
        break;
    case 10120253:
        require_once "../config/db_cabang_c.php";
        $nama_cabang = "Perpustakaan Cabang C";
        break;
    default:
        die("Cabang tidak valid");
}

/* Ambil total sesuai cabang yang login */
$total_buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM buku"))['total'] ?? 0;
$total_member = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM member"))['total'] ?? 0;
$total_peminjaman = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total 
         FROM peminjaman 
         WHERE status = 'Dipinjam'"
    )
)['total'] ?? 0;


include "../layout/header.php";
?>

<h4 class="mb-4">Dashboard Admin <?= $nama_cabang ?></h4>

<div class="row mt-4">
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

    <!-- Total Peminjaman -->
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-danger shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPeminjaman" style="cursor:pointer;">
            <div class="card-body text-center">
                <h5 class="card-title">Total Peminjaman</h5>
                <p class="card-text display-6"><?= $total_peminjaman ?></p>
                <small>Klik untuk detail</small>
            </div>
        </div>
    </div>
</div>

<!-- Modal Buku -->
<div class="modal fade" id="modalBuku" tabindex="-1" aria-labelledby="modalBukuLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalBukuLabel">Detail Buku <?= $nama_cabang ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th>ID Buku</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Tahun Terbit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM buku");
                        while($row = mysqli_fetch_assoc($res)){
                            echo "<tr>
                                    <td>{$row['id_buku']}</td>
                                    <td>{$row['judul']}</td>
                                    <td>{$row['penulis']}</td>
                                    <td>{$row['tahun_terbit']}</td>
                                  </tr>";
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
                <h5 class="modal-title" id="modalMemberLabel">Detail Member <?= $nama_cabang ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th>ID Member</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No HP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM member");
                        while($row = mysqli_fetch_assoc($res)){
                            echo "<tr>
                                    <td>{$row['id_member']}</td>
                                    <td>{$row['nama']}</td>
                                    <td>{$row['email']}</td>
                                    <td>{$row['no_hp']}</td>
                                  </tr>";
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
                <h5 class="modal-title" id="modalPeminjamanLabel">Detail Peminjaman <?= $nama_cabang ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                
                <table class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th>ID Peminjaman</th>
                            <th>ID Member</th>
                            <th>ID Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                       $res = mysqli_query(
                            $conn,
                            "SELECT * FROM peminjaman 
                            WHERE status = 'Dipinjam'"
                        );
                        while($row = mysqli_fetch_assoc($res)){
                            echo "<tr>
                                    <td>{$row['id_pinjam']}</td>
                                    <td>{$row['id_member']}</td>
                                    <td>{$row['id_buku']}</td>
                                    <td>{$row['tgl_pinjam']}</td>
                                    <td>
                                        <span class='badge bg-danger'>Dipinjam</span>
                                    </td>
                                  </tr>";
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
                            <a href="daftar_buku.php" class="btn btn-lg w-100">
                                <i class="fa-solid fa-book"></i> Data Buku
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-info bg-white shadow-sm">
                        <div class="card-body text-center">
                            <a href="kategori.php" class="btn btn-lg w-100">
                                <i class="fa-solid fa-table"></i> Data Kategori
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-info bg-white shadow-sm">
                        <div class="card-body text-center">
                            <a href="peminjaman.php" class="btn btn-lg w-100">
                                <i class="fa-solid fa-list"></i> Data Peminjaman
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-info bg-white shadow-sm">
                        <div class="card-body text-center">
                            <a href="member.php" class="btn btn-lg w-100">
                                <i class="fa-solid fa-users"></i> Data Member
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    

<?php include "../layout/footer.php"; ?>
