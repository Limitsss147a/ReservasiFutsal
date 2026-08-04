<?php
/**
 * FUTSAL JAYA - Riwayat Pelanggan
 * Matching UI Design System
 */
session_start();
require_once 'config/database.php';
require_once 'functions/auth.php';
require_once 'functions/reservasi.php';
if (!is_pelanggan_login()) { header("Location: login.php"); exit; }
$reservasi_list = get_reservasi_pelanggan($koneksi, $_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Reservasi - Futsal Jaya</title>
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
                <a href="kontak.php">Kontak</a>
                <a href="riwayat.php" class="active">Riwayat Saya</a>
                <a href="proses/logout.php" class="btn-login-nav">Logout</a>
            </div>
        </div>
    </nav>

    <section class="section">
        <div class="container">
            <h2 class="section-title">Riwayat Reservasi</h2>
            <p class="section-subtitle">Halo, <?php echo htmlspecialchars($_SESSION['user_nama']); ?>! Berikut daftar reservasi lapangan Anda.</p>

            <?php if (empty($reservasi_list)): ?>
            <div class="schedule-frame-card text-center" style="padding:60px">
                <span class="material-icons" style="font-size:4rem;color:#94A3B8">event_busy</span>
                <h3 style="margin-top:16px;font-size:1.2rem">Belum Ada Reservasi</h3>
                <p style="color:#64748B;margin:8px 0 24px">Mulai booking lapangan favorit Anda sekarang!</p>
                <a href="jadwal.php" class="btn-proceed-booking active" style="display:inline-flex;width:auto;padding:12px 24px">Booking Sekarang</a>
            </div>
            <?php else: ?>
            <div class="schedule-frame-card">
                <div class="schedule-matrix-wrap">
                    <table class="schedule-matrix-table" style="border-spacing:0">
                        <thead style="background:#F8FAFC">
                            <tr>
                                <th style="text-align:left;padding:12px 16px;border-bottom:1px solid #E2E8F0">ID</th>
                                <th style="text-align:left;padding:12px 16px;border-bottom:1px solid #E2E8F0">Lapangan</th>
                                <th style="text-align:left;padding:12px 16px;border-bottom:1px solid #E2E8F0">Tanggal & Jam</th>
                                <th style="text-align:left;padding:12px 16px;border-bottom:1px solid #E2E8F0">Total</th>
                                <th style="text-align:center;padding:12px 16px;border-bottom:1px solid #E2E8F0">Status</th>
                                <th style="text-align:center;padding:12px 16px;border-bottom:1px solid #E2E8F0">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservasi_list as $r): 
                                $statusClass = 'pending';
                                $statusText = 'Menunggu';
                                if ($r['status_reservasi'] === 'dikonfirmasi') { $statusClass = 'available'; $statusText = 'Dikonfirmasi'; }
                                elseif ($r['status_reservasi'] === 'dibatalkan') { $statusClass = 'booked'; $statusText = 'Dibatalkan'; }
                                elseif ($r['status_reservasi'] === 'selesai') { $statusClass = 'selected'; $statusText = 'Selesai'; }
                            ?>
                            <tr>
                                <td style="padding:16px;border-bottom:1px solid #E2E8F0;font-weight:600;color:#0F172A">
                                    #<?php echo $r['id_reservasi']; ?>
                                </td>
                                <td style="padding:16px;border-bottom:1px solid #E2E8F0">
                                    <strong style="color:#0F172A"><?php echo htmlspecialchars($r['nama_lapangan']); ?></strong><br>
                                    <small style="color:#64748B"><?php echo $r['tipe_lapangan']; ?></small>
                                </td>
                                <td style="padding:16px;border-bottom:1px solid #E2E8F0">
                                    <span style="color:#0F172A"><?php echo date('d M Y', strtotime($r['tanggal_main'])); ?></span><br>
                                    <small style="color:#64748B"><?php echo substr($r['jam_mulai'],0,5) . ' - ' . substr($r['jam_selesai'],0,5); ?></small>
                                </td>
                                <td style="padding:16px;border-bottom:1px solid #E2E8F0;font-weight:700;color:#16A34A">
                                    Rp <?php echo number_format($r['total_harga'],0,',','.'); ?>
                                </td>
                                <td style="padding:16px;border-bottom:1px solid #E2E8F0;text-align:center">
                                    <span class="slot-cell-btn <?php echo $statusClass; ?>" style="display:inline-block;padding:6px 12px;cursor:default">
                                        <?php echo $statusText; ?>
                                    </span>
                                </td>
                                <td style="padding:16px;border-bottom:1px solid #E2E8F0;text-align:center">
                                    <?php if (!$r['status_pembayaran'] && $r['status_reservasi'] === 'menunggu'): ?>
                                    <a href="pembayaran.php?id=<?php echo $r['id_reservasi']; ?>" class="btn-proceed-booking active" style="margin-top:0;padding:8px 16px;display:inline-block;width:auto">Bayar</a>
                                    <?php else: ?>
                                    <a href="pembayaran.php?id=<?php echo $r['id_reservasi']; ?>" class="btn-proceed-booking" style="margin-top:0;padding:8px 16px;display:inline-block;width:auto;background:#F1F5F9;color:#334155">Detail</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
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
