<?php
include('_config.php');
$_SESSION['url'] = 'tickets';
include('_admin_header.php');
$sql = "select * from ticket a left join user b on a.id_user = b.user_id where a.ticket_id = ".$_GET['id'];
$query = $conn->query($sql);
$data = $query->fetch_assoc();
?>
<div class="card">
    <div class="card-body">
        <h2>Selesaikan Pemrosesan Limbah</h2>
        <form id="formDetail" action="petugas_tickets_update.php?finish=1" enctype="multipart/form-data" method="post">
            <div class="mb-3">
                <label for="instancename" class="form-label">No. Ticket</label>
                <input type="text" class="form-control" id="instancename" value="<?= $data['ticket_no'] ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="details" class="form-label">Tanggal Selesai</label>
                <input type="date" class="form-control" id="contact" name="ticket_tanggalselesai" required>
            </div>
            <div class="mb-3">
                <label for="contact" class="form-label">Jumlah Total Limbah (dalam kg)</label>
                <input type="number" class="form-control" id="contact" name="ticket_beratfinal" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Total Biaya Tagihan RS (Rp)</label>
                <input type="number" class="form-control" name="ticket_price" required>
            </div>
            <div class="mb-3">
                <label for="contact" class="form-label">Keterangan</label>
                <input type="text" class="form-control" id="contact" name="tracking_keterangan" required>
            </div>
            <div class="mb-3">
                <label for="instancename" class="form-label">Upload Bukti Pengolahan</label>
                <input type="file" class="form-control" id="instancename" name="ticket_bukti" accept="image/*" required>
            </div>
            
            <input type="hidden" name="ticket_id" value="<?= $data['ticket_id'] ?>">
            <input type="hidden" name="tracking_status" value="selesai">
            
            <div class="mb-3">
                 <button type="submit" class="btn btn-primary">Submit Laporan & Tagihan</button>
            </div>
        </form>
    </div>
</div>
<?php include('_admin_footer.php'); ?>