<?php
include('_config.php');
header('Content-Type: application/json');

// Pastikan hanya petugas yang bisa mengakses API ini
if ($_SESSION['user_role'] != 'petugas') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'read') {
    $query = $conn->query("SELECT * FROM jenis_limbah ORDER BY id_jenis DESC");
    $data = $query->fetch_all(MYSQLI_ASSOC);
    echo json_encode(['data' => $data]);

} elseif ($action == 'create') {
    $nama = $conn->real_escape_string($_POST['nama_jenis']);
    $conn->query("INSERT INTO jenis_limbah (nama_jenis) VALUES ('$nama')");
    echo json_encode(['status' => 'success']);

} elseif ($action == 'update') {
    $id = (int)$_POST['id_jenis'];
    $nama = $conn->real_escape_string($_POST['nama_jenis']);
    $conn->query("UPDATE jenis_limbah SET nama_jenis='$nama' WHERE id_jenis=$id");
    echo json_encode(['status' => 'success']);

} elseif ($action == 'delete') {
    $id = (int)$_POST['id_jenis'];
    // Cek apakah jenis limbah sedang dipakai di tiket
    $check = $conn->query("SELECT COUNT(*) as total FROM ticket WHERE id_jenis=$id")->fetch_assoc();
    if($check['total'] > 0){
        echo json_encode(['status' => 'error', 'message' => 'Tidak bisa dihapus karena sedang digunakan pada ticket.']);
    } else {
        $conn->query("DELETE FROM jenis_limbah WHERE id_jenis=$id");
        echo json_encode(['status' => 'success']);
    }
}
?>