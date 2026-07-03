<?php
// Bypass pengecekan login standar agar tidak terkena redirect header() yang salah
$noLogin = 1; 
include('_config.php');

// Verifikasi sesi manual untuk keamanan
if (!isset($_SESSION['user_id'])) {
    die("<h3 style='text-align:center;margin-top:50px;'>Akses ditolak. Silakan login terlebih dahulu.</h3>");
}

$start_date = $_GET['start_date'] ?? date('Y-m-d');
$end_date   = $_GET['end_date'] ?? date('Y-m-d');
$status     = $_GET['status'] ?? 'all';

$user_role  = $_SESSION['user_role'];
$user_id    = $_SESSION['user_id'];

// Karena format ticket_no adalah YYYYMMDD-XX (contoh: 20260623-01)
// Kita konversi format input YYYY-MM-DD menjadi YYYYMMDD untuk memfilter string tiketnya
$start_ymd = str_replace('-', '', $start_date);
$end_ymd   = str_replace('-', '', $end_date);

// Mulai membangun Query
$where_clauses = [];

// 1. Filter Rentang Tanggal Pembuatan Tiket
$where_clauses[] = "SUBSTRING(t.ticket_no, 1, 8) BETWEEN '$start_ymd' AND '$end_ymd'";

// 2. Filter Status
if ($status == 'selesai') {
    $where_clauses[] = "t.ticket_status = 'selesai'";
} elseif ($status == 'diproses') {
    $where_clauses[] = "t.ticket_status IN ('diangkut', 'diproses')";
} elseif ($status == 'belum') {
    $where_clauses[] = "t.ticket_status = 'belum'";
}

// 3. Filter Hak Akses (Jika RS, HANYA tampilkan tiket miliknya)
if ($user_role == 'rs') {
    $where_clauses[] = "t.id_user = '$user_id'";
}

// Gabungkan semua kondisi Where
$where_sql = "WHERE " . implode(' AND ', $where_clauses);

// Eksekusi Query
$sql = "SELECT t.*, j.nama_jenis, u.user_nama 
        FROM ticket t 
        LEFT JOIN jenis_limbah j ON t.id_jenis = j.id_jenis 
        LEFT JOIN user u ON t.id_user = u.user_id 
        $where_sql 
        ORDER BY t.ticket_id ASC";

$query = $conn->query($sql);
$data = $query->fetch_all(MYSQLI_ASSOC);

// Variabel untuk kalkulasi total berat (opsional tapi sangat berguna untuk rekap)
$total_berat_final = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Laporan - <?= $start_date ?> s/d <?= $end_date ?></title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; font-size: 11pt; line-height: 1.4; margin: 0; padding: 20px; }
        .header { text-align: center; border-bottom: 3px double #333; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; padding: 0; color: #2c3e50; font-size: 18pt; }
        .header p { margin: 5px 0 0 0; font-size: 10pt; color: #7f8c8d; }
        .report-title { text-align: center; text-transform: uppercase; font-weight: bold; font-size: 13pt; margin-bottom: 15px; }
        .filter-info { margin-bottom: 20px; font-size: 10pt; }
        .filter-info table td { padding: 3px 15px 3px 0; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 10pt; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 6px; text-align: left; }
        .data-table th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        .data-table td.center { text-align: center; }
        .data-table td.right { text-align: right; font-weight: bold; }
        .status-badge { text-transform: uppercase; font-size: 9pt; font-weight: bold; }

        @media print {
            body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            @page { size: landscape; margin: 15mm; } /* Menggunakan orientasi landscape agar tabel lebar muat */
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>ECOMEDCARE</h2>
        <p>Sistem Manajemen & Pengolahan Limbah Medis Terpadu</p>
    </div>

    <div class="report-title">LAPORAN REKAPITULASI PENGOLAHAN LIMBAH</div>

    <div class="filter-info">
        <table>
            <tr>
                <td><strong>Periode Tanggal</strong></td>
                <td>: <?= date('d M Y', strtotime($start_date)) ?> - <?= date('d M Y', strtotime($end_date)) ?></td>
            </tr>
            <tr>
                <td><strong>Filter Status</strong></td>
                <td>: <?= strtoupper($status == 'all' ? 'Semua Status' : $status) ?></td>
            </tr>
            <tr>
                <td><strong>Cakupan Data</strong></td>
                <td>: <?= $user_role == 'rs' ? htmlspecialchars($_SESSION['user_nama']) : 'SELURUH INSTANSI / RS' ?></td>
            </tr>
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="12%">No. Tiket</th>
                <th width="10%">Tgl Dibuat</th>
                <th width="18%">Nama Instansi / RS</th>
                <th width="15%">Kategori Limbah</th>
                <th width="15%">Spesifik Limbah</th>
                <th width="9%">Estimasi</th>
                <th width="9%">Berat Final</th>
                <th width="9%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(count($data) > 0) {
                $no = 1;
                foreach($data as $row) { 
                    // Ekstrak tanggal dari Nomor Tiket (YYYYMMDD) untuk kolom Tgl Dibuat
                    $tgl_dibuat_raw = substr($row['ticket_no'], 0, 8);
                    $tgl_dibuat = date('d/m/Y', strtotime($tgl_dibuat_raw));
                    
                    // Kalkulasi Total Berat (hanya untuk tiket yang sudah selesai & memiliki berat)
                    if ($row['ticket_status'] == 'selesai') {
                        $total_berat_final += (float)$row['ticket_beratfinal'];
                    }
            ?>
            <tr>
                <td class="center"><?= $no++ ?></td>
                <td class="center" style="font-weight: bold;"><?= $row['ticket_no'] ?></td>
                <td class="center"><?= $tgl_dibuat ?></td>
                <td><?= htmlspecialchars($row['user_nama']) ?></td>
                <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                <td><?= htmlspecialchars($row['ticket_namalimbah']) ?></td>
                <td class="center"><?= ucfirst($row['ticket_beratestimasi']) ?></td>
                <td class="right"><?= $row['ticket_beratfinal'] > 0 ? $row['ticket_beratfinal'] . ' Kg' : '-' ?></td>
                <td class="center status-badge"><?= $row['ticket_status'] ?></td>
            </tr>
            <?php 
                } 
            } else { 
            ?>
            <tr>
                <td colspan="9" class="center" style="padding: 20px;">Tidak ada data yang ditemukan pada rentang tanggal dan status tersebut.</td>
            </tr>
            <?php } ?>
        </tbody>
        
        <?php if(count($data) > 0) { ?>
        <tfoot>
            <tr>
                <td colspan="7" class="right">TOTAL BERAT LIMBAH SELESAI DIPROSES:</td>
                <td class="right" style="font-size: 11pt; color: #2ecc71;"><?= $total_berat_final ?> Kg</td>
                <td></td>
            </tr>
        </tfoot>
        <?php } ?>
    </table>

    <div style="margin-top: 40px; text-align: right; font-size: 10pt;">
        <p>Dicetak pada: <?= date('d F Y H:i:s') ?></p>
        <p>Oleh: <strong><?= htmlspecialchars($_SESSION['user_nama']) ?></strong> (<?= strtoupper($_SESSION['user_role']) ?>)</p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };

        window.onafterprint = function() {
            window.close(); // Tab menutup otomatis setelah print dialog hilang
        };
    </script>
</body>
</html>