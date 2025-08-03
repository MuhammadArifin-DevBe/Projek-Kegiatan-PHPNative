<?php
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=daftar-kegiatan.csv');

include '../koneksi.php';

$output = fopen('php://output', 'w');

// Header kolom CSV
fputcsv($output, ['No', 'Nama Kegiatan', 'Jenis Kegiatan', 'Tanggal Mulai', 'Tanggal Selesai', 'Status']);

$no = 1;
$today = date('Y-m-d');
$result = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal_mulai ASC");

while ($row = mysqli_fetch_assoc($result)) {
    $mulai = $row['tanggal_mulai'];
    $selesai = $row['tanggal_selesai'];

    if ($today < $mulai) {
        $status = 'Tertunda';
    } elseif ($today >= $mulai && $today <= $selesai) {
        $status = 'Sedang Berjalan';
    } else {
        $status = 'Selesai';
    }

    fputcsv($output, [$no, $row['nama_kegiatan'], $row['jenis_kegiatan'], $mulai, $selesai, $status]);
    $no++;
}

fclose($output);
exit;
?>
