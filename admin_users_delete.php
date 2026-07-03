<?php
include('_config.php');

$id = $_GET['id'];

$conn->query("DELETE FROM user WHERE user_id = '$id'");

header('Location: admin_users.php');