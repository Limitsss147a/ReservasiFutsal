<?php
/**
 * Sidebar Navigation Reusable Partial for Admin Panel
 */
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="avatar-circle">
            <span class="material-icons">account_circle</span>
        </div>
        <div>
            <h2>Admin Panel</h2>
            <small>Venue Manager</small>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="<?php echo $current_page === 'dashboard' ? 'active' : ''; ?>">
            <span class="material-icons">dashboard</span>
            <span>Dashboard</span>
        </a>
        <a href="reservasi.php" class="<?php echo $current_page === 'reservasi' ? 'active' : ''; ?>">
            <span class="material-icons">calendar_month</span>
            <span>Manajemen Reservasi</span>
        </a>
        <a href="master-data.php" class="<?php echo $current_page === 'master-data' ? 'active' : ''; ?>">
            <span class="material-icons">database</span>
            <span>Manajemen Master Data</span>
        </a>
        <a href="laporan.php" class="<?php echo $current_page === 'laporan' ? 'active' : ''; ?>">
            <span class="material-icons">analytics</span>
            <span>Laporan</span>
        </a>
    </nav>

    <a href="../jadwal.php" class="btn-sidebar-action">
        <span class="material-icons">add</span>
        <span>Tambah Reservasi</span>
    </a>

    <div class="sidebar-footer">
        <a href="pengaturan.php" class="<?php echo $current_page === 'pengaturan' ? 'active' : ''; ?>">
            <span class="material-icons">settings</span>
            <span>Pengaturan</span>
        </a>
        <a href="../proses/logout.php">
            <span class="material-icons">logout</span>
            <span>Keluar</span>
        </a>
    </div>
</aside>
