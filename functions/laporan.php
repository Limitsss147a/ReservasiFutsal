<?php
/**
 * Modul Laporan - Futsal Jaya
 * Berisi fungsi-fungsi prosedural untuk rekapitulasi data
 */

/**
 * Rekap data transaksi harian
 * @param mysqli $koneksi
 * @param string $tanggal format Y-m-d
 * @return array
 */
function rekap_transaksi_harian($koneksi, $tanggal) {
    $tanggal = mysqli_real_escape_string($koneksi, $tanggal);
    
    $query = "SELECT 
              COUNT(r.id_reservasi) as total_booking,
              COALESCE(SUM(CASE WHEN p.status_pembayaran = 'terverifikasi' THEN p.jumlah_bayar ELSE 0 END), 0) as total_pendapatan,
              SUM(CASE WHEN r.status_reservasi = 'menunggu' THEN 1 ELSE 0 END) as menunggu,
              SUM(CASE WHEN r.status_reservasi = 'dikonfirmasi' THEN 1 ELSE 0 END) as dikonfirmasi,
              SUM(CASE WHEN r.status_reservasi = 'dibatalkan' THEN 1 ELSE 0 END) as dibatalkan
              FROM reservasi r
              LEFT JOIN pembayaran p ON r.id_reservasi = p.id_reservasi
              WHERE DATE(r.created_at) = '$tanggal'";
    $result = mysqli_query($koneksi, $query);
    return mysqli_fetch_assoc($result);
}

/**
 * Rekap data transaksi bulanan
 * @param mysqli $koneksi
 * @param int $bulan
 * @param int $tahun
 * @return array
 */
function rekap_transaksi_bulanan($koneksi, $bulan, $tahun) {
    $bulan = (int) $bulan;
    $tahun = (int) $tahun;
    
    $query = "SELECT 
              COUNT(r.id_reservasi) as total_booking,
              COALESCE(SUM(CASE WHEN p.status_pembayaran = 'terverifikasi' THEN p.jumlah_bayar ELSE 0 END), 0) as total_pendapatan,
              SUM(CASE WHEN r.status_reservasi = 'menunggu' THEN 1 ELSE 0 END) as menunggu,
              SUM(CASE WHEN r.status_reservasi = 'dikonfirmasi' THEN 1 ELSE 0 END) as dikonfirmasi,
              SUM(CASE WHEN r.status_reservasi = 'dibatalkan' THEN 1 ELSE 0 END) as dibatalkan,
              SUM(CASE WHEN r.status_reservasi = 'selesai' THEN 1 ELSE 0 END) as selesai
              FROM reservasi r
              LEFT JOIN pembayaran p ON r.id_reservasi = p.id_reservasi
              WHERE MONTH(r.created_at) = $bulan AND YEAR(r.created_at) = $tahun";
    $result = mysqli_query($koneksi, $query);
    return mysqli_fetch_assoc($result);
}

/**
 * Statistik dashboard admin
 * @param mysqli $koneksi
 * @return array
 */
