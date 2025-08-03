<?php
include '../session.php';
include '../koneksi.php';

// Cek apakah user bukan admin
if ($_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Selamat datang, <?= $_SESSION['username'] ?? 'User' ?></h3>
            <a href="../logout.php" class="btn btn-danger">Logout</a>
        </div>

        <div class="card">
            <div class="card-header">
                Daftar Kegiatan
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kegiatan</th>
                            <th>Jenis</th>
                            <th>Tgl Mulai</th>
                            <th>Tgl Selesai</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $result = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal_mulai ASC");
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
                    </tr>";
                            $no++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>