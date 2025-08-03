<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=daftar-kegiatan.xls");

include '../koneksi.php';

echo "<table border='1'>
<tr>
    <th>No</th>
    <th>Nama Kegiatan</th>
    <th>Jenis Kegiatan</th>
    <th>Tanggal Mulai</th>
    <th>Tanggal Selesai</th>
    <th>Status</th>
</tr>";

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

    echo "<tr>
        <td>{$no}</td>
        <td>{$row['nama_kegiatan']}</td>
        <td>{$row['jenis_kegiatan']}</td>
        <td>{$mulai}</td>
        <td>{$selesai}</td>
        <td>{$status}</td>
    </tr>";
    $no++;
}

echo "</table>";
?>
