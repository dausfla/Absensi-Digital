<?php

session_start();

// Hubungkan ke database
// Perhatian: Ganti __DIR__ . '/config/koneksi.php' 
include __DIR__ . '/config/koneksi.php';

// tombol login ditekan
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Cek data user (HANYA di tabel karyawan, sesuai logika asli 
    $sql = "SELECT * FROM karyawan WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);

        // Simpan ke session
        $_SESSION['id_karyawan'] = $data['id_karyawan'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        // Redirect berdasarkan role
        if ($data['role'] === 'admin') {
            header("Location: admin/dashboard.php");
            exit;
        } elseif ($data['role'] === 'karyawan') {
            header("Location: karyawan/dashboard.php");
            exit;
        } else {
            // Perhatian: Menggunakan skrip JS untuk alert/redirect.
            echo "<script>alert('Role tidak dikenali.'); window.location='login.php';</script>";
            exit;
        }
    } else {
        // Perhatian: Menggunakan skrip JS untuk alert/redirect.
        echo "<script>alert('Username atau password salah!'); window.location='login.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - W Creative Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Gaya Dominan Kuning/Emas */
        :root {
            --wcn-yellow: #FFC300; 
            --wcn-dark: #2C3E50; 
            --wcn-hover: #FFA500; 
        }

        .bg-wcn-dark { background-color: var(--wcn-dark) !important; }
        .text-wcn-yellow { color: var(--wcn-yellow) !important; }
        .btn-wcn-yellow { 
            background-color: var(--wcn-yellow); 
            border-color: var(--wcn-yellow);
            color: var(--wcn-dark);
            font-weight: bold;
        }
        .btn-wcn-yellow:hover {
            background-color: var(--wcn-hover);
            border-color: var(--wcn-hover);
            color: var(--wcn-dark);
        }
        .text-wcn-dark { color: var(--wcn-dark) !important;}

        body {
            background-color: #f0f2f5; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 0; /* Padding dipindahkan ke card-body */
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card login-card shadow">
    <div class="card-header bg-wcn-dark text-wcn-yellow text-center fw-bold rounded-top-3">
        <h4>W. CREATIVE NUSANTARA</h4>
    </div>
    <div class="card-body p-4">
        <h5 class="text-center mb-4 text-wcn-dark">Silahkan Login Untuk Absen</h5>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-wcn-yellow w-100">LOGIN</button>
        </form>
    </div>
    <div class="card-footer text-center text-muted border-0 bg-white">
        <small>&copy; <?= date('Y') ?> Muhamad Firdaus</small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>