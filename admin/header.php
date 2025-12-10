<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Cek login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("Location: ../index.php?pesan=belum_login");
    exit();
}

$nama_user = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rental Kendaraan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>

<!-- HEADER -->
<div class="p-3 bg-light border-bottom mb-4">
    <div class="container d-flex justify-content-between align-items-center">

        <!-- Judul besar -->
        <div class="fs-3 fw-bold text-primary">
            <i class="bi bi-car-front-fill"></i> Rental Kendaraan
        </div>

        <!-- Menu -->
        <nav class="d-flex align-items-center">
            <a href="index.php" class="me-4 text-decoration-none">
                <i class="bi bi-house-door-fill"></i> Home
            </a>

            <a href="user.php" class="me-4 text-decoration-none">
                <i class="bi bi-person-fill"></i> User
            </a>

            <a href="kendaraan.php" class="me-4 text-decoration-none">
                <i class="bi bi-truck-front-fill"></i> Kendaraan
            </a>

            <a href="pinjam.php" class="me-4 text-decoration-none">
                <i class="bi bi-journal-arrow-down"></i> Pinjam
            </a>

            <a href="logout.php" class="text-danger text-decoration-none">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </nav>

        <!-- Hello User -->
        <div class="fw-semibold">
            Hello, <?= $nama_user ?>
        </div>
    </div>
</div>

<!-- JUDUL TENGAH -->
<div class="container text-center mb-4">
    <h2 class="fw-bold">Sistem Informasi Rental</h2>
</div>

<!-- DI SINI TABEL DATABASE NANTI -->
<div class="container">
    <!-- contoh placeholder -->
    <div class="alert alert-info text-center">
        Tabel database tampil di sini.
    </div>
</div>

</body>
</html>