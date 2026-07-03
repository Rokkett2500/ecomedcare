<?php
include('_config.php');

if(isset($_GET['id'])){
    // Force the ID to be an integer to prevent SQL injection
    $id = intval($_GET['id']);
    $user_id = $_SESSION['user_id']; // Get the currently logged-in user's ID

    // Validate that this ticket actually belongs to the logged-in user
    $get = $conn->query("SELECT * FROM ticket WHERE ticket_id = '$id' AND id_user = '$user_id'");

    // If the ticket exists AND belongs to the user, proceed with deletion
    if ($get->num_rows > 0) {
        $data = $get->fetch_assoc();

        $conn->query("DELETE FROM ticket WHERE ticket_id='$id'");

        $conn->query("
        INSERT INTO notifikasi (notifikasi_keterangan, notifikasi_tipe, notifikasi_dibaca)
        VALUES ('Ticket nomor " . $data['ticket_no'] . " telah dihapus.', 'petugas', 'n')");
        
        header("Location: rs_tickets.php");
        exit;
    } else {
        // If the ticket doesn't belong to them (or doesn't exist), deny access
        die("<h3 style='text-align:center;margin-top:50px;'>Akses Ditolak: Anda tidak berhak menghapus tiket ini.</h3>");
    }
} else {
    header("Location: rs_tickets.php");
}
?>