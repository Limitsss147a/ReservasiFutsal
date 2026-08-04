<?php
/**
 * Sidebar Navigation Reusable Partial for Admin Panel (Colored UI)
 */
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<aside class="sidebar-mockup" id="sidebar">
    <div class="sidebar-brand-mockup">
        <img src="https://ui-avatars.com/api/?name=Admin&background=0D8B41&color=fff" alt="Admin" class="avatar-circle-mockup">
        <div>
            <h2>Admin Panel</h2>
            <small>Venue Manager</small>
        </div>
    </div>
    
    <nav class="sidebar-nav-mockup">
        <a href="dashboard.php" class="<?php echo $current_page === 'dashboard' ? 'active' : ''; ?>">
            <span class="material-icons">dashboard</span>
            <span>Dashboard</span>
        </a>
        <a href="reservasi.php" class="<?php echo $current_page === 'reservasi' ? 'active' : ''; ?>">
            <span class="material-icons">calendar_month</span>
            <span>Manajemen Reservasi</span>
        </a>
        <a href="master-data.php" class="<?php echo $current_page === 'master-data' ? 'active' : ''; ?>">
            <span class="material-icons">inventory_2</span>
            <span>Manajemen Master Data</span>
        </a>
        <a href="laporan.php" class="<?php echo $current_page === 'laporan' ? 'active' : ''; ?>">
            <span class="material-icons">bar_chart</span>
            <span>Laporan</span>
        </a>
    </nav>

    <div class="sidebar-footer-mockup">
        <a href="../jadwal.php" class="btn-sidebar-add">
            <span class="material-icons">add</span>
            <span>Tambah Reservasi</span>
        </a>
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
