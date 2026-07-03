<?php
include('_config.php');

$id       = $_GET['id'];
$username = $_POST['user_username'];
$nama     = $_POST['user_nama'];
$role     = $_POST['user_role'];

$conn->query("UPDATE user SET 
              user_username = '$username', 
              user_nama = '$nama', 
              user_role = '$role' 
              WHERE user_id = '$id'");

header('Location: admin_users.php');