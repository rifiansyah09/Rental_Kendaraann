<?php
// kendaraan_edit.php
include 'header.php';
include '../koneksi.php';

$errors = [];

// ambil nomor dari query string
if (!isset($_GET['nomor'])) {
    echo "<script>alert('Parameter nomor tidak ditemukan'); window.location='kendaraan.php';</script>";
    exit;
}
$nomor = $_GET['nomor'];

// ambil data existing
$sql = "SELECT * FROM kendaraan WHERE kendaraan_nomor = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $nomor);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$data) {
    echo "<script>alert('Data kendaraan tidak ditemukan'); window.location='kendaraan.php';</script>";
    exit;
}

// proses update
if (isset($_POST['update'])) {
    // Nomor PK tidak diubah di contoh ini (lebih aman). Jika mau ubah PK, perlu logika tambahan.
    $nama  = trim($_POST['kendaraan_nama']);
    $tipe  = trim($_POST['kendaraan_tipe']);
    $harga = trim($_POST['kendaraan_harga_perhari']);

    if ($nama === '') $errors[] = "Nama kendaraan wajib diisi.";
    if ($harga === '' || !is_numeric($harga)) $errors[] = "Harga per hari harus berupa angka.";

    if (empty($errors)) {
        $u = "UPDATE kendaraan SET kendaraan_nama = ?, kendaraan_tipe = ?, kendaraan_harga_perhari = ? WHERE kendaraan_nomor = ?";
        $st = mysqli_prepare($koneksi, $u);
        mysqli_stmt_bind_param($st, "ssis", $nama, $tipe, $harga, $nomor);
        if (mysqli_stmt_execute($st)) {
            mysqli_stmt_close($st);
            echo "<script>alert('Data kendaraan berhasil diupdate'); window.location='kendaraan.php';</script>";
            exit;
        } else {
            $errors[] = "Gagal mengupdate data.";
            mysqli_stmt_close($st);
        }
    }
}
?>

<div class="container mt-4">
    <h3 class="mb-3">Edit Kendaraan - <?php echo htmlspecialchars($data['kendaraan_nomor']); ?></h3>

    <a href="kendaraan.php" class="btn btn-secondary mb-3">Kembali</a>

    <?php if(!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nomor Kendaraan (PK)</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['kendaraan_nomor']); ?>" disabled>
            <small class="text-muted">Untuk mengubah nomor (PK) perlu tindakan khusus — tidak disarankan langsung di sini.</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Kendaraan</label>
            <input type="text" name="kendaraan_nama" class="form-control" value="<?php echo isset($nama) ? htmlspecialchars($nama) : htmlspecialchars($data['kendaraan_nama']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <input type="text" name="kendaraan_tipe" class="form-control" value="<?php echo isset($tipe) ? htmlspecialchars($tipe) : htmlspecialchars($data['kendaraan_tipe']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Harga Per Hari</label>
            <input type="number" name="kendaraan_harga_perhari" class="form-control" value="<?php echo isset($harga) ? htmlspecialchars($harga) : htmlspecialchars($data['kendaraan_harga_perhari']); ?>" required>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update</button>
    </form>
</div>

</body>
</html>