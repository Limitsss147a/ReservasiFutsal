<?php
session_start();
require_once '../config/database.php';
require_once '../functions/auth.php';
require_once '../functions/laporan.php';
if (!is_admin_login()) { header("Location: login.php"); exit; }

$bulan = (int)($_GET['bulan'] ?? date('m'));
$tahun = (int)($_GET['tahun'] ?? date('Y'));
$rekap = rekap_transaksi_bulanan($koneksi, $bulan, $tahun);
$rekap_hari_ini = rekap_transaksi_harian($koneksi, date('Y-m-d'));

$nama_bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan - Futsal Jaya</title><link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons"></head><body>
<div class="admin-layout">
<aside class="sidebar"><div class="sidebar-brand"><span class="material-icons" style="font-size:1.75rem">sports_soccer</span><div><h2>Admin Panel</h2><small>Venue Manager</small></div></div>
<nav class="sidebar-nav">
<a href="dashboard.php"><span class="material-icons">dashboard</span>Dashboard</a>
<a href="reservasi.php"><span class="material-icons">calendar_month</span>Manajemen Reservasi</a>
<a href="master-data.php"><span class="material-icons">database</span>Manajemen Master Data</a>
<a href="laporan.php" class="active"><span class="material-icons">analytics</span>Laporan</a>
</nav>
<div class="sidebar-footer"><a href="../proses/logout.php" style="display:flex;align-items:center;gap:8px;padding:12px 16px"><span class="material-icons">logout</span>Keluar</a></div></aside>

<main class="admin-main">
<div class="admin-header"><h1>Laporan & Rekapitulasi</h1></div>

<!-- Filter Periode -->
<div class="card mb-3"><div class="card-body">
<form method="GET" style="display:flex;gap:12px;align-items:end;flex-wrap:wrap">
<div class="form-group" style="margin-bottom:0"><label class="form-label">Bulan</label>
<select name="bulan" class="form-control"><?php for ($i=1;$i<=12;$i++): ?><option value="<?php echo $i; ?>" <?php echo $i==$bulan?'selected':''; ?>><?php echo $nama_bulan[$i]; ?></option><?php endfor; ?></select></div>
<div class="form-group" style="margin-bottom:0"><label class="form-label">Tahun</label>
<select name="tahun" class="form-control"><?php for ($y=2024;$y<=2027;$y++): ?><option value="<?php echo $y; ?>" <?php echo $y==$tahun?'selected':''; ?>><?php echo $y; ?></option><?php endfor; ?></select></div>
<button type="submit" class="btn btn-green"><span class="material-icons">filter_list</span> Filter</button>
</form></div></div>

<!-- Rekap Hari Ini -->
<h3 style="margin-bottom:16px">Rekap Hari Ini (<?php echo date('d/m/Y'); ?>)</h3>
<div class="grid-4" style="margin-bottom:32px">
<div class="stat-card"><div class="stat-label">Total Booking</div><div class="stat-value"><?php echo $rekap_hari_ini['total_booking']; ?></div></div>
<div class="stat-card"><div class="stat-label">Pendapatan</div><div class="stat-value">Rp <?php echo number_format($rekap_hari_ini['total_pendapatan'],0,',','.'); ?></div></div>
<div class="stat-card"><div class="stat-label">Menunggu</div><div class="stat-value"><?php echo $rekap_hari_ini['menunggu']; ?></div></div>
<div class="stat-card"><div class="stat-label">Dikonfirmasi</div><div class="stat-value"><?php echo $rekap_hari_ini['dikonfirmasi']; ?></div></div>
</div>

<!-- Rekap Bulanan -->
<h3 style="margin-bottom:16px">Rekap <?php echo $nama_bulan[$bulan] . ' ' . $tahun; ?></h3>
<div class="grid-4" style="margin-bottom:32px">
<div class="stat-card" style="border-left:4px solid var(--primary)"><div class="stat-label">Total Booking</div><div class="stat-value"><?php echo $rekap['total_booking']; ?></div></div>
<div class="stat-card" style="border-left:4px solid var(--success)"><div class="stat-label">Total Pendapatan</div><div class="stat-value">Rp <?php echo number_format($rekap['total_pendapatan'],0,',','.'); ?></div></div>
<div class="stat-card" style="border-left:4px solid var(--warning)"><div class="stat-label">Menunggu</div><div class="stat-value"><?php echo $rekap['menunggu']; ?></div></div>
<div class="stat-card" style="border-left:4px solid var(--danger)"><div class="stat-label">Dibatalkan</div><div class="stat-value"><?php echo $rekap['dibatalkan']; ?></div></div>
</div>

<div class="card"><div class="card-body">
<h3 style="margin-bottom:20px">Ringkasan Status</h3>
<div style="display:flex;gap:24px;flex-wrap:wrap">
<?php $items = [
['Dikonfirmasi', $rekap['dikonfirmasi'], 'var(--success)'],
['Menunggu', $rekap['menunggu'], 'var(--warning)'],
['Dibatalkan', $rekap['dibatalkan'], 'var(--danger)'],
['Selesai', $rekap['selesai'], 'var(--info)'],
]; foreach ($items as $it): ?>
<div style="flex:1;min-width:120px;padding:16px;background:var(--surface-alt);border-radius:var(--radius-sm);text-align:center">
<div style="width:12px;height:12px;border-radius:50%;background:<?php echo $it[2]; ?>;margin:0 auto 8px"></div>
<div style="font-size:1.5rem;font-weight:700"><?php echo $it[1]; ?></div>
<div style="font-size:.8rem;color:var(--text-secondary)"><?php echo $it[0]; ?></div>
</div>
<?php endforeach; ?>
</div>
</div></div>
</main></div></body></html>
