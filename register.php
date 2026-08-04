<?php
/**
 * FUTSAL JAYA - Register Pelanggan
 */
session_start();
require_once 'config/database.php';
require_once 'functions/auth.php';

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';
    
    if ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        $result = registrasi_akun($koneksi, $nama, $no_hp, $email, $password);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Futsal Jaya</title>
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
            <p class="auth-subtitle">Buat akun baru untuk mulai booking</p>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><span class="material-icons">error</span> <?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><span class="material-icons">check_circle</span> <?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama lengkap Anda" required id="reg-nama">
                </div>
                <div class="form-group">
                    <label class="form-label">No. HP</label>
                    <input type="tel" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required id="reg-hp">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required id="reg-email">
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required id="reg-password">
                </div>
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password" required id="reg-confirm">
                </div>
                <button type="submit" class="btn btn-green btn-block" id="btn-register">
                    <span class="material-icons">person_add</span> Daftar Sekarang
                </button>
            </form>
            <p style="text-align:center;margin-top:24px;font-size:.9rem;color:var(--text-secondary)">
                Sudah punya akun? <a href="login.php" style="color:var(--primary);font-weight:600">Masuk di sini</a>
            </p>
        </div>
    </div>
</body>
</html>
