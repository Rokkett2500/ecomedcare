<?php
include('_config.php');
$_SESSION['url'] = 'payments'; // Remember to add this to your sidebar
include('_admin_header.php');

$sql = "SELECT t.*, u.user_nama as rs_nama FROM ticket t 
        JOIN user u ON t.id_user = u.user_id 
        WHERE t.payment_status IN ('pending', 'paid') 
        ORDER BY t.payment_status DESC, t.ticket_id DESC";
$query = $conn->query($sql);
$data = $query->fetch_all(MYSQLI_ASSOC);
?>

<div class="card">
    <h5 class="card-header">Verifikasi Pembayaran</h5>
    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead>
                <tr>
                    <th>No Tiket</th>
                    <th>Instansi RS</th>
                    <th>Total Tagihan</th>
                    <th>Bukti Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data)) { 
                    foreach ($data as $i) { ?>
                    <tr>
                        <td><strong><?= $i['ticket_no'] ?></strong></td>
                        <td><?= $i['rs_nama'] ?></td>
                        <td>Rp <?= number_format($i['ticket_price'], 0, ',', '.') ?></td>
                        <td>
                            <a href="assets/images/payments/<?= $i['payment_proof'] ?>" target="_blank" class="btn btn-sm btn-outline-info">Lihat Gambar</a>
                        </td>
                        <td>
                            <?php if ($i['payment_status'] == 'pending') { ?>
                                <span class="badge bg-label-warning">Menunggu Konfirmasi</span>
                            <?php } else { ?>
                                <span class="badge bg-label-success">Lunas & Dibagi</span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if ($i['payment_status'] == 'pending') { ?>
                                <a href="admin_payments_approve.php?id=<?= $i['ticket_id'] ?>" 
                                   class="btn btn-sm btn-success" 
                                   onclick="return confirm('Verifikasi pembayaran dan bagi pendapatan 50:50?');">
                                   Terima & Cairkan
                                </a>
                            <?php } else { ?>
                                <button class="btn btn-sm btn-secondary" disabled>Selesai</button>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } 
                } else { ?>
                    <tr><td colspan="6" class="text-center">Belum ada data pembayaran.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('_admin_footer.php'); ?>