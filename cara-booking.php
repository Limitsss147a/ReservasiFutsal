<?php
/**
 * FUTSAL JAYA - Cara Booking
 * Matching UI Design System
 */
session_start();
$logged_in = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'pelanggan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cara Booking - Futsal Jaya</title>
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
                <a href="cara-booking.php" class="active">Cara Booking</a>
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
            <h2 class="section-title text-center">Cara Booking Lapangan</h2>
            <p class="section-subtitle text-center">Ikuti 4 langkah mudah berikut untuk memastikan jadwal bermain tim Anda.</p>

            <div class="booking-steps-grid" style="margin-top:40px;max-width:900px;margin-left:auto;margin-right:auto">
                <div class="step-item-mock">
                    <div class="step-icon-circle"><span class="material-icons">search</span></div>
                    <h4>1. Cari Jadwal</h4>
                    <p>Pilih tanggal dan jam bermain yang diinginkan di halaman Jadwal.</p>
                </div>
                <div class="step-item-mock">
                    <div class="step-icon-circle"><span class="material-icons">sports_soccer</span></div>
                    <h4>2. Pilih Lapangan</h4>
                    <p>Klik pada slot waktu yang tersedia (warna putih/hijau muda) untuk memilih.</p>
                </div>
                <div class="step-item-mock">
                    <div class="step-icon-circle"><span class="material-icons">payment</span></div>
                    <h4>3. Isi Data & Bayar</h4>
                    <p>Klik 'Lanjut Booking', cek ringkasan, lalu lakukan pembayaran via transfer.</p>
                </div>
                <div class="step-item-mock">
                    <div class="step-icon-circle"><span class="material-icons">confirmation_number</span></div>
                    <h4>4. Terima E-Ticket</h4>
                    <p>Tunjukkan E-Ticket atau bukti booking dari menu Riwayat saat datang ke lapangan.</p>
                </div>
            </div>
            
            <div style="text-align:center;margin-top:56px">
                <a href="jadwal.php" class="btn-proceed-booking active" style="display:inline-flex;width:auto;padding:16px 32px">
                    Mulai Booking Sekarang <span class="material-icons" style="margin-left:8px">arrow_forward</span>
                </a>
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
