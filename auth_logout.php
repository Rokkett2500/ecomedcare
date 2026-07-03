<?php 
// PASTIKAN TIDAK ADA SPASI SEBELUM <?php DI ATAS!
$noLogin = 1; // Bypass pengecekan session di _config.php
include('_config.php');

session_destroy();
header('Location: auth_login.php'); // Tambahkan titik koma di sini
exit(); // Praktik terbaik: selalu tambahkan exit() setelah header()
?>