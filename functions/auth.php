<?php
/**
 * Modul Autentikasi - Futsal Jaya
 * Berisi fungsi-fungsi prosedural untuk login, register, dan session
 */

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Autentikasi pengguna (pelanggan)
 * @param mysqli $koneksi
 * @param string $email
 * @param string $password
 * @return array|false Data pelanggan atau false
 */
function otentikasi_pelanggan($koneksi, $email, $password) {
    $email = mysqli_real_escape_string($koneksi, $email);
    $query = "SELECT * FROM pelanggan WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($koneksi, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $pelanggan = mysqli_fetch_assoc($result);
        if (password_verify($password, $pelanggan['password'])) {
            // Set session
            $_SESSION['user_id'] = $pelanggan['id_pelanggan'];
            $_SESSION['user_nama'] = $pelanggan['nama'];
            $_SESSION['user_email'] = $pelanggan['email'];
            $_SESSION['user_role'] = 'pelanggan';
            return $pelanggan;
        }
    }
    return false;
}

/**
 * Autentikasi admin
 * @param mysqli $koneksi
 * @param string $username
 * @param string $password
 * @return array|false Data admin atau false
 */
function otentikasi_admin($koneksi, $username, $password) {
    $username = mysqli_real_escape_string($koneksi, $username);
    $query = "SELECT * FROM admin WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($koneksi, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $admin = mysqli_fetch_assoc($result);
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id_admin'];
            $_SESSION['admin_nama'] = $admin['nama_admin'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['user_role'] = 'admin';
            return $admin;
        }
    }
    return false;
}

/**
 * Registrasi akun pelanggan baru
 * @param mysqli $koneksi
 * @param string $nama
 * @param string $no_hp
 * @param string $email
 * @param string $password
 * @return array ['success' => bool, 'message' => string]
 */
function registrasi_akun($koneksi, $nama, $no_hp, $email, $password) {
    // Sanitasi input
    $nama = mysqli_real_escape_string($koneksi, trim($nama));
    $no_hp = mysqli_real_escape_string($koneksi, trim($no_hp));
    $email = mysqli_real_escape_string($koneksi, trim($email));
    
    // Cek email sudah terdaftar
    $cek = mysqli_query($koneksi, "SELECT id_pelanggan FROM pelanggan WHERE email = '$email'");
    if (mysqli_num_rows($cek) > 0) {
        return ['success' => false, 'message' => 'Email sudah terdaftar!'];
    }
    
    // Hash password dengan BCRYPT
    $hashed = password_hash($password, PASSWORD_BCRYPT);
    
    $query = "INSERT INTO pelanggan (nama, no_hp, email, password) VALUES ('$nama', '$no_hp', '$email', '$hashed')";
    
    if (mysqli_query($koneksi, $query)) {
        return ['success' => true, 'message' => 'Registrasi berhasil! Silakan login.'];
    }
    return ['success' => false, 'message' => 'Registrasi gagal. Coba lagi.'];
}

/**
 * Cek apakah user sudah login sebagai pelanggan
 * @return bool
 */
function is_pelanggan_login() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'pelanggan';
}

/**
 * Cek apakah user sudah login sebagai admin
 * @return bool
 */
function is_admin_login() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Logout user
 */
function logout() {
    session_destroy();
    header("Location: ../index.php");
    exit;
}
