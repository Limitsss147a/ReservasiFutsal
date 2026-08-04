<?php
session_start();
require_once '../config/database.php';
require_once '../functions/auth.php';
require_once '../functions/reservasi.php';
if (!is_admin_login()) { header("Location: login.php"); exit; }

$action = $_POST['action'] ?? '';
$id = (int) ($_POST['id'] ?? 0);
$redirect = $_POST['redirect'] ?? 'dashboard';

if ($action === 'konfirmasi' && $id > 0) {
    konfirmasi_pembayaran($koneksi, $id, $_SESSION['admin_id'], 'dikonfirmasi');
} elseif ($action === 'tolak' && $id > 0) {
    konfirmasi_pembayaran($koneksi, $id, $_SESSION['admin_id'], 'dibatalkan');
}

header("Location: $redirect.php");
exit;
