<?php
include('_config.php');

$judul    = $conn->real_escape_string($_POST['judul_website'] ?? '');
$carousel_teks = $conn->real_escape_string($_POST['teks_carousel'] ?? '');
$about    = $conn->real_escape_string($_POST['about_us'] ?? '');
$lokasi   = $conn->real_escape_string($_POST['lokasi'] ?? '');
$telp     = $conn->real_escape_string($_POST['no_telp'] ?? '');
$email    = $conn->real_escape_string($_POST['email'] ?? '');

$conn->query("UPDATE config SET
    config_judul            = '$judul',
    config_teks_carousel    = '$carousel_teks',
    config_about            = '$about',
    config_lokasi           = '$lokasi',
    config_telp             = '$telp',
    config_email            = '$email'
    WHERE config_id = 1");

$conn->query("DELETE FROM carousel");

if (!empty($_POST['gambar_carousel'])) {
    foreach ($_POST['gambar_carousel'] as $url) {
        $url = $conn->real_escape_string(trim($url));
        if ($url !== '') {
            $conn->query("INSERT INTO carousel (carousel_url) VALUES ('$url')");
        }
    }
}

$conn->query("DELETE FROM keunggulan");

if (!empty($_POST['keunggulan_image'])) {
    $images = $_POST['keunggulan_image'];
    $titles = $_POST['keunggulan_title'] ?? [];
    $texts  = $_POST['keunggulan_text']  ?? [];

    foreach ($images as $i => $img) {
        $img   = $conn->real_escape_string(trim($img));
        $title = $conn->real_escape_string(trim($titles[$i] ?? ''));
        $text  = $conn->real_escape_string(trim($texts[$i]  ?? ''));

        if ($img !== '' || $title !== '') {
            $conn->query("INSERT INTO keunggulan (keunggulan_image, keunggulan_title, keunggulan_text)
                          VALUES ('$img', '$title', '$text')");
        }
    }
}

$conn->query("DELETE FROM layanan");

if (!empty($_POST['layanan_image'])) {
    $images = $_POST['layanan_image'];
    $titles = $_POST['layanan_title'] ?? [];
    $texts  = $_POST['layanan_text']  ?? [];

    foreach ($images as $i => $img) {
        $img   = $conn->real_escape_string(trim($img));
        $title = $conn->real_escape_string(trim($titles[$i] ?? ''));
        $text  = $conn->real_escape_string(trim($texts[$i]  ?? ''));

        if ($img !== '' || $title !== '') {
            $conn->query("INSERT INTO layanan (layanan_image, layanan_title, layanan_text)
                          VALUES ('$img', '$title', '$text')");
        }
    }
}

header('Location: admin_config.php?status=success');
exit;