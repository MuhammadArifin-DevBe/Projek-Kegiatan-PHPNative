<?php
require_once '../vendor/autoload.php';
include '../koneksi.php';

use Mpdf\Mpdf;

$mpdf = new Mpdf();

// Header HTML
$html = "<h3 style='text-align: center;'>Daftar Kegiatan</h3>";
$html .= "<table border='1' cellpadding='8' cellspacing='0' width='100%'>
            <thead>
                <tr style='background-color: #f2f2f2;'>
                    <th>No</th>
                    <th>Nama Kegiatan</th>
                    <th>Jenis Kegiatan</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>";

$no = 1;
$today = date('Y-m-d');
$result = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal_mulai ASC");

while ($row = mysqli_fetch_assoc($result)) {
    $mulai = $row['tanggal_mulai'];
    $selesai = $row['tanggal_selesai'];

    // Hitung status berdasarkan tanggal hari ini
    if ($today < $mulai) {
        $status = 'Tertunda';
    } elseif ($today >= $mulai && $today <= $selesai) {
        $status = 'Sedang Berjalan';
    } else {
        $status = 'Selesai';
    }

    $html .= "<tr>
                <td>{$no}</td>
                <td>{$row['nama_kegiatan']}</td>
                <td>{$row['jenis_kegiatan']}</td>
                <td>{$mulai}</td>
                <td>{$selesai}</td>
                <td>{$status}</td>
              </tr>";
    $no++;
}

$html .= "</tbody></table>";

// Buat dan download file PDF
$mpdf->WriteHTML($html);
$mpdf->Output("daftar-kegiatan.pdf", "D"); // Langsung download
