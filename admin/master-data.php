<?php
session_start();
require_once '../config/database.php';
require_once '../functions/auth.php';
require_once '../functions/lapangan.php';
require_once '../functions/laporan.php';

if (!is_admin_login()) { header("Location: login.php"); exit; }

$active_tab = $_GET['tab'] ?? 'lapangan';
if (!in_array($active_tab, ['lapangan', 'pelanggan', 'pendapatan'])) {
    $active_tab = 'lapangan';
}

// Handle form submissions for Lapangan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'tambah') {
        tambah_lapangan($koneksi, $_POST['nama'], $_POST['tipe'], $_POST['harga_siang'], $_POST['harga_malam'], $_POST['deskripsi'] ?? '');
    } elseif ($action === 'edit') {
        edit_lapangan($koneksi, $_POST['id'], $_POST['nama'], $_POST['tipe'], $_POST['harga_siang'], $_POST['harga_malam'], $_POST['status'], $_POST['deskripsi'] ?? '');
    } elseif ($action === 'hapus') {
        hapus_lapangan($koneksi, $_POST['id']);
    }
    header("Location: master-data.php?tab=lapangan"); exit;
}

// Data fetching based on tab
$lapangan_list = get_semua_lapangan($koneksi);

$search_pelanggan = $_GET['q'] ?? '';
$pelanggan_list = get_semua_pelanggan_dengan_stats($koneksi, $search_pelanggan);

$filter_bulan = (int)($_GET['bulan'] ?? date('m'));
$filter_tahun = (int)($_GET['tahun'] ?? date('Y'));
$pendapatan_list = get_detail_laporan_pendapatan($koneksi, $filter_bulan, $filter_tahun);
$rekap_bulanan = rekap_transaksi_bulanan($koneksi, $filter_bulan, $filter_tahun);

