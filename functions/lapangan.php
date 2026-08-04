<?php
/**
 * Modul Lapangan - Futsal Jaya
 * Berisi fungsi-fungsi prosedural untuk pengelolaan data lapangan
 */

/**
 * Ambil semua data lapangan
 * @param mysqli $koneksi
 * @param bool $aktif_saja Jika true, hanya tampilkan yang aktif
 * @return array
 */
function get_semua_lapangan($koneksi, $aktif_saja = false) {
    $where = $aktif_saja ? "WHERE status_aktif = 'aktif'" : "";
    $query = "SELECT * FROM lapangan $where ORDER BY id_lapangan ASC";
    $result = mysqli_query($koneksi, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

/**
 * Ambil detail satu lapangan
 * @param mysqli $koneksi
 * @param int $id_lapangan
 * @return array|null
 */
function get_lapangan_by_id($koneksi, $id_lapangan) {
    $id_lapangan = (int) $id_lapangan;
    $query = "SELECT * FROM lapangan WHERE id_lapangan = $id_lapangan LIMIT 1";
    $result = mysqli_query($koneksi, $query);
    return mysqli_fetch_assoc($result);
}

/**
 * Tambah lapangan baru
 * @param mysqli $koneksi
 * @param string $nama
 * @param string $tipe
 * @param float $harga_siang
 * @param float $harga_malam
 * @param string $deskripsi
 * @return bool
 */
function tambah_lapangan($koneksi, $nama, $tipe, $harga_siang, $harga_malam, $deskripsi) {
    $nama = mysqli_real_escape_string($koneksi, trim($nama));
    $tipe = mysqli_real_escape_string($koneksi, trim($tipe));
    $harga_siang = (float) $harga_siang;
    $harga_malam = (float) $harga_malam;
    $deskripsi = mysqli_real_escape_string($koneksi, trim($deskripsi));
    
    $query = "INSERT INTO lapangan (nama_lapangan, tipe_lapangan, harga_per_jam_siang, harga_per_jam_malam, deskripsi) 
              VALUES ('$nama', '$tipe', $harga_siang, $harga_malam, '$deskripsi')";
    return mysqli_query($koneksi, $query);
}

/**
 * Edit data lapangan
 * @param mysqli $koneksi
 * @param int $id
 * @param string $nama
 * @param string $tipe
 * @param float $harga_siang
 * @param float $harga_malam
 * @param string $status
 * @param string $deskripsi
 * @return bool
 */
function edit_lapangan($koneksi, $id, $nama, $tipe, $harga_siang, $harga_malam, $status, $deskripsi) {
    $id = (int) $id;
    $nama = mysqli_real_escape_string($koneksi, trim($nama));
    $tipe = mysqli_real_escape_string($koneksi, trim($tipe));
    $harga_siang = (float) $harga_siang;
    $harga_malam = (float) $harga_malam;
    $status = mysqli_real_escape_string($koneksi, $status);
    $deskripsi = mysqli_real_escape_string($koneksi, trim($deskripsi));
    
    $query = "UPDATE lapangan SET 
              nama_lapangan = '$nama', 
              tipe_lapangan = '$tipe',
              harga_per_jam_siang = $harga_siang, 
              harga_per_jam_malam = $harga_malam, 
              status_aktif = '$status',
              deskripsi = '$deskripsi'
              WHERE id_lapangan = $id";
    return mysqli_query($koneksi, $query);
}

/**
 * Hapus lapangan
 * @param mysqli $koneksi
 * @param int $id
 * @return bool
 */
function hapus_lapangan($koneksi, $id) {
    $id = (int) $id;
    $query = "DELETE FROM lapangan WHERE id_lapangan = $id";
    return mysqli_query($koneksi, $query);
}

/**
 * Ambil jadwal yang sudah dipesan untuk suatu lapangan pada tanggal tertentu
 * @param mysqli $koneksi
 * @param int $id_lapangan
 * @param string $tanggal
 * @return array
 */
function get_jadwal_terpakai($koneksi, $id_lapangan, $tanggal) {
    $id_lapangan = (int) $id_lapangan;
    $tanggal = mysqli_real_escape_string($koneksi, $tanggal);
    
    $query = "SELECT jam_mulai, jam_selesai, status_reservasi 
              FROM reservasi 
              WHERE id_lapangan = $id_lapangan 
              AND tanggal_main = '$tanggal' 
              AND status_reservasi IN ('menunggu', 'dikonfirmasi')
              ORDER BY jam_mulai ASC";
    $result = mysqli_query($koneksi, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}
