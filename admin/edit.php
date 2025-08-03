<?php
include '../session.php';
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kegiatan WHERE id=$id"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = $_POST['nama'];
  $jenis = $_POST['jenis'];
  $mulai = $_POST['mulai'];
  $selesai = $_POST['selesai'];

  $query = "UPDATE kegiatan SET 
            nama_kegiatan='$nama', jenis_kegiatan='$jenis', 
            tanggal_mulai='$mulai', tanggal_selesai='$selesai' 
            WHERE id=$id";
  mysqli_query($conn, $query);

  header("Location: dashboard.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Kegiatan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Edit Kegiatan</h3>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Nama Kegiatan</label>
      <input type="text" name="nama" value="<?= $data['nama_kegiatan'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Jenis Kegiatan</label>
      <input type="text" name="jenis" value="<?= $data['jenis_kegiatan'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Tanggal Mulai</label>
      <input type="datetime-local" name="mulai" value="<?= date('Y-m-d\TH:i', strtotime($data['tanggal_mulai'])) ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Tanggal Selesai</label>
      <input type="datetime-local" name="selesai" value="<?= date('Y-m-d\TH:i', strtotime($data['tanggal_selesai'])) ?>" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
