<?php
/**
 * Konfigurasi Database - Futsal Jaya
 * Koneksi ke MySQL menggunakan paradigma prosedural
 */

$db_host = getenv('MYSQLHOST') ?: getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('MYSQLUSER') ?: getenv('DB_USER') ?: 'root';
$db_pass = getenv('MYSQLPASSWORD') ?: getenv('DB_PASSWORD') ?: getenv('DB_PASS') ?: '';
$db_name = getenv('MYSQLDATABASE') ?: getenv('DB_NAME') ?: 'futsal_jaya';
$db_port = (int)(getenv('MYSQLPORT') ?: getenv('DB_PORT') ?: 3306);

// Membuat koneksi database
$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset ke utf8mb4
mysqli_set_charset($koneksi, "utf8mb4");
