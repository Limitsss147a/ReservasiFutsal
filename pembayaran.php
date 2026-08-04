<?php
/**
 * FUTSAL JAYA - Pembayaran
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
    <nav class="navbar">
        <div class="nav-inner">
            <a href="index.php" class="logo"><span class="material-icons icon">sports_soccer</span>Futsal Jaya</a>
            <div class="nav-links">
                <a href="index.php">Beranda</a><a href="jadwal.php">Jadwal</a><a href="riwayat.php">Riwayat</a>
                <a href="proses/logout.php" class="btn-login">Logout</a>
            </div>
        </div>
    </nav>

    <section class="section">
        <div class="container" style="max-width:800px">
            <h1 class="section-title">Konfirmasi & Pembayaran</h1>
            <p class="section-subtitle">Selesaikan pembayaran untuk mengamankan jadwal Anda.</p>

            <?php if ($success): ?>
                <div class="alert alert-success"><span class="material-icons">check_circle</span> <?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><span class="material-icons">error</span> <?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Detail Booking -->
            <div class="card mb-3">
                <div class="card-body">
                    <h3 style="margin-bottom:20px"><span class="material-icons" style="vertical-align:middle;color:var(--primary)">receipt_long</span> Detail Reservasi</h3>
                    <div class="grid-2" style="gap:16px">
                        <div>
                            <div class="summary-row"><span class="label">ID Reservasi</span><span class="value">#<?php echo $detail['id_reservasi']; ?></span></div>
                            <div class="summary-row"><span class="label">Lapangan</span><span class="value"><?php echo htmlspecialchars($detail['nama_lapangan']); ?></span></div>
                            <div class="summary-row"><span class="label">Tipe</span><span class="value"><?php echo htmlspecialchars($detail['tipe_lapangan']); ?></span></div>
                        </div>
                        <div>
                            <div class="summary-row"><span class="label">Tanggal</span><span class="value"><?php echo date('d/m/Y', strtotime($detail['tanggal_main'])); ?></span></div>
                            <div class="summary-row"><span class="label">Jam</span><span class="value"><?php echo substr($detail['jam_mulai'],0,5) . ' - ' . substr($detail['jam_selesai'],0,5); ?></span></div>
                            <div class="summary-row"><span class="label">Status</span><span class="value"><span class="badge badge-warning"><?php echo $detail['status_reservasi']; ?></span></span></div>
                        </div>
                    </div>
                    <div class="summary-row summary-total" style="margin-top:16px">
                        <span class="label" style="font-weight:700;font-size:1.1rem">Total Harga</span>
                        <span class="value" style="color:var(--primary);font-size:1.25rem">Rp <?php echo number_format($detail['total_harga'], 0, ',', '.'); ?></span>
                    </div>
                </div>
            </div>

            <?php if (!$detail['id_pembayaran']): ?>
            <!-- Form Pembayaran -->
            <div class="card">
                <div class="card-body">
                    <h3 style="margin-bottom:20px"><span class="material-icons" style="vertical-align:middle;color:var(--accent)">payment</span> Kirim Pembayaran</h3>
                    <div class="alert alert-info" style="margin-bottom:20px">
                        <span class="material-icons">info</span>
                        Transfer ke: <strong>BCA 1234567890 a.n. Futsal Jaya</strong>
                    </div>
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Metode Pembayaran</label>
                                <select name="metode_pembayaran" class="form-control" id="metode-bayar">
                                    <option value="Transfer BCA">Transfer BCA</option>
                                    <option value="Transfer Mandiri">Transfer Mandiri</option>
                                    <option value="Transfer BRI">Transfer BRI</option>
                                    <option value="Transfer BNI">Transfer BNI</option>
                                    <option value="GoPay">GoPay</option>
                                    <option value="OVO">OVO</option>
                                    <option value="DANA">DANA</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jenis Pembayaran</label>
                                <select name="jenis_bayar" class="form-control" id="jenis-bayar">
                                    <option value="Lunas">Lunas (100%)</option>
                                    <option value="DP">DP (50%)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Upload Bukti Transfer</label>
                            <input type="file" name="bukti_transfer" class="form-control" accept="image/*" id="bukti-upload">
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" id="btn-bayar">
                            <span class="material-icons">send</span> Kirim Pembayaran
                        </button>
                    </form>
                </div>
            </div>
            <?php else: ?>
            <div class="card">
                <div class="card-body text-center" style="padding:40px">
                    <span class="material-icons" style="font-size:4rem;color:var(--success)">verified</span>
                    <h3 class="mt-2">Pembayaran Sudah Dikirim</h3>
                    <p style="color:var(--text-secondary);margin:12px 0">Status: <span class="badge badge-<?php echo $detail['status_pembayaran'] === 'terverifikasi' ? 'success' : 'warning'; ?>"><?php echo $detail['status_pembayaran']; ?></span></p>
                    <p style="font-size:.9rem;color:var(--text-muted)">Metode: <?php echo htmlspecialchars($detail['metode_pembayaran']); ?> | Jumlah: Rp <?php echo number_format($detail['jumlah_bayar'], 0, ',', '.'); ?></p>
                    <a href="riwayat.php" class="btn btn-green mt-3">Lihat Riwayat Reservasi</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <footer class="footer">
        <div class="container"><div class="footer-bottom">© 2024 Futsal Jaya. Seluruh hak cipta dilindungi.</div></div>
    </footer>
</body>
</html>
