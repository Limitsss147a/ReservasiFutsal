<?php
session_start();
require_once '../config/database.php';
require_once '../functions/auth.php';
if (!is_admin_login()) { header("Location: login.php"); exit; }

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['nama_venue'] = $_POST['nama_venue'] ?? 'Futsal Jaya';
    $_SESSION['no_telp'] = $_POST['no_telp'] ?? '(021) 1234-5678';
    $_SESSION['rekening_bca'] = $_POST['rekening_bca'] ?? '1234567890';
    $success = 'Pengaturan berhasil diperbarui!';
}

$nama_venue = $_SESSION['nama_venue'] ?? 'Futsal Jaya';
$no_telp = $_SESSION['no_telp'] ?? '(021) 1234-5678';
$rekening_bca = $_SESSION['rekening_bca'] ?? '1234567890';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan System - Admin Futsal Jaya</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body>
    <div class="admin-layout">
        <?php require_once 'includes/sidebar.php'; ?>

        <main class="admin-main">
            <div class="admin-header">
                <h1>Pengaturan Venue & Sistem</h1>
                <p>Kelola konfigurasi nama venue, kontak, dan nomor rekening pembayaran.</p>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><span class="material-icons">check_circle</span> <?php echo $success; ?></div>
            <?php endif; ?>

            <div class="card" style="max-width: 800px;">
                <div class="card-body" style="padding:32px">
                    <form method="POST" action="">
                        <h3 style="margin-bottom:20px"><span class="material-icons" style="vertical-align:middle;color:var(--primary)">store</span> Informasi General Venue</h3>
                        
                        <div class="form-group">
                            <label class="form-label">Nama Venue / Lapangan</label>
                            <input type="text" name="nama_venue" class="form-control" value="<?php echo htmlspecialchars($nama_venue); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">No. Telepon / WhatsApp Customer Service</label>
                            <input type="text" name="no_telp" class="form-control" value="<?php echo htmlspecialchars($no_telp); ?>" required>
                        </div>

                        <h3 style="margin:32px 0 20px"><span class="material-icons" style="vertical-align:middle;color:var(--accent)">account_balance</span> Pengaturan Rekening Pembayaran</h3>

                        <div class="form-group">
                            <label class="form-label">Nomor Rekening BCA (a.n. Futsal Jaya)</label>
                            <input type="text" name="rekening_bca" class="form-control" value="<?php echo htmlspecialchars($rekening_bca); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Jam Operasional</label>
                            <input type="text" class="form-control" value="06:00 - 24:00 WIB" readonly style="background:#F1F5F9;color:#64748B">
                        </div>

                        <button type="submit" class="btn btn-green mt-3" id="btn-simpan-pengaturan">
                            <span class="material-icons">save</span> Simpan Pengaturan
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
