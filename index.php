<?php
/**
 * FUTSAL JAYA - Beranda (Homepage)
 * Matching Image 1 Mockup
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
    <title>Futsal Jaya - Pesan Lapangan Jadi Lebih Mudah & Cepat</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-inner">
            <a href="index.php" class="logo">
                Futsal Jaya
            </a>
            <div class="nav-links">
                <a href="index.php" class="active">Beranda</a>
                <a href="jadwal.php">Jadwal</a>
                <a href="daftar-lapangan.php">Daftar Lapangan</a>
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

    <!-- Hero Section (Exact to Image 1) -->
    <section class="hero-mockup">
        <div class="hero-mockup-content">
            <h1>Pesan Lapangan Futsal Jadi<br>Lebih Mudah & Cepat</h1>
            <p>Platform terpercaya untuk memastikan jadwal mainmu selalu aman. Cek ketersediaan dan booking dalam
                hitungan detik.</p>

            <form action="jadwal.php" method="GET" class="hero-search-card">
                <div class="field-group">
                    <label>Tanggal</label>
                    <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>"
                        min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="field-group" style="border-left:1px solid #E2E8F0;padding-left:20px">
                    <label>Jam Mulai</label>
                    <select name="jam">
                        <option value="">Pilih Jam</option>
                        <?php for ($h = 8; $h <= 22; $h++): ?>
                            <option value="<?php echo sprintf('%02d:00', $h); ?>"><?php echo sprintf('%02d:00', $h); ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </form>
        </div>
    </section>

    <!-- Section Lapangan Tersedia (Exact to Image 1) -->
    <section class="section">
        <div class="container">
            <div class="section-header-flex">
                <div>
                    <h2 class="section-title">Lapangan Tersedia</h2>
                    <p class="section-subtitle">Pilih lapangan dengan spesifikasi terbaik untuk tim Anda.</p>
                </div>
                <a href="daftar-lapangan.php" class="link-see-all">Lihat Semua →</a>
            </div>

            <div class="lapangan-grid">
                <!-- Card 1 -->
                <div class="lapangan-card-mock">
                    <div class="lapangan-img-wrap">
                        <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=600&q=80"
                            alt="Lapangan A - Vinyl Pro">
                        <span class="badge-pill-status available">● Tersedia Hari Ini</span>
                    </div>
                    <div class="lapangan-card-body">
                        <h3>Lapangan A - Vinyl Pro</h3>
                        <p class="type-spec"><span class="material-icons" style="font-size:1.1rem">fit_screen</span>
                            Vinyl Standard Internasional</p>
                        <p class="price-tag">Mulai dari<br><strong>Rp 120.000</strong><small>/jam</small></p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="lapangan-card-mock">
                    <div class="lapangan-img-wrap">
                        <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=600&q=80"
                            alt="Lapangan B - Sintetis">
                        <span class="badge-pill-status limited">● Terbatas</span>
                    </div>
                    <div class="lapangan-card-body">
                        <h3>Lapangan B - Sintetis</h3>
                        <p class="type-spec"><span class="material-icons" style="font-size:1.1rem">grass</span> Rumput
                            Sintetis Premium</p>
                        <p class="price-tag">Mulai dari<br><strong>Rp 150.000</strong><small>/jam</small></p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="lapangan-card-mock">
                    <div class="lapangan-img-wrap">
                        <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=600&q=80"
                            alt="Lapangan C - Interlock">
                        <span class="badge-pill-status available">● Tersedia Hari Ini</span>
                    </div>
                    <div class="lapangan-card-body">
                        <h3>Lapangan C - Interlock</h3>
                        <p class="type-spec"><span class="material-icons" style="font-size:1.1rem">grid_view</span>
                            Interlock Futsal Flooring</p>
                        <p class="price-tag">Mulai dari<br><strong>Rp 130.000</strong><small>/jam</small></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Fasilitas Lengkap (Exact to Image 1) -->
    <section class="section" style="background:#F8FAFC">
        <div class="container">
            <h2 class="section-title text-center">Fasilitas Lengkap</h2>
            <p class="section-subtitle text-center">Kenyamanan Anda dan tim adalah prioritas kami. Nikmati fasilitas
                unggulan di setiap kunjungan.</p>

            <div class="fasilitas-grid">
                <div class="fasilitas-card-mock">
                    <div class="fasilitas-icon-circle">P</div>
                    <h4>Parkir Luas</h4>
                    <p>Area parkir aman untuk puluhan motor dan mobil.</p>
                </div>
                <div class="fasilitas-card-mock">
                    <div class="fasilitas-icon-circle"><span class="material-icons">shower</span></div>
                    <h4>Kamar Mandi Bersih</h4>
                    <p>Fasilitas bilas dengan air bersih dan loker.</p>
                </div>
                <div class="fasilitas-card-mock">
                    <div class="fasilitas-icon-circle"><span class="material-icons">storefront</span></div>
                    <h4>Kantin & Rest Area</h4>
                    <p>Tersedia minuman dingin dan makanan ringan.</p>
                </div>
                <div class="fasilitas-card-mock">
                    <div class="fasilitas-icon-circle"><span class="material-icons">wifi</span></div>
                    <h4>Free Wi-Fi</h4>
                    <p>Koneksi internet cepat gratis di seluruh area.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Cara Booking (Exact to Image 1) -->
    <section class="section">
        <div class="container">
            <h2 class="section-title text-center">Cara Booking</h2>
            <p class="section-subtitle text-center">4 langkah mudah untuk memastikan jadwal mainmu.</p>

            <div class="booking-steps-grid">
                <div class="step-item-mock">
                    <div class="step-icon-circle"><span class="material-icons">search</span></div>
                    <h4>1. Cari Jadwal</h4>
                    <p>Pilih tanggal dan jam bermain yang diinginkan.</p>
                </div>
                <div class="step-item-mock">
                    <div class="step-icon-circle"><span class="material-icons">sports_soccer</span></div>
                    <h4>2. Pilih Lapangan</h4>
                    <p>Pilih lapangan yang tersedia sesuai kebutuhan.</p>
                </div>
                <div class="step-item-mock">
                    <div class="step-icon-circle"><span class="material-icons">assignment</span></div>
                    <h4>3. Isi Data & Bayar</h4>
                    <p>Lengkapi data diri dan lakukan pembayaran aman.</p>
                </div>
                <div class="step-item-mock">
                    <div class="step-icon-circle"><span class="material-icons">confirmation_number</span></div>
                    <h4>4. Terima E-Ticket</h4>
                    <p>Tunjukkan E-Ticket saat datang ke lapangan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Soft Light Blue Footer (Exact to Image 1 & 2) -->
    <footer class="footer-soft">
        <div class="container">
            <div class="footer-soft-grid">
                <div class="footer-brand">
                    <h3>Futsal Jaya</h3>
                    <p>Solusi cerdas untuk manajemen dan pemesanan lapangan futsal. Bermain lebih tenang, manajemen
                        lebih gampang.</p>
                </div>
                <div class="footer-col">
                    <h4>Tautan</h4>
                    <a href="index.php">Tentang Kami</a>
                    <a href="#">Kebijakan Privasi</a>
                    <a href="#">Syarat & Ketentuan</a>
                    <a href="kontak.php">Bantuan</a>
                </div>
                <div class="footer-col" style="text-align:right">
                    <p style="margin-top:36px;color:#64748B;font-size:.85rem">© 2024 Futsal Jaya. Seluruh hak cipta
                        dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>