<?php
// Selalu mulai session di awal
session_start();
 
// Hapus semua variabel session
$_SESSION = array();
 
// Hancurkan session
session_destroy();
 
// Redirect kembali ke halaman utama (index.php)
header("location: index.php");
exit;
?>