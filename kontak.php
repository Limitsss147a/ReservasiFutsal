<?php session_start(); $logged_in = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'pelanggan'; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kontak Kami - Futsal Jaya</title><link rel="stylesheet" href="assets/css/style.css"><link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons"></head><body>
<nav class="navbar"><div class="nav-inner"><a href="index.php" class="logo"><span class="material-icons icon">sports_soccer</span>Futsal Jaya</a>
<div class="nav-links"><a href="index.php">Beranda</a><a href="jadwal.php">Jadwal</a><a href="daftar-lapangan.php">Daftar Lapangan</a>
<a href="cara-booking.php">Cara Booking</a><a href="kontak.php" class="active">Kontak</a>
<?php if ($logged_in): ?><a href="proses/logout.php" class="btn-login">Logout</a><?php else: ?><a href="login.php" class="btn-login">Login</a><?php endif; ?>
</div></div></nav>

<section class="section"><div class="container" style="max-width:900px">
<h1 class="section-title text-center">Hubungi Kami</h1>
<p class="section-subtitle text-center">Punya pertanyaan? Tim kami siap membantu Anda.</p>

<div class="contact-grid">
<div class="contact-info-card"><span class="material-icons">location_on</span><div><h4>Alamat</h4><p>Jl. Futsal No. 1, Jakarta Selatan, Indonesia 12345</p></div></div>
<div class="contact-info-card"><span class="material-icons">phone</span><div><h4>Telepon</h4><p>(021) 1234-5678</p></div></div>
<div class="contact-info-card"><span class="material-icons">mail</span><div><h4>Email</h4><p>info@futsaljaya.com</p></div></div>
<div class="contact-info-card"><span class="material-icons">schedule</span><div><h4>Jam Operasional</h4><p>Setiap Hari: 06:00 - 24:00 WIB</p></div></div>
</div>

<div class="card mt-4"><div class="card-body" style="padding:32px">
<h3 style="margin-bottom:20px">Kirim Pesan</h3>
<form>
<div class="grid-2"><div class="form-group"><label class="form-label">Nama</label><input type="text" class="form-control" placeholder="Nama lengkap" id="contact-nama"></div>
<div class="form-group"><label class="form-label">Email</label><input type="email" class="form-control" placeholder="email@contoh.com" id="contact-email"></div></div>
<div class="form-group"><label class="form-label">Subjek</label><input type="text" class="form-control" placeholder="Subjek pesan" id="contact-subjek"></div>
<div class="form-group"><label class="form-label">Pesan</label><textarea class="form-control" rows="5" placeholder="Tulis pesan Anda..." id="contact-pesan"></textarea></div>
<button type="button" class="btn btn-green" onclick="alert('Pesan terkirim! Kami akan segera menghubungi Anda.')" id="btn-kirim">
<span class="material-icons">send</span> Kirim Pesan</button>
</form></div></div>
</div></section>

<footer class="footer"><div class="container">
<div class="footer-grid">
<div class="footer-brand"><h3>⚽ Futsal Jaya</h3><p>Penyedia lapangan futsal terbaik dengan fasilitas lengkap.</p></div>
<div class="footer-col"><h4>Tautan</h4><a href="index.php">Tentang Kami</a><a href="#">Kebijakan Privasi</a><a href="#">Syarat & Ketentuan</a></div>
<div class="footer-col"><h4>Kontak</h4><a href="#">📍 Jl. Futsal No. 1, Jakarta</a><a href="#">📞 (021) 1234-5678</a><a href="#">✉ info@futsaljaya.com</a></div>
</div><div class="footer-bottom">© 2024 Futsal Jaya. Seluruh hak cipta dilindungi.</div>
</div></footer>
</body></html>
