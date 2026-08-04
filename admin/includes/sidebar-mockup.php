<?php
/**
 * Sidebar Navigation Reusable Partial for Admin Panel (Mockup UI)
 */
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<aside class="sidebar-mockup" id="sidebar">
    <div class="sidebar-brand-mockup">
        <div class="avatar-circle-mockup"></div>
        <h2>Admin Panel</h2>
    </div>
    
    <nav class="sidebar-nav-mockup">
        <a href="dashboard.php" class="<?php echo $current_page === 'dashboard' ? 'active' : ''; ?>">
            Dashboard
        </a>
        <a href="reservasi.php" class="<?php echo $current_page === 'reservasi' ? 'active' : ''; ?>">
            Manajemen Reservasi
        </a>
        <a href="master-data.php" class="<?php echo $current_page === 'master-data' ? 'active' : ''; ?>">
            Manajemen Master Data
        </a>
        <a href="laporan.php" class="<?php echo $current_page === 'laporan' ? 'active' : ''; ?>">
            Laporan
        </a>
    </nav>

    <div class="sidebar-footer-mockup">
        <a href="pengaturan.php" class="<?php echo $current_page === 'pengaturan' ? 'active' : ''; ?>">
            Pengaturan
        </a>
        <a href="../proses/logout.php">
            Keluar
        </a>
    </div>
</aside>
