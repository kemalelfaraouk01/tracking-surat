<?php
include 'config.php';

// Pastikan ada ID surat
if (!isset($_GET['id'])) {
    die("Error: ID Surat tidak ditemukan.");
}

$surat_id = intval($_GET['id']);

// Ambil data detail surat
$stmt = $conn->prepare("SELECT * FROM surat WHERE id = ?");
$stmt->bind_param("i", $surat_id);
$stmt->execute();
$surat = $stmt->get_result()->fetch_assoc();

if (!$surat) {
    die("Error: Surat tidak ditemukan.");
}

// Ambil data log tracking
$log_result = $conn->query("SELECT * FROM tracking_log WHERE surat_id = $surat_id ORDER BY tanggal_aksi DESC");

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Hasil Lacak Surat - Aplikasi Manajemen Surat + Tracking Surat</title>

    <!-- Custom fonts for this template-->
    <link href="template/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="template/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .timeline {
            position: relative;
            padding: 20px 0;
            list-style: none;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #e9ecef;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 20px;
            padding-left: 40px;
        }
        .timeline-item:last-child {
            margin-bottom: 0;
        }
        .timeline-marker {
            position: absolute;
            left: 11px;
            top: 5px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #4e73df;
            border: 3px solid #fff;
        }
        .timeline-content {
            background: #f8f9fc;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #e3e6f0;
        }
        .timeline-content h5 {
            margin-top: 0;
            font-weight: bold;
            color: #4e73df;
        }
        .timeline-content p {
            margin-bottom: 0;
        }
    </style>
</head>

<body class="bg-gradient-light">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Hasil Pelacakan Surat</h1>
                                <p>Nomor Tiket: <strong><?php echo htmlspecialchars($surat['ticket_tracking']); ?></strong></p>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">Informasi Surat</h6>
                                        </div>
                                        <div class="card-body">
                                            <p><strong>Nomor Surat:</strong> <?php echo htmlspecialchars($surat['nomor_surat']); ?></p>
                                            <p><strong>Perihal:</strong> <?php echo htmlspecialchars($surat['perihal']); ?></p>
                                            <p><strong>Pengirim:</strong> <?php echo htmlspecialchars($surat['pengirim']); ?></p>
                                            <p><strong>Tanggal Masuk:</strong> <?php echo date("d-m-Y", strtotime($surat['tanggal_masuk'])); ?></p>
                                            <p><strong>Status Terakhir:</strong> <?php echo htmlspecialchars($surat['status_terakhir']); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">Riwayat Tracking Surat</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="timeline">
                                                <?php if ($log_result->num_rows > 0): ?>
                                                    <?php while ($log = $log_result->fetch_assoc()) : ?>
                                                        <div class="timeline-item">
                                                            <div class="timeline-marker"></div>
                                                            <div class="timeline-content">
                                                                <h5 class="status"><?php echo htmlspecialchars($log['status']); ?></h5>
                                                                <p class="date text-muted"><i class="fas fa-clock fa-sm"></i> <?php echo date("d F Y, H:i", strtotime($log['tanggal_aksi'])); ?></p>
                                                                <?php if (!empty($log['catatan'])): ?>
                                                                    <p class="note mt-2"><strong>Catatan:</strong> <?php echo htmlspecialchars($log['catatan']); ?></p>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    <?php endwhile; ?>
                                                <?php else: ?>
                                                    <p>Belum ada riwayat untuk surat ini.</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <a href="index" class="btn btn-primary btn-user btn-block">
                                &larr; Kembali ke Halaman Utama
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="template/vendor/jquery/jquery.min.js"></script>
    <script src="template/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="template/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="template/js/sb-admin-2.min.js"></script>

</body>

</html>
<?php if(isset($conn)) { $conn->close(); } ?>
