<?php
// Pastikan tidak ada spasi atau baris kosong sebelum tag <?php ini
include('_config.php');

if (isset($_GET['id'])) {
    // Tangkap ID dan amankan dari SQL Injection
    $id = $conn->real_escape_string($_GET['id']);
    
    // Update status request menjadi 'tolak'
    // (Kita menggunakan UPDATE agar data tetap ada di riwayat/tabel admin, bukan DELETE)
    $conn->query("UPDATE request SET request_status = 'tolak' WHERE request_id = '$id'");

    // Redirect kembali ke halaman daftar pesanan menggunakan JavaScript
    echo "<script>
            window.location.href = 'admin_requests.php';
          </script>";
    exit();
} else {
    // Jika tidak ada ID yang dikirim, kembalikan ke dashboard
    echo "<script>
            window.location.href = 'admin_dashboard.php';
          </script>";
    exit();
}
?>