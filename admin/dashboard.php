<?php
include '../session.php';
include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <div class="container mt-4">
    <h3>Dashboard Admin</h3>
    <a href="tambah.php" class="btn btn-success mb-3">Tambah Kegiatan</a>
    <a href="../logout.php" class="btn btn-danger mb-3 float-end">Logout</a>

    <div class="mb-3">
      <a href="cetak_pdf.php" class="btn btn-danger">Cetak PDF</a>
      <a href="export_excel.php" class="btn btn-success">Export Excel</a>
      <a href="export_csv.php" class="btn btn-primary">Export CSV</a>
    </div>

    <table class="table table-bordered">
      <thead>
        <tr class="text-center">
          <th>No</th>
          <th>Nama Kegiatan</th>
          <th>Jenis</th>
          <th>Tgl Mulai</th>
          <th>Tgl Selesai</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="text-center">
        <?php
        $no = 1;
        $result = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal_mulai DESC");
        $today = date('Y-m-d');

        while ($row = mysqli_fetch_assoc($result)) {
          $mulai = $row['tanggal_mulai'];
          $selesai = $row['tanggal_selesai'];

          if ($today < $mulai) {
            $status = 'Tertunda';
            $badge = 'secondary';
          } elseif ($today >= $mulai && $today <= $selesai) {
            $status = 'Sedang Berjalan';
            $badge = 'primary';
          } else {
            $status = 'Selesai';
            $badge = 'success';
          }

          echo "<tr>
          <td>{$no}</td>
          <td>{$row['nama_kegiatan']}</td>
          <td>{$row['jenis_kegiatan']}</td>
          <td>{$mulai}</td>
          <td>{$selesai}</td>
          <td><span class='badge bg-{$badge}'>{$status}</span></td>
          <td>
            <a href='edit.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
            <a href='hapus.php?id={$row['id']}' onclick='return confirm(\"Yakin hapus?\")' class='btn btn-danger btn-sm'>Hapus</a>
          </td>
        </tr>";
          $no++;
        }
        ?>
      </tbody>
    </table>
  </div>
</body>

</html>