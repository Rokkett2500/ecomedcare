<?php
include('_config.php');

$tracking_status = $_POST['tracking_status'];
$ticket_id = $_POST['ticket_id'];
$tracking_keterangan = $_POST['tracking_keterangan'];
$waktu = date('Y-m-d H:i:s');

// 1. Insert Tracking Log
$sql_track = "INSERT INTO tracking (tracking_status, tracking_keterangan, tracking_waktu, id_ticket) 
              VALUES ('$tracking_status', '$tracking_keterangan', '$waktu', '$ticket_id')";
$conn->query($sql_track);

// 2. Update Ticket Data
if (isset($_GET['finish']) && $_GET['finish'] == 1) {
    
    // File Upload Logic
    $targetDir = "assets/images/bukti/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

    $fileError = $_FILES['ticket_bukti']['error'];
    $tmpName   = $_FILES['ticket_bukti']['tmp_name'];
    $origName  = $_FILES['ticket_bukti']['name'];
    $newFileName = "";

    if ($fileError === UPLOAD_ERR_OK) {
        $extension = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($extension, $allowedExtensions)) {
            $newFileName = date('YmdHis') . '.' . $extension;
            move_uploaded_file($tmpName, $targetDir . $newFileName);
        }
    }

    $beratfinal = $_POST['ticket_beratfinal'];
    $tanggalselesai = $_POST['ticket_tanggalselesai'];
    $price = $_POST['ticket_price'];
    $id_petugas = $_SESSION['user_id'];

    $sql2 = "UPDATE ticket SET 
                ticket_status = '$tracking_status',
                ticket_beratfinal = '$beratfinal',
                ticket_tanggalselesai = '$tanggalselesai',
                ticket_bukti = '$newFileName',
                ticket_price = '$price',
                payment_status = 'unpaid',
                id_petugas = '$id_petugas'
             WHERE ticket_id = '$ticket_id'";

} else {
    $sql2 = "UPDATE ticket SET ticket_status = '$tracking_status' WHERE ticket_id = '$ticket_id'";
}

$conn->query($sql2);

// 3. Notifications
$get = $conn->query("SELECT * FROM ticket WHERE ticket_id = '$ticket_id'");
$data = $get->fetch_assoc();

switch ($tracking_status) {
    case "belum":
        $keterangan = "Ticket nomor " . $data['ticket_no'] . " belum diproses.";
        break;
    case "diangkut":
        $keterangan = "Limbah dengan nomor ticket " . $data['ticket_no'] . " sedang dalam proses pengangkutan.";
        break;
    case "diproses":
        $keterangan = "Limbah dengan nomor ticket " . $data['ticket_no'] . " sedang diproses di tempat pengolahan limbah.";
        break;
    case "selesai":
        $keterangan = "Limbah dengan nomor ticket " . $data['ticket_no'] . " telah selesai diproses. Silakan cek tagihan Anda.";
        break;
}

$conn->query("INSERT INTO notifikasi (notifikasi_keterangan, notifikasi_tipe, notifikasi_dibaca, id_user) 
              VALUES ('$keterangan', 'rs', 'n', '" . $data['id_user'] . "')");

header('location:petugas_tickets.php');