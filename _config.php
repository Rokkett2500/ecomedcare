<?php
$servername = "localhost";

$username = "root";

$password = "";

$dbname = "if0_41413334_ecomedcare";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {

    die("Connection failed: " . $conn->connect_error);
}

session_start();

function harua_encrypt($rua)
{
    $enc = base64_encode('I Love Shigeta Harua !!! ' . md5($rua) . ' My cutest most beautiful bunny !!! https://youtu.be/qFb_IK7jwyU');
    $enc_2 = md5($enc);
    return $enc_2;
}

function set_flashdata($key, $value)
{
    $_SESSION['_flash'][$key] = $value;
}

function flashdata($key)
{
    if (isset($_SESSION['_flash'][$key])) {
        $value = $_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]); // remove after reading
        return $value;
    }
    return null;
}

if (!$noLogin) {
    if ($_SESSION['user_username'] == NULL) {
        set_flashdata('alert', "<div class='row'><div class='col'><div class='alert alert-danger' role='alert'>
		Anda harus Log In terlebih dahulu.
	  </div></div></div>");
        header('location:auth_login.php');
        exit();
    }

    $timeout_duration = 3600;

    if (isset($_SESSION['last_activity'])) {

        $elapsed_time = time() - $_SESSION['last_activity'];
        if ($elapsed_time > $timeout_duration) {
            session_unset();
            session_destroy();
            session_start();
            set_flashdata('alert', "<div class='row'><div class='col'><div class='alert alert-warning' role='alert'>
            Sesi Anda telah berakhir karena tidak ada aktivitas. Silakan login kembali.
            </div></div></div>");

header("Location: auth_login.php");
            exit();
        }
    }

    // Update the last activity timestamp
    $_SESSION['last_activity'] = time();

    // Get the current filename
    $current_file = basename($_SERVER['PHP_SELF']);

    // Check permissions based on the filename prefix
    if ($current_file != 'admin_dashboard.php') {
        if (str_starts_with($current_file, 'admin_')) {
            if ($_SESSION['user_role'] != 'admin') {
                header('location:admin_dashboard.php');
            }
            // Example: if ($_SESSION['role'] !== 'admin') { die('Access Denied'); }

        } elseif (str_starts_with($current_file, 'rs_')) {

            if ($_SESSION['user_role'] != 'rs') {
                header('location:admin_dashboard.php');
            } // Example: if ($_SESSION['role'] !== 'rs') { die('Access Denied'); }

        } elseif (str_starts_with($current_file, 'petugas_')) {

            if ($_SESSION['user_role'] != 'petugas') {
                header('location:admin_dashboard.php');
            }
            // Example: if ($_SESSION['role'] !== 'petugas') { die('Access Denied'); }

        } else {
            echo "Public file or unknown permission level.";
        }
    }
}
