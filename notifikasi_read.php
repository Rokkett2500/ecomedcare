<?php
session_start();
include('_config.php'); // Ensure this points to your database connection file

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Get the redirect URL, default to dashboard if not provided
$redirect_url = isset($_GET['redirect']) ? urldecode($_GET['redirect']) : 'admin_dashboard.php';

// Apply the same strict rules as the viewing logic to prevent unauthorized updates
if ($user_role == 'admin') {
    $update_query = "UPDATE notifikasi SET notifikasi_dibaca = 'y' WHERE notifikasi_tipe = 'admin' AND notifikasi_dibaca = 'n'";
} elseif ($user_role == 'petugas') {
    $update_query = "UPDATE notifikasi SET notifikasi_dibaca = 'y' WHERE notifikasi_tipe = 'petugas' AND notifikasi_dibaca = 'n'";
} elseif ($user_role == 'rs') {
    $update_query = "UPDATE notifikasi SET notifikasi_dibaca = 'y' WHERE notifikasi_tipe = 'rs' AND id_user = '$user_id' AND notifikasi_dibaca = 'n'";
}

if (isset($update_query)) {
    $conn->query($update_query);
}

// Redirect back to the previous page
header("Location: " . $redirect_url);
exit;
?>