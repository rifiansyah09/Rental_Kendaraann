<?php
// pinjam_tambah.php
session_start();
include 'header.php';
include '../koneksi.php';

// (Optional) hanya untuk user terautentikasi
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login') {
    header('Location: ../index.php?pesan=belum_login');
    exit();
}

// Ambil list kendaraan dan user untuk dropdown
$kendaraan_q = mysqli_query($koneksi, "SELECT kendaraan_nomor, kendaraan_nama FROM kendaraan ORDER BY kendaraan_nama ASC");
$user_q = mysqli_query($koneksi, "SELECT user_id, user_nama FROM user ORDER BY user_nama ASC");

$errors = [];
if (isset($_POST['simpan'])) {
    $kendaraan_nomor = $_POST['kendaraan_nomor'] ?? '';
    $user_id         = (int) ($_POST['user_id'] ?? 0);
    $tgl_pinjam      = $_POST['tgl_pinjam'] ?? '';
    $tgl_kembali     = $_POST['tgl_kembali'] ?? '';
    $pinjam_status   = $_POST['pinjam_status'] ?? 'pinjam';

    // validasi dasar
    if ($kendaraan_nomor === '') $errors[] = "Pilih kendaraan.";
    if ($user_id <= 0) $errors[] = "Pilih peminjam (user).";
    if ($tgl_pinjam === '') $errors[] = "Tanggal pinjam wajib diisi.";
    if ($tgl_kembali === '') $errors[] = "Tanggal kembali wajib diisi.";
    if ($tgl_kembali < $tgl_pinjam) $errors[] = "Tanggal kembali tidak boleh sebelum tanggal pinjam.";

    if (empty($errors)) {
        $sql = "INSERT INTO pinjam (kendaraan_nomor, user_id, tgl_pinjam, tgl_kembali, pinjam_status)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "sisss", $kendaraan_nomor, $user_id, $tgl_pinjam, $tgl_kembali, $pinjam_status);
        $exec = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($exec) {
            // Optional: jika tabel kendaraan punya kolom kendaraan_status, update status kendaraan jadi 'dipinjam'
            /*
            $u = "UPDATE kendaraan SET kendaraan_status = 'dipinjam' WHERE kendaraan_nomor = ?";
            $ust = mysqli_prepare($koneksi, $u);
            if ($ust) {
                mysqli_stmt_bind_param($ust, "s", $kendaraan_nomor);
                mysqli_stmt_execute($ust);
                mysqli_stmt_close($ust);
            }
            */

            echo "<script>alert('Data peminjaman berhasil disimpan'); window.location='pinjam.php';</script>";
            exit;
        } else {
            $errors[] = "Gagal menyimpan data peminjaman.";
        }
    }
}
?>

<div class="container mt-4">
    <h3 class="mb-3">Tambah Peminjaman</h3>
    <a href="pinjam.php" class="btn btn-secondary mb-3">Kembali</a>

    <?php if(!empty($errors)): ?>
        <div class="alert alert-danger"><ul><?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Kendaraan</label>
            <select name="kendaraan_nomor" class="form-control" required>
                <option value="">-- Pilih Kendaraan --</option>
                <?php while($k = mysqli_fetch_assoc($kendaraan_q)): ?>
                    <option value="<?php echo htmlspecialchars($k['kendaraan_nomor']); ?>"
                        <?php if(isset($kendaraan_nomor) && $kendaraan_nomor == $k['kendaraan_nomor']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($k['kendaraan_nama'] . " (" . $k['kendaraan_nomor'] . ")"); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Peminjam (User)</label>
            <select name="user_id" class="form-control" required>
                <option value="">-- Pilih Peminjam --</option>
                <?php
                mysqli_data_seek($user_q, 0);
                while($u = mysqli_fetch_assoc($user_q)): ?>
                    <option value="<?php echo (int)$u['user_id']; ?>" <?php if(isset($user_id) && $user_id == $u['user_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($u['user_nama']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" class="form-control" value="<?php echo isset($tgl_pinjam) ? htmlspecialchars($tgl_pinjam) : ''; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" class="form-control" value="<?php echo isset($tgl_kembali) ? htmlspecialchars($tgl_kembali) : ''; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="pinjam_status" class="form-control">
                <option value="pinjam" <?php if(isset($pinjam_status) && $pinjam_status=='pinjam') echo 'selected'; ?>>Pinjam</option>
                <option value="kembali" <?php if(isset($pinjam_status) && $pinjam_status=='kembali') echo 'selected'; ?>>Kembali</option>
            </select>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    </form>
</div>

</body>
</html>