<?php 
include('_config.php');
include('_admin_header.php');

$id = $_GET['id'];
$sql = "SELECT * FROM request WHERE request_id = $id LIMIT 1";
$query = $conn->query($sql);
$request_single = $query->fetch_assoc();
?>

<div class="card">
    <div class="card-body">

        <h2>Terima Pesanan Layanan</h2>

        <form id="formDetail<?= $request_single['request_id'] ?>" 
              action="admin_users_create.php?id=<?= $request_single['request_id'] ?>" 
              method="post">

            <div class="mb-3">
                <label class="form-label">Nama Instansi</label>
                <input type="text" class="form-control" name="user_nama"
                       value="<?= $request_single['request_instansi'] ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Email/Telepon</label>
                <input type="text" class="form-control"
                       value="<?= $request_single['request_kontak'] ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea class="form-control" readonly><?= $request_single['request_keterangan'] ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="user_username">
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="user_password">
            </div>

            <input type="hidden" value="rs" name="user_role">

            <button type="submit" class="btn btn-primary">Terima dan Buat User</button>
        </form>

    </div>
</div>

<?php include('_admin_footer.php') ?>