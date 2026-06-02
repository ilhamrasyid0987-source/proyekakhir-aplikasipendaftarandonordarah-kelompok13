<?php
// Mencegah akses langsung ke file konfigurasi
if (basename($_SERVER['SCRIPT_FILENAME']) == 'koneksi.php') {
    header("Location: ../home.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "db_donor_darah";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    // Gagal koneksi dialihkan tanpa memunculkan pesan error mentah ke publik
    header("Location: home.php");
    exit;
}
?>