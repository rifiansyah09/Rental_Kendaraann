<?php
session_start();
include 'koneksi.php';


$input = $_POST['username']; // bisa username atau user_nama
$password = $_POST['password'];

// Cek apakah form terisi
if (empty($input) || empty($password)) {
    header("Location: index.php?pesan=gagal");
    exit();
}
 

// CARI USER BERDASARKAN username ATAU user_nama
$sql = "SELECT * FROM user 
        WHERE username='$input' OR user_nama='$input'";
$data = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($data) > 0) {
    $user = mysqli_fetch_assoc($data);

    // Cocokkan password
    if ($password == $user['password']) {

        // Buat session
        $_SESSION['user_id']     = $user['user_id'];
        $_SESSION['username']    = $user['username'];
        $_SESSION['user_nama']   = $user['user_nama'];
        $_SESSION['user_status'] = $user['user_status'];
        $_SESSION['status']      = "login";

        // PERINTAH LOGIN SESUAI YANG KAMU MAU:
        if ($input == $user['user_nama']) {
            // kalau yang diinput adalah user_nama → admin
            header("Location: user/index.php");
        } else {
            // kalau yang diinput username → user
            header("Location: admin/index.php");
        }
        exit();

    } else {
        header("Location: index.php?pesan=gagal");
        exit();
    }
} else {
    header("Location: index.php?pesan=gagal");
    exit();
}
 

?>