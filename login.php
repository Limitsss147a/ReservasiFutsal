<?php
/**
 * FUTSAL JAYA - Login Pelanggan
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
    <div class="auth-page">
        <div class="auth-card">
            <div class="logo">
                <span class="material-icons">sports_soccer</span>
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
                    <a href="lupa-password.php" style="color:var(--primary);font-size:.85rem;font-weight:500">Lupa kata sandi?</a>
                </div>
                <button type="submit" class="btn btn-green btn-block" id="btn-login">
                    <span class="material-icons">login</span> Masuk
                </button>
            </form>
            <p style="text-align:center;margin-top:24px;font-size:.9rem;color:var(--text-secondary)">
                Belum punya akun? <a href="register.php" style="color:var(--primary);font-weight:600">Daftar di sini</a>
            </p>
            <div style="text-align:center;margin-top:32px;padding-top:20px;border-top:1px solid var(--border)">
                <a href="admin/login.php" style="font-size:.8rem;color:var(--text-muted)">
                    <span class="material-icons" style="font-size:.9rem;vertical-align:middle">admin_panel_settings</span> Login sebagai Admin
                </a>
            </div>
            <p style="text-align:center;margin-top:16px;font-size:.75rem;color:var(--text-muted)">
                © 2024 Futsal Jaya. Nikmati kemudahan booking lapangan futsal.
            </p>
        </div>
    </div>
</body>
</html>
