<?php
/**
 * FUTSAL JAYA - Jadwal & Ketersediaan Lapangan
 */
session_start();
require_once 'config/database.php';
require_once 'functions/lapangan.php';
require_once 'functions/reservasi.php';

$lapangan_list = get_semua_lapangan($koneksi, true);
$selected_lap = isset($_GET['lap']) ? (int)$_GET['lap'] : ($lapangan_list[0]['id_lapangan'] ?? 0);
$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$jadwal_terpakai = get_jadwal_terpakai($koneksi, $selected_lap, $selected_date);
$lap_detail = get_lapangan_by_id($koneksi, $selected_lap);

$logged_in = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'pelanggan';

// Build booked hours array
$booked_hours = [];
foreach ($jadwal_terpakai as $jt) {
    $start = (int)date('H', strtotime($jt['jam_mulai']));
    $end = (int)date('H', strtotime($jt['jam_selesai']));
    for ($h = $start; $h < $end; $h++) {
        $booked_hours[] = $h;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Lapangan - Futsal Jaya</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body>
    <nav class="navbar">
        <div class="nav-inner">
            <a href="index.php" class="logo"><span class="material-icons icon">sports_soccer</span>Futsal Jaya</a>
            <div class="nav-links">
                <a href="index.php">Beranda</a>
                <a href="jadwal.php" class="active">Jadwal</a>
                <a href="daftar-lapangan.php">Daftar Lapangan</a>
                <a href="cara-booking.php">Cara Booking</a>
                <a href="kontak.php">Kontak</a>
                <?php if ($logged_in): ?>
                    <a href="riwayat.php">Riwayat</a>
                    <a href="proses/logout.php" class="btn-login">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-login">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="section">
        <div class="container">
            <h1 class="section-title">Jadwal Lapangan</h1>
            <p class="section-subtitle">Pilih waktu luang untuk bermain.</p>

            <!-- Promo -->
            <div class="promo-banner">
                <span class="material-icons">local_offer</span>
                <div>
                    <h4>Promo Member Baru!</h4>
                    <p>Diskon 20% untuk booking pertama Anda.</p>
                </div>
            </div>

            <div class="jadwal-grid">
                <div>
                    <!-- Filter -->
                    <div class="card" style="margin-bottom:24px">
                        <div class="card-body">
                            <form method="GET" action="" style="display:flex;gap:12px;flex-wrap:wrap;align-items:end">
                                <div class="form-group" style="flex:1;min-width:200px;margin-bottom:0">
                                    <label class="form-label">Pilih Lapangan</label>
                                    <select name="lap" class="form-control" id="select-lapangan">
                                        <?php foreach ($lapangan_list as $l): ?>
                                        <option value="<?php echo $l['id_lapangan']; ?>" <?php echo $l['id_lapangan'] == $selected_lap ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($l['nama_lapangan'] . ' - ' . $l['tipe_lapangan']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group" style="flex:1;min-width:200px;margin-bottom:0">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" name="date" class="form-control" value="<?php echo $selected_date; ?>" min="<?php echo date('Y-m-d'); ?>" id="select-date">
                                </div>
                                <button type="submit" class="btn btn-green" id="btn-cari-jadwal">
                                    <span class="material-icons">search</span> Cari
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Time Slots -->
                    <div class="card">
                        <div class="card-body">
                            <h3 style="margin-bottom:4px"><?php echo htmlspecialchars($lap_detail['nama_lapangan'] ?? 'Lapangan'); ?></h3>
                            <p style="color:var(--text-secondary);font-size:.85rem;margin-bottom:20px">
                                <?php echo date('l, d F Y', strtotime($selected_date)); ?>
                            </p>
                            <div class="time-slot-grid" id="time-slots">
                                <?php for ($h = 6; $h <= 23; $h++):
                                    $is_booked = in_array($h, $booked_hours);
                                    $class = $is_booked ? 'booked' : 'available';
                                    $label = sprintf('%02d:00 - %02d:00', $h, $h + 1);
                                ?>
                                <div class="time-slot <?php echo $class; ?>" 
                                     data-hour="<?php echo $h; ?>"
                                     <?php if (!$is_booked): ?>onclick="toggleSlot(this)"<?php endif; ?>>
                                    <?php echo $label; ?>
                                    <br><small><?php echo $is_booked ? '✕ Terisi' : '✓ Tersedia'; ?></small>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary Sidebar -->
                <div>
                    <div class="summary-card" id="booking-summary">
                        <h3><span class="material-icons" style="vertical-align:middle;margin-right:8px">receipt_long</span>Ringkasan</h3>
                        <div class="summary-row">
                            <span class="label">Lapangan</span>
                            <span class="value" id="sum-lapangan"><?php echo htmlspecialchars($lap_detail['nama_lapangan'] ?? '-'); ?></span>
                        </div>
                        <div class="summary-row">
                            <span class="label">Tanggal</span>
                            <span class="value" id="sum-tanggal"><?php echo date('d/m/Y', strtotime($selected_date)); ?></span>
                        </div>
                        <div class="summary-row">
                            <span class="label">Jam</span>
                            <span class="value" id="sum-jam">-</span>
                        </div>
                        <div class="summary-row">
                            <span class="label">Durasi</span>
                            <span class="value" id="sum-durasi">0 jam</span>
                        </div>
                        <div class="summary-row">
                            <span class="label">Harga/jam (Siang)</span>
                            <span class="value">Rp <?php echo number_format($lap_detail['harga_per_jam_siang'] ?? 0, 0, ',', '.'); ?></span>
                        </div>
                        <div class="summary-row">
                            <span class="label">Harga/jam (Malam)</span>
                            <span class="value">Rp <?php echo number_format($lap_detail['harga_per_jam_malam'] ?? 0, 0, ',', '.'); ?></span>
                        </div>
                        <div class="summary-row summary-total">
                            <span class="label" style="font-weight:700">Total</span>
                            <span class="value" id="sum-total">Rp 0</span>
                        </div>
                        
                        <form method="POST" action="proses/proses_reservasi.php" id="form-booking" style="margin-top:20px">
                            <input type="hidden" name="id_lapangan" value="<?php echo $selected_lap; ?>">
                            <input type="hidden" name="tanggal" value="<?php echo $selected_date; ?>">
                            <input type="hidden" name="jam_mulai" id="input-jam-mulai" value="">
                            <input type="hidden" name="jam_selesai" id="input-jam-selesai" value="">
                            <input type="hidden" name="total_harga" id="input-total" value="0">
                            
                            <?php if ($logged_in): ?>
                            <button type="submit" class="btn btn-primary btn-block" id="btn-booking" disabled>
                                Lanjut Booking <span class="material-icons">arrow_forward</span>
                            </button>
                            <?php else: ?>
                            <a href="login.php" class="btn btn-primary btn-block">
                                Login untuk Booking <span class="material-icons">arrow_forward</span>
                            </a>
                            <?php endif; ?>
                        </form>
                        <p style="font-size:.75rem;color:var(--text-muted);margin-top:12px;text-align:center">
                            Selesaikan pembayaran dalam 15 menit setelah booking.
                        </p>
                    </div>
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
                    <p>Penyedia lapangan futsal terbaik dengan fasilitas lengkap dan pelayanan profesional.</p>
                </div>
                <div class="footer-col"><h4>Tautan Cepat</h4><a href="index.php">Tentang Kami</a><a href="#">Kebijakan Privasi</a><a href="#">Syarat & Ketentuan</a><a href="kontak.php">Bantuan</a></div>
                <div class="footer-col"><h4>Kontak</h4><a href="#">📍 Jl. Futsal No. 1, Jakarta</a><a href="#">📞 (021) 1234-5678</a><a href="#">✉ info@futsaljaya.com</a></div>
            </div>
            <div class="footer-bottom">© 2024 Futsal Jaya. Seluruh hak cipta dilindungi.</div>
        </div>
    </footer>

    <script>
    var selectedSlots = [];
    var hargaSiang = <?php echo $lap_detail['harga_per_jam_siang'] ?? 0; ?>;
    var hargaMalam = <?php echo $lap_detail['harga_per_jam_malam'] ?? 0; ?>;

    function toggleSlot(el) {
        var hour = parseInt(el.dataset.hour);
        var idx = selectedSlots.indexOf(hour);
        if (idx > -1) {
            selectedSlots.splice(idx, 1);
            el.classList.remove('selected');
        } else {
            selectedSlots.push(hour);
            el.classList.add('selected');
        }
        selectedSlots.sort(function(a, b) { return a - b; });
        updateSummary();
    }

    function updateSummary() {
        var durasi = selectedSlots.length;
        var total = 0;
        selectedSlots.forEach(function(h) {
            total += (h >= 6 && h < 18) ? hargaSiang : hargaMalam;
        });

        document.getElementById('sum-durasi').textContent = durasi + ' jam';
        document.getElementById('sum-total').textContent = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('input-total').value = total;

        if (durasi > 0) {
            var minH = selectedSlots[0];
            var maxH = selectedSlots[selectedSlots.length - 1] + 1;
            var jamStr = ('0' + minH).slice(-2) + ':00 - ' + ('0' + maxH).slice(-2) + ':00';
            document.getElementById('sum-jam').textContent = jamStr;
            document.getElementById('input-jam-mulai').value = ('0' + minH).slice(-2) + ':00:00';
            document.getElementById('input-jam-selesai').value = ('0' + maxH).slice(-2) + ':00:00';
            var btn = document.getElementById('btn-booking');
            if (btn) btn.disabled = false;
        } else {
            document.getElementById('sum-jam').textContent = '-';
            document.getElementById('input-jam-mulai').value = '';
            document.getElementById('input-jam-selesai').value = '';
            var btn = document.getElementById('btn-booking');
            if (btn) btn.disabled = true;
        }
    }
    </script>
</body>
</html>
