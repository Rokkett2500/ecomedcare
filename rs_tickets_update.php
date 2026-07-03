<?php
include('_config.php');

if ($_POST) {
    $ticket_id   = $_POST['ticket_id'];
    $id_jenis    = $_POST['id_jenis'];
    $nama_limbah = $_POST['ticket_namalimbah'];
    $estimasi    = $_POST['ticket_beratestimasi'];
    $keterangan  = $_POST['ticket_keterangan'];

    // Cek apakah ada file foto baru yang diupload
    $queryFoto = "";
    if (isset($_FILES['ticket_buktirs']) && $_FILES['ticket_buktirs']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "assets/images/bukti_rs/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        
        $extension = strtolower(pathinfo($_FILES['ticket_buktirs']['name'], PATHINFO_EXTENSION));
        $namaFileFoto = 'RS_' . date('YmdHis') . '.' . $extension;
        move_uploaded_file($_FILES['ticket_buktirs']['tmp_name'], $targetDir . $namaFileFoto);
        
        $queryFoto = ", ticket_buktirs = '$namaFileFoto'"; // Tambahan query jika foto diupdate
    }

    $conn->query("UPDATE ticket SET
        id_jenis = '$id_jenis',
        ticket_namalimbah = '$nama_limbah',
        ticket_beratestimasi = '$estimasi',
        ticket_keterangan = '$keterangan'
        $queryFoto
        WHERE ticket_id = '$ticket_id'
    ");

    $get = $conn->query("select * from ticket WHERE ticket_id = '$ticket_id'");
    $data = $get->fetch_assoc();

    $conn->query("insert into notifikasi (notifikasi_keterangan, notifikasi_tipe, notifikasi_dibaca) values ('Detail ticket nomor " . $data['ticket_no'] . " telah diubah.', 'petugas', 'n')");

    header("Location: rs_tickets.php");
}