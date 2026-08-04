<?php
/**
 * FUTSAL JAYA - Beranda (Homepage)
 * Halaman utama publik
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
    <meta name="description" content="Futsal Jaya - Platform reservasi lapangan futsal online terpercaya. Booking mudah, cepat, dan aman.">
    <title>Futsal Jaya - Pesan Lapangan Jadi Mudah</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-inner">
            <a href="index.php" class="logo">
                <span class="material-icons icon">sports_soccer</span>
                Futsal Jaya
            </a>
            <button class="nav-toggle" onclick="document.querySelector('.nav-links').classList.toggle('show')">
                <span class="material-icons">menu</span>
            </button>
            <div class="nav-links">
                <a href="index.php" class="active">Beranda</a>
                <a href="jadwal.php">Jadwal</a>
                <a href="daftar-lapangan.php">Daftar Lapangan</a>
                <a href="cara-booking.php">Cara Booking</a>
                <a href="kontak.php">Kontak</a>
                <?php if ($logged_in): ?>
                    <a href="riwayat.php">Riwayat Saya</a>
                    <a href="proses/logout.php" class="btn-login">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-login">Login</a>
                    <a href="register.php" class="btn-daftar">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Pesan Lapangan Futsal Jadi Lebih Mudah & Cepat</h1>
                <p>Platform terpercaya untuk memastikan jadwal mainmu selalu aman. Cek ketersediaan dan booking dalam hitungan detik.</p>
                <div class="hero-actions">
                    <a href="jadwal.php" class="btn btn-primary">
                        <span class="material-icons">calendar_month</span> Booking Sekarang
                    </a>
                    <a href="cara-booking.php" class="btn btn-secondary">
                        <span class="material-icons">play_circle</span> Cara Booking
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Lapangan Tersedia -->
    <section class="section">
        <div class="container">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                <h2 class="section-title">Lapangan Tersedia</h2>
                <a href="daftar-lapangan.php" class="btn btn-outline btn-sm">Lihat Semua <span class="material-icons" style="font-size:1rem">arrow_forward</span></a>
            </div>
            <p class="section-subtitle">Pilih lapangan dengan spesifikasi terbaik untuk tim Anda.</p>
            <div class="grid-3">
                <?php foreach ($lapangan_list as $lap): ?>
                <div class="card" id="lapangan-card-<?php echo $lap['id_lapangan']; ?>">
                    <div class="card-img" style="display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#1B5E20,#43A047);">
                        <span class="material-icons" style="font-size:4rem;color:rgba(255,255,255,.3)">sports_soccer</span>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title"><?php echo htmlspecialchars($lap['nama_lapangan']); ?></h3>
                        <p class="card-subtitle"><?php echo htmlspecialchars($lap['tipe_lapangan']); ?></p>
                        <p class="card-price">
                            Rp <?php echo number_format($lap['harga_per_jam_siang'], 0, ',', '.'); ?>
                            <small>/ jam (siang)</small>
                        </p>
                        <a href="detail-lapangan.php?id=<?php echo $lap['id_lapangan']; ?>" class="btn btn-green btn-block mt-2">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Fasilitas -->
    <section class="section" style="background:var(--surface-alt)">
        <div class="container">
            <h2 class="section-title text-center">Fasilitas Lengkap</h2>
            <p class="section-subtitle text-center">Kenyamanan Anda dan tim adalah prioritas kami. Nikmati fasilitas unggulan di setiap kunjungan.</p>
            <div class="grid-4">
                <div class="facility-card">
                    <div class="facility-icon"><span class="material-icons">local_parking</span></div>
                    <h4>Parkir Luas</h4>
                    <p>Area parkir aman untuk puluhan motor dan mobil.</p>
                </div>
                <div class="facility-card">
                    <div class="facility-icon"><span class="material-icons">shower</span></div>
                    <h4>Kamar Mandi Bersih</h4>
                    <p>Fasilitas bilas dengan air bersih dan loker.</p>
                </div>
                <div class="facility-card">
                    <div class="facility-icon"><span class="material-icons">restaurant</span></div>
                    <h4>Kantin & Rest Area</h4>
                    <p>Tersedia minuman dingin dan makanan ringan.</p>
                </div>
                <div class="facility-card">
                    <div class="facility-icon"><span class="material-icons">wifi</span></div>
                    <h4>Free Wi-Fi</h4>
                    <p>Koneksi internet cepat gratis di seluruh area.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Cara Booking -->
    <section class="section">
        <div class="container">
            <h2 class="section-title text-center">Cara Booking</h2>
            <p class="section-subtitle text-center">4 langkah mudah untuk memastikan jadwal mainmu.</p>
            <div class="steps">
                <div class="step-card">
                    <div class="step-num">1</div>
                    <h4>Cari Jadwal</h4>
                    <p>Pilih tanggal dan jam bermain yang diinginkan.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">2</div>
                    <h4>Pilih Lapangan</h4>
                    <p>Pilih lapangan yang tersedia sesuai kebutuhan.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">3</div>
                    <h4>Isi Data & Bayar</h4>
                    <p>Lengkapi data diri dan lakukan pembayaran aman.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">4</div>
                    <h4>Terima E-Ticket</h4>
                    <p>Tunjukkan E-Ticket saat datang ke lapangan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3>⚽ Futsal Jaya</h3>
                    <p>Solusi cerdas untuk manajemen dan pemesanan lapangan futsal. Bermain lebih tenang, manajemen lebih gampang.</p>
                </div>
                <div class="footer-col">
                    <h4>Tautan</h4>
                    <a href="index.php">Tentang Kami</a>
                    <a href="#">Kebijakan Privasi</a>
                    <a href="#">Syarat & Ketentuan</a>
                    <a href="kontak.php">Bantuan</a>
                </div>
                <div class="footer-col">
                    <h4>Kontak</h4>
                    <a href="#"><span class="material-icons" style="font-size:.9rem;vertical-align:middle">location_on</span> Jl. Futsal No. 1, Jakarta</a>
                    <a href="#"><span class="material-icons" style="font-size:.9rem;vertical-align:middle">phone</span> (021) 1234-5678</a>
                    <a href="#"><span class="material-icons" style="font-size:.9rem;vertical-align:middle">mail</span> info@futsaljaya.com</a>
                </div>
                <div class="footer-col">
                    <h4>Jam Operasional</h4>
                    <a href="#">Senin - Jumat: 06:00 - 24:00</a>
                    <a href="#">Sabtu - Minggu: 06:00 - 24:00</a>
                </div>
            </div>
            <div class="footer-bottom">
                © 2024 Futsal Jaya. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>
</body>
</html>
