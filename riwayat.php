<?php session_start(); require_once 'config/database.php'; require_once 'functions/auth.php'; require_once 'functions/reservasi.php';
if (!is_pelanggan_login()) { header("Location: login.php"); exit; }
$reservasi_list = get_reservasi_pelanggan($koneksi, $_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Reservasi - Futsal Jaya</title>
<link rel="stylesheet" href="assets/css/style.css"><link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons"></head>
<body>
<nav class="navbar"><div class="nav-inner"><a href="index.php" class="logo"><span class="material-icons icon">sports_soccer</span>Futsal Jaya</a>
<div class="nav-links"><a href="index.php">Beranda</a><a href="jadwal.php">Jadwal</a><a href="daftar-lapangan.php">Daftar Lapangan</a>
<a href="riwayat.php" class="active">Riwayat</a><a href="proses/logout.php" class="btn-login">Logout</a></div></div></nav>

<section class="section"><div class="container">
<h1 class="section-title">Riwayat Reservasi</h1>
<p class="section-subtitle">Halo, <?php echo htmlspecialchars($_SESSION['user_nama']); ?>! Berikut daftar reservasi Anda.</p>

<?php if (empty($reservasi_list)): ?>
<div class="card"><div class="card-body text-center" style="padding:60px">
<span class="material-icons" style="font-size:4rem;color:var(--text-muted)">event_busy</span>
<h3 class="mt-2">Belum Ada Reservasi</h3>
<p style="color:var(--text-secondary);margin:8px 0 24px">Mulai booking lapangan favorit Anda sekarang!</p>
<a href="jadwal.php" class="btn btn-green">Booking Sekarang</a>
</div></div>
<?php else: ?>
<div class="table-wrap"><table class="data-table">
<thead><tr><th>ID</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Status</th><th>Pembayaran</th><th>Aksi</th></tr></thead>
<tbody>
<?php foreach ($reservasi_list as $r): 
$badge = 'warning'; 
if ($r['status_reservasi'] === 'dikonfirmasi') $badge = 'success';
elseif ($r['status_reservasi'] === 'dibatalkan') $badge = 'danger';
elseif ($r['status_reservasi'] === 'selesai') $badge = 'info';
?>
<tr>
<td>#<?php echo $r['id_reservasi']; ?></td>
<td><strong><?php echo htmlspecialchars($r['nama_lapangan']); ?></strong><br><small style="color:var(--text-muted)"><?php echo $r['tipe_lapangan']; ?></small></td>
<td><?php echo date('d/m/Y', strtotime($r['tanggal_main'])); ?></td>
<td><?php echo substr($r['jam_mulai'],0,5) . ' - ' . substr($r['jam_selesai'],0,5); ?></td>
<td><strong>Rp <?php echo number_format($r['total_harga'],0,',','.'); ?></strong></td>
<td><span class="badge badge-<?php echo $badge; ?>"><?php echo $r['status_reservasi']; ?></span></td>
<td><?php if ($r['status_pembayaran']): ?><span class="badge badge-<?php echo $r['status_pembayaran'] === 'terverifikasi' ? 'success' : 'warning'; ?>"><?php echo $r['status_pembayaran']; ?></span><?php else: echo '-'; endif; ?></td>
<td><?php if (!$r['status_pembayaran'] && $r['status_reservasi'] === 'menunggu'): ?>
<a href="pembayaran.php?id=<?php echo $r['id_reservasi']; ?>" class="btn btn-primary btn-sm">Bayar</a>
<?php else: ?>
<a href="pembayaran.php?id=<?php echo $r['id_reservasi']; ?>" class="btn btn-outline btn-sm">Detail</a>
<?php endif; ?></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
</div></section>
<footer class="footer"><div class="container"><div class="footer-bottom">© 2024 Futsal Jaya. Seluruh hak cipta dilindungi.</div></div></footer>
</body></html>
