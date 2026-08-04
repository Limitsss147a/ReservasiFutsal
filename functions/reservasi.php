<?php
/**
 * Modul Reservasi - Futsal Jaya
 * Berisi fungsi-fungsi prosedural untuk pengelolaan reservasi
 */

/**
 * Cek ketersediaan jadwal lapangan
 * @param mysqli $koneksi
 * @param int $id_lapangan
 * @param string $tanggal
 * @param string $jam_mulai
 * @param string $jam_selesai
 * @return bool true jika tersedia
 */
function cek_ketersediaan_jadwal($koneksi, $id_lapangan, $tanggal, $jam_mulai, $jam_selesai) {
    $id_lapangan = (int) $id_lapangan;
    $tanggal = mysqli_real_escape_string($koneksi, $tanggal);
    $jam_mulai = mysqli_real_escape_string($koneksi, $jam_mulai);
    $jam_selesai = mysqli_real_escape_string($koneksi, $jam_selesai);
    
    $query = "SELECT id_reservasi FROM reservasi 
              WHERE id_lapangan = $id_lapangan 
              AND tanggal_main = '$tanggal' 
              AND status_reservasi IN ('menunggu', 'dikonfirmasi')
              AND (
                  (jam_mulai < '$jam_selesai' AND jam_selesai > '$jam_mulai')
              )";
    
    $result = mysqli_query($koneksi, $query);
    return mysqli_num_rows($result) === 0;
}

/**
 * Hitung total harga reservasi
 * @param mysqli $koneksi
 * @param int $id_lapangan
 * @param string $jam_mulai
 * @param string $jam_selesai
 * @return float Total harga
 */
function hitung_total_harga($koneksi, $id_lapangan, $jam_mulai, $jam_selesai) {
    $id_lapangan = (int) $id_lapangan;
    $query = "SELECT harga_per_jam_siang, harga_per_jam_malam FROM lapangan WHERE id_lapangan = $id_lapangan";
    $result = mysqli_query($koneksi, $query);
    $lap = mysqli_fetch_assoc($result);
    
    if (!$lap) return 0;
    
    $mulai_hour = (int) date('H', strtotime($jam_mulai));
    $selesai_hour = (int) date('H', strtotime($jam_selesai));
    $total = 0;
    
    // Hitung per jam: siang (06:00-18:00), malam (18:00-24:00)
    for ($h = $mulai_hour; $h < $selesai_hour; $h++) {
        if ($h >= 6 && $h < 18) {
            $total += $lap['harga_per_jam_siang'];
        } else {
            $total += $lap['harga_per_jam_malam'];
        }
    }
    
    return $total;
}

/**
 * Simpan reservasi baru
 * @param mysqli $koneksi
 * @param int $id_pelanggan
 * @param int $id_lapangan
 * @param string $tanggal
 * @param string $jam_mulai
 * @param string $jam_selesai
 * @param float $total_harga
 * @return array ['success' => bool, 'message' => string, 'id' => int|null]
 */
function simpan_reservasi($koneksi, $id_pelanggan, $id_lapangan, $tanggal, $jam_mulai, $jam_selesai, $total_harga) {
    // Validasi ketersediaan jadwal terlebih dahulu
    if (!cek_ketersediaan_jadwal($koneksi, $id_lapangan, $tanggal, $jam_mulai, $jam_selesai)) {
        return ['success' => false, 'message' => 'Jadwal tidak tersedia! Silakan pilih waktu lain.', 'id' => null];
    }
    
    $id_pelanggan = (int) $id_pelanggan;
    $id_lapangan = (int) $id_lapangan;
    $tanggal = mysqli_real_escape_string($koneksi, $tanggal);
    $jam_mulai = mysqli_real_escape_string($koneksi, $jam_mulai);
    $jam_selesai = mysqli_real_escape_string($koneksi, $jam_selesai);
    $total_harga = (float) $total_harga;
    
    $query = "INSERT INTO reservasi (id_pelanggan, id_lapangan, tanggal_main, jam_mulai, jam_selesai, total_harga) 
              VALUES ($id_pelanggan, $id_lapangan, '$tanggal', '$jam_mulai', '$jam_selesai', $total_harga)";
    
    if (mysqli_query($koneksi, $query)) {
        $id_reservasi = mysqli_insert_id($koneksi);
        return ['success' => true, 'message' => 'Reservasi berhasil dibuat!', 'id' => $id_reservasi];
    }
    return ['success' => false, 'message' => 'Gagal membuat reservasi. Silakan coba lagi.', 'id' => null];
}

