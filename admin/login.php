<?php
session_start();
require_once '../config/database.php';
require_once '../functions/auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $result = otentikasi_admin($koneksi, $username, $password);
    if ($result) { header("Location: dashboard.php"); exit; }
    else { $error = 'Username atau password salah!'; }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Futsal Jaya</title><link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons"></head><body>
<div class="auth-page">
<div class="auth-card">
<div class="logo"><span class="material-icons">admin_panel_settings</span><h2>Admin Panel</h2></div>
<p class="auth-subtitle">Masuk ke panel administrasi Futsal Jaya</p>
<?php if ($error): ?><div class="alert alert-danger"><span class="material-icons">error</span> <?php echo $error; ?></div><?php endif; ?>
<form method="POST"><div class="form-group"><label class="form-label">Username</label>
<input type="text" name="username" class="form-control" placeholder="admin" required id="admin-username"></div>
<div class="form-group"><label class="form-label">Password</label>
<input type="password" name="password" class="form-control" placeholder="Password admin" required id="admin-password"></div>
<button type="submit" class="btn btn-green btn-block" id="btn-admin-login"><span class="material-icons">login</span> Masuk Admin</button></form>
<p style="text-align:center;margin-top:24px;font-size:.85rem"><a href="../login.php" style="color:var(--primary)">← Login sebagai Pelanggan</a></p>
</div></div></body></html>
