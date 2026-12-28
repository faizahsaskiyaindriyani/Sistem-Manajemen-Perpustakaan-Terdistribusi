<?php
session_start();

// Daftar cabang dan nama database masing-masing
$cabang_db = [
    "Perpustakaan Cabang A" => "db_perpus_cabang_a",
    "Perpustakaan Cabang B" => "db_perpus_cabang_b",
    "Perpustakaan Cabang C" => "db_perpus_cabang_c"
];

$keyword = $_GET['keyword'] ?? '';


?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/style.css">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-info">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2">
                <img src="assets/img/logo1.png" 
                    alt="Logo" 
                    height="80"
                    class="rounded-circle">
                    <span class="fw-bold fs-4">Perpustakaan Merdeka</span>
            </a>

            <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="login/login.php" class="btn btn-outline-light">
                        <i class="fa-solid fa-right-to-bracket"></i> Login
                    </a>
                </li>
            </ul>
        </div>
        </div>
    </nav>
    
<div class="container my-5">
    <h3 class="mb-4">Cari Buku</h3>

    <form method="get" class="mb-4">
        <div class="input-group">
            <input type="text" name="keyword" class="form-control" placeholder="Masukkan judul buku..." value="<?= htmlspecialchars($keyword) ?>">
            <button class="btn btn-primary">Cari</button>
        </div>
    </form>

    <?php if($keyword): ?>
        <h5>Ringkasan Ketersediaan Buku per Cabang</h5>
        <div class="row mb-4">
            <?php foreach($cabang_db as $nama_cabang => $db_name):
                $conn_cabang = mysqli_connect("localhost", "root", "", $db_name);
                $tersedia = 0;
                if($conn_cabang){
                    $sql_count = "SELECT COUNT(*) AS total FROM buku b
                                  LEFT JOIN peminjaman p ON b.id_buku = p.id_buku AND p.status='Dipinjam'
                                  WHERE b.judul LIKE '%".mysqli_real_escape_string($conn_cabang,$keyword)."%' 
                                  AND (p.id_pinjam IS NULL OR p.status='Dikembalikan')";
                    $res_count = mysqli_query($conn_cabang, $sql_count);
                    $tersedia = mysqli_fetch_assoc($res_count)['total'] ?? 0;
                    mysqli_close($conn_cabang);
                }
            ?>
            <div class="col-md-4 mb-2">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title"><?= $nama_cabang ?></h6>
                        <p class="display-6 mb-0"><?= $tersedia ?></p>
                        <small>Buku tersedia</small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <h5>Hasil Pencarian di Semua Cabang</h5>
        <div class="accordion mt-3" id="accordionCabang">
        <?php foreach($cabang_db as $nama_cabang => $db_name):
            $conn_cabang = mysqli_connect("localhost", "root", "", $db_name);
            if(!$conn_cabang){
                echo "<div class='alert alert-danger'>Gagal koneksi ke $nama_cabang</div>";
                continue;
            }

            $sql = "SELECT b.judul, b.penulis, b.stok,
                           IF(p.id_pinjam IS NULL OR p.status='Dikembalikan', 'Tersedia', 'Dipinjam') AS status
                    FROM buku b
                    LEFT JOIN peminjaman p ON b.id_buku = p.id_buku AND p.status='Dipinjam'
                    WHERE b.judul LIKE '%".mysqli_real_escape_string($conn_cabang,$keyword)."%'";
            $res = mysqli_query($conn_cabang, $sql);
        ?>
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading<?= md5($nama_cabang) ?>">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= md5($nama_cabang) ?>" aria-expanded="false" aria-controls="collapse<?= md5($nama_cabang) ?>">
                        <?= $nama_cabang ?>
                    </button>
                </h2>
                <div id="collapse<?= md5($nama_cabang) ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= md5($nama_cabang) ?>" data-bs-parent="#accordionCabang">
                    <div class="accordion-body">
                        <?php if(mysqli_num_rows($res) > 0): ?>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Status</th>
                                    <th>Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($res)): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['judul']) ?></td>
                                        <td><?= htmlspecialchars($row['penulis']) ?></td>
                                        <td>
                                            <?php if($row['status'] == 'Tersedia'): ?>
                                                <span class="badge bg-success">Tersedia</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Dipinjam</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($row['stok']) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                            <p class="text-muted">Tidak ada buku sesuai keyword di <?= $nama_cabang ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php mysqli_close($conn_cabang); endforeach; ?>
        </div>

    <?php else: ?>
        <p class="text-muted">Masukkan kata kunci untuk mencari buku.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
