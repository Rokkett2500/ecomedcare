<?php
include('_config.php');

// Sanitize inputs to prevent basic injection
$username = $conn->real_escape_string($_POST['user_username']);
$password = harua_encrypt($_POST['user_password']);
$nama     = $conn->real_escape_string($_POST['user_nama']);
$role     = $conn->real_escape_string($_POST['user_role']);

// 1. Check if the username already exists
$check_user = $conn->query("SELECT user_id FROM user WHERE user_username = '$username'");

if ($check_user->num_rows > 0) {
    // If it exists, alert the admin and stop the process
    echo "<script>
            alert('Gagal: Username \"$username\" sudah terdaftar! Silakan gunakan username lain.');
            window.history.back();
          </script>";
    exit;
}

// 2. If it does not exist, proceed with the insertion
$conn->query("INSERT INTO user (user_username, user_password, user_nama, user_role) 
              VALUES ('$username', '$password', '$nama', '$role')");

if (isset($_GET['id'])) {
    $request_id = intval($_GET['id']);
    $conn->query("UPDATE request SET request_status = 'terima' WHERE request_id = $request_id");
    header('Location: admin_requests.php');
} else {
    header('Location: admin_users.php');
}
?>