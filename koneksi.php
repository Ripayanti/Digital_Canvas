<?php
$host = "localhost";
$user = "root"; // User default XAMPP
$pass = ""; // Password default XAMPP (kosong)
$db_name = "digital_canvas_db"; // GANTI dengan nama database Anda

// Buat koneksi
$koneksi = new mysqli($host, $user, $pass, $db_name);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
// echo "Koneksi berhasil!"; // Hapus baris ini setelah pengujian
?>