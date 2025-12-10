<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Sistem Rental Kendaraan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* Body */
    body {
        background: linear-gradient(135deg, #e9ececff 0%, #13dc9cff 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
    }

    /* Card */
    .login-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        overflow: hidden;
        width: 100%;
        max-width: 420px;
        transition: transform 0.3s;
    }
    .login-card:hover {
        transform: translateY(-5px);
    }

    /* Header */
    .login-header {
        background: linear-gradient(135deg, #45c583ff 0%, #bfe77dff 100%);
        padding: 35px;
        text-align: center;
        color: white;
        border-bottom: 3px solid #ffffff33;
    }
    .login-header h2 {
        margin-bottom: 5px;
        font-size: 28px;
        letter-spacing: 1px;
    }
    .login-header p {
        font-size: 14px;
        margin: 0;
        opacity: 0.9;
    }

    /* Body Form */
    .login-body {
        padding: 45px;
    }
    @media(max-width: 576px) {
        .login-body { padding: 35px 25px; }
    }

    /* Inputs */
    .form-control {
        border-radius: 12px;
        border: 1px solid #ced4da;
        transition: all 0.3s;
    }
    .form-control:focus {
        border-color: #45c583ff;
        box-shadow: 0 0 10px rgba(106,17,203,0.2);
    }

    /* Button */
    .btn-login {
        background: linear-gradient(135deg, #45c583ff 0%, #bfe77dff 100%);
        border: none;
        padding: 12px 0;
        font-weight: 600;
        border-radius: 12px;
        transition: all 0.3s;
    }
    .btn-login:hover {
        background: linear-gradient(135deg, #45c583ff 0%, #bfe77dff 100%);
        transform: translateY(-2px);
        color: #fff;
    }

    /* Alert */
    .alert { 
        margin-bottom: 20px; 
        border-radius: 12px; 
        font-size: 14px;
    }

    /* Labels */
    .form-label { font-weight: 500; }

    /* Info Box */
    .login-info {
        background: #e7f1ff;
        border-left: 4px solid #2575fc;
        padding: 12px 18px;
        margin-bottom: 25px;
        border-radius: 8px;
        font-size: 14px;
        color: #333;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }
</style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <h2>Rental Kendaraan</h2>
        <p>Sistem Manajemen Rental</p>
    </div>

    <div class="login-body">

        <!-- Pesan alert -->
        <?php
        if(isset($_GET['pesan'])){
            if($_GET['pesan'] == "gagal"){
                echo "<div class='alert alert-danger text-center'>Username atau Password salah!</div>";
            } elseif($_GET['pesan'] == "logout"){
                echo "<div class='alert alert-success text-center'>Anda telah keluar.</div>";
            } elseif($_GET['pesan'] == "belum_login"){
                echo "<div class='alert alert-warning text-center'>Anda harus login terlebih dahulu!</div>";
            }
        }
        ?>

        <!-- Info login -->
        <div class="login-info">
            <strong>Info Login:</strong><br>
            Username: <code>rifi</code> <br>
            User Nama: <code>rifiansyah</code> <br>
            Password: <code>rifi123</code>
        </div>

        <!-- Form Login -->
        <form method="post" action="login.php">
            <div class="mb-3">
                <label class="form-label">Username / User Nama</label>
                <input type="text" class="form-control" name="username" placeholder="Masukkan username atau user_nama" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-login w-100 text-white">Login</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>