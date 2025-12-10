<?php
// kendaraan.php
include 'header.php';
include '../koneksi.php';

// Hapus kendaraan (menggunakan kendaraan_nomor sebagai PK)
if (isset($_GET['hapus'])) {
    $nomor = $_GET['hapus'];

    $sql = "DELETE FROM kendaraan WHERE kendaraan_nomor = ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "s", $nomor);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        echo "<script>alert('Data kendaraan berhasil dihapus'); window.location='kendaraan.php';</script>";
        exit;
    } else {
        mysqli_stmt_close($stmt);
        echo "<script>alert('Gagal menghapus data kendaraan'); window.location='kendaraan.php';</script>";
        exit;
    }
}

// Ambil data kendaraan
$sql = "SELECT * FROM kendaraan ORDER BY kendaraan_nama ASC";
$result = mysqli_query($koneksi, $sql);
?>

<div class="container mt-4">
    <h3 class="mb-3">Data Kendaraan</h3>

    <a href="kendaraan_tambah.php" class="btn btn-primary mb-3">+ Tambah Kendaraan</a>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-light">
            <tr>
                <th style="width:60px;">No</th>
                <th>Nomor</th>
                <th>Nama</th>
                <th>Tipe</th>
                <th>Harga / Hari</th>
                <th style="width:160px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if($result && mysqli_num_rows($result) > 0): ?>
                <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row['kendaraan_nomor']); ?></td>
                        <td><?php echo htmlspecialchars($row['kendaraan_nama']); ?></td>
                        <td><?php echo htmlspecialchars($row['kendaraan_tipe']); ?></td>
                        <td><?php echo htmlspecialchars($row['kendaraan_harga_perhari']); ?></td>
                        <td>
                            <a href="kendaraan_edit.php?nomor=<?php echo urlencode($row['kendaraan_nomor']); ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="javascript:void(0)" onclick="if(confirm('Yakin hapus kendaraan ini?')){ window.location='kendaraan.php?hapus=<?php echo urlencode($row['kendaraan_nomor']); ?>'; }" class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">Belum ada data kendaraan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>