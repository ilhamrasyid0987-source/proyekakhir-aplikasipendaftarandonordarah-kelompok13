<?php
// Memastikan session benar-benar aktif tanpa toleransi error lintasan file
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// PROTEKSI 1: Mencegah file diakses langsung jika tidak dipanggil dari file induk yang sah
function proteksi_halaman($nama_file)
{
    if (basename($_SERVER['SCRIPT_FILENAME']) == $nama_file) {
        header("Location: home.php");
        exit;
    }
}

// PROTEKSI 2: Validasi apakah pengguna sudah login
function cek_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

// PROTEKSI 3: Validasi khusus halaman Admin (Sudah diperbaiki dari bug undefined variable)
function wajib_admin()
{
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: index.php");
        exit;
    }
}
?>