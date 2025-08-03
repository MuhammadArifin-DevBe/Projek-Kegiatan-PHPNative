<?php
include '../session.php';
include '../koneksi.php';

// Ambil semua kegiatan dari database (support rentang tanggal)
$eventResult = mysqli_query($conn, "SELECT nama_kegiatan, tanggal_mulai, tanggal_selesai FROM kegiatan");
$events = [];
while ($row = mysqli_fetch_assoc($eventResult)) {
    $events[] = [
        'title' => $row['nama_kegiatan'],
        'start' => date('Y-m-d', strtotime($row['tanggal_mulai'])),
        'end'   => date('Y-m-d', strtotime($row['tanggal_selesai'] . ' +1 day')) // end bersifat eksklusif di FullCalendar
    ];
}

// Simpan data kegiatan baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = $_POST['nama'];
    $jenis   = $_POST['jenis'];
    $mulai   = $_POST['mulai'];
    $selesai = $_POST['selesai'];

    $query = "INSERT INTO kegiatan (nama_kegiatan, jenis_kegiatan, tanggal_mulai, tanggal_selesai) 
              VALUES ('$nama', '$jenis', '$mulai', '$selesai')";
    mysqli_query($conn, $query);

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Kegiatan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- FullCalendar -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />

    <style>
        #previewKalender {
            min-height: 500px;
            height: 500px;
            overflow-y: auto;
            border: 1px solid #ddd;
            padding: 10px;
            background: #f8f9fa;
        }

        .fc-daygrid-day-number {
            color: #000 !important;
            /* jadi hitam */
            font-weight: normal;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <h3>Tambah Kegiatan</h3>
        <div class="row">
            <!-- Form Input -->
            <div class="col-md-8">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Kegiatan</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Kegiatan</label>
                        <input type="text" name="jenis" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="text" name="mulai" id="mulai" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="text" name="selesai" id="selesai" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>

            <!-- Kalender -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">Kalender Kegiatan</div>
                    <div class="card-body">
                        <div id="previewKalender"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

    <script>
        // Inisialisasi Flatpickr (tanpa jam)
        flatpickr("#mulai", {
            enableTime: false,
            dateFormat: "Y-m-d",
        });
        flatpickr("#selesai", {
            enableTime: false,
            dateFormat: "Y-m-d",
        });

        // Inisialisasi FullCalendar
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('previewKalender');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'id',
                height: 'auto',
                events: <?= json_encode($events, JSON_UNESCAPED_UNICODE) ?>
            });

            console.log("Event data:", <?= json_encode($events) ?>);
            calendar.render();
        });
    </script>
</body>

</html>