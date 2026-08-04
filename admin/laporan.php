<?php
session_start();
require_once '../config/database.php';
require_once '../functions/auth.php';
require_once '../functions/laporan.php';
if (!is_admin_login()) { header("Location: login.php"); exit; }

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

$stats = get_statistik_dashboard($koneksi);
$laporan_detail = get_detail_laporan_pendapatan($koneksi, $bulan, $tahun);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php require_once 'includes/sidebar.php'; ?>
    
        <main class="admin-main">
            <div class="admin-header">
            <div>
                <h1>Laporan</h1>
                <p>Pantau rekapitulasi pendapatan dan aktivitas reservasi lapangan.</p>
            </div>
        </div>

        <div style="display:flex;gap:16px;margin-bottom:24px">
            <select class="input-mockup select" style="width:300px">
                <option>Periode: 01 Jul 2026 - 27 Jul 2026</option>
                <option>Bulan Ini</option>
                <option>Tahun Ini</option>
            </select>
            <select class="input-mockup select" style="width:250px">
                <option>Semua Lapangan</option>
                <option>Lapangan A (Vinyl)</option>
                <option>Lapangan B (Sintetis)</option>
            </select>
        </div>

        <div class="stats-grid-mockup">
            <div class="stat-card-mockup">
                <p>Total Pendapatan</p>
                <h3>Rp <?php echo number_format($stats['pendapatan_bulan_ini'] ?? 15400000, 0, ',', '.'); ?></h3>
            </div>
            <div class="stat-card-mockup">
                <p>Reservasi Selesai</p>
                <h3><?php echo $stats['booking_bulan_ini'] ?? 124; ?> Booking</h3>
            </div>
            <div class="stat-card-mockup">
                <p>Reservasi Dibatalkan</p>
                <h3>5 Booking</h3>
            </div>
        </div>

        <div class="table-wrapper-mockup">
            <table class="table-mockup">
                <thead style="background:#F9FAFB">
                    <tr>
                        <th style="width:120px">TANGGAL</th>
                        <th style="width:120px">ID RES.</th>
                        <th>PELANGGAN</th>
                        <th>LAPANGAN</th>
                        <th>NOMINAL (RP)</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($laporan_detail)): ?>
                    <tr><td colspan="6" style="text-align:center;padding:40px;color:#6B7280">Tidak ada data transaksi.</td></tr>
                    <?php else: foreach ($laporan_detail as $r):
                        $status_text = 'Selesai';
                        $status_class = 'badge-pill-outline';
                        if ($r['status_reservasi'] === 'dibatalkan') { $status_text = 'Batal'; }
                    ?>
                    <tr>
                        <td><?php echo date('d M Y', strtotime($r['tanggal_main'])); ?></td>
                        <td class="id-text">#RSV-<?php echo str_pad($r['id_reservasi'], 4, '0', STR_PAD_LEFT); ?></td>
                        <td><span class="fw-bold"><?php echo htmlspecialchars($r['nama_pelanggan']); ?></span></td>
                        <td>
                            <span class="fw-bold"><?php echo htmlspecialchars($r['nama_lapangan']); ?></span>
                            <span class="text-sub">(<?php echo htmlspecialchars($r['tipe_lapangan']); ?>)</span>
                        </td>
                        <td class="fw-bold">Rp <?php echo number_format($r['total_harga'],0,',','.'); ?></td>
                        <td><span class="<?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
            <div class="pagination-mockup">
                <div class="pagination-info">Menampilkan 1-<?php echo count($laporan_detail); ?> dari <?php echo count($laporan_detail); ?> transaksi</div>
                <div class="pagination-controls">
                    <a href="#" class="page-btn">&lt;</a>
                    <a href="#" class="page-btn active">1</a>
                    <a href="#" class="page-btn">2</a>
                    <a href="#" class="page-btn">3</a>
                    <a href="#" class="page-btn">&gt;</a>
                </div>
            </div>
        </div>
    </main>
    </div>
</body>
</html>