/**
 * Ambil semua reservasi pelanggan
 * @param mysqli $koneksi
 * @param int $id_pelanggan
 * @return array
 */
function get_reservasi_pelanggan($koneksi, $id_pelanggan) {
    $id_pelanggan = (int) $id_pelanggan;
    $query = "SELECT r.*, l.nama_lapangan, l.tipe_lapangan,
              p.jumlah_bayar, p.status_pembayaran, p.metode_pembayaran
              FROM reservasi r 
              JOIN lapangan l ON r.id_lapangan = l.id_lapangan 
              LEFT JOIN pembayaran p ON r.id_reservasi = p.id_reservasi
              WHERE r.id_pelanggan = $id_pelanggan 
              ORDER BY r.created_at DESC";
    $result = mysqli_query($koneksi, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

/**
 * Ambil semua reservasi (untuk admin)
 * @param mysqli $koneksi
 * @param string $status_filter
 * @return array
 */
function get_semua_reservasi($koneksi, $status_filter = '') {
    $where = '';
    if (!empty($status_filter) && $status_filter !== 'semua') {
        $status_filter = mysqli_real_escape_string($koneksi, $status_filter);
        $where = "WHERE r.status_reservasi = '$status_filter'";
    }
    
    $query = "SELECT r.*, l.nama_lapangan, l.tipe_lapangan, 
              pl.nama as nama_pelanggan, pl.no_hp, pl.email,
              p.jumlah_bayar, p.status_pembayaran, p.metode_pembayaran, p.bukti_transfer
              FROM reservasi r 
              JOIN lapangan l ON r.id_lapangan = l.id_lapangan 
              JOIN pelanggan pl ON r.id_pelanggan = pl.id_pelanggan
              LEFT JOIN pembayaran p ON r.id_reservasi = p.id_reservasi
              $where
              ORDER BY r.created_at DESC";
    $result = mysqli_query($koneksi, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

/**
 * Konfirmasi pembayaran oleh admin
 * @param mysqli $koneksi
 * @param int $id_reservasi
 * @param int $id_admin
 * @param string $status ('dikonfirmasi' atau 'dibatalkan')
 * @return bool
 */
function konfirmasi_pembayaran($koneksi, $id_reservasi, $id_admin, $status) {
    $id_reservasi = (int) $id_reservasi;
    $id_admin = (int) $id_admin;
    $status = mysqli_real_escape_string($koneksi, $status);
    
    // Update status reservasi
    $q1 = "UPDATE reservasi SET status_reservasi = '$status', id_admin = $id_admin WHERE id_reservasi = $id_reservasi";
    mysqli_query($koneksi, $q1);
    
    // Update status pembayaran
    $status_bayar = ($status === 'dikonfirmasi') ? 'terverifikasi' : 'ditolak';
    $q2 = "UPDATE pembayaran SET status_pembayaran = '$status_bayar' WHERE id_reservasi = $id_reservasi";
    mysqli_query($koneksi, $q2);
    
    return true;
}

/**
 * Ambil detail satu reservasi
 * @param mysqli $koneksi
 * @param int $id_reservasi
 * @return array|null
 */
function get_detail_reservasi($koneksi, $id_reservasi) {
    $id_reservasi = (int) $id_reservasi;
    $query = "SELECT r.*, l.nama_lapangan, l.tipe_lapangan, l.harga_per_jam_siang, l.harga_per_jam_malam,
              pl.nama as nama_pelanggan, pl.no_hp, pl.email,
              p.id_pembayaran, p.jumlah_bayar, p.status_pembayaran, p.metode_pembayaran, p.jenis_bayar, p.bukti_transfer, p.waktu_bayar
              FROM reservasi r 
              JOIN lapangan l ON r.id_lapangan = l.id_lapangan 
              JOIN pelanggan pl ON r.id_pelanggan = pl.id_pelanggan
              LEFT JOIN pembayaran p ON r.id_reservasi = p.id_reservasi
              WHERE r.id_reservasi = $id_reservasi";
    $result = mysqli_query($koneksi, $query);
    return mysqli_fetch_assoc($result);
}
