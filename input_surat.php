<?php
include 'session_check.php'; // Proteksi halaman & ambil data sesi
include 'config.php';

// Hanya admin yang bisa mengakses halaman ini
if ($role_login != 'admin') {
    header("Location: staf_dashboard");
    exit();
}

// Logika untuk Tambah Surat (hanya admin)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah_surat'])) {
    $nomor_surat = $_POST['nomor_surat'];
    $perihal = $_POST['perihal'];
    $pengirim = $_POST['pengirim'];
    $tanggal_masuk = $_POST['tanggal_masuk'];

    // --- Generate Nomor Tiket Sesuai Format ---
    $today_date = date('Y-m-d');
    $ticket_date_part = date('dmY');
    $count_stmt = $conn->prepare("SELECT COUNT(id) as count_today FROM surat WHERE DATE(created_at) = ?");
    $count_stmt->bind_param("s", $today_date);
    $count_stmt->execute();
    $result = $count_stmt->get_result();
    $row = $result->fetch_assoc();
    $count_today = $row['count_today'];
    $count_stmt->close();
    $next_seq = str_pad($count_today + 1, 2, '0', STR_PAD_LEFT);
    $ticket_tracking = '#' . $next_seq . $ticket_date_part;
    // --- Selesai Generate Nomor Tiket ---

    $status_awal = "Diterima";
    $user_awal = $nama_login;

    $stmt = $conn->prepare("INSERT INTO surat (ticket_tracking, nomor_surat, perihal, pengirim, tanggal_masuk, status_terakhir) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $ticket_tracking, $nomor_surat, $perihal, $pengirim, $tanggal_masuk, $status_awal);
    $stmt->execute();
    $surat_id_baru = $stmt->insert_id;

    $tanggal_aksi = date('Y-m-d H:i:s');
    $stmt_log = $conn->prepare("INSERT INTO tracking_log (surat_id, tanggal_aksi, status, oleh_user) VALUES (?, ?, ?, ?)");
    $stmt_log->bind_param("isss", $surat_id_baru, $tanggal_aksi, $status_awal, $user_awal);
    $stmt_log->execute();

    $stmt->close();
    $stmt_log->close();

    header("Location: semua_surat?status=sukses_tambah");
    exit();
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Input Surat Baru - Manajemen Surat</title>

    <!-- Custom fonts for this template-->
    <link href="template/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="template/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="admin_dashboard">
                <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-envelope-open-text"></i></div>
                <div class="sidebar-brand-text mx-3">Manajemen Surat</div>
            </a>
            <hr class="sidebar-divider my-0">
            <li class="nav-item">
                <a class="nav-link" href="admin_dashboard"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a>
            </li>
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Manajemen Surat</div>
            <li class="nav-item active">
                <a class="nav-link" href="input_surat"><i class="fas fa-fw fa-plus-circle"></i><span>Input Surat Baru</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="surat_masuk"><i class="fas fa-fw fa-inbox"></i><span>Surat Masuk</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="semua_surat"><i class="fas fa-fw fa-envelope"></i><span>Semua Surat</span></a>
            </li>
            <hr class="sidebar-divider d-none d-md-block">
            <div class="text-center d-none d-md-inline"><button class="rounded-circle border-0" id="sidebarToggle"></button></div>
        </ul>
        <!-- End of Sidebar -->

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3"><i class="fa fa-bars"></i></button>
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo htmlspecialchars($nama_login); ?></span>
                                <img class="img-profile rounded-circle" src="template/img/undraw_profile.svg">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal"><i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>Logout</a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Input Surat Baru</h1>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Form Input Surat Baru</h6>
                        </div>
                        <div class="card-body">
                            <form action="input_surat" method="POST">
                                <input type="hidden" name="tambah_surat" value="1">
                                <div class="form-group">
                                    <label>Nomor Surat:</label>
                                    <input type="text" name="nomor_surat" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Perihal:</label>
                                    <input type="text" name="perihal" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Pengirim:</label>
                                    <input type="text" name="pengirim" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Tanggal Masuk:</label>
                                    <input type="date" name="tanggal_masuk" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan Surat</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website <?php echo date("Y"); ?></span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->
        </div>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Siap untuk Keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">Pilih "Logout" di bawah ini jika Anda siap untuk mengakhiri sesi Anda saat ini.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <a class="btn btn-primary" href="logout">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="template/vendor/jquery/jquery.min.js"></script>
    <script src="template/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="template/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="template/js/sb-admin-2.min.js"></script>
</body>

</html>
<?php if(isset($conn)) { $conn->close(); } ?>
