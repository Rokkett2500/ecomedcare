<?php
$noLogin = 1;
include('_config.php');

// Sanitize the inputs to prevent SQL Injection
$username = $conn->real_escape_string($_POST['user_username']);
$password = harua_encrypt($_POST['user_password']);

$sql = "SELECT * FROM user WHERE user_username = '$username'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    set_flashdata('alert', "<div class='row'><div class='col'><div class='alert alert-danger' role='alert'>Username tidak ditemukan.</div></div></div>");
    echo "<script>window.location.href = 'auth_login.php';</script>";
    exit;
} else {
    $sql .= " AND user_password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 0) {
        set_flashdata('alert', "<div class='row'><div class='col'><div class='alert alert-danger' role='alert'>Password salah.</div></div></div>");
        echo "<script>window.location.href = 'auth_login.php';</script>";
        exit;
    } else {
        $data = $result->fetch_assoc();
        foreach ($data as $key => $value) {
            $_SESSION[$key] = $value;
        }
        echo "<script>window.location.href = 'admin_dashboard.php';</script>";
        exit;
    }
}
?>