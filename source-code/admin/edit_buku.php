<?php
require_once "auth.php";             // session admin cabang
include "koneksi_cabang.php";        // koneksi sesuai cabang
include "../layout/header.php";

$id_buku = $_GET['id_buku'] ?? null;
$query = mysqli_query($conn, "
    SELECT 
        b.*, 
        d.sinopsis, 
        d.jumlah_halaman,
        k.nama_kategori,
        k.lokasi_rak
    FROM buku b
    JOIN detail_buku d ON b.id_buku = d.id_buku
    LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
    WHERE b.id_buku = '$id_buku'
");

$data = mysqli_fetch_assoc($query);

if(!$id_buku){
    echo "<script>alert('ID buku tidak ditemukan'); window.location='daftar_buku.php';</script>";
    exit;
}

// Ambil data buku
$q = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id_buku'");
$buku = mysqli_fetch_assoc($q);

// Ambil data detail buku jika ada
$c = mysqli_query($conn, "SELECT * FROM detail_buku WHERE id_buku='$id_buku'");
$detail = mysqli_fetch_assoc($c);

// Gabungkan array
if($detail){
    $buku = array_merge($buku, $detail);
}

if(!$buku){
    echo "<script>alert('Buku tidak ditemukan'); window.location='daftar_buku.php';</script>";
    exit;
}


?>


<h4>Edit Buku</h4>

<div class="card shadow-sm p-4">
    <form method="post" action="proses_edit_buku.php">
        <input type="hidden" name="id_buku" value="<?= $data['id_buku']; ?>">

        <div class="row">
            <div class="mb-3">
                <label>Judul Buku</label>
                <input type="text" name="judul" class="form-control" value="<?= $buku['judul'] ?? ''; ?>" required>
            </div>

            <div class="mb-3">
                <label>Penulis</label>
                <input type="text" name="penulis" class="form-control" value="<?= $buku['penulis'] ?? ''; ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>ISBN</label>
                <input type="text" name="isbn" class="form-control" value="<?= $buku['isbn'] ?? ''; ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label>Tahun Terbit</label>
                <select name="tahun_terbit" class="form-control">
                    <?php
                    $tahun_lama = $buku['tahun_terbit'] ?? '';

                    for ($y = date('Y'); $y >= 1900; $y--) {
                        $selected = ($y == $tahun_lama) ? 'selected' : '';
                        echo "<option value='$y' $selected>$y</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Jumlah Halaman</label>
                <input type="number" name="jumlah_halaman" class="form-control" value="<?= $buku['jumlah_halaman']; ?>">
            </div>

            <div class="col-md-4 mb-3">
                <label>Kategori</label>
                <select name="id_kategori" id="kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                        <?php
                        $qKategori = mysqli_query($conn, "SELECT * FROM kategori");
                        while ($k = mysqli_fetch_assoc($qKategori)) {
                            $selected = ($k['id_kategori'] == $data['id_kategori']) ? 'selected' : '';
                            echo "<option value='{$k['id_kategori']}' $selected>
                                    {$k['nama_kategori']}
                                </option>";
                        }
                        ?>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Lokasi Rak</label>
                <input type="text" name="lokasi_rak" class="form-control" value="<?= $data['lokasi_rak']; ?>">
            </div>

            <div class="col-md-4 mb-3"">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" value="<?= $buku['stok'] ?? ''; ?>" required>
            </div>
            
            <div class="mb-3">
                <label>Sinopsis</label>
                <textarea name="sinopsis" class="form-control"><?= $buku['sinopsis'] ?? ''; ?></textarea>
            </div>
        </div>

        

        <button class="btn btn-success"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
        <a href="daftar_buku.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include "../layout/footer.php"; ?>
