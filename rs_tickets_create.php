<?php
include('_config.php');

if ($_POST) {
    $id_jenis   = $_POST['id_jenis'];
    $nama_limbah = $_POST['ticket_namalimbah'];
    $estimasi   = $_POST['ticket_beratestimasi'];
    $keterangan = $_POST['ticket_keterangan'];
    $id_user    = $_SESSION['user_id'];
    
    // CAPTURE NEW RADIO & CHECKBOX VALUES
    $wujud      = $_POST['ticket_wujud']; 
    $is_urgent  = isset($_POST['is_urgent']) ? 1 : 0; 

    // FORMAT NOMOR TICKET
    $today = date('Ymd');
    $check = $conn->query("SELECT COUNT(*) as total FROM ticket WHERE ticket_no LIKE '$today-%'");
    $row = $check->fetch_assoc();
    $urutan = $row['total'] + 1;
    $ticket_no = $today . '-' . str_pad($urutan, 2, '0', STR_PAD_LEFT);

    // PROSES UPLOAD FOTO RS
    $namaFileFoto = '';
    if (isset($_FILES['ticket_buktirs']) && $_FILES['ticket_buktirs']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "assets/images/bukti_rs/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        
        $extension = strtolower(pathinfo($_FILES['ticket_buktirs']['name'], PATHINFO_EXTENSION));
        $namaFileFoto = 'RS_' . date('YmdHis') . '.' . $extension;
        move_uploaded_file($_FILES['ticket_buktirs']['tmp_name'], $targetDir . $namaFileFoto);
    }

    // INSERT (UPDATED TO INCLUDE NEW COLUMNS)
    $conn->query("INSERT INTO ticket(
        ticket_no, id_jenis, ticket_namalimbah, ticket_wujud, is_urgent, ticket_beratestimasi,
        ticket_keterangan, ticket_buktirs, ticket_status, ticket_beratfinal, id_user
    ) VALUES (
        '$ticket_no', '$id_jenis', '$nama_limbah', '$wujud', '$is_urgent', '$estimasi',
        '$keterangan', '$namaFileFoto', 'belum', '0', '$id_user'
    )");

    $urgent_text = $is_urgent ? " [URGENT]" : "";
    $conn->query("INSERT INTO notifikasi (notifikasi_keterangan, notifikasi_tipe, notifikasi_dibaca) 
                  VALUES ('Ada ticket baru$urgent_text dari ".$_SESSION['user_nama']." dengan nomor " . $ticket_no . ".', 'petugas', 'n')");

    header("Location: rs_tickets.php");
}
?>