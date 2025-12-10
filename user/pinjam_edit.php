<?php
// pinjam_edit.php
session_start();
include 'header.php';
include '../koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login') {
    header('Location: ../index.php?pesan=belum_login');
    exit();
}

// Pastikan id ada
if (!isset($_GET['id'])) {
    echo "<script>alert('ID peminjaman tidak ditemukan'); window.location='pinjam.php';</script>";
    exit();
}
$id = (int) $_GET['id'];

// Ambil data peminjaman
$sql = "SELECT * FROM pinjam WHERE pinjam_id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $db_pinjam_id, $db_kendaraan_nomor, $db_user_id, $db_tgl_pinjam, $db_tgl_kembali, $db_pinjam_status);
$got = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (!$got) {
    echo "<script>alert('Data peminjaman tidak ditemukan'); window.location='pinjam.php';</script>";
    exit();
}

// Ambil list kendaraan dan user untuk dropdown
$kendaraan_q = mysqli_query($koneksi, "SELECT kendaraan_nomor, kendaraan_nama FROM kendaraan ORDER BY kendaraan_nama ASC");
$user_q = mysqli_query($koneksi, "SELECT user_id, user_nama FROM user ORDER BY user_nama ASC");

$errors = [];
if (isset($_POST['update'])) {
    $kendaraan_nomor = $_POST['kendaraan_nomor'] ?? $db_kendaraan_nomor;
    $user_id         = (int) ($_POST['user_id'] ?? $db_user_id);
    $tgl_pinjam      = $_POST['tgl_pinjam'] ?? $db_tgl_pinjam;
    $tgl_kembali     = $_POST['tgl_kembali'] ?? $db_tgl_kembali;
    $pinjam_status   = $_POST['pinjam_status'] ?? $db_pinjam_status;

    // validasi
    if ($kendaraan_nomor === '') $errors[] = "Pilih kendaraan.";
    if ($user_id <= 0) $errors[] = "Pilih peminjam.";
    if ($tgl_pinjam === '') $errors[] = "Tanggal pinjam wajib diisi.";
    if ($tgl_kembali === '') $errors[] = "Tanggal kembali wajib diisi.";
    if ($tgl_kembali < $tgl_pinjam) $errors[] = "Tanggal kembali tidak boleh sebelum tanggal pinjam.";

    if (empty($errors)) {
        $u = "UPDATE pinjam SET kendaraan_nomor = ?, user_id = ?, tgl_pinjam = ?, tgl_kembali = ?, pinjam_status = ? WHERE pinjam_id = ?";
        $st = mysqli_prepare($koneksi, $u);
        mysqli_stmt_bind_param($st, "sisssi", $kendaraan_nomor, $user_id, $tgl_pinjam, $tgl_kembali, $pinjam_status, $id);
        $exec = mysqli_stmt_execute($st);
        mysqli_stmt_close($st);

        if ($exec) {
            // Optional: update kendaraan_status jika diperlukan (mis. jika status berubah ke 'kembali' set kendaraan jadi 'tersedia')
            /*
            if ($pinjam_status === 'kembali') {
                $q2 = "UPDATE kendaraan SET kendaraan_status = 'tersedia' WHERE kendaraan_nomor = ?";
                $s2 = mysqli_prepare($koneksi, $q2);
                if ($s2) {
                    mysqli_stmt_bind_param($s2, "s", $kendaraan_nomor);
                    mysqli_stmt_execute($s2);
                    mysqli_stmt_close($s2);
                }
            } else {
                // set 'dipinjam'
            }
            */

            echo "<script>alert('Data peminjaman berhasil diupdate'); window.location='pinjam.php';</script>";
            exit;
        } else {
            $errors[] = "Gagal menyimpan perubahan.";
        }
    }
} else {
    // set default dari DB
    $kendaraan_nomor = $db_kendaraan_nomor;
    $user_id         = $db_user_id;
    $tgl_pinjam      = $db_tgl_pinjam;
    $tgl_kembali     = $db_tgl_kembali;
    $pinjam_status   = $db_pinjam_status;
}
?>

<div class="container mt-4">
    <h3 class="mb-3">Edit Peminjaman (ID: <?php echo $id; ?>)</h3>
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
                        <?php if($kendaraan_nomor == $k['kendaraan_nomor']) echo 'selected'; ?>>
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
                    <option value="<?php echo (int)$u['user_id']; ?>" <?php if($user_id == $u['user_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($u['user_nama']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" class="form-control" value="<?php echo htmlspecialchars($tgl_pinjam); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" class="form-control" value="<?php echo htmlspecialchars($tgl_kembali); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="pinjam_status" class="form-control">
                <option value="pinjam" <?php if($pinjam_status=='pinjam') echo 'selected'; ?>>Pinjam</option>
                <option value="kembali" <?php if($pinjam_status=='kembali') echo 'selected'; ?>>Kembali</option>
            </select>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update</button>
    </form>
</div>

</body>
</html>