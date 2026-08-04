<?php
/**
 * FUTSAL JAYA - Daftar Lapangan
 */
session_start();
require_once 'config/database.php';
require_once 'functions/lapangan.php';
$lapangan_list = get_semua_lapangan($koneksi, true);
$logged_in = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'pelanggan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Lapangan - Futsal Jaya</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body>
    <nav class="navbar"><div class="nav-inner">
        <a href="index.php" class="logo"><span class="material-icons icon">sports_soccer</span>Futsal Jaya</a>
        <div class="nav-links">
            <a href="index.php">Beranda</a><a href="jadwal.php">Jadwal</a>
            <a href="daftar-lapangan.php" class="active">Daftar Lapangan</a>
            <a href="cara-booking.php">Cara Booking</a><a href="kontak.php">Kontak</a>
            <?php if ($logged_in): ?><a href="riwayat.php">Riwayat</a><a href="proses/logout.php" class="btn-login">Logout</a>
            <?php else: ?><a href="login.php" class="btn-login">Login</a><a href="register.php" class="btn-daftar">Daftar</a><?php endif; ?>
        </div>
    </div></nav>

    <section class="section"><div class="container">
        <h1 class="section-title">Daftar Lapangan</h1>
        <p class="section-subtitle">Temukan lapangan yang sesuai dengan kebutuhan tim Anda.</p>
        <div class="grid-3">
            <?php foreach ($lapangan_list as $lap): ?>
            <div class="card" id="lap-<?php echo $lap['id_lapangan']; ?>">
                <div class="card-img" style="display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#1B5E20,#43A047)">
                    <span class="material-icons" style="font-size:4rem;color:rgba(255,255,255,.3)">sports_soccer</span>
                </div>
                <div class="card-body">
                    <h3 class="card-title"><?php echo htmlspecialchars($lap['nama_lapangan']); ?></h3>
                    <p class="card-subtitle"><?php echo htmlspecialchars($lap['tipe_lapangan']); ?></p>
                    <p style="font-size:.85rem;color:var(--text-secondary);margin-bottom:12px"><?php echo htmlspecialchars($lap['deskripsi'] ?? ''); ?></p>
                    <div style="display:flex;justify-content:space-between;margin-bottom:12px">
                        <div><small style="color:var(--text-muted)">Siang</small><br><strong style="color:var(--primary)">Rp <?php echo number_format($lap['harga_per_jam_siang'],0,',','.'); ?></strong></div>
                        <div style="text-align:right"><small style="color:var(--text-muted)">Malam</small><br><strong style="color:var(--accent)">Rp <?php echo number_format($lap['harga_per_jam_malam'],0,',','.'); ?></strong></div>
                    </div>
                    <a href="jadwal.php?lap=<?php echo $lap['id_lapangan']; ?>" class="btn btn-green btn-block">
                        <span class="material-icons">calendar_month</span> Booking Sekarang
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div></section>

    <footer class="footer"><div class="container"><div class="footer-bottom">© 2024 Futsal Jaya. Seluruh hak cipta dilindungi.</div></div></footer>
</body>
</html>
