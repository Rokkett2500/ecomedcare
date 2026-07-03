<?php
include('_config.php');
$_SESSION['url'] = 'tickets';
include('_admin_header.php');

$id_user = $_SESSION['user_id'];

$query = $conn->query("SELECT * FROM ticket t JOIN jenis_limbah j ON t.id_jenis = j.id_jenis WHERE t.id_user='$id_user' ORDER BY t.ticket_id DESC");
$q_jenis = $conn->query("SELECT * FROM jenis_limbah ORDER BY nama_jenis ASC");
$kategori_limbah = $q_jenis->fetch_all(MYSQLI_ASSOC);
?>

<div class="card">
    <h4 class="card-header">Monitoring Limbah</h4>
    <div class="card-body">
        <div class="d-flex justify-content-end">
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createModal">
                Buat Ticket Limbah
            </button>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Proses</th>
                        <th>Jenis Limbah</th>
                        <th>Status Operasional</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($query->num_rows > 0) {
                        $no = 1;
                        while ($data = $query->fetch_assoc()) {
                    ?>
                            <tr>
                                <td><strong><?= $no++; ?></strong></td>
                                <td><?= $data['ticket_no']; ?></td>
                                <td>
                                    <strong><?= $data['nama_jenis'] ?></strong><br>
                                    <small class="text-muted"><?= $data['ticket_namalimbah'] ?></small>
                                </td>
                                <td>
                                    <?php if ($data['ticket_status'] == 'belum') { ?>
                                        <span class="badge bg-label-warning">Belum Diproses</span>
                                    <?php } elseif ($data['ticket_status'] == 'diangkut') { ?>
                                        <span class="badge bg-label-info">Sedang Diangkut</span>
                                    <?php } elseif ($data['ticket_status'] == 'diproses') { ?>
                                        <span class="badge bg-label-primary">Diproses</span>
                                    <?php } else { ?>
                                        <span class="badge bg-label-success">Selesai</span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <?php if ($data['payment_status'] == 'none') { ?>
                                        <span class="badge bg-label-secondary">Belum Tersedia</span>
                                    <?php } elseif ($data['payment_status'] == 'unpaid') { ?>
                                        <span class="badge bg-label-danger">Belum Dibayar</span>
                                    <?php } elseif ($data['payment_status'] == 'pending') { ?>
                                        <span class="badge bg-label-warning">Verifikasi Admin</span>
                                    <?php } else { ?>
                                        <span class="badge bg-label-success">Lunas</span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?= $data['ticket_id'] ?>">Detail</button>
                                    <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#trackingModal<?= $data['ticket_id'] ?>">Lacak</button>
                                    <?php if ($data['ticket_status'] == 'selesai') { ?>
                                        <a href="ticket_cetak.php?id=<?= $data['ticket_id'] ?>" target="_blank" class="btn btn-sm btn-success">
                                            <i class="bx bx-download me-1"></i> Cetak
                                        </a>
                                    <?php } else { ?>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $data['ticket_id'] ?>">Edit</button>
                                        <a href="rs_tickets_delete.php?id=<?= $data['ticket_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus ticket ini?')">Hapus</a>
                                    <?php } ?>
                                </td>
                            </tr>

                            <!-- Tracking Modal -->
                            <div class="modal fade" id="trackingModal<?= $data['ticket_id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Tracking Limbah - <?= $data['ticket_no']; ?></h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <?php
                                            $ticket_id = $data['ticket_id'];
                                            $track_query = $conn->query("SELECT * FROM tracking WHERE id_ticket='$ticket_id' ORDER BY tracking_id DESC");
                                            $track_count = $track_query->num_rows;

                                            if ($track_count > 0) {
                                                $i = 0;
                                                while ($track = $track_query->fetch_assoc()) {
                                                    $is_first = ($i == 0);
                                                    $is_last = ($i == ($track_count - 1));

                                                    $dot_color = $is_first ? 'bg-success' : 'bg-primary';
                                                    $text_color = $is_first ? 'text-success' : 'text-primary';
                                                    $line_color = 'border-primary';
                                            ?>
                                                    <div class="d-flex">
                                                        <div class="d-flex flex-column align-items-center me-3">
                                                            <div class="<?= $dot_color ?> rounded-circle p-2 border border-2 border-white z-1"></div>
                                                            <?php if (!$is_last) { ?>
                                                                <div class="border-start border-2 <?= $line_color ?> flex-grow-1 my-n1 opacity-50"></div>
                                                            <?php } ?>
                                                        </div>
                                                        <div class="w-100 <?= $is_last ? 'mb-0' : 'pb-4' ?>">
                                                            <div class="fw-bold <?= $text_color ?> text-capitalize" style="font-size: 1.05rem;">
                                                                <?= $track['tracking_status']; ?>
                                                            </div>
                                                            <div class="small text-muted mb-1">
                                                                <?= $track['tracking_waktu']; ?>
                                                            </div>
                                                            <div class="text-secondary">
                                                                <?= $track['tracking_keterangan']; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                            <?php
                                                    $i++;
                                                }
                                            } else {
                                                echo '<div class="text-center text-muted py-4">Belum ada riwayat tracking.</div>';
                                            }
                                            ?>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Detail Modal -->
                            <div class="modal fade" id="detailModal<?= $data['ticket_id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Detail Ticket & Pembayaran</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">No Ticket</label>
                                                <input type="text" class="form-control" value="<?= $data['ticket_no']; ?>" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Kategori Limbah</label>
                                                <input type="text" class="form-control" value="<?= $data['nama_jenis']; ?>" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Estimasi Berat</label>
                                                <input type="text" class="form-control" value="<?= ucfirst($data['ticket_beratestimasi']); ?>" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Berat Final</label>
                                                <input type="text" class="form-control" value="<?= $data['ticket_beratfinal']; ?> Kg" readonly>
                                            </div>

                                            <hr>

                                            <!-- PAYMENT SECTION -->
                                            <div class="mb-3">
                                                <h6 class="form-label text-primary"><i class="bx bx-money"></i> Status Pembayaran</h6>
                                                <?php if ($data['payment_status'] == 'none') { ?>
                                                    <input type="text" class="form-control" value="Belum Ada Tagihan" readonly>
                                                <?php } elseif ($data['payment_status'] == 'unpaid') { ?>
                                                    <div class="alert alert-warning mb-3">
                                                        <div class="fw-bold fs-5 text-dark">Tagihan: Rp <?= number_format($data['ticket_price'], 0, ',', '.') ?></div>
                                                        <small>Silakan upload bukti transfer agar proses administrasi selesai.</small>
                                                    </div>
                                                    <form action="rs_payment_upload.php" method="POST" enctype="multipart/form-data">
                                                        <input type="hidden" name="ticket_id" value="<?= $data['ticket_id'] ?>">
                                                        <input type="file" name="payment_proof" class="form-control mb-2" accept="image/*" required>
                                                        <button type="submit" class="btn btn-primary w-100">Upload Bukti Bayar</button>
                                                    </form>
                                                <?php } elseif ($data['payment_status'] == 'pending') { ?>
                                                    <div class="alert alert-info">Tagihan sebesar <strong>Rp <?= number_format($data['ticket_price'], 0, ',', '.') ?></strong> sedang diverifikasi oleh Admin.</div>
                                                    <a href="assets/images/payments/<?= $data['payment_proof'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">Lihat Bukti yang Diupload</a>
                                                <?php } elseif ($data['payment_status'] == 'paid') { ?>
                                                    <div class="alert alert-success">Tagihan Lunas (Rp <?= number_format($data['ticket_price'], 0, ',', '.') ?>).</div>
                                                    <a href="assets/images/payments/<?= $data['payment_proof'] ?>" target="_blank" class="btn btn-sm btn-outline-success">Lihat Bukti Bayar</a>
                                                <?php } ?>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?= $data['ticket_id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Ticket</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="rs_tickets_update.php" method="POST" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                <input type="hidden" name="ticket_id" value="<?= $data['ticket_id']; ?>">
                                                <div class="mb-3">
                                                    <label class="form-label">Kategori Limbah</label>
                                                    <select class="form-select" name="id_jenis" required>
                                                        <?php foreach ($kategori_limbah as $k) { ?>
                                                            <option value="<?= $k['id_jenis'] ?>" <?= ($k['id_jenis'] == $data['id_jenis']) ? 'selected' : '' ?>>
                                                                <?= $k['nama_jenis'] ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Nama Spesifik Limbah</label>
                                                    <input type="text" class="form-control" name="ticket_namalimbah" value="<?= $data['ticket_namalimbah'] ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Estimasi Berat</label>
                                                    <select class="form-control" name="ticket_beratestimasi" required>
                                                        <option value="ringan" <?= ($data['ticket_beratestimasi'] == 'ringan') ? 'selected' : ''; ?>>Ringan</option>
                                                        <option value="sedang" <?= ($data['ticket_beratestimasi'] == 'sedang') ? 'selected' : ''; ?>>Sedang</option>
                                                        <option value="berat" <?= ($data['ticket_beratestimasi'] == 'berat') ? 'selected' : ''; ?>>Berat</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Keterangan</label>
                                                    <textarea class="form-control" name="ticket_keterangan" required><?= $data['ticket_keterangan']; ?></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Update Foto Bukti Limbah</label>
                                                    <input type="file" class="form-control" name="ticket_buktirs" accept="image/*">
                                                    <small class="text-muted">Kosongkan jika tidak ingin mengubah foto saat ini.</small>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button class="btn btn-primary" type="submit">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada ticket limbah saat ini.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Buat Ticket Limbah</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="rs_tickets_create.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kategori Limbah</label>
                        <select class="form-select" name="id_jenis" required>
                            <option disabled selected value="">Pilih Kategori</option>
                            <?php foreach ($kategori_limbah as $k) { ?>
                                <option value="<?= $k['id_jenis'] ?>"><?= $k['nama_jenis'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Spesifik Limbah</label>
                        <input type="text" class="form-control" name="ticket_namalimbah" placeholder="Contoh: Jarum suntik" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estimasi Berat</label>
                        <select class="form-control" name="ticket_beratestimasi" required>
                            <option disabled selected>Pilih estimasi berat</option>
                            <option value="ringan">Ringan (0-100kg)</option>
                            <option value="sedang">Sedang (101-500kg)</option>
                            <option value="berat">Berat (>500kg)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" name="ticket_keterangan" required></textarea>
                    </div>
                    <!-- NEW RADIO INPUT: Wujud Limbah -->
                    <div class="mb-3">
                        <label class="form-label d-block">Wujud Limbah</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="ticket_wujud" id="wujudPadat" value="Padat" required>
                            <label class="form-check-label" for="wujudPadat">Padat</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="ticket_wujud" id="wujudCair" value="Cair" required>
                            <label class="form-check-label" for="wujudCair">Cair</label>
                        </div>
                    </div>

                    <!-- NEW CHECKBOX INPUT: Urgent Flag -->
                    <div class="mb-3">
                        <div class="form-check bg-lighter p-3 rounded border">
                            <input class="form-check-input ms-1" type="checkbox" name="is_urgent" id="urgentCheck" value="1">
                            <label class="form-check-label fw-bold text-danger ms-2" for="urgentCheck">
                                Tandai sebagai URGENT
                            </label>
                            <div class="form-text ms-4">Centang jika limbah sangat infeksius dan membutuhkan penjemputan secepatnya.</div>
                        </div>
                    </div>

                    <!-- [ ... Existing input for Foto Bukti Limbah ... ] -->
                    <div class="mb-3">
                        <label class="form-label">Foto Bukti Limbah</label>
                        <input type="file" class="form-control" name="ticket_buktirs" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary" type="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include('_admin_footer.php'); ?>