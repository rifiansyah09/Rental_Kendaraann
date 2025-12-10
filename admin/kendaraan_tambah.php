<?php
// kendaraan_tambah.php
include 'header.php';
include '../koneksi.php';

$errors = [];

if (isset($_POST['simpan'])) {
    $nomor = trim($_POST['kendaraan_nomor']);
    $nama  = trim($_POST['kendaraan_nama']);
    $tipe  = trim($_POST['kendaraan_tipe']);
    $harga = trim($_POST['kendaraan_harga_perhari']);

    // Validasi sederhana
    if ($nomor === '') $errors[] = "Nomor kendaraan wajib diisi.";
    if ($nama === '') $errors[] = "Nama kendaraan wajib diisi.";
    if ($harga === '' || !is_numeric($harga)) $errors[] = "Harga per hari harus berupa angka.";

    // Cek apakah nomor sudah ada
    if (empty($errors)) {
        $cek = "SELECT 1 FROM kendaraan WHERE kendaraan_nomor = ?";
        $st = mysqli_prepare($koneksi, $cek);
        mysqli_stmt_bind_param($st, "s", $nomor);
        mysqli_stmt_execute($st);
        mysqli_stmt_store_result($st);
        if (mysqli_stmt_num_rows($st) > 0) {
            $errors[] = "Nomor kendaraan sudah terdaftar. Gunakan nomor lain.";
        }
        mysqli_stmt_close($st);
    }

    if (empty($errors)) {
        $sql = "INSERT INTO kendaraan (kendaraan_nomor, kendaraan_nama, kendaraan_tipe, kendaraan_harga_perhari) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $nomor, $nama, $tipe, $harga); // harga sebagai integer
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            echo "<script>alert('Kendaraan berhasil ditambahkan'); window.location='kendaraan.php';</script>";
            exit;
        } else {
            $errors[] = "Gagal menyimpan data kendaraan.";
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<div class="container mt-4">
    <h3 class="mb-3">Tambah Kendaraan</h3>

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
            <input type="text" name="kendaraan_nomor" class="form-control" value="<?php echo isset($nomor) ? htmlspecialchars($nomor) : ''; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Kendaraan</label>
            <input type="text" name="kendaraan_nama" class="form-control" value="<?php echo isset($nama) ? htmlspecialchars($nama) : ''; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <input type="text" name="kendaraan_tipe" class="form-control" value="<?php echo isset($tipe) ? htmlspecialchars($tipe) : ''; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Harga Per Hari</label>
            <input type="number" name="kendaraan_harga_perhari" class="form-control" value="<?php echo isset($harga) ? htmlspecialchars($harga) : ''; ?>" required>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    </form>
</div>

</body>
</html>