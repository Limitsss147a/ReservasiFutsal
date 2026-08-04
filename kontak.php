<?php
/**
 * FUTSAL JAYA - Kontak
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
    <title>Kontak Kami - Futsal Jaya</title>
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
                <a href="kontak.php" class="active">Kontak</a>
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
            <h2 class="section-title text-center">Hubungi Kami</h2>
            <p class="section-subtitle text-center">Punya pertanyaan atau kendala? Tim kami siap membantu Anda.</p>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;margin-top:40px;max-width:900px;margin-left:auto;margin-right:auto">
                <div>
                    <h3 style="font-size:1.3rem;font-weight:700;margin-bottom:24px">Informasi Kontak</h3>
                    <div class="fasilitas-card-mock" style="text-align:left;display:flex;gap:16px;align-items:flex-start;padding:20px;margin-bottom:16px">
                        <span class="material-icons" style="font-size:1.8rem;color:#16A34A">location_on</span>
                        <div>
                            <h4 style="margin:0;font-size:1.05rem;color:#0F172A">Alamat Lengkap</h4>
                            <p style="margin:4px 0 0;font-size:.9rem;color:#64748B">Jl. Futsal No. 1, Jakarta Selatan<br>DKI Jakarta, 12345</p>
                        </div>
                    </div>
                    <div class="fasilitas-card-mock" style="text-align:left;display:flex;gap:16px;align-items:flex-start;padding:20px;margin-bottom:16px">
                        <span class="material-icons" style="font-size:1.8rem;color:#16A34A">phone</span>
                        <div>
                            <h4 style="margin:0;font-size:1.05rem;color:#0F172A">Nomor Telepon</h4>
                            <p style="margin:4px 0 0;font-size:.9rem;color:#64748B">(021) 1234-5678<br>WA: 0812-3456-7890</p>
                        </div>
                    </div>
                    <div class="fasilitas-card-mock" style="text-align:left;display:flex;gap:16px;align-items:flex-start;padding:20px;margin-bottom:16px">
                        <span class="material-icons" style="font-size:1.8rem;color:#16A34A">mail</span>
                        <div>
                            <h4 style="margin:0;font-size:1.05rem;color:#0F172A">Email</h4>
                            <p style="margin:4px 0 0;font-size:.9rem;color:#64748B">info@futsaljaya.com<br>support@futsaljaya.com</p>
                        </div>
                    </div>
                    <div class="fasilitas-card-mock" style="text-align:left;display:flex;gap:16px;align-items:flex-start;padding:20px">
                        <span class="material-icons" style="font-size:1.8rem;color:#16A34A">schedule</span>
                        <div>
                            <h4 style="margin:0;font-size:1.05rem;color:#0F172A">Jam Operasional</h4>
                            <p style="margin:4px 0 0;font-size:.9rem;color:#64748B">
                                Senin - Minggu: 08:00 - 23:00 WIB<br>
                                <span style="font-size:.8rem;color:#16A34A;font-weight:600">✓ Buka Setiap Hari (Termasuk Hari Libur Nasional)</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <div class="schedule-frame-card" style="padding:32px">
                        <h3 style="font-size:1.3rem;font-weight:700;margin-bottom:24px">Kirim Pesan</h3>
                        <form action="#" method="POST" onsubmit="event.preventDefault();alert('Pesan terkirim. Terima kasih!');this.reset();">
                            <div style="margin-bottom:16px">
                                <label style="display:block;font-size:.85rem;font-weight:600;color:#64748B;margin-bottom:8px">Nama Lengkap</label>
                                <input type="text" style="width:100%;padding:12px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:.95rem" placeholder="Masukkan nama Anda" required>
                            </div>
                            <div style="margin-bottom:16px">
                                <label style="display:block;font-size:.85rem;font-weight:600;color:#64748B;margin-bottom:8px">Email</label>
                                <input type="email" style="width:100%;padding:12px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:.95rem" placeholder="nama@email.com" required>
                            </div>
                            <div style="margin-bottom:24px">
                                <label style="display:block;font-size:.85rem;font-weight:600;color:#64748B;margin-bottom:8px">Pesan</label>
                                <textarea style="width:100%;padding:12px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:.95rem;height:120px;resize:vertical" placeholder="Tuliskan pertanyaan Anda..." required></textarea>
                            </div>
                            <button type="submit" class="btn-proceed-booking active" style="margin-top:0">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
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
