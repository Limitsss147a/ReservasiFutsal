<?php
session_start();
require_once '../config/database.php';
require_once '../functions/auth.php';
require_once '../functions/reservasi.php';
if (!is_admin_login()) { header("Location: login.php"); exit; }

$filter = $_GET['status'] ?? 'semua';
$reservasi_list = get_semua_reservasi($koneksi, $filter);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Reservasi - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php require_once 'includes/sidebar.php'; ?>
    
        <main class="admin-main">
            <div class="admin-header">
            <div>
                <h1>Manajemen Reservasi</h1>
                <p>Kelola jadwal, status, dan verifikasi pembayaran lapangan.</p>
            </div>
            <a href="../jadwal.php" class="btn-outline-mockup">+ Buat Reservasi Manual</a>
        </div>

        <div class="filter-bar-mockup">
            <div class="filter-group-mockup">
                <input type="text" class="input-mockup search" placeholder="Cari nama atau ID...">
                <select class="input-mockup select">
                    <option>Semua Status</option>
                    <option>Menunggu Verifikasi</option>
                    <option>Lunas</option>
                    <option>Batal</option>
                </select>
            </div>
            <div style="font-size:.9rem;color:#4B5563;display:flex;align-items:center;gap:8px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h10M4 18h4"/></svg>
                Urutkan: Terbaru
            </div>
        </div>

        <div class="table-wrapper-mockup">
            <table class="table-mockup">
                <thead>
                    <tr>
                        <th style="width:120px">ID RES.</th>
                        <th>PELANGGAN</th>
                        <th>JADWAL & LAPANGAN</th>
                        <th>TOTAL BIAYA</th>
                        <th>STATUS</th>
                        <th style="text-align:right">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reservasi_list)): ?>
                    <tr><td colspan="6" style="text-align:center;padding:40px;color:#6B7280">Tidak ada data reservasi.</td></tr>
                    <?php else: foreach ($reservasi_list as $r):
                        // Adjust status text and logic for mockup
                        $status_text = 'Menunggu Verifikasi';
                        if ($r['status_reservasi'] === 'dikonfirmasi' || $r['status_reservasi'] === 'selesai') $status_text = 'Lunas';
                        if ($r['status_reservasi'] === 'dibatalkan') $status_text = 'Batal';
                        
                        $is_pending = ($r['status_reservasi'] === 'menunggu' || $r['status_pembayaran'] === 'menunggu_verifikasi');
                    ?>
                    <tr>
                        <td class="id-text">#RSV-<?php echo str_pad($r['id_reservasi'], 4, '0', STR_PAD_LEFT); ?></td>
                        <td>
                            <strong class="fw-bold"><?php echo htmlspecialchars($r['nama_pelanggan']); ?></strong>
                            <span class="text-muted-sm"><?php echo htmlspecialchars($r['no_hp']); ?></span>
                        </td>
                        <td>
                            <span class="fw-bold"><?php echo date('d M Y', strtotime($r['tanggal_main'])); ?>, <?php echo substr($r['jam_mulai'],0,5).' - '.substr($r['jam_selesai'],0,5); ?></span>
                            <span class="text-muted-sm"><?php echo htmlspecialchars($r['nama_lapangan']); ?> (<?php echo htmlspecialchars($r['tipe_lapangan']); ?>)</span>
                        </td>
                        <td class="fw-bold">Rp <?php echo number_format($r['total_harga'],0,',','.'); ?></td>
                        <td><span class="badge-pill-outline"><?php echo $status_text; ?></span></td>
                        <td style="text-align:right">
                            <?php if ($is_pending): ?>
                                <form method="POST" action="proses_admin.php" style="display:inline">
                                    <input type="hidden" name="action" value="konfirmasi">
                                    <input type="hidden" name="id" value="<?php echo $r['id_reservasi']; ?>">
                                    <input type="hidden" name="redirect" value="reservasi">
                                    <button type="submit" class="btn-sm-outline">Verifikasi</button>
                                </form>
                            <?php else: ?>
                                <button class="btn-sm-outline" style="border:none;background:transparent;padding:4px;font-size:1.2rem;font-weight:800;color:#000;letter-spacing:2px;vertical-align:middle">⋮</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
            <div class="pagination-mockup">
                <div class="pagination-info">Menampilkan 1-<?php echo count($reservasi_list); ?> dari <?php echo count($reservasi_list); ?> reservasi</div>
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
