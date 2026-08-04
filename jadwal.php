<?php
/**
 * FUTSAL JAYA - Jadwal & Ketersediaan Lapangan
 * Matching Image 2 Mockup Layout
 */
session_start();
require_once 'config/database.php';
require_once 'functions/lapangan.php';
require_once 'functions/reservasi.php';

$lapangan_list = get_semua_lapangan($koneksi, true);
$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$kategori_filter = isset($_GET['kategori']) ? $_GET['kategori'] : 'semua';

$logged_in = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'pelanggan';

// Get booked reservations for selected date
$query_res = "SELECT r.*, dr.id_lapangan, dr.jam_mulai, dr.jam_selesai, r.status_reservasi 
              FROM reservasi r 
              JOIN detail_reservasi dr ON r.id_reservasi = dr.id_reservasi 
              WHERE r.tanggal_main = '$selected_date' AND r.status_reservasi != 'dibatalkan'";
$res_result = mysqli_query($koneksi, $query_res);

$booked_slots = []; // Key: id_lapangan_hour -> status
if ($res_result) {
    while ($row = mysqli_fetch_assoc($res_result)) {
        $lap_id = $row['id_lapangan'];
        $st = (int)date('H', strtotime($row['jam_mulai']));
        $en = (int)date('H', strtotime($row['jam_selesai']));
        $status = $row['status_reservasi'] === 'menunggu' ? 'pending' : 'booked';
        for ($h = $st; $h < $en; $h++) {
            $booked_slots[$lap_id . '_' . $h] = $status;
        }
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
    <!-- Navbar (Exact to Image 2) -->
    <nav class="navbar">
        <div class="nav-inner">
            <a href="index.php" class="logo">Futsal Jaya</a>
            <div class="nav-links">
                <a href="index.php">Beranda</a>
                <a href="jadwal.php" class="active">Jadwal</a>
                <a href="daftar-lapangan.php">Daftar Lapangan</a>
                <a href="cara-booking.php">Cara Booking</a>
                <a href="kontak.php">Kontak</a>
                <?php if ($logged_in): ?>
                    <a href="riwayat.php">Riwayat</a>
                    <a href="proses/logout.php" class="btn-login-nav">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-login-nav">Login</a>
                    <a href="register.php" class="btn-daftar-nav">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container section">
        <div class="jadwal-main-grid">
            <!-- Left Column: Matrix Schedule Table (Exact to Image 2) -->
            <div>
                <div class="schedule-frame-card">
                    <div class="schedule-frame-header">
                        <div>
                            <h2>Jadwal Lapangan</h2>
                            <p>Pilih waktu luang untuk bermain.</p>
                        </div>
                        <form method="GET" action="" class="schedule-filter-group">
                            <div class="input-filter-pill">
                                <span class="material-icons" style="font-size:1.1rem;color:#64748B">calendar_today</span>
                                <input type="date" name="date" value="<?php echo $selected_date; ?>" onchange="this.form.submit()" style="border:none;background:none;font-weight:600;color:#0F172A">
                            </div>
                            <div class="input-filter-pill">
                                <span class="material-icons" style="font-size:1.1rem;color:#64748B">filter_list</span>
                                <select name="kategori" onchange="this.form.submit()" style="border:none;background:none;font-weight:600;color:#0F172A">
                                    <option value="semua">Semua Jenis</option>
                                    <option value="Sintetis" <?php echo $kategori_filter==='Sintetis'?'selected':''; ?>>Sintetis</option>
                                    <option value="Vinyl" <?php echo $kategori_filter==='Vinyl'?'selected':''; ?>>Vinyl</option>
                                    <option value="Interlock" <?php echo $kategori_filter==='Interlock'?'selected':''; ?>>Interlock</option>
                                </select>
                            </div>
                        </form>
                    </div>

                    <!-- Legend Row (Image 2) -->
                    <div class="legend-row">
                        <div class="legend-item"><span class="legend-box available"></span> Tersedia</div>
                        <div class="legend-item"><span class="legend-box booked"></span> Dibooking</div>
                        <div class="legend-item"><span class="legend-box pending"></span> Menunggu Pembayaran</div>
                        <div class="legend-item"><span class="legend-box selected"></span> Dipilih</div>
                    </div>

                    <!-- Hours Matrix Table (Exact to Image 2 Layout) -->
                    <div class="schedule-matrix-wrap">
                        <table class="schedule-matrix-table">
                            <thead>
                                <tr>
                                    <th></th>
                                    <?php for ($h = 8; $h <= 22; $h++): ?>
                                        <th><?php echo sprintf('%02d:00', $h); ?></th>
                                    <?php endfor; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lapangan_list as $lap):
                                    if ($kategori_filter !== 'semua' && strpos($lap['tipe_lapangan'], $kategori_filter) === false) continue;
                                ?>
                                <tr>
                                    <td class="field-label-cell">
                                        Lpg. <?php echo chr(64 + $lap['id_lapangan']); ?>
                                        <small>(<?php echo htmlspecialchars($lap['tipe_lapangan']); ?>)</small>
                                    </td>
                                    <?php for ($h = 8; $h <= 22; $h++):
                                        $key = $lap['id_lapangan'] . '_' . $h;
                                        $status = $booked_slots[$key] ?? 'available';
                                        $harga = ($h >= 6 && $h < 18) ? $lap['harga_per_jam_siang'] : $lap['harga_per_jam_malam'];
                                        $harga_k = 'Rp' . round($harga / 1000) . 'k';
                                    ?>
                                    <td>
                                        <?php if ($status === 'booked'): ?>
                                            <span class="slot-cell-btn booked" title="Sudah Dibooking">Booking</span>
                                        <?php elseif ($status === 'pending'): ?>
                                            <span class="slot-cell-btn pending" title="Menunggu Pembayaran">Pending</span>
                                        <?php else: ?>
                                            <button type="button" class="slot-cell-btn available" 
                                                    data-lap-id="<?php echo $lap['id_lapangan']; ?>"
                                                    data-lap-nama="Lpg. <?php echo chr(64 + $lap['id_lapangan']); ?> (<?php echo htmlspecialchars($lap['tipe_lapangan']); ?>)"
                                                    data-hour="<?php echo $h; ?>"
                                                    data-price="<?php echo $harga; ?>"
                                                    onclick="toggleSlotSelection(this)">
                                                <?php echo $harga_k; ?>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    <?php endfor; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Promo Banner Card Below Schedule (Exact to Image 2) -->
                <div class="banner-promo-member mt-3">
                    <h3>Promo Member Baru!</h3>
                    <p>Diskon 20% untuk booking pertama Anda.</p>
                </div>
            </div>

            <!-- Right Column: Cart Summary Sidebar (Exact to Image 2 Layout) -->
            <div>
                <div class="cart-summary-card">
                    <h3>Ringkasan</h3>
                    <p class="summary-date">Tanggal <strong><?php echo date('d F Y', strtotime($selected_date)); ?></strong></p>

                    <!-- Container Selected Slots -->
                    <div id="selected-slots-container">
                        <p style="color:#94A3B8;font-size:.85rem;text-align:center;padding:24px 0" id="empty-slot-msg">Belum ada jam yang dipilih.</p>
                    </div>

                    <div class="price-breakdown-row mt-3">
                        <span>Subtotal (<span id="count-jam">0</span> Jam)</span>
                        <span id="subtotal-val">Rp 0</span>
                    </div>
                    <div class="price-breakdown-row">
                        <span>Biaya Layanan</span>
                        <span id="fee-val">Rp 0</span>
                    </div>
                    <div class="price-breakdown-row total-row">
                        <span>Total Pembayaran</span>
                        <span class="total-amount" id="total-val">Rp0</span>
                    </div>

                    <form method="POST" action="proses/proses_reservasi.php" id="form-booking-cart">
                        <input type="hidden" name="id_lapangan" id="input-cart-lapangan" value="">
                        <input type="hidden" name="tanggal" value="<?php echo $selected_date; ?>">
                        <input type="hidden" name="jam_mulai" id="input-cart-mulai" value="">
                        <input type="hidden" name="jam_selesai" id="input-cart-selesai" value="">
                        <input type="hidden" name="total_harga" id="input-cart-total" value="0">

                        <?php if ($logged_in): ?>
                            <button type="submit" class="btn-proceed-booking" id="btn-submit-booking" disabled>
                                Lanjut Booking →
                            </button>
                        <?php else: ?>
                            <a href="login.php" class="btn-proceed-booking active" style="text-align:center">
                                Login untuk Booking →
                            </a>
                        <?php endif; ?>
                    </form>

                    <p style="font-size:.75rem;color:#94A3B8;margin-top:14px;text-align:center">
                        Selesaikan pembayaran dalam 15 menit setelah booking.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Soft Light Blue Footer (Exact to Image 1 & 2) -->
    <footer class="footer-soft">
        <div class="container">
            <div class="footer-soft-grid">
                <div class="footer-brand">
                    <h3>Futsal Jaya</h3>
                    <p>Penyedia lapangan futsal terbaik dengan fasilitas lengkap dan pelayanan profesional.</p>
                </div>
                <div class="footer-col">
                    <h4>Tautan Cepat</h4>
                    <a href="index.php">Tentang Kami</a>
                    <a href="#">Kebijakan Privasi</a>
                    <a href="#">Syarat & Ketentuan</a>
                    <a href="kontak.php">Bantuan</a>
                </div>
                <div class="footer-col">
                    <h4>Kontak</h4>
                    <a href="#">📍 Jl. Futsal No. 1, Jakarta</a>
                    <a href="#">📞 (021) 1234-5678</a>
                    <a href="#">✉ info@futsaljaya.com</a>
                </div>
            </div>
            <div class="footer-bottom-copy">
                © 2024 Futsal Jaya. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>

    <script>
    var selectedSlots = []; // Array of objects: {lapId, lapNama, hour, price}
    var SERVICE_FEE = 5000;

    function toggleSlotSelection(btn) {
        var lapId = btn.dataset.lapId;
        var lapNama = btn.dataset.lapNama;
        var hour = parseInt(btn.dataset.hour);
        var price = parseInt(btn.dataset.price);

        // Check if different field selected -> clear previous if wanted or keep same field
        if (selectedSlots.length > 0 && selectedSlots[0].lapId !== lapId) {
            alert('Anda hanya dapat memilih jam pada satu lapangan dalam sekali booking.');
            return;
        }

        var index = selectedSlots.findIndex(s => s.hour === hour);
        if (index > -1) {
            selectedSlots.splice(index, 1);
            btn.classList.remove('selected');
            btn.textContent = 'Rp' + Math.round(price/1000) + 'k';
        } else {
            selectedSlots.push({lapId: lapId, lapNama: lapNama, hour: hour, price: price});
            btn.classList.add('selected');
        }

        selectedSlots.sort((a,b) => a.hour - b.hour);
        renderCart();
    }

    function removeSlot(hour) {
        var index = selectedSlots.findIndex(s => s.hour === hour);
        if (index > -1) {
            var btn = document.querySelector(`.slot-cell-btn[data-hour="${hour}"]`);
            if (btn) {
                btn.classList.remove('selected');
            }
            selectedSlots.splice(index, 1);
            renderCart();
        }
    }

    function renderCart() {
        var container = document.getElementById('selected-slots-container');
        var emptyMsg = document.getElementById('empty-slot-msg');
        var countJam = document.getElementById('count-jam');
        var subtotalVal = document.getElementById('subtotal-val');
        var feeVal = document.getElementById('fee-val');
        var totalVal = document.getElementById('total-val');
        var submitBtn = document.getElementById('btn-submit-booking');

        if (selectedSlots.length === 0) {
            container.innerHTML = '<p style="color:#94A3B8;font-size:.85rem;text-align:center;padding:24px 0" id="empty-slot-msg">Belum ada jam yang dipilih.</p>';
            countJam.textContent = '0';
            subtotalVal.textContent = 'Rp 0';
            feeVal.textContent = 'Rp 0';
            totalVal.textContent = 'Rp0';
            if (submitBtn) submitBtn.disabled = true;
            return;
        }

        var html = '';
        var subtotal = 0;
        selectedSlots.forEach(s => {
            subtotal += s.price;
            var hStart = ('0' + s.hour).slice(-2) + ':00';
            var hEnd = ('0' + (s.hour + 1)).slice(-2) + ':00';
            html += `
                <div class="selected-item-pill">
                    <div>
                        <h5>${s.lapNama}</h5>
                        <p><span class="material-icons" style="font-size:.85rem;vertical-align:middle">schedule</span> ${hStart} - ${hEnd}</p>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px">
                        <span class="item-price">Rp${s.price.toLocaleString('id-ID')}</span>
                        <button type="button" class="btn-remove-item" onclick="removeSlot(${s.hour})">✕</button>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
        var fee = SERVICE_FEE;
        var grandTotal = subtotal + fee;

        countJam.textContent = selectedSlots.length;
        subtotalVal.textContent = 'Rp' + subtotal.toLocaleString('id-ID');
        feeVal.textContent = 'Rp' + fee.toLocaleString('id-ID');
        totalVal.textContent = 'Rp' + grandTotal.toLocaleString('id-ID');

        var minH = selectedSlots[0].hour;
        var maxH = selectedSlots[selectedSlots.length - 1].hour + 1;
        document.getElementById('input-cart-lapangan').value = selectedSlots[0].lapId;
        document.getElementById('input-cart-mulai').value = ('0' + minH).slice(-2) + ':00:00';
        document.getElementById('input-cart-selesai').value = ('0' + maxH).slice(-2) + ':00:00';
        document.getElementById('input-cart-total').value = grandTotal;

        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.classList.add('active');
        }
    }
    </script>
</body>
</html>
