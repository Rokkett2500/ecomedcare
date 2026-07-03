<?php 
include('_config.php'); 
$_SESSION['url'] = 'requests';
include('_admin_header.php');
$sql = "select * from request";
$query = $conn->query($sql);
$request = $query->fetch_all(MYSQLI_ASSOC);
?>
<!-- Content -->


    <!-- <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Daftar </span>Pesanan Layanan</h4> -->

    <!-- Basic Bootstrap Table -->
    <div class="card">
        <h5 class="card-header">Daftar Pesanan Layanan</h5>
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama RS/Instansi</th>
                        
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
          <tbody class="table-border-bottom-0">
                    <?php
                    // Cek apakah ada data di dalam array $request
                    if (!empty($request)) {
                        $no = 0;
                        foreach ($request as $i) {
                            $no++;
                    ?>
                            <tr>
                                <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong><?= $no ?></strong></td>
                                <td><?= $i['request_instansi'] ?></td>
                                
                                <td>
                                    <?php if ($i['request_status'] == 'terima') { ?>
                                        <span class="badge bg-label-success me-1">Diterima</span>
                                    <?php } else if($i['request_status'] == 'tolak') { ?>
                                        <span class="badge bg-label-danger me-1">Ditolak</span>
                                    <?php } else { ?>
                                        <span class="badge bg-label-warning me-1">Belum Ditindaklanjuti</span>
                                    <?php } ?>
                                </td>
                                
                                <td>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#detailModal<?= $i['request_id'] ?>">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- MODAL DIPINDAHKAN KE DALAM LOOP, TAPI IDEALNYA TETAP DI-RENDER -->
                            <div class="modal fade" id="detailModal<?= $i['request_id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Pesanan</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="formDetail<?= $i['request_id'] ?>" action="admin_requests_accept.php?id=<?= $i['request_id'] ?>" method="post">
                                                <div class="mb-3">
                                                    <label for="instancename<?= $i['request_id'] ?>" class="form-label">Nama Instansi</label>
                                                    <input type="text" class="form-control" id="instancename<?= $i['request_id'] ?>" value="<?= $i['request_instansi'] ?>" readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="contact<?= $i['request_id'] ?>" class="form-label">Email/Telepon</label>
                                                    <input type="text" class="form-control" id="contact<?= $i['request_id'] ?>" value="<?= $i['request_kontak'] ?>" readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="details<?= $i['request_id'] ?>" class="form-label">Keterangan</label>
                                                    <textarea class="form-control" id="details<?= $i['request_id'] ?>" readonly><?= $i['request_keterangan'] ?></textarea>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <?php if ($i['request_status'] == 'belum') { ?>
                                                <a href="admin_requests_reject.php?id=<?= $i['request_id'] ?>" class="btn btn-danger">Tolak</a>
                                                <button type="submit" form="formDetail<?= $i['request_id'] ?>" class="btn btn-success">Terima</button>
                                            <?php } else { ?>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php 
                        } 
                    } else { 
                        // Jika tidak ada data, tampilkan baris kosong yang rapi
                    ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada pesanan layanan saat ini.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>


<!-- / Content -->
<?php include('_admin_footer.php'); ?>