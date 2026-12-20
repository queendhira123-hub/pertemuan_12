<?php
// config/koneksi.php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'pweb_akademik';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');

/**
 * (Pertemuan 13 - Bab 4.2)
 * Fungsi untuk mewajibkan user sudah login.
 * Panggil di bagian atas setiap halaman yang perlu dilindungi.
 */
function requireLogin($loginPath = '../auth/login.php')
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . $loginPath);
        exit;
    }
}
