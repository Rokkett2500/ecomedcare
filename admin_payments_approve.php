<?php
include('_config.php');

if (isset($_GET['id']) && $_SESSION['user_role'] == 'admin') {
    $ticket_id = $conn->real_escape_string($_GET['id']);
    
    $query = $conn->query("SELECT * FROM ticket WHERE ticket_id = '$ticket_id'");
    $ticket = $query->fetch_assoc();

    if ($ticket && $ticket['payment_status'] == 'pending') {
        $price = $ticket['ticket_price'];
        $id_petugas = $ticket['id_petugas'];
        $id_rs = $ticket['id_user'];
        $ticket_no = $ticket['ticket_no'];
        
        // Calculate 50:50 Split
        $split_amount = $price / 2;

        // 1. Update Petugas Balance (if a valid Petugas ID exists)
        if ($id_petugas) {
            $conn->query("UPDATE user SET user_balance = user_balance + $split_amount WHERE user_id = '$id_petugas'");
            $conn->query("INSERT INTO notifikasi (notifikasi_keterangan, notifikasi_tipe, notifikasi_dibaca, id_user) 
                          VALUES ('Anda menerima komisi Rp " . number_format($split_amount, 0, ',', '.') . " dari tiket $ticket_no.', 'petugas', 'n', '$id_petugas')");
        }

        // 2. Update Admin Balance (Assigning to the currently logged-in Admin doing the approval)
        $admin_id = $_SESSION['user_id'];
        $conn->query("UPDATE user SET user_balance = user_balance + $split_amount WHERE user_id = '$admin_id'");

        // 3. Mark Ticket as Paid
        $conn->query("UPDATE ticket SET payment_status = 'paid' WHERE ticket_id = '$ticket_id'");

        // 4. Notify Hospital
        $conn->query("INSERT INTO notifikasi (notifikasi_keterangan, notifikasi_tipe, notifikasi_dibaca, id_user) 
                      VALUES ('Pembayaran tiket $ticket_no sebesar Rp " . number_format($price, 0, ',', '.') . " berhasil diverifikasi.', 'rs', 'n', '$id_rs')");
    }
    
    header("Location: admin_payments.php");
} else {
    header("Location: admin_dashboard.php");
}
?>