<?php
session_start();
require_once '../config/database.php';
require_once '../functions/auth.php';
require_once '../functions/laporan.php';
require_once '../functions/reservasi.php';

if (!is_admin_login()) { header("Location: login.php"); exit; }

$stats = get_statistik_dashboard($koneksi);
$today = date('Y-m-d');
$penggunaan = get_penggunaan_per_jam($koneksi, $today);
$reservasi_menunggu = get_semua_reservasi($koneksi, 'menunggu');
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - Futsal Jaya</title><link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons"></head><body>
<div class="admin-layout">
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
<div class="sidebar-brand"><span class="material-icons" style="font-size:1.75rem">sports_soccer</span>
<div><h2>Admin Panel</h2><small>Venue Manager</small></div></div>
<nav class="sidebar-nav">
<a href="dashboard.php" class="active"><span class="material-icons">dashboard</span>Dashboard</a>
<a href="reservasi.php"><span class="material-icons">calendar_month</span>Manajemen Reservasi</a>
<a href="master-data.php"><span class="material-icons">database</span>Manajemen Master Data</a>
<a href="laporan.php"><span class="material-icons">analytics</span>Laporan</a>
</nav>
<div class="sidebar-footer">
<a href="dashboard.php" style="display:flex;align-items:center;gap:8px;padding:12px 16px"><span class="material-icons">settings</span>Pengaturan</a>
<a href="../proses/logout.php" style="display:flex;align-items:center;gap:8px;padding:12px 16px"><span class="material-icons">logout</span>Keluar</a>
</div></aside>

<!-- Main Content -->
<main class="admin-main">
<div class="admin-header"><h1>Overview</h1>
<p style="color:var(--text-secondary)">Ringkasan aktivitas operasional lapangan hari ini.</p></div>

<!-- Stat Cards -->
<div class="grid-4" style="margin-bottom:32px">
<div class="stat-card"><div class="stat-label">Total Booking Hari Ini</div>
<div class="stat-value"><?php echo $stats['booking_hari_ini']; ?></div>
<div class="stat-change"><span class="material-icons" style="font-size:.9rem">trending_up</span> Data real-time</div></div>

<div class="stat-card"><div class="stat-label">Pendapatan Hari Ini</div>
<div class="stat-value">Rp <?php echo number_format($stats['pendapatan_hari_ini']/1000000,1,',','.'); ?>M</div>
<div class="stat-change"><span class="material-icons" style="font-size:.9rem">trending_up</span> Terverifikasi</div></div>

<div class="stat-card"><div class="stat-label">Menunggu Verifikasi</div>
<div class="stat-value"><?php echo $stats['menunggu_verifikasi']; ?></div>
<div class="stat-change negative">Membutuhkan aksi segera</div></div>

<div class="stat-card"><div class="stat-label">Lapangan Terpakai</div>
<div class="stat-value"><?php echo $stats['lapangan_terpakai']; ?> / <?php echo $stats['total_lapangan']; ?></div>
<div class="stat-change"><?php echo $stats['total_lapangan'] > 0 ? round(($stats['lapangan_terpakai']/$stats['total_lapangan'])*100) : 0; ?>% kapasitas</div></div>
</div>

<div class="grid-2">
<!-- Chart -->
<div class="card"><div class="card-body">
<h3 style="margin-bottom:20px">Grafik Penggunaan Jam Sibuk</h3>
<div style="display:flex;align-items:end;gap:4px;height:200px;padding-top:20px">
<?php foreach ($penggunaan as $p): $h = $p['total'] * 60; if ($h < 4) $h = 4; ?>
<div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:end;height:100%">
<div style="width:100%;height:<?php echo $h; ?>px;background:linear-gradient(to top,var(--primary),var(--primary-light));border-radius:4px 4px 0 0;min-height:4px" title="<?php echo $p['jam'] . ': ' . $p['total']; ?> booking"></div>
<small style="font-size:.6rem;color:var(--text-muted);margin-top:4px"><?php echo $p['jam']; ?></small>
</div>
<?php endforeach; ?>
</div></div></div>

<!-- Transaksi Menunggu -->
<div class="card"><div class="card-body">
<h3 style="margin-bottom:20px">Transaksi Membutuhkan Verifikasi</h3>
<?php if (empty($reservasi_menunggu)): ?>
<p style="color:var(--text-muted);text-align:center;padding:40px 0">Tidak ada transaksi menunggu.</p>
<?php else: foreach (array_slice($reservasi_menunggu, 0, 5) as $r): ?>
<div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--border)">
<div><strong style="font-size:.9rem"><?php echo htmlspecialchars($r['nama_pelanggan']); ?></strong>
<br><small style="color:var(--text-muted)"><?php echo htmlspecialchars($r['nama_lapangan']); ?> - <?php echo substr($r['jam_mulai'],0,5); ?></small></div>
<div style="display:flex;gap:8px">
<form method="POST" action="proses_admin.php" style="display:inline">
<input type="hidden" name="action" value="konfirmasi"><input type="hidden" name="id" value="<?php echo $r['id_reservasi']; ?>">
<button type="submit" class="btn btn-green btn-sm"><span class="material-icons" style="font-size:.9rem">check</span></button></form>
<form method="POST" action="proses_admin.php" style="display:inline">
<input type="hidden" name="action" value="tolak"><input type="hidden" name="id" value="<?php echo $r['id_reservasi']; ?>">
<button type="submit" class="btn btn-danger btn-sm"><span class="material-icons" style="font-size:.9rem">close</span></button></form>
</div></div>
<?php endforeach; endif; ?>
<a href="reservasi.php" style="display:block;text-align:center;margin-top:16px;color:var(--primary);font-weight:500;font-size:.85rem">Lihat Semua →</a>
</div></div>
</div>
</main>
</div></body></html>
