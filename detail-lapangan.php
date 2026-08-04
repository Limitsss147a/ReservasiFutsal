<?php session_start(); require_once 'config/database.php'; require_once 'functions/lapangan.php';
$id = (int)($_GET['id'] ?? 0);
$lap = get_lapangan_by_id($koneksi, $id);
if (!$lap) { header("Location: daftar-lapangan.php"); exit; }
$logged_in = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'pelanggan';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail <?php echo htmlspecialchars($lap['nama_lapangan']); ?> - Futsal Jaya</title>
<link rel="stylesheet" href="assets/css/style.css"><link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons"></head>
<body>
<nav class="navbar"><div class="nav-inner"><a href="index.php" class="logo"><span class="material-icons icon">sports_soccer</span>Futsal Jaya</a>
<div class="nav-links"><a href="index.php">Beranda</a><a href="jadwal.php">Jadwal</a><a href="daftar-lapangan.php">Daftar Lapangan</a>
<?php if ($logged_in): ?><a href="proses/logout.php" class="btn-login">Logout</a><?php else: ?><a href="login.php" class="btn-login">Login</a><?php endif; ?>
</div></div></nav>

<section class="section"><div class="container" style="max-width:900px">
<a href="daftar-lapangan.php" style="display:inline-flex;align-items:center;gap:4px;color:var(--primary);font-weight:500;margin-bottom:24px">
<span class="material-icons">arrow_back</span> Kembali ke Daftar Lapangan</a>

<div class="card">
<div class="card-img" style="height:300px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0D3B13,#2E7D32)">
<span class="material-icons" style="font-size:6rem;color:rgba(255,255,255,.2)">sports_soccer</span>
</div>
<div class="card-body" style="padding:32px">
<div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:16px">
<div><h1 style="font-size:1.75rem;font-weight:800"><?php echo htmlspecialchars($lap['nama_lapangan']); ?></h1>
<p style="color:var(--text-secondary)"><?php echo htmlspecialchars($lap['tipe_lapangan']); ?> • <span class="badge badge-success"><?php echo $lap['status_aktif']; ?></span></p></div>
<a href="jadwal.php?lap=<?php echo $lap['id_lapangan']; ?>" class="btn btn-primary"><span class="material-icons">calendar_month</span> Booking Sekarang</a>
</div>

<div class="grid-2 mt-4" style="gap:16px">
<div class="stat-card"><div class="stat-label">Harga Siang (06:00-18:00)</div>
<div class="stat-value" style="color:var(--primary)">Rp <?php echo number_format($lap['harga_per_jam_siang'],0,',','.'); ?></div>
<div style="font-size:.8rem;color:var(--text-muted)">per jam</div></div>
<div class="stat-card"><div class="stat-label">Harga Malam (18:00-24:00)</div>
<div class="stat-value" style="color:var(--accent)">Rp <?php echo number_format($lap['harga_per_jam_malam'],0,',','.'); ?></div>
<div style="font-size:.8rem;color:var(--text-muted)">per jam</div></div>
</div>

<div class="mt-3"><h3>Deskripsi</h3><p style="color:var(--text-secondary);margin-top:8px;line-height:1.8"><?php echo htmlspecialchars($lap['deskripsi'] ?? 'Lapangan berkualitas dengan fasilitas terbaik.'); ?></p></div>

<div class="mt-3"><h3>Fasilitas Termasuk</h3>
<div class="grid-2 mt-2" style="gap:12px">
<?php $facilities = ['Bola Futsal','Rompi Tim','Pencahayaan LED','Air Minum Gratis'];
foreach ($facilities as $f): ?>
<div style="display:flex;align-items:center;gap:8px;padding:8px 0"><span class="material-icons" style="color:var(--success);font-size:1.2rem">check_circle</span><span style="font-size:.9rem"><?php echo $f; ?></span></div>
<?php endforeach; ?></div></div>
</div></div>
</div></section>
<footer class="footer"><div class="container"><div class="footer-bottom">© 2024 Futsal Jaya. Seluruh hak cipta dilindungi.</div></div></footer>
</body></html>