function get_statistik_dashboard($koneksi) {
    $today = date('Y-m-d');
    
    // Total booking hari ini
    $q1 = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM reservasi WHERE tanggal_main = '$today'");
    $booking_hari_ini = mysqli_fetch_assoc($q1)['total'];
    
    // Pendapatan hari ini
    $q2 = mysqli_query($koneksi, "SELECT COALESCE(SUM(p.jumlah_bayar), 0) as total FROM pembayaran p 
           JOIN reservasi r ON p.id_reservasi = r.id_reservasi 
           WHERE r.tanggal_main = '$today' AND p.status_pembayaran = 'terverifikasi'");
    $pendapatan_hari_ini = mysqli_fetch_assoc($q2)['total'];
    
    // Menunggu verifikasi
    $q3 = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM reservasi WHERE status_reservasi = 'menunggu'");
    $menunggu = mysqli_fetch_assoc($q3)['total'];
    
    // Lapangan terpakai hari ini
    $q4 = mysqli_query($koneksi, "SELECT COUNT(DISTINCT id_lapangan) as total FROM reservasi 
           WHERE tanggal_main = '$today' AND status_reservasi IN ('menunggu', 'dikonfirmasi')");
    $lap_terpakai = mysqli_fetch_assoc($q4)['total'];
    
    // Total lapangan aktif
    $q5 = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM lapangan WHERE status_aktif = 'aktif'");
    $total_lapangan = mysqli_fetch_assoc($q5)['total'];
    
    return [
        'booking_hari_ini' => $booking_hari_ini,
        'pendapatan_hari_ini' => $pendapatan_hari_ini,
        'menunggu_verifikasi' => $menunggu,
        'lapangan_terpakai' => $lap_terpakai,
        'total_lapangan' => $total_lapangan
    ];
}

/**
 * Data grafik penggunaan per jam
 * @param mysqli $koneksi
 * @param string $tanggal
 * @return array
 */
function get_penggunaan_per_jam($koneksi, $tanggal) {
    $tanggal = mysqli_real_escape_string($koneksi, $tanggal);
    $data = [];
    
    for ($h = 6; $h <= 23; $h++) {
        $jam = sprintf('%02d:00:00', $h);
        $jam_akhir = sprintf('%02d:00:00', $h + 1);
        
        $query = "SELECT COUNT(*) as total FROM reservasi 
                  WHERE tanggal_main = '$tanggal' 
                  AND status_reservasi IN ('menunggu', 'dikonfirmasi')
                  AND jam_mulai <= '$jam' AND jam_selesai > '$jam'";
        $result = mysqli_query($koneksi, $query);
        $row = mysqli_fetch_assoc($result);
        $data[] = [
            'jam' => sprintf('%02d:00', $h),
            'total' => (int) $row['total']
        ];
    }
    
    return $data;
}

/**
 * Mendapatkan daftar pelanggan beserta total reservasi
 * @param mysqli $koneksi
 * @param string $search
 * @return array
 */
function get_semua_pelanggan_dengan_stats($koneksi, $search = '') {
    $search = mysqli_real_escape_string($koneksi, trim($search));
    $where = '';
    if ($search !== '') {
        $where = "WHERE p.nama LIKE '%$search%' OR p.email LIKE '%$search%' OR p.no_hp LIKE '%$search%'";
    }
    
    $query = "SELECT p.*, COUNT(r.id_reservasi) as total_reservasi 
              FROM pelanggan p 
              LEFT JOIN reservasi r ON p.id_pelanggan = r.id_pelanggan 
              $where 
              GROUP BY p.id_pelanggan 
              ORDER BY p.id_pelanggan DESC";
    $result = mysqli_query($koneksi, $query);
    $data = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }
    return $data;
}

/**
 * Mendapatkan rincian laporan pendapatan terverifikasi
 * @param mysqli $koneksi
 * @param int|null $bulan
 * @param int|null $tahun
 * @return array
 */
function get_detail_laporan_pendapatan($koneksi, $bulan = null, $tahun = null) {
    $where = "WHERE p.status_pembayaran = 'terverifikasi'";
    if ($bulan && $tahun) {
        $bulan = (int)$bulan;
        $tahun = (int)$tahun;
        $where .= " AND MONTH(r.tanggal_main) = $bulan AND YEAR(r.tanggal_main) = $tahun";
    }
    
    $query = "SELECT p.*, r.tanggal_main, r.jam_mulai, r.jam_selesai, r.total_harga, r.status_reservasi, l.nama_lapangan, l.tipe_lapangan, pel.nama as nama_pelanggan 
              FROM pembayaran p 
              JOIN reservasi r ON p.id_reservasi = r.id_reservasi 
              JOIN lapangan l ON r.id_lapangan = l.id_lapangan 
              JOIN pelanggan pel ON r.id_pelanggan = pel.id_pelanggan 
              $where 
              ORDER BY p.waktu_bayar DESC";
    $result = mysqli_query($koneksi, $query);
    $data = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }
    return $data;
}