$nama_bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Master Data - Futsal Jaya</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body>
<div class="admin-layout">
    <?php require_once 'includes/sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-header">
            <h1>Manajemen Master Data</h1>
            <p>Kelola pengaturan lapangan, pelanggan, dan laporan finansial Futsal Jaya.</p>
        </div>

        <!-- Sub Tabs Navigation (Exact matching Stitch UI mockup) -->
        <div class="sub-tabs-nav">
            <a href="?tab=lapangan" class="sub-tab-item <?php echo $active_tab === 'lapangan' ? 'active' : ''; ?>">
                <span class="material-icons" style="font-size:1.1rem">sports_soccer</span> Pengaturan Lapangan
            </a>
            <a href="?tab=pelanggan" class="sub-tab-item <?php echo $active_tab === 'pelanggan' ? 'active' : ''; ?>">
                <span class="material-icons" style="font-size:1.1rem">people</span> Data Pelanggan
            </a>
            <a href="?tab=pendapatan" class="sub-tab-item <?php echo $active_tab === 'pendapatan' ? 'active' : ''; ?>">
                <span class="material-icons" style="font-size:1.1rem">payments</span> Laporan Pendapatan
            </a>
        </div>

        <!-- TAB 1: PENGATURAN LAPANGAN -->
        <?php if ($active_tab === 'lapangan'): ?>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
                <h3>Daftar Lapangan Futsal</h3>
                <button class="btn btn-green" onclick="document.getElementById('modal-tambah').classList.add('active')" id="btn-tambah-lapangan">
                    <span class="material-icons">add</span> Tambah Lapangan
                </button>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Lapangan</th>
                            <th>Tipe</th>
                            <th>Harga Siang</th>
                            <th>Harga Malam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lapangan_list as $l): ?>
                        <tr>
                            <td>#LAP-<?php echo sprintf('%03d', $l['id_lapangan']); ?></td>
                            <td><strong><?php echo htmlspecialchars($l['nama_lapangan']); ?></strong></td>
                            <td><?php echo htmlspecialchars($l['tipe_lapangan']); ?></td>
                            <td>Rp <?php echo number_format($l['harga_per_jam_siang'],0,',','.'); ?></td>
                            <td>Rp <?php echo number_format($l['harga_per_jam_malam'],0,',','.'); ?></td>
                            <td><span class="badge badge-<?php echo $l['status_aktif']==='aktif'?'success':'danger'; ?>"><?php echo $l['status_aktif']; ?></span></td>
                            <td style="display:flex;gap:8px">
                                <button class="btn btn-outline btn-sm" onclick="editLapangan(<?php echo htmlspecialchars(json_encode($l)); ?>)"><span class="material-icons" style="font-size:.85rem">edit</span></button>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Hapus lapangan ini?')">
                                    <input type="hidden" name="action" value="hapus">
                                    <input type="hidden" name="id" value="<?php echo $l['id_lapangan']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm"><span class="material-icons" style="font-size:.85rem">delete</span></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <!-- TAB 2: DATA PELANGGAN -->
        <?php elseif ($active_tab === 'pelanggan'): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">
                        <h3 style="margin:0">Member Terdaftar</h3>
                        <form method="GET" action="" style="display:flex;gap:8px;margin:0">
                            <input type="hidden" name="tab" value="pelanggan">
                            <input type="text" name="q" class="form-control" placeholder="Cari member..." value="<?php echo htmlspecialchars($search_pelanggan); ?>" style="width:240px" id="search-member">
                            <button type="submit" class="btn btn-green btn-sm"><span class="material-icons">search</span></button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID Pelanggan</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Total Reservasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pelanggan_list)): ?>
                        <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted)">Tidak ada data pelanggan ditemukan.</td></tr>
                        <?php else: foreach ($pelanggan_list as $p): ?>
                        <tr>
                            <td><strong>#CUST-<?php echo sprintf('%03d', $p['id_pelanggan']); ?></strong></td>
                            <td><strong><?php echo htmlspecialchars($p['nama']); ?></strong></td>
                            <td><?php echo htmlspecialchars($p['email']); ?></td>
                            <td><?php echo htmlspecialchars($p['no_hp']); ?></td>
                            <td><strong style="color:var(--primary)"><?php echo $p['total_reservasi']; ?>x</strong></td>
                            <td><span class="badge badge-success">● Aktif</span></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>

        <!-- TAB 3: LAPORAN PENDAPATAN -->
        <?php elseif ($active_tab === 'pendapatan'): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" style="display:flex;gap:12px;align-items:end;flex-wrap:wrap">
                        <input type="hidden" name="tab" value="pendapatan">
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">Bulan</label>
                            <select name="bulan" class="form-control">
                                <?php for ($i=1;$i<=12;$i++): ?>
                                <option value="<?php echo $i; ?>" <?php echo $i==$filter_bulan?'selected':''; ?>><?php echo $nama_bulan[$i]; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">Tahun</label>
                            <select name="tahun" class="form-control">
                                <?php for ($y=2024;$y<=2027;$y++): ?>
                                <option value="<?php echo $y; ?>" <?php echo $y==$filter_tahun?'selected':''; ?>><?php echo $y; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-green"><span class="material-icons">filter_alt</span> Filter Periode</button>
                    </form>
                </div>
            </div>

            <div class="grid-3 mb-3">
                <div class="stat-card" style="border-left:4px solid var(--success)">
                    <div class="stat-label">Total Pendapatan Terverifikasi</div>
                    <div class="stat-value" style="color:var(--primary)">Rp <?php echo number_format($rekap_bulanan['total_pendapatan'],0,',','.'); ?></div>
                    <div class="stat-change"><span class="material-icons" style="font-size:.9rem">verified</span> Periode <?php echo $nama_bulan[$filter_bulan] . ' ' . $filter_tahun; ?></div>
                </div>
                <div class="stat-card" style="border-left:4px solid var(--primary)">
                    <div class="stat-label">Total Reservasi Berhasil</div>
                    <div class="stat-value"><?php echo $rekap_bulanan['dikonfirmasi'] + $rekap_bulanan['selesai']; ?> Transaksi</div>
                    <div class="stat-change"><span class="material-icons" style="font-size:.9rem">check_circle</span> Status Terverifikasi/Selesai</div>
                </div>
                <div class="stat-card" style="border-left:4px solid var(--accent)">
                    <div class="stat-label">Pendapatan Menunggu</div>
                    <div class="stat-value" style="color:var(--accent)"><?php echo $rekap_bulanan['menunggu']; ?> Transaksi</div>
                    <div class="stat-change negative"><span class="material-icons" style="font-size:.9rem">pending</span> Membutuhkan Verifikasi</div>
                </div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID Bayar</th>
                            <th>Tanggal Main</th>
                            <th>Pelanggan</th>
                            <th>Lapangan</th>
                            <th>Metode</th>
                            <th>Jenis Bayar</th>
                            <th>Jumlah Bayar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pendapatan_list)): ?>
                        <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">Belum ada transaksi pendapatan terverifikasi untuk periode ini.</td></tr>
                        <?php else: foreach ($pendapatan_list as $bayar): ?>
                        <tr>
                            <td>#PAY-<?php echo sprintf('%04d', $bayar['id_pembayaran']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($bayar['tanggal_main'])); ?></td>
                            <td><strong><?php echo htmlspecialchars($bayar['nama_pelanggan']); ?></strong></td>
                            <td><?php echo htmlspecialchars($bayar['nama_lapangan']); ?></td>
                            <td><?php echo htmlspecialchars($bayar['metode_pembayaran']); ?></td>
                            <td><span class="badge badge-secondary"><?php echo $bayar['jenis_bayar']; ?></span></td>
                            <td><strong style="color:var(--primary)">Rp <?php echo number_format($bayar['jumlah_bayar'],0,',','.'); ?></strong></td>
                            <td><span class="badge badge-success">Terverifikasi</span></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</div>

