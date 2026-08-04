<?php
session_start();
require_once '../config/database.php';
require_once '../functions/auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $result = otentikasi_admin($koneksi, $username, $password);
    if ($result) {
        header("Location: dashboard.php");
        exit;
    } else {
        $error = 'Username atau password yang Anda masukkan salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Futsal Jaya</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body class="admin-login-body">
    <div class="auth-page">
        <div class="auth-card">
            <div class="auth-brand">
                <div class="admin-icon-circle">
                    <span class="material-icons">admin_panel_settings</span>
                </div>
                <h2>Futsal Jaya Admin</h2>
                <p class="auth-subtitle">Masuk ke sistem pengelolaan dan reservasi</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <span class="material-icons">error_outline</span>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="admin-username">Username Admin</label>
                    <div class="input-icon-wrapper">
                        <span class="material-icons input-icon">person</span>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required id="admin-username" autocomplete="username">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="admin-password">Kata Sandi</label>
                    <div class="input-icon-wrapper">
                        <span class="material-icons input-icon">lock</span>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required id="admin-password" autocomplete="current-password">
                    </div>
                </div>

                <button type="submit" class="btn btn-green btn-block" id="btn-admin-login">
                    <span class="material-icons">login</span> Masuk ke Dashboard
                </button>
            </form>

            <div class="auth-footer">
                <a href="../login.php" class="back-link">
                    <span class="material-icons">arrow_back</span> Kembali ke Login Pelanggan
                </a>
            </div>
        </div>
    </div>
</body>
</html>
