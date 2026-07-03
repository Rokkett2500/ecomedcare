<?php 

include('_config.php');

$_SESSION['url'] = 'dashboard';

include('_admin_header.php');



$user_id = $_SESSION['user_id'];

$user_role = $_SESSION['user_role'];



// 1. DYNAMIC WHERE CLAUSES BASED ON ROLE

$where_clause = ($user_role == 'rs') ? "WHERE id_user = '$user_id'" : "";

$where_and_clause = ($user_role == 'rs') ? "AND id_user = '$user_id'" : "";

$where_join_clause = ($user_role == 'rs') ? "WHERE t.id_user = '$user_id'" : "";



// 2. FETCH SUMMARY STATISTICS

$q_total = $conn->query("SELECT COUNT(*) as total FROM ticket $where_clause")->fetch_assoc()['total'];

$q_belum = $conn->query("SELECT COUNT(*) as total FROM ticket WHERE ticket_status = 'belum' $where_and_clause")->fetch_assoc()['total'];

$q_diproses = $conn->query("SELECT COUNT(*) as total FROM ticket WHERE ticket_status IN ('diangkut', 'diproses') $where_and_clause")->fetch_assoc()['total'];

$q_selesai = $conn->query("SELECT COUNT(*) as total FROM ticket WHERE ticket_status = 'selesai' $where_and_clause")->fetch_assoc()['total'];



// Calculate percentages for the bottom progress bars (prevent division by zero)

$pct_belum = ($q_total > 0) ? round(($q_belum / $q_total) * 100) : 0;

$pct_diproses = ($q_total > 0) ? round(($q_diproses / $q_total) * 100) : 0;

$pct_selesai = ($q_total > 0) ? round(($q_selesai / $q_total) * 100) : 0;

?>



<div class="row align-items-stretch">



    <div class="col-lg-8 mb-4 d-flex">

        <div class="card w-100 h-100">

            <div class="d-flex align-items-end row h-100">

                <div class="col-sm-7">

                    <div class="card-body">

                        <h5 class="card-title text-primary">Selamat datang, <?= $_SESSION['user_nama'] ?>!</h5>

                        <p class="mb-4">

                            Sistem monitoring limbah medis terpadu untuk pengelolaan yang lebih aman dan efisien.

                        </p>

                    </div>

                </div>

                <div class="col-sm-5 text-center">

                    <div class="card-body pb-0 px-0 px-md-4">

                        <img src="assets/sneat/assets/img/illustrations/man-with-laptop-light.png" height="140">

                    </div>

                </div>

            </div>

        </div>

    </div>



    <div class="col-lg-4 mb-4">

        <div class="row h-100">



            <div class="col-6 mb-3 d-flex">

                <div class="card text-center w-100 h-100">

                    <div class="card-body">

                        <h3 class="mb-1"><?= $q_total ?></h3>

                        <small>Total Ticket</small>

                    </div>

                </div>

            </div>



            <div class="col-6 mb-3 d-flex">

                <div class="card text-center w-100 h-100">

                    <div class="card-body">

                        <h3 class="mb-1 text-warning"><?= $q_belum ?></h3>

                        <small>Belum Diproses</small>

                    </div>

                </div>

            </div>



            <div class="col-6 d-flex">

                <div class="card text-center w-100 h-100">

                    <div class="card-body">

                        <h3 class="mb-1 text-info"><?= $q_diproses ?></h3>

                        <small>Diproses</small>

                    </div>

                </div>

            </div>



            <div class="col-6 d-flex">

                <div class="card text-center w-100 h-100">

                    <div class="card-body">

                        <h3 class="mb-1 text-success"><?= $q_selesai ?></h3>

                        <small>Selesai</small>

                    </div>

                </div>

            </div>



        </div>

    </div>



</div>



