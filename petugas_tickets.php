<?php

include('_config.php');

$_SESSION['url'] = 'tickets';

include('_admin_header.php');

// Ganti baris query $sql lama dengan ini untuk menggabungkan tabel jenis_limbah:
$sql = "SELECT * FROM ticket a 
        LEFT JOIN user b ON a.id_user = b.user_id 
        LEFT JOIN jenis_limbah c ON a.id_jenis = c.id_jenis 
        ORDER BY a.ticket_id DESC";
$query = $conn->query($sql);
$data = $query->fetch_all(MYSQLI_ASSOC);

?>

<!-- Content -->





<!-- <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Daftar </span>Pesanan Layanan</h4> -->



<!-- Basic Bootstrap Table -->

<div class="card">

    <h5 class="card-header">Daftar Ticket Limbah</h5>

    <div class="table-responsive text-nowrap">

        <table class="table">

<thead>
    <tr>
        <th>No</th>
        <th>No. Proses</th>
        <th>Nama Instansi</th>
        <th>Jenis Limbah</th> <th>Status</th>
        <th>Aksi</th>
    </tr>
</thead>

<tbody class="table-border-bottom-0">

                <?php

                // Cek apakah ada data di dalam array $data

                if (!empty($data)) {

                    $no = 0;

                    foreach ($data as $i) { 

                        $no++;

                ?>

                    <tr>

                        <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong><?= $no; ?></strong></td>

                        <td><?= $i['ticket_no'] ?></td>

                        <td><?= $i['user_nama'] ?></td>
                        <td>
    <strong><?= $i['nama_jenis'] ?></strong><br>
    <small class="text-muted"><?= $i['ticket_namalimbah'] ?></small>
</td>

                        <td>

                            <?php

                            switch ($i['ticket_status']) {

                                case "belum":

                                    echo '<span class="badge bg-label-warning me-1">Belum Diproses</span>';

                                    break;

                                case "diangkut":

                                    echo '<span class="badge bg-label-primary me-1">Sedang Diangkut</span>';

                                    break;

                                case "diproses":

                                    echo '<span class="badge bg-label-primary me-1">Sedang Diproses</span>';

                                    break;

                                case "selesai":

                                    echo '<span class="badge bg-label-success me-1">Selesai Diproses</span>';

                                    break;

                            }

                            ?>

                        </td>

<td>
    <?php if ($i['ticket_status'] != 'selesai') { ?>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#detailModal<?= $i['ticket_id'] ?>">Proses Tiket</button>
    <?php } else { ?>
        <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#detailModal<?= $i['ticket_id'] ?>">Lihat Detail</button>
        
        <a href="ticket_cetak.php?id=<?= $i['ticket_id'] ?>" target="_blank" class="btn btn-sm btn-success">
            <i class="bx bx-printer me-1"></i> Cetak Laporan
        </a>
    <?php } ?>
</td>

                    </tr>



                    <?php if($i['ticket_status'] != 'selesai') { ?>

                    <div class="modal fade" id="detailModal<?= $i['ticket_id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

                        <div class="modal-dialog">

                            <div class="modal-content">

                                <div class="modal-header">

                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Pesanan</h1>

                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                                </div>

                                <div class="modal-body">

                                    <form id="formDetail<?= $i['ticket_id'] ?>" action="petugas_tickets_update.php?finish=0" method="post">

                                        <div class="mb-3">

                                            <label class="form-label">Status</label>

                                            <select class="form-control" name="tracking_status">

                                                <option value="belum" <?= $i['ticket_status'] == 'belum' ? 'selected' : '' ?>>Belum Diproses</option>

                                                <option value="diangkut" <?= $i['ticket_status'] == 'diangkut' ? 'selected' : '' ?>>Sedang Diangkut</option>

                                                <option value="diproses" <?= $i['ticket_status'] == 'diproses' ? 'selected' : '' ?>>Sedang Diproses</option>

                                            </select>

                                        </div>

                                        <div class="mb-3">

                                            <label for="details<?= $i['ticket_id'] ?>" class="form-label">Keterangan</label>

                                            <textarea class="form-control" id="details<?= $i['ticket_id'] ?>" name="tracking_keterangan"></textarea>

                                        </div>

                                        <div class="mb-3">
    <label class="form-label">Foto Kondisi Limbah (Dari RS)</label><br>
    <?php if(!empty($i['ticket_buktirs'])) { ?>
        <a href="assets/images/bukti_rs/<?= $i['ticket_buktirs'] ?>" target="_blank">
            <img src="assets/images/bukti_rs/<?= $i['ticket_buktirs'] ?>" alt="Bukti RS" class="img-fluid rounded border" style="max-height: 200px; width:100%; object-fit:cover;">
        </a>
    <?php } else { ?>
        <div class="alert alert-warning mb-0"><i class="bx bx-error-circle"></i> RS tidak melampirkan foto bukti.</div>
    <?php } ?>
</div>

                                        <input type="hidden" name="ticket_id" value="<?= $i['ticket_id'] ?>">

                                    </form>

                                </div>

                                <div class="modal-footer">

                                    <button type="submit" form="formDetail<?= $i['ticket_id'] ?>" class="btn btn-primary">Update Status</button>

                                    <a href="petugas_tickets_finish.php?id=<?= $i['ticket_id'] ?>"><button class="btn btn-success">Selesai Proses</button></a>

                                </div>

                            </div>

                        </div>

                    </div>

                    

                    <?php } else { ?> 

                    <div class="modal fade" id="detailModal<?= $i['ticket_id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

                        <div class="modal-dialog">

                            <div class="modal-content">

                                <div class="modal-header">

                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Pesanan</h1>

                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                                </div>

                                <div class="modal-body">

                                    <form id="formDetail<?= $i['ticket_id'] ?>" action="petugas_tickets_update.php" method="post">

                                        <div class="mb-3">

                                            <label class="form-label">Status</label>

                                            <input type="text" class="form-control" value="Selesai" disabled>

                                        </div>

                                    </form>

                                </div>

                                <div class="modal-footer">

                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>

                                    <?php if(!empty($i['ticket_bukti'])) { ?>

                                        <a href="assets/images/bukti/<?= $i['ticket_bukti'] ?>"><button class="btn btn-primary">Lihat Bukti Pengolahan</button></a>

                                    <?php } ?>

                                </div>

                            </div>

                        </div>

                    </div>

                    <?php } ?>

                

                <?php 

                    } // end foreach

                } else { 

                    // Tampilan jika data kosong

                ?>

                    <tr>

                        <td colspan="5" class="text-center text-muted py-4">Belum ada ticket limbah saat ini.</td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>





<!-- / Content -->

<?php include('_admin_footer.php'); ?>