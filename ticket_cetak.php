<?php
// Menggunakan bypass login manual khusus karena halaman ini akan langsung mencetak/menutup diri
$noLogin = 1; 
include('_config.php');

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    die("<h3 style='text-align:center;margin-top:50px;'>Akses ditolak. Silakan login terlebih dahulu.</h3>");
}

$user_id   = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];
$ticket_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data detail ticket, join dengan jenis_limbah dan user (untuk nama RS)
$sql = "SELECT t.*, j.nama_jenis, u.user_nama 
        FROM ticket t 
        LEFT JOIN jenis_limbah j ON t.id_jenis = j.id_jenis 
        LEFT JOIN user u ON t.id_user = u.user_id 
        WHERE t.ticket_id = $ticket_id LIMIT 1";

$query = $conn->query($sql);

if ($query->num_rows == 0) {
    die("<h3 style='text-align:center;margin-top:50px;'>Data ticket tidak ditemukan.</h3>");
}

$ticket = $query->fetch_assoc();

// VALIDASI AKSES: Jika role-nya RS, pastikan hanya bisa mencetak tiket miliknya sendiri
if ($user_role == 'rs' && $ticket['id_user'] != $user_id) {
    die("<h3 style='text-align:center;margin-top:50px;'>Akses Ditolak! Anda tidak berhak mengakses laporan instansi lain.</h3>");
}

// Pastikan ticket sudah selesai diproses sebelum dicetak
if ($ticket['ticket_status'] != 'selesai') {
    die("<h3 style='text-align:center;margin-top:50px;'>Laporan belum tersedia. Ticket belum selesai diproses.</h3>");
}

// Ambil riwayat pelacakan (Tracking History) untuk lampiran laporan
$tracking_query = $conn->query("SELECT * FROM tracking WHERE id_ticket = $ticket_id ORDER BY tracking_waktu ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Manifest - <?= $ticket['ticket_no'] ?></title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; font-size: 12pt; line-height: 1.5; }
        .wrapper { padding: 10px; max-width: 800px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 3px double #333; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; padding: 0; color: #2c3e50; font-size: 20pt; }
        .header p { margin: 5px 0 0 0; font-size: 10pt; color: #7f8c8d; }
        .title { text-align: center; text-transform: uppercase; font-weight: bold; font-size: 14pt; margin-bottom: 25px; text-decoration: underline; }
        .info-table, .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .info-table td { padding: 5px 0; vertical-align: top; }
        .info-table td.label { width: 25%; font-weight: bold; }
        .info-table td.colon { width: 3%; }
        .data-table th, .data-table td { border: 1px solid #bdc3c7; padding: 8px; text-align: left; }
        .data-table th { background-color: #f2f2f2; font-weight: bold; }
        .ttd-container { width: 100%; margin-top: 50px; }
        .ttd-box { width: 45%; float: left; text-align: center; }
        .ttd-box.right { float: right; }
        .ttd-space { height: 80px; }
        .clear { clear: both; }

        /* PENGATURAN KHUSUS UNTUK MESIN CETAK (PRINTER) */
        @media print {
            /* Memaksa printer untuk mencetak warna background (seperti badge Selesai dan header tabel) */
            body { 
                -webkit-print-color-adjust: exact !important; 
                print-color-adjust: exact !important; 
            }
            @page { 
                size: A4; /* Mengatur ukuran kertas bawaan */
                margin: 15mm; 
            }
        }
    </style>
</head>
<body>

    <div class="wrapper">
        <div class="header">
            <h2>ECOMEDCARE</h2>
            <p>Sistem Manajemen & Pengolahan Limbah Medis Terpadu</p>
            <p>Email: support@ecomedcare.com | Manifest Pelaporan Elektronik</p>
        </div>

        <div class="title">Manifest Akhir Pengolahan Limbah Medis</div>

        <table class="info-table">
            <tr>
                <td class="label">No. Tiket Manifest</td>
                <td class="colon">:</td>
                <td style="font-weight: bold; color: #c0392b;"><?= $ticket['ticket_no'] ?></td>
            </tr>
            <tr>
                <td class="label">Nama Instansi / RS</td>
                <td class="colon">:</td>
                <td><?= htmlspecialchars($ticket['user_nama']) ?></td>
            </tr>
            <tr>
                <td class="label">Tanggal Selesai</td>
                <td class="colon">:</td>
                <td><?= date('d F Y', strtotime($ticket['ticket_tanggalselesai'])) ?></td>
            </tr>
            <tr>
                <td class="label">Status Akhir</td>
                <td class="colon">:</td>
                <td><span style="background-color:#2ecc71; color:white; padding: 2px 8px; border-radius:3px; font-size:10pt;">SELESAI DIPROSES</span></td>
            </tr>
        </table>

        <h4 style="margin-bottom: 8px; border-bottom: 1px solid #333; padding-bottom: 4px;">Detail Muatan Limbah</h4>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kategori Limbah</th>
                    <th>Nama Spesifik Limbah</th>
                    <th>Estimasi Berat Awal</th>
                    <th>Berat Riil (Final)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= htmlspecialchars($ticket['nama_jenis']) ?></td>
                    <td><?= htmlspecialchars($ticket['ticket_namalimbah']) ?></td>
                    <td>U/ Kategori <?= ucfirst($ticket['ticket_beratestimasi']) ?></td>
                    <td style="font-weight: bold;"><?= $ticket['ticket_beratfinal'] ?> Kg</td>
                </tr>
            </tbody>
        </table>

        <h4 style="margin-bottom: 8px; margin-top: 30px; border-bottom: 1px solid #333; padding-bottom: 4px;">Log Jejak Pelacakan (Tracking History)</h4>
        <table class="data-table" style="font-size: 10pt;">
            <thead>
                <tr>
                    <th width="25%">Waktu Aktivitas</th>
                    <th width="20%">Status</th>
                    <th>Keterangan Sistem</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($track = $tracking_query->fetch_assoc()) { ?>
                    <tr>
                        <td><?= date('d-m-Y H:i', strtotime($track['tracking_waktu'])) ?> WIB</td>
                        <td style="text-transform: uppercase; font-weight: bold;"><?= $track['tracking_status'] ?></td>
                        <td><?= htmlspecialchars($track['tracking_keterangan']) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="ttd-container">
            <div class="ttd-box">
                <p>Perwakilan Instansi / RS</p>
                <div class="ttd-space"></div>
                <p>_______________________</p>
                <p style="font-size: 9pt; color:#7f8c8d;">Otorisasi Manajemen Rumah Sakit</p>
            </div>
            <div class="ttd-box right">
                <p>Petugas Pengolahan Limbah</p>
                <div class="ttd-space"></div>
                <p>_______________________</p>
                <p style="font-size: 9pt; color:#7f8c8d;">EcoMedCare Officer</p>
            </div>
            <div class="clear"></div>
        </div>
    </div>

    <script>
        // Saat halaman selesai dimuat, langsung buka pop-up print bawaan browser
        window.onload = function() {
            window.print();
        };

        // Event ini mendeteksi jika jendela print ditutup (baik setelah menekan tombol "Print" maupun "Cancel")
        window.onafterprint = function() {
            window.close(); // Tab akan menutup dirinya sendiri
        };
    </script>
</body>
</html>