<div class="row align-items-stretch">



    <div class="col-lg-4 mb-4 d-flex">

        <div class="card w-100 h-100">

            

            <?php if($user_role == 'admin' || $user_role == 'petugas') { ?>

                <div class="card-header border-bottom mb-3">

                    <h5 class="mb-0">Top Instansi</h5>

                    <small class="text-muted">RS dengan ticket terbanyak</small>

                </div>

                <div class="card-body">

                    <ul class="p-0 m-0">

                        <?php 

                        $q_top_rs = $conn->query("SELECT u.user_nama, COUNT(t.ticket_id) as total_ticket 

                                                  FROM user u 

                                                  JOIN ticket t ON u.user_id = t.id_user 

                                                  GROUP BY u.user_id 

                                                  ORDER BY total_ticket DESC LIMIT 4");

                        

                        $colors = ['bg-label-primary', 'bg-label-success', 'bg-label-info', 'bg-label-warning'];

                        $i = 0;



                        if($q_top_rs->num_rows > 0) {

                            while($rs = $q_top_rs->fetch_assoc()) { 

                                $color = $colors[$i % 4];

                        ?>

                            <li class="d-flex mb-4 align-items-center">

                                <div class="avatar me-3">

                                    <span class="avatar-initial rounded <?= $color ?>"><i class="bx bx-building-house"></i></span>

                                </div>

                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">

                                    <div class="me-2">

                                        <h6 class="mb-0"><?= $rs['user_nama'] ?></h6>

                                    </div>

                                    <div class="user-progress">

                                        <small class="fw-semibold"><?= $rs['total_ticket'] ?> Ticket</small>

                                    </div>

                                </div>

                            </li>

                        <?php 

                                $i++;

                            } 

                        } else {

                            echo '<div class="text-muted text-center mt-4">Belum ada data</div>';

                        }

                        ?>

                    </ul>

                </div>



            <?php } else { ?>

                <div class="card-header border-bottom mb-3">

                    <h5 class="mb-0">Ringkasan Beban</h5>

                    <small class="text-muted">Berdasarkan estimasi berat limbah</small>

                </div>

                <div class="card-body">

                    <ul class="p-0 m-0">

                        <?php 

                        // Count tickets by weight estimation for this specific RS

                        $q_berat = $conn->query("SELECT ticket_beratestimasi, COUNT(*) as total 

                                                 FROM ticket 

                                                 WHERE id_user = '$user_id' 

                                                 GROUP BY ticket_beratestimasi");

                        

                        // Initialize array to ensure all categories show up even if 0

                        $berat_data = ['ringan' => 0, 'sedang' => 0, 'berat' => 0];

                        while($row = $q_berat->fetch_assoc()) {

                            $berat_data[$row['ticket_beratestimasi']] = $row['total'];

                        }

                        ?>

                        

                        <li class="d-flex mb-4 align-items-center">

                            <div class="avatar me-3">

                                <span class="avatar-initial rounded bg-label-success"><i class="bx bx-leaf"></i></span>

                            </div>

                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">

                                <div class="me-2">

                                    <h6 class="mb-0">Ringan</h6>

                                </div>

                                <div class="user-progress"><small class="fw-semibold"><?= $berat_data['ringan'] ?> Laporan</small></div>

                            </div>

                        </li>



                        <li class="d-flex mb-4 align-items-center">

                            <div class="avatar me-3">

                                <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-package"></i></span>

                            </div>

                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">

                                <div class="me-2">

                                    <h6 class="mb-0">Sedang</h6>

                                </div>

                                <div class="user-progress"><small class="fw-semibold"><?= $berat_data['sedang'] ?> Laporan</small></div>

                            </div>

                        </li>



                        <li class="d-flex align-items-center">

                            <div class="avatar me-3">

                                <span class="avatar-initial rounded bg-label-danger"><i class="bx bx-cylinder"></i></span>

                            </div>

                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">

                                <div class="me-2">

                                    <h6 class="mb-0">Berat</h6>

                                </div>

                                <div class="user-progress"><small class="fw-semibold"><?= $berat_data['berat'] ?> Laporan</small></div>

                            </div>

                        </li>

                    </ul>

                </div>

            <?php } ?>

        </div>

    </div>



    <div class="col-lg-8 mb-4 d-flex">

        <div class="card w-100 h-100">

            <h5 class="card-header">Aktivitas Ticket Terbaru</h5>



            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>

                        <tr>

                            <th>No Proses</th>

                            <th>Instansi</th>

                            <th>Status</th>

                            <th>Tgl Selesai</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php 

                        $q_recent = $conn->query("SELECT t.ticket_no, t.ticket_status, t.ticket_tanggalselesai, u.user_nama 

                                                  FROM ticket t 

                                                  JOIN user u ON t.id_user = u.user_id 

                                                  $where_join_clause 

                                                  ORDER BY t.ticket_id DESC LIMIT 4");

                        

                        if($q_recent->num_rows > 0) {

                            while($recent = $q_recent->fetch_assoc()) {

                        ?>

                        <tr>

                            <td><strong><?= $recent['ticket_no'] ?></strong></td>

                            <td><?= $recent['user_nama'] ?></td>

                            <td>

                                <?php if($recent['ticket_status'] == 'belum') { ?>

                                    <span class="badge bg-label-warning">Belum</span>

                                <?php } elseif($recent['ticket_status'] == 'diangkut') { ?>

                                    <span class="badge bg-label-info">Diangkut</span>

                                <?php } elseif($recent['ticket_status'] == 'diproses') { ?>

                                    <span class="badge bg-label-primary">Diproses</span>

                                <?php } else { ?>

                                    <span class="badge bg-label-success">Selesai</span>

                                <?php } ?>

                            </td>

                            <td>

                                <?= ($recent['ticket_tanggalselesai']) ? date('d M Y', strtotime($recent['ticket_tanggalselesai'])) : '<span class="text-muted">-</span>' ?>

                            </td>

                        </tr>

                        <?php 

                            }

                        } else {

                            echo '<tr><td colspan="4" class="text-center text-muted py-4">Belum ada aktivitas.</td></tr>';

                        }

                        ?>

                    </tbody>

                </table>

            </div>



        </div>

    </div>



</div>



<div class="row">



    <div class="col-lg-12 d-flex">

        <div class="card w-100 h-100">

            <h5 class="card-header">Statistik Status Limbah</h5>



            <div class="card-body">



                <div class="mb-3">

                    <div class="d-flex justify-content-between">

                        <small>Belum Diproses</small>

                        <small><?= $pct_belum ?>%</small>

                    </div>

                    <div class="progress mt-1">

                        <div class="progress-bar bg-warning" style="width: <?= $pct_belum ?>%"></div>

                    </div>

                </div>



                <div class="mb-3">

                    <div class="d-flex justify-content-between">

                        <small>Sedang Diproses (Diangkut / Diproses)</small>

                        <small><?= $pct_diproses ?>%</small>

                    </div>

                    <div class="progress mt-1">

                        <div class="progress-bar bg-info" style="width: <?= $pct_diproses ?>%"></div>

                    </div>

                </div>



                <div class="mb-1">

                    <div class="d-flex justify-content-between">

                        <small>Selesai</small>

                        <small><?= $pct_selesai ?>%</small>

                    </div>

                    <div class="progress mt-1">

                        <div class="progress-bar bg-success" style="width: <?= $pct_selesai ?>%"></div>

                    </div>

                </div>



            </div>

        </div>

    </div>



</div>
<div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <h5 class="card-header border-bottom mb-3"><i class="bx bx-printer text-primary me-2"></i> Cetak Laporan Rekapitulasi Tiket</h5>
                <div class="card-body">
                    <form action="laporan_rekap_cetak.php" method="GET" target="_blank" class="row gx-3 gy-2 align-items-end">
                        
                        <div class="col-md-3">
                            <label class="form-label">Dari Tanggal</label>
                            <input type="date" class="form-control" name="start_date" required>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label">Sampai Tanggal</label>
                            <input type="date" class="form-control" name="end_date" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Status Tiket</label>
                            <select class="form-select" name="status">
                                <option value="all">Semua Status</option>
                                <option value="selesai">Hanya Selesai</option>
                                <option value="diproses">Sedang Diproses (Diangkut/Diproses)</option>
                                <option value="belum">Belum Diproses</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary d-block w-100">
                                <i class="bx bx-printer me-1"></i> Cetak Laporan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>



<?php include('_admin_footer.php') ?>