<?php
session_start();
require_once '../config/database.php';
require_once '../functions/auth.php';
require_once '../functions/reservasi.php';
if (!is_admin_login()) { header("Location: login.php"); exit; }

$filter = $_GET['status'] ?? 'semua';
$reservasi_list = get_semua_reservasi($koneksi, $filter);
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Reservasi - Futsal Jaya</title><link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons"></head><body>
<div class="admin-layout">
<aside class="sidebar"><div class="sidebar-brand"><span class="material-icons" style="font-size:1.75rem">sports_soccer</span><div><h2>Admin Panel</h2><small>Venue Manager</small></div></div>
<nav class="sidebar-nav">
<a href="dashboard.php"><span class="material-icons">dashboard</span>Dashboard</a>
<a href="reservasi.php" class="active"><span class="material-icons">calendar_month</span>Manajemen Reservasi</a>
<a href="master-data.php"><span class="material-icons">database</span>Manajemen Master Data</a>
<a href="laporan.php"><span class="material-icons">analytics</span>Laporan</a>
</nav>
<div class="sidebar-footer"><a href="../proses/logout.php" style="display:flex;align-items:center;gap:8px;padding:12px 16px"><span class="material-icons">logout</span>Keluar</a></div></aside>

<main class="admin-main">
<div class="admin-header"><h1>Manajemen Reservasi</h1></div>

<!-- Filter -->
<div style="display:flex;gap:8px;margin-bottom:24px;flex-wrap:wrap">
<?php $statuses = ['semua'=>'Semua','menunggu'=>'Menunggu','dikonfirmasi'=>'Dikonfirmasi','dibatalkan'=>'Dibatalkan','selesai'=>'Selesai'];
foreach ($statuses as $k => $v): ?>
<a href="?status=<?php echo $k; ?>" class="btn <?php echo $filter === $k ? 'btn-green' : 'btn-outline'; ?> btn-sm"><?php echo $v; ?></a>
<?php endforeach; ?>
</div>

<div class="table-wrap"><table class="data-table">
<thead><tr><th>ID</th><th>Pelanggan</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Status</th><th>Pembayaran</th><th>Aksi</th></tr></thead>
<tbody>
<?php if (empty($reservasi_list)): ?>
<tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-muted)">Tidak ada data reservasi.</td></tr>
<?php else: foreach ($reservasi_list as $r):
$badge = 'warning'; if ($r['status_reservasi']==='dikonfirmasi') $badge='success'; elseif ($r['status_reservasi']==='dibatalkan') $badge='danger'; elseif ($r['status_reservasi']==='selesai') $badge='info'; ?>
<tr>
<td>#<?php echo $r['id_reservasi']; ?></td>
<td><strong><?php echo htmlspecialchars($r['nama_pelanggan']); ?></strong><br><small style="color:var(--text-muted)"><?php echo $r['no_hp']; ?></small></td>
<td><?php echo htmlspecialchars($r['nama_lapangan']); ?></td>
<td><?php echo date('d/m/Y', strtotime($r['tanggal_main'])); ?></td>
<td><?php echo substr($r['jam_mulai'],0,5).' - '.substr($r['jam_selesai'],0,5); ?></td>
<td>Rp <?php echo number_format($r['total_harga'],0,',','.'); ?></td>
<td><span class="badge badge-<?php echo $badge; ?>"><?php echo $r['status_reservasi']; ?></span></td>
<td><?php if ($r['status_pembayaran']): ?><span class="badge badge-<?php echo $r['status_pembayaran']==='terverifikasi'?'success':'warning'; ?>"><?php echo $r['status_pembayaran']; ?></span><?php else: echo '-'; endif; ?></td>
<td><?php if ($r['status_reservasi'] === 'menunggu'): ?>
<form method="POST" action="proses_admin.php" style="display:inline"><input type="hidden" name="action" value="konfirmasi"><input type="hidden" name="id" value="<?php echo $r['id_reservasi']; ?>"><input type="hidden" name="redirect" value="reservasi">
<button type="submit" class="btn btn-green btn-sm" title="Konfirmasi"><span class="material-icons" style="font-size:.85rem">check</span></button></form>
<form method="POST" action="proses_admin.php" style="display:inline"><input type="hidden" name="action" value="tolak"><input type="hidden" name="id" value="<?php echo $r['id_reservasi']; ?>"><input type="hidden" name="redirect" value="reservasi">
<button type="submit" class="btn btn-danger btn-sm" title="Tolak"><span class="material-icons" style="font-size:.85rem">close</span></button></form>
<?php endif; ?></td>
</tr>
<?php endforeach; endif; ?>
</tbody></table></div>
</main></div></body></html>
