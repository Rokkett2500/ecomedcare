<?php
include('_config.php');

if ($_POST && isset($_FILES['payment_proof'])) {
    $ticket_id = $conn->real_escape_string($_POST['ticket_id']);
    $user_nama = $_SESSION['user_nama'];
    
    $targetDir = "assets/images/payments/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

    $extension = strtolower(pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION));
    $fileName = 'PAY_' . date('YmdHis') . '_' . $ticket_id . '.' . $extension;
    
    if(move_uploaded_file($_FILES['payment_proof']['tmp_name'], $targetDir . $fileName)) {
        // Update ticket status
        $conn->query("UPDATE ticket SET payment_proof = '$fileName', payment_status = 'pending' WHERE ticket_id = '$ticket_id'");
        
        // Notify Admin
        $conn->query("INSERT INTO notifikasi (notifikasi_keterangan, notifikasi_tipe, notifikasi_dibaca) 
                      VALUES ('$user_nama telah mengupload bukti pembayaran untuk tiket #$ticket_id.', 'admin', 'n')");
    }

    header("Location: rs_tickets.php");
}
?>