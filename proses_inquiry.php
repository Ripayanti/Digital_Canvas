<?php
include 'koneksi.php'; // Hubungkan ke database

// Cek apakah data formulir telah dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data dari formulir dan bersihkan (sanitize)
    $nama_lengkap = $koneksi->real_escape_string($_POST['nama_lengkap']);
    $email = $koneksi->real_escape_string($_POST['email']);
    $nomor_telp = $koneksi->real_escape_string($_POST['nomor_telp']);
    $jenis_website = $koneksi->real_escape_string($_POST['jenis_website']);
    $budget = $koneksi->real_escape_string($_POST['budget']);
    $deskripsi_tambahan = $koneksi->real_escape_string($_POST['deskripsi_tambahan']);
    
    // Query untuk menyimpan data
    $sql = "INSERT INTO Permintaan_Klien (nama_lengkap, email, nomor_telp, jenis_website, budget, deskripsi_tambahan)
            VALUES ('$nama_lengkap', '$email', '$nomor_telp', '$jenis_website', '$budget', '$deskripsi_tambahan')";

    if ($koneksi->query($sql) === TRUE) {
        // Redirect ke halaman sukses
        header("Location: inquiry_sukses.html");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $koneksi->error;
    }
} else {
    // Jika diakses tanpa method POST, arahkan kembali ke formulir
    header("Location: inquiry.html");
    exit();
}

$koneksi->close();
?>