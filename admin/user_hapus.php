<?php
include '../koneksi.php';

// Cek apakah ada ID yang dikirim
if (!isset($_GET['id'])) {
    echo "<script>
            alert('ID user tidak ditemukan');
            window.location='user.php';
          </script>";
    exit();
}

$id = $_GET['id'];

// Hapus data user berdasarkan ID
$query = mysqli_query($koneksi, "DELETE FROM user WHERE user_id='$id'");

if ($query) {
    echo "<script>
            alert('User berhasil dihapus');
            window.location='user.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus user');
            window.location='user.php';
          </script>";
}
?>