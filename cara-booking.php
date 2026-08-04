<?php session_start(); $logged_in = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'pelanggan'; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cara Booking - Futsal Jaya</title><link rel="stylesheet" href="assets/css/style.css"><link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons"></head><body>
<nav class="navbar"><div class="nav-inner"><a href="index.php" class="logo"><span class="material-icons icon">sports_soccer</span>Futsal Jaya</a>
<div class="nav-links"><a href="index.php">Beranda</a><a href="jadwal.php">Jadwal</a><a href="daftar-lapangan.php">Daftar Lapangan</a>
<a href="cara-booking.php" class="active">Cara Booking</a><a href="kontak.php">Kontak</a>
<?php if ($logged_in): ?><a href="proses/logout.php" class="btn-login">Logout</a><?php else: ?><a href="login.php" class="btn-login">Login</a><?php endif; ?>
</div></div></nav>

<section class="hero" style="padding:60px 0"><div class="container"><div class="hero-content">
<h1>Cara Booking Lapangan</h1><p>Ikuti 4 langkah mudah berikut untuk melakukan reservasi lapangan futsal di Futsal Jaya.</p>
</div></div></section>

<section class="section"><div class="container">
<div class="steps">
<?php $steps = [
['search','Cari Jadwal','Buka halaman Jadwal, pilih lapangan dan tanggal yang diinginkan. Sistem akan menampilkan slot waktu yang tersedia.'],
['touch_app','Pilih Slot Waktu','Klik slot waktu yang tersedia (berwarna hijau). Anda bisa memilih beberapa slot sekaligus untuk durasi bermain yang lebih lama.'],
['payment','Isi Data & Bayar','Setelah memilih slot, klik "Lanjut Booking". Pilih metode pembayaran dan upload bukti transfer.'],
['confirmation_number','Terima E-Ticket','Setelah pembayaran diverifikasi admin, Anda akan mendapat konfirmasi. Tunjukkan E-Ticket saat datang.']
]; $i = 1; foreach ($steps as $s): ?>
<div class="step-card"><div class="step-num"><?php echo $i; ?></div>
<div class="facility-icon" style="margin:0 auto 12px"><span class="material-icons"><?php echo $s[0]; ?></span></div>
<h4><?php echo $s[1]; ?></h4><p><?php echo $s[2]; ?></p></div>
<?php $i++; endforeach; ?>
</div>

<div class="text-center mt-4">
<h2 style="margin-bottom:16px">Siap Bermain?</h2>
<a href="jadwal.php" class="btn btn-primary"><span class="material-icons">calendar_month</span> Booking Sekarang</a>
</div>
</div></section>

<footer class="footer"><div class="container"><div class="footer-bottom">© 2024 Futsal Jaya. Seluruh hak cipta dilindungi.</div></div></footer>
</body></html>
