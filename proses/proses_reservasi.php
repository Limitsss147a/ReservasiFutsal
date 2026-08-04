<?php
/**
 * FUTSAL JAYA - Proses Reservasi
 */
session_start();
require_once '../config/database.php';
require_once '../functions/auth.php';
require_once '../functions/reservasi.php';

if (!is_pelanggan_login()) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pelanggan = $_SESSION['user_id'];
    $id_lapangan = (int) ($_POST['id_lapangan'] ?? 0);
    $tanggal = $_POST['tanggal'] ?? '';
    $jam_mulai = $_POST['jam_mulai'] ?? '';
    $jam_selesai = $_POST['jam_selesai'] ?? '';
    $total_harga = (float) ($_POST['total_harga'] ?? 0);

    if ($id_lapangan && $tanggal && $jam_mulai && $jam_selesai && $total_harga > 0) {
        $result = simpan_reservasi($koneksi, $id_pelanggan, $id_lapangan, $tanggal, $jam_mulai, $jam_selesai, $total_harga);
        if ($result['success']) {
            header("Location: ../pembayaran.php?id=" . $result['id']);
            exit;
        } else {
            $_SESSION['flash_error'] = $result['message'];
            header("Location: ../jadwal.php?lap=$id_lapangan&date=$tanggal");
            exit;
        }
    }
}
header("Location: ../jadwal.php");
exit;
