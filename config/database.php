<?php
/**
 * Konfigurasi Database - Futsal Jaya
 * Koneksi ke MySQL menggunakan paradigma prosedural
 */

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'futsal_jaya';

// Membuat koneksi database
$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset ke utf8mb4
mysqli_set_charset($koneksi, "utf8mb4");