<!-- Modal Tambah Lapangan -->
<div class="modal-overlay" id="modal-tambah">
    <div class="modal">
        <h2><span class="material-icons" style="vertical-align:middle;color:var(--primary)">add_circle</span> Tambah Lapangan Baru</h2>
        <form method="POST">
            <input type="hidden" name="action" value="tambah">
            <div class="form-group">
                <label class="form-label">Nama Lapangan</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: Lapangan D" required>
            </div>
            <div class="form-group">
                <label class="form-label">Tipe Lapangan</label>
                <select name="tipe" class="form-control">
                    <option>Sintetis</option>
                    <option>Vinyl Pro</option>
                    <option>Interlock</option>
                    <option>Rumput</option>
                </select>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Harga Siang (per jam)</label>
                    <input type="number" name="harga_siang" class="form-control" placeholder="100000" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Harga Malam (per jam)</label>
                    <input type="number" name="harga_malam" class="form-control" placeholder="150000" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi Lapangan</label>
                <textarea name="deskripsi" class="form-control" placeholder="Fasilitas dan keunggulan lapangan..."></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="this.closest('.modal-overlay').classList.remove('active')">Batal</button>
                <button type="submit" class="btn btn-green">Simpan Lapangan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Lapangan -->
<div class="modal-overlay" id="modal-edit">
    <div class="modal">
        <h2><span class="material-icons" style="vertical-align:middle;color:var(--accent)">edit</span> Edit Lapangan</h2>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit-id">
            <div class="form-group">
                <label class="form-label">Nama Lapangan</label>
                <input type="text" name="nama" id="edit-nama" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Tipe Lapangan</label>
                <select name="tipe" id="edit-tipe" class="form-control">
                    <option>Sintetis</option>
                    <option>Vinyl Pro</option>
                    <option>Interlock</option>
                    <option>Rumput</option>
                </select>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Harga Siang</label>
                    <input type="number" name="harga_siang" id="edit-siang" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Harga Malam</label>
                    <input type="number" name="harga_malam" id="edit-malam" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Status Lapangan</label>
                <select name="status" id="edit-status" class="form-control">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="edit-deskripsi" class="form-control"></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="this.closest('.modal-overlay').classList.remove('active')">Batal</button>
                <button type="submit" class="btn btn-green">Update Lapangan</button>
            </div>
        </form>
    </div>
</div>

<script>
function editLapangan(data) {
    document.getElementById('edit-id').value = data.id_lapangan;
    document.getElementById('edit-nama').value = data.nama_lapangan;
    document.getElementById('edit-tipe').value = data.tipe_lapangan;
    document.getElementById('edit-siang').value = data.harga_per_jam_siang;
    document.getElementById('edit-malam').value = data.harga_per_jam_malam;
    document.getElementById('edit-status').value = data.status_aktif;
    document.getElementById('edit-deskripsi').value = data.deskripsi || '';
    document.getElementById('modal-edit').classList.add('active');
}
</script>
</body>
</html>
