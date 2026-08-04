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
    <title>Master Data - Admin</title><link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body>
<div class="admin-layout">
    <?php require_once 'includes/sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-header">
            <h1>Manajemen Data</h1>
            <p>Kelola pengaturan lapangan, pelanggan, dan laporan finansial Futsal Jaya.</p>
        </div>

        <!-- Sub Tabs Navigation (Exact to Mockup Image 2) -->
        <div class="sub-tabs-nav">
            <a href="?tab=lapangan" class="sub-tab-item <?php echo $active_tab === 'lapangan' ? 'active' : ''; ?>">
                Pengaturan Lapangan
            </a>
            <a href="?tab=pelanggan" class="sub-tab-item <?php echo $active_tab === 'pelanggan' ? 'active' : ''; ?>">
                Data Pelanggan
            </a>
            <a href="?tab=pendapatan" class="sub-tab-item <?php echo $active_tab === 'pendapatan' ? 'active' : ''; ?>">
                Laporan Pendapatan
            </a>
        </div>

        <!-- TAB 1: PENGATURAN LAPANGAN (Exact Layout Image 2) -->
        <?php if ($active_tab === 'lapangan'): ?>
            <div class="card">
                <div class="card-header">
                    <h3>Daftar Lapangan</h3>
                    <button class="btn btn-outline btn-sm" onclick="document.getElementById('modal-tambah').classList.add('active')" id="btn-tambah-lapangan" style="font-weight:600">
                        + Tambah
                    </button>
                </div>

                <div class="table-wrap" style="border:none">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>NAMA LAPANGAN</th>
                                <th>JENIS</th>
                                <th>HARGA SIANG (RP)</th>
                                <th>HARGA MALAM (RP)</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lapangan_list as $l): ?>
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:12px">
                                        <span class="material-icons" style="color:#64748B;font-size:1.4rem">radio_button_unchecked</span>
                                        <strong><?php echo htmlspecialchars($l['nama_lapangan']); ?> (<?php echo htmlspecialchars($l['tipe_lapangan']); ?>)</strong>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($l['tipe_lapangan']); ?> Standar</td>
                                <td>Rp <?php echo number_format($l['harga_per_jam_siang'],0,',','.'); ?> / jam</td>
                                <td>Rp <?php echo number_format($l['harga_per_jam_malam'],0,',','.'); ?> / jam</td>
                                <td>
                                    <?php if ($l['status_aktif'] === 'aktif'): ?>
                                        <span style="color:#16A34A;font-weight:600">● Aktif</span>
                                    <?php else: ?>
                                        <span style="color:#DC2626;font-weight:600">● Maintenance</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-outline btn-sm" onclick="editLapangan(<?php echo htmlspecialchars(json_encode($l)); ?>)" style="padding:4px 10px;font-size:.8rem">[Edit]</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <!-- TAB 2: DATA PELANGGAN -->
        <?php elseif ($active_tab === 'pelanggan'): ?>
            <div class="card">
                <div class="card-header">
                    <h3>Data Pelanggan</h3>
                    <form method="GET" action="" style="display:flex;gap:8px;margin:0">
                        <input type="hidden" name="tab" value="pelanggan">
                        <input type="text" name="q" class="form-control" placeholder="Cari member..." value="<?php echo htmlspecialchars($search_pelanggan); ?>" style="width:240px;padding:8px 12px;font-size:.85rem" id="search-member">
                        <button type="submit" class="btn btn-green btn-sm"><span class="material-icons" style="font-size:1rem">search</span></button>
                    </form>
                </div>

                <div class="table-wrap" style="border:none">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID PELANGGAN</th>
                                <th>NAMA PELANGGAN</th>
                                <th>EMAIL</th>
                                <th>NO. TELEPON</th>
                                <th>TOTAL RESERVASI</th>
                                <th>STATUS</th>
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
                                <td><span style="color:#16A34A;font-weight:600">● Aktif</span></td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <!-- TAB 3: LAPORAN PENDAPATAN -->
        <?php elseif ($active_tab === 'pendapatan'): ?>
            <div class="card">
                <div class="card-header">
                    <h3>Laporan Pendapatan</h3>
                    <form method="GET" style="display:flex;gap:8px;align-items:center;margin:0">
                        <input type="hidden" name="tab" value="pendapatan">
                        <select name="bulan" class="form-control" style="padding:6px 12px;font-size:.85rem;width:auto">
                            <?php for ($i=1;$i<=12;$i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo $i==$filter_bulan?'selected':''; ?>><?php echo $nama_bulan[$i]; ?></option>
                            <?php endfor; ?>
                        </select>
                        <select name="tahun" class="form-control" style="padding:6px 12px;font-size:.85rem;width:auto">
                            <?php for ($y=2024;$y<=2027;$y++): ?>
                            <option value="<?php echo $y; ?>" <?php echo $y==$filter_tahun?'selected':''; ?>><?php echo $y; ?></option>
                            <?php endfor; ?>
                        </select>
                        <button type="submit" class="btn btn-green btn-sm">Filter</button>
                    </form>
                </div>

                <div class="grid-3 mb-3" style="padding: 24px 24px 0 24px;">
                    <div class="stat-card" style="border-left:4px solid #10B981; background:#F0FDF4;">
                        <div class="stat-label">Total Pendapatan Terverifikasi</div>
                        <div class="stat-value" style="color:#059669">Rp <?php echo number_format($rekap_bulanan['total_pendapatan'],0,',','.'); ?></div>
                        <div class="stat-change" style="color:#059669"><span class="material-icons" style="font-size:.9rem">verified</span> Periode <?php echo $nama_bulan[$filter_bulan] . ' ' . $filter_tahun; ?></div>
                    </div>
                    <div class="stat-card" style="border-left:4px solid #3B82F6; background:#EFF6FF;">
                        <div class="stat-label">Total Reservasi Berhasil</div>
                        <div class="stat-value" style="color:#1D4ED8"><?php echo $rekap_bulanan['dikonfirmasi'] + $rekap_bulanan['selesai']; ?> Transaksi</div>
                        <div class="stat-change" style="color:#2563EB"><span class="material-icons" style="font-size:.9rem">check_circle</span> Status Terverifikasi/Selesai</div>
                    </div>
                    <div class="stat-card" style="border-left:4px solid #F59E0B; background:#FFFBEB;">
                        <div class="stat-label">Pendapatan Menunggu</div>
                        <div class="stat-value" style="color:#D97706"><?php echo $rekap_bulanan['menunggu']; ?> Transaksi</div>
                        <div class="stat-change negative" style="color:#D97706"><span class="material-icons" style="font-size:.9rem">pending</span> Membutuhkan Verifikasi</div>
                    </div>
                </div>

                <div class="table-wrap" style="border:none">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID BAYAR</th>
                                <th>TANGGAL MAIN</th>
                                <th>PELANGGAN</th>
                                <th>LAPANGAN</th>
                                <th>METODE</th>
                                <th>JUMLAH BAYAR</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pendapatan_list)): ?>
                            <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">Belum ada transaksi pendapatan terverifikasi untuk periode ini.</td></tr>
                            <?php else: foreach ($pendapatan_list as $bayar): ?>
                            <tr>
                                <td>#PAY-<?php echo sprintf('%04d', $bayar['id_pembayaran']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($bayar['tanggal_main'])); ?></td>
                                <td><strong><?php echo htmlspecialchars($bayar['nama_pelanggan']); ?></strong></td>
                                <td><?php echo htmlspecialchars($bayar['nama_lapangan']); ?></td>
                                <td><?php echo htmlspecialchars($bayar['metode_pembayaran']); ?></td>
                                <td><strong style="color:var(--primary)">Rp <?php echo number_format($bayar['jumlah_bayar'],0,',','.'); ?></strong></td>
                                <td><span style="color:#16A34A;font-weight:600">● Terverifikasi</span></td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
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
