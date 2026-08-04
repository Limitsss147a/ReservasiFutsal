<?php
/**
 * FUTSAL JAYA - Login Pelanggan
 * Matching UI Design System
 */
session_start();
require_once 'config/database.php';
require_once 'functions/auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $result = otentikasi_pelanggan($koneksi, $email, $password);
    if ($result) {
        header("Location: index.php");
        exit;
    } else {
        $error = 'Email atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Futsal Jaya</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-inner">
            <a href="index.php" class="logo">Futsal Jaya</a>
            <div class="nav-links">
                <a href="index.php">Beranda</a>
                <a href="jadwal.php">Jadwal</a>
                <a href="daftar-lapangan.php">Daftar Lapangan</a>
                <a href="cara-booking.php">Cara Booking</a>
                <a href="kontak.php">Kontak</a>
                <a href="login.php" class="btn-login-nav" style="background:#F1F5F9">Login</a>
                <a href="register.php" class="btn-daftar-nav">Daftar</a>
            </div>
        </div>
    </nav>

    <div class="auth-page">
        <div class="auth-card">
            <div class="logo">
                <span class="material-icons" style="font-size:2rem;vertical-align:middle">sports_soccer</span>
                <h2>Futsal Jaya</h2>
            </div>
            <p class="auth-subtitle">Silakan masuk untuk mulai booking lapangan</p>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><span class="material-icons">error</span> <?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required id="login-email">
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required id="login-password">
                </div>
                <div style="text-align:right;margin-bottom:20px;">
                    <a href="lupa-password.php" style="color:#16A34A;font-size:.85rem;font-weight:600">Lupa kata sandi?</a>
                </div>
                <button type="submit" class="btn-proceed-booking active btn-block" style="margin-top:0" id="btn-login">
                    Masuk Sekarang <span class="material-icons" style="margin-left:8px">login</span>
                </button>
            </form>
            
            <p style="text-align:center;margin-top:24px;font-size:.9rem;color:#64748B">
                Belum punya akun? <a href="register.php" style="color:#16A34A;font-weight:700">Daftar di sini</a>
            </p>
            
            <div style="text-align:center;margin-top:32px;padding-top:24px;border-top:1px solid #E2E8F0">
                <a href="admin/login.php" style="font-size:.85rem;color:#94A3B8;font-weight:500;display:inline-flex;align-items:center;gap:4px">
                    <span class="material-icons" style="font-size:1.1rem">admin_panel_settings</span> Login sebagai Admin
                </a>
            </div>
        </div>
    </div>
</body>
</html>
