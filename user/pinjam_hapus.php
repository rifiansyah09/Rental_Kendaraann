<?php
session_start();
include '../koneksi.php';

// Pastikan user sudah login (opsional tapi disarankan)
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login') {
    header('Location: ../index.php?pesan=belum_login');
    exit();
}

// Pastikan id disediakan
if (!isset($_GET['id'])) {
    echo "<script>alert('ID peminjaman tidak ditemukan!'); window.location='pinjam.php';</script>";
    exit();
}

$pinjam_id = (int) $_GET['id'];
if ($pinjam_id <= 0) {
    echo "<script>alert('ID peminjaman tidak valid!'); window.location='pinjam.php';</script>";
    exit();
}

// (Optional) Cek hak akses: hanya admin boleh hapus
// if ($_SESSION['user_status'] !== 'admin') {
//     echo "<script>alert('Anda tidak memiliki izin untuk menghapus data.'); window.location='pinjam.php';</script>";
//     exit();
// }

// Hapus record peminjaman
$sql = "DELETE FROM pinjam WHERE pinjam_id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
if (!$stmt) {
    echo "<script>alert('Gagal memproses permintaan (prepare error).'); window.location='pinjam.php';</script>";
    exit();
}

mysqli_stmt_bind_param($stmt, "i", $pinjam_id);
$exec = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($exec) {
    echo "<script>alert('Data peminjaman berhasil dihapus.'); window.location='pinjam.php';</script>";
    exit();
} else {
    echo "<script>alert('Gagal menghapus data peminjaman.'); window.location='pinjam.php';</script>";
    exit();
}