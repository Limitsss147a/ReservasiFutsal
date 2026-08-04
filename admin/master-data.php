<?php
session_start();
require_once '../config/database.php';
require_once '../functions/auth.php';
require_once '../functions/lapangan.php';
if (!is_admin_login()) { header("Location: login.php"); exit; }

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'tambah') {
        tambah_lapangan($koneksi, $_POST['nama'], $_POST['tipe'], $_POST['harga_siang'], $_POST['harga_malam'], $_POST['deskripsi'] ?? '');
    } elseif ($action === 'edit') {
        edit_lapangan($koneksi, $_POST['id'], $_POST['nama'], $_POST['tipe'], $_POST['harga_siang'], $_POST['harga_malam'], $_POST['status'], $_POST['deskripsi'] ?? '');
    } elseif ($action === 'hapus') {
        hapus_lapangan($koneksi, $_POST['id']);
    }
    header("Location: master-data.php"); exit;
}

$lapangan_list = get_semua_lapangan($koneksi);
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Master Data - Futsal Jaya</title><link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons"></head><body>
<div class="admin-layout">
<aside class="sidebar"><div class="sidebar-brand"><span class="material-icons" style="font-size:1.75rem">sports_soccer</span><div><h2>Admin Panel</h2><small>Venue Manager</small></div></div>
<nav class="sidebar-nav">
<a href="dashboard.php"><span class="material-icons">dashboard</span>Dashboard</a>
<a href="reservasi.php"><span class="material-icons">calendar_month</span>Manajemen Reservasi</a>
<a href="master-data.php" class="active"><span class="material-icons">database</span>Manajemen Master Data</a>
<a href="laporan.php"><span class="material-icons">analytics</span>Laporan</a>
</nav>
<div class="sidebar-footer"><a href="../proses/logout.php" style="display:flex;align-items:center;gap:8px;padding:12px 16px"><span class="material-icons">logout</span>Keluar</a></div></aside>

<main class="admin-main">
<div class="admin-header"><h1>Manajemen Master Data</h1>
<button class="btn btn-green" onclick="document.getElementById('modal-tambah').classList.add('active')" id="btn-tambah-lapangan">
<span class="material-icons">add</span> Tambah Lapangan</button></div>

<div class="table-wrap"><table class="data-table">
<thead><tr><th>ID</th><th>Nama Lapangan</th><th>Tipe</th><th>Harga Siang</th><th>Harga Malam</th><th>Status</th><th>Aksi</th></tr></thead>
<tbody>
<?php foreach ($lapangan_list as $l): ?>
<tr>
<td><?php echo $l['id_lapangan']; ?></td>
<td><strong><?php echo htmlspecialchars($l['nama_lapangan']); ?></strong></td>
<td><?php echo htmlspecialchars($l['tipe_lapangan']); ?></td>
<td>Rp <?php echo number_format($l['harga_per_jam_siang'],0,',','.'); ?></td>
<td>Rp <?php echo number_format($l['harga_per_jam_malam'],0,',','.'); ?></td>
<td><span class="badge badge-<?php echo $l['status_aktif']==='aktif'?'success':'danger'; ?>"><?php echo $l['status_aktif']; ?></span></td>
<td style="display:flex;gap:8px">
<button class="btn btn-outline btn-sm" onclick="editLapangan(<?php echo htmlspecialchars(json_encode($l)); ?>)"><span class="material-icons" style="font-size:.85rem">edit</span></button>
<form method="POST" style="display:inline" onsubmit="return confirm('Hapus lapangan ini?')">
<input type="hidden" name="action" value="hapus"><input type="hidden" name="id" value="<?php echo $l['id_lapangan']; ?>">
<button type="submit" class="btn btn-danger btn-sm"><span class="material-icons" style="font-size:.85rem">delete</span></button></form>
</td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
</main></div>

<!-- Modal Tambah -->
<div class="modal-overlay" id="modal-tambah"><div class="modal">
<h2><span class="material-icons" style="vertical-align:middle;color:var(--primary)">add_circle</span> Tambah Lapangan Baru</h2>
<form method="POST"><input type="hidden" name="action" value="tambah">
<div class="form-group"><label class="form-label">Nama Lapangan</label><input type="text" name="nama" class="form-control" required></div>
<div class="form-group"><label class="form-label">Tipe Lapangan</label>
<select name="tipe" class="form-control"><option>Sintetis</option><option>Vinyl Pro</option><option>Interlock</option><option>Rumput</option></select></div>
<div class="grid-2"><div class="form-group"><label class="form-label">Harga Siang (per jam)</label><input type="number" name="harga_siang" class="form-control" required></div>
<div class="form-group"><label class="form-label">Harga Malam (per jam)</label><input type="number" name="harga_malam" class="form-control" required></div></div>
<div class="form-group"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control"></textarea></div>
<div class="modal-actions"><button type="button" class="btn btn-outline" onclick="this.closest('.modal-overlay').classList.remove('active')">Batal</button>
<button type="submit" class="btn btn-green">Simpan</button></div></form></div></div>

<!-- Modal Edit -->
<div class="modal-overlay" id="modal-edit"><div class="modal">
<h2><span class="material-icons" style="vertical-align:middle;color:var(--accent)">edit</span> Edit Lapangan</h2>
<form method="POST"><input type="hidden" name="action" value="edit"><input type="hidden" name="id" id="edit-id">
<div class="form-group"><label class="form-label">Nama Lapangan</label><input type="text" name="nama" id="edit-nama" class="form-control" required></div>
<div class="form-group"><label class="form-label">Tipe Lapangan</label>
<select name="tipe" id="edit-tipe" class="form-control"><option>Sintetis</option><option>Vinyl Pro</option><option>Interlock</option><option>Rumput</option></select></div>
<div class="grid-2"><div class="form-group"><label class="form-label">Harga Siang</label><input type="number" name="harga_siang" id="edit-siang" class="form-control" required></div>
<div class="form-group"><label class="form-label">Harga Malam</label><input type="number" name="harga_malam" id="edit-malam" class="form-control" required></div></div>
<div class="form-group"><label class="form-label">Status</label><select name="status" id="edit-status" class="form-control"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select></div>
<div class="form-group"><label class="form-label">Deskripsi</label><textarea name="deskripsi" id="edit-deskripsi" class="form-control"></textarea></div>
<div class="modal-actions"><button type="button" class="btn btn-outline" onclick="this.closest('.modal-overlay').classList.remove('active')">Batal</button>
<button type="submit" class="btn btn-green">Update</button></div></form></div></div>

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
</body></html>
