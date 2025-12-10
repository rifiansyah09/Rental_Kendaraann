<?php
include '../koneksi.php';

// Pastikan parameter ada
if (!isset($_GET['nomor'])) {
    echo "<script>alert('Nomor kendaraan tidak ditemukan!'); window.location='kendaraan.php';</script>";
    exit();
}

$nomor = $_GET['nomor'];

// Query hapus
$sql = "DELETE FROM kendaraan WHERE kendaraan_nomor = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $nomor);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    echo "<script>alert('Kendaraan berhasil dihapus!'); window.location='kendaraan.php';</script>";
    exit();
} else {
    mysqli_stmt_close($stmt);
    echo "<script>alert('Gagal menghapus kendaraan!'); window.location='kendaraan.php';</script>";
    exit();
}