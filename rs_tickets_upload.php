<?php
include('_config.php');

if ($_POST && isset($_FILES['payment_proof'])) {
    $ticket_id = $_POST['ticket_id'];
    
    $targetDir = "assets/images/payments/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    if ($_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
        $extension = strtolower(pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];
        
        if (in_array($extension, $allowedExtensions)) {
            $fileName = 'PAY_' . date('YmdHis') . '_' . $ticket_id . '.' . $extension;
            move_uploaded_file($_FILES['payment_proof']['tmp_name'], $targetDir . $fileName);
            
            $conn->query("UPDATE ticket SET payment_proof = '$fileName', payment_status = 'pending' WHERE ticket_id = '$ticket_id'");
            
            $get = $conn->query("SELECT ticket_no FROM ticket WHERE ticket_id = '$ticket_id'");
            $ticket = $get->fetch_assoc();
            $ticket_no = $ticket['ticket_no'];

            $conn->query("INSERT INTO notifikasi (notifikasi_keterangan, notifikasi_tipe, notifikasi_dibaca) VALUES ('Bukti pembayaran baru telah diunggah untuk tiket $ticket_no.', 'admin', 'n')");
        }
    }
    // header("Location: rs_tickets.php");
}
?>