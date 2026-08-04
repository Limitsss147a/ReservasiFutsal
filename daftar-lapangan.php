<?php
/**
 * FUTSAL JAYA - Daftar Lapangan
 * Matching UI Design System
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Lapangan - Futsal Jaya</title>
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
                <a href="daftar-lapangan.php" class="active">Daftar Lapangan</a>
                <a href="cara-booking.php">Cara Booking</a>
                <a href="kontak.php">Kontak</a>
                <?php if ($logged_in): ?>
                    <a href="riwayat.php">Riwayat Saya</a>
                    <a href="proses/logout.php" class="btn-login-nav">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-login-nav">Login</a>
                    <a href="register.php" class="btn-daftar-nav">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="section">
        <div class="container">
            <h2 class="section-title text-center" style="margin-bottom:8px">Daftar Lapangan</h2>
            <p class="section-subtitle text-center">Temukan lapangan yang sesuai dengan spesifikasi dan kebutuhan tim Anda.</p>

            <div class="lapangan-grid" style="margin-top:40px">
                <?php foreach ($lapangan_list as $lap): ?>
                <div class="lapangan-card-mock">
                    <div class="lapangan-img-wrap">
                        <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=600&q=80" alt="<?php echo htmlspecialchars($lap['nama_lapangan']); ?>">
                        <span class="badge-pill-status available">● Tersedia</span>
                    </div>
                    <div class="lapangan-card-body">
                        <h3><?php echo htmlspecialchars($lap['nama_lapangan']); ?></h3>
                        <p class="type-spec"><span class="material-icons" style="font-size:1.1rem">sports_soccer</span> <?php echo htmlspecialchars($lap['tipe_lapangan']); ?></p>
                        <p style="font-size:.85rem;color:#64748B;margin-bottom:16px;line-height:1.5">
                            <?php echo htmlspecialchars($lap['deskripsi'] ?? 'Fasilitas lapangan terbaik untuk pengalaman bermain yang luar biasa.'); ?>
                        </p>
                        <div style="display:flex;justify-content:space-between;margin-bottom:20px;padding-top:16px;border-top:1px solid #E2E8F0">
                            <div><small style="color:#64748B;font-size:.75rem;font-weight:600">HARGA SIANG</small><br><strong style="color:#0B3B18">Rp <?php echo number_format($lap['harga_per_jam_siang'],0,',','.'); ?></strong><small>/jam</small></div>
                            <div style="text-align:right"><small style="color:#64748B;font-size:.75rem;font-weight:600">HARGA MALAM</small><br><strong style="color:#D97706">Rp <?php echo number_format($lap['harga_per_jam_malam'],0,',','.'); ?></strong><small>/jam</small></div>
                        </div>
                        <a href="jadwal.php?lap=<?php echo $lap['id_lapangan']; ?>" class="btn-proceed-booking active" style="text-align:center">
                            Lihat Jadwal & Booking
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-soft">
        <div class="container">
            <div class="footer-soft-grid">
                <div class="footer-brand">
                    <h3>Futsal Jaya</h3>
                    <p>Solusi cerdas untuk manajemen dan pemesanan lapangan futsal. Bermain lebih tenang, manajemen lebih gampang.</p>
                </div>
                <div class="footer-col">
                    <h4>Tautan</h4>
                    <a href="index.php">Tentang Kami</a>
                    <a href="#">Kebijakan Privasi</a>
                    <a href="#">Syarat & Ketentuan</a>
                    <a href="kontak.php">Bantuan</a>
                </div>
                <div class="footer-col" style="text-align:right">
                    <p style="margin-top:36px;color:#64748B;font-size:.85rem">© 2024 Futsal Jaya. Seluruh hak cipta dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
