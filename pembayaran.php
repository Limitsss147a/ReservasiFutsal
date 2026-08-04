<?php
/**
 * FUTSAL JAYA - Pembayaran
 * Matching UI Design System
 */
session_start();
require_once 'config/database.php';
require_once 'functions/auth.php';
require_once 'functions/reservasi.php';

if (!is_pelanggan_login()) { header("Location: login.php"); exit; }

$id_reservasi = (int) ($_GET['id'] ?? 0);
$detail = get_detail_reservasi($koneksi, $id_reservasi);

if (!$detail || $detail['id_pelanggan'] != $_SESSION['user_id']) {
    header("Location: riwayat.php"); exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metode = mysqli_real_escape_string($koneksi, $_POST['metode_pembayaran'] ?? 'Transfer Bank');
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_bayar'] ?? 'Lunas');
    $jumlah = ($jenis === 'DP') ? ($detail['total_harga'] * 0.5) : $detail['total_harga'];
    
    $bukti = '';
    if (isset($_FILES['bukti_transfer']) && $_FILES['bukti_transfer']['error'] === 0) {
        $ext = pathinfo($_FILES['bukti_transfer']['name'], PATHINFO_EXTENSION);
        $bukti = 'bukti_' . $id_reservasi . '_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['bukti_transfer']['tmp_name'], 'uploads/' . $bukti);
    }
    
    $q = "INSERT INTO pembayaran (id_reservasi, metode_pembayaran, jenis_bayar, jumlah_bayar, bukti_transfer) 
          VALUES ($id_reservasi, '$metode', '$jenis', $jumlah, '$bukti')";
    
    if (mysqli_query($koneksi, $q)) {
        $success = 'Pembayaran berhasil dikirim! Menunggu verifikasi admin.';
        $detail = get_detail_reservasi($koneksi, $id_reservasi);
    } else {
        $error = 'Gagal mengirim pembayaran.';
    }
}
$logged_in = true;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Futsal Jaya</title>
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
        <div class="container" style="max-width:860px">
            <h2 class="section-title text-center">Konfirmasi & Pembayaran</h2>
            <p class="section-subtitle text-center">Selesaikan pembayaran untuk mengamankan jadwal lapangan Anda.</p>

            <?php if ($success): ?>
                <div class="alert alert-success"><span class="material-icons">check_circle</span> <?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><span class="material-icons">error</span> <?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Detail Booking -->
            <div class="schedule-frame-card" style="margin-bottom:24px">
                <h3 style="font-size:1.25rem;font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:8px">
                    <span class="material-icons" style="color:#16A34A">receipt_long</span> Detail Reservasi
                </h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;padding:20px;background:#F8FAFC;border-radius:12px;border:1px solid #E2E8F0">
                    <div>
                        <div style="margin-bottom:12px;display:flex;justify-content:space-between"><span style="color:#64748B;font-size:.9rem">ID Reservasi</span><strong style="color:#0F172A">#<?php echo $detail['id_reservasi']; ?></strong></div>
                        <div style="margin-bottom:12px;display:flex;justify-content:space-between"><span style="color:#64748B;font-size:.9rem">Lapangan</span><strong style="color:#0F172A"><?php echo htmlspecialchars($detail['nama_lapangan']); ?></strong></div>
                        <div style="display:flex;justify-content:space-between"><span style="color:#64748B;font-size:.9rem">Tipe</span><strong style="color:#0F172A"><?php echo htmlspecialchars($detail['tipe_lapangan']); ?></strong></div>
                    </div>
                    <div>
                        <div style="margin-bottom:12px;display:flex;justify-content:space-between"><span style="color:#64748B;font-size:.9rem">Tanggal Main</span><strong style="color:#0F172A"><?php echo date('d M Y', strtotime($detail['tanggal_main'])); ?></strong></div>
                        <div style="margin-bottom:12px;display:flex;justify-content:space-between"><span style="color:#64748B;font-size:.9rem">Jam</span><strong style="color:#0F172A"><?php echo substr($detail['jam_mulai'],0,5) . ' - ' . substr($detail['jam_selesai'],0,5); ?></strong></div>
                        <div style="display:flex;justify-content:space-between"><span style="color:#64748B;font-size:.9rem">Status</span><span class="slot-cell-btn pending" style="padding:2px 8px;font-size:.8rem;cursor:default">Menunggu Pembayaran</span></div>
                    </div>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:20px;padding-top:20px;border-top:1px dashed #CBD5E1">
                    <span style="font-weight:700;font-size:1.1rem;color:#0F172A">Total Harga</span>
                    <span style="color:#16A34A;font-size:1.5rem;font-weight:800">Rp <?php echo number_format($detail['total_harga'], 0, ',', '.'); ?></span>
                </div>
            </div>

            <?php if (!$detail['id_pembayaran']): ?>
            <!-- Form Pembayaran -->
            <div class="schedule-frame-card">
                <h3 style="font-size:1.25rem;font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:8px">
                    <span class="material-icons" style="color:#D97706">payment</span> Kirim Pembayaran
                </h3>
                
                <div style="background:#EFF6FF;border:1px solid #BFDBFE;padding:16px;border-radius:10px;margin-bottom:24px;display:flex;align-items:center;gap:12px;color:#1E3A8A">
                    <span class="material-icons" style="font-size:1.5rem;color:#3B82F6">info</span>
                    <div>Silakan transfer pembayaran ke rekening: <strong>BCA 1234567890 a.n. Futsal Jaya</strong></div>
                </div>

                <form method="POST" action="" enctype="multipart/form-data">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
                        <div class="form-group" style="margin:0">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-control" style="background:#FFF" id="metode-bayar">
                                <option value="Transfer BCA">Transfer BCA</option>
                                <option value="Transfer Mandiri">Transfer Mandiri</option>
                                <option value="Transfer BRI">Transfer BRI</option>
                                <option value="Transfer BNI">Transfer BNI</option>
                                <option value="GoPay">GoPay</option>
                                <option value="OVO">OVO</option>
                                <option value="DANA">DANA</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin:0">
                            <label class="form-label">Jenis Pembayaran</label>
                            <select name="jenis_bayar" class="form-control" style="background:#FFF" id="jenis-bayar">
                                <option value="Lunas">Lunas (100%)</option>
                                <option value="DP">DP (50%)</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:28px">
                        <label class="form-label">Upload Bukti Transfer</label>
                        <input type="file" name="bukti_transfer" class="form-control" style="background:#FFF;padding:10px" accept="image/*" id="bukti-upload">
                    </div>
                    <button type="submit" class="btn-proceed-booking active btn-block" style="margin:0" id="btn-bayar">
                        <span class="material-icons" style="margin-right:8px;font-size:1.1rem;vertical-align:middle">send</span> Kirim Bukti Pembayaran
                    </button>
                </form>
            </div>
            <?php else: ?>
            <div class="schedule-frame-card text-center" style="padding:60px">
                <span class="material-icons" style="font-size:4.5rem;color:#16A34A">verified</span>
                <h3 style="margin-top:16px;font-size:1.4rem;color:#0F172A">Pembayaran Berhasil Dikirim</h3>
                <p style="color:#64748B;margin:12px 0;font-size:1.05rem">Status: <span class="slot-cell-btn <?php echo $detail['status_pembayaran'] === 'terverifikasi' ? 'available' : 'pending'; ?>" style="padding:4px 12px;cursor:default"><?php echo $detail['status_pembayaran']; ?></span></p>
                <p style="font-size:.95rem;color:#64748B;margin-bottom:32px">Metode: <strong style="color:#0F172A"><?php echo htmlspecialchars($detail['metode_pembayaran']); ?></strong> &bull; Jumlah: <strong style="color:#0F172A">Rp <?php echo number_format($detail['jumlah_bayar'], 0, ',', '.'); ?></strong></p>
                <a href="riwayat.php" class="btn-proceed-booking active" style="display:inline-block;width:auto;padding:12px 28px">Kembali ke Riwayat</a>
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
