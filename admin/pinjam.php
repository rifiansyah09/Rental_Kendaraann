<?php
// pinjam.php
session_start();
include 'header.php';
include '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login') {
    header('Location: ../index.php?pesan=belum_login');
    exit();
}

// Hapus peminjaman jika ada parameter ?hapus=ID
if (isset($_GET['hapus'])) {
    $hapus_id = (int) $_GET['hapus'];
    if ($hapus_id > 0) {
        $sql_del = "DELETE FROM pinjam WHERE pinjam_id = ?";
        $stmt = mysqli_prepare($koneksi, $sql_del);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $hapus_id);
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($ok) {
                echo "<script>alert('Data peminjaman berhasil dihapus'); window.location='pinjam.php';</script>";
                exit;
            } else {
                echo "<script>alert('Gagal menghapus data peminjaman'); window.location='pinjam.php';</script>";
                exit;
            }
        } else {
            echo "<script>alert('Gagal memproses request hapus'); window.location='pinjam.php';</script>";
            exit;
        }
    } else {
        header('Location: pinjam.php');
        exit();
    }
}

// Ambil data peminjaman (JOIN ke kendaraan & user)
$sql = "SELECT p.pinjam_id, p.kendaraan_nomor, k.kendaraan_nama, p.user_id, u.user_nama,
               p.tgl_pinjam, p.tgl_kembali, p.pinjam_status
        FROM pinjam p
        LEFT JOIN kendaraan k ON p.kendaraan_nomor = k.kendaraan_nomor
        LEFT JOIN user u ON p.user_id = u.user_id
        ORDER BY p.pinjam_id DESC";

$result = mysqli_query($koneksi, $sql);
?>

<div class="container mt-4">
    <h3 class="mb-3">Data Peminjaman</h3>

    <div class="mb-3">
        <a href="pinjam_tambah.php" class="btn btn-primary">+ Tambah Peminjaman</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-light">
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Pinjam ID</th>
                    <th>Nomor Kendaraan</th>
                    <th>Nama Kendaraan</th>
                    <th>Peminjam</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['pinjam_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['kendaraan_nomor']); ?></td>
                            <td><?php echo htmlspecialchars($row['kendaraan_nama'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['user_nama'] ?? ('ID:'.$row['user_id'])); ?></td>
                            <td><?php echo htmlspecialchars($row['tgl_pinjam']); ?></td>
                            <td><?php echo htmlspecialchars($row['tgl_kembali']); ?></td>
                            <td><?php echo htmlspecialchars($row['pinjam_status']); ?></td>
                            <td>
                                <a href="pinjam_edit.php?id=<?php echo (int)$row['pinjam_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="javascript:void(0)" onclick="if(confirm('Yakin hapus data peminjaman ini?')){ window.location='pinjam.php?hapus=<?php echo (int)$row['pinjam_id']; ?>'; }" class="btn btn-sm btn-danger">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center">Belum ada data peminjaman.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>