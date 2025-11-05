<?php
include 'session_check.php'; // Proteksi halaman & ambil data sesi
include 'config.php';

// Tentukan dashboard link berdasarkan role
$dashboard_link = ($role_login == 'admin') ? 'admin_dashboard' : 'staf_dashboard';

// Pastikan ada ID surat
if (!isset($_GET['id'])) {
    die("Error: ID Surat tidak ditemukan.");
}

$surat_id = intval($_GET['id']);

// Cek jika ada form submit (Update Status)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $status_baru = $_POST['status'];
    $catatan = $_POST['catatan'];

    // Ambil nama user yang login dari session (sudah ada dari session_check.php)
    $oleh_user = $nama_login;
    $tanggal_aksi = date('Y-m-d H:i:s');

    // 1. Insert ke tracking_log
    $stmt_log = $conn->prepare("INSERT INTO tracking_log (surat_id, tanggal_aksi, status, catatan, oleh_user) VALUES (?, ?, ?, ?, ?)");
    $stmt_log->bind_param("issss", $surat_id, $tanggal_aksi, $status_baru, $catatan, $oleh_user);
    $stmt_log->execute();

    // 2. Update status_terakhir di tabel surat
    $stmt_surat = $conn->prepare("UPDATE surat SET status_terakhir = ? WHERE id = ?");
    $stmt_surat->bind_param("si", $status_baru, $surat_id);
    $stmt_surat->execute();

    $stmt_log->close();
    $stmt_surat->close();

    header("Location: detail?id=" . $surat_id); // Refresh halaman
    exit();
}


// Ambil data detail surat
$stmt = $conn->prepare("SELECT * FROM surat WHERE id = ?");
$stmt->bind_param("i", $surat_id);
$stmt->execute();
$surat = $stmt->get_result()->fetch_assoc();

if (!$surat) {
    die("Error: Surat tidak ditemukan.");
}

// Ambil data log tracking
$log_result = $conn->query("SELECT * FROM tracking_log WHERE surat_id = $surat_id ORDER BY tanggal_aksi ASC");

// Tentukan halaman kembali
if (isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER'])) {
    $back_to_page = $_SERVER['HTTP_REFERER'];
} else {
    // Fallback jika referer tidak ada
    if ($surat['status_terakhir'] == 'Selesai') {
        $back_to_page = 'semua_surat';
    } else {
        $back_to_page = 'surat_masuk';
    }
}

?>
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Aplikasi Tracking Surat">
    <meta name="author" content="">

    <title>Detail Surat - Aplikasi Manajemen Surat + Tracking Surat</title>

    <!-- Custom fonts for this template-->
    <link href="template/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="template/css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="template/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo $dashboard_link; ?>">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Manajemen Surat</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $dashboard_link; ?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <?php if ($role_login == 'admin') : ?>
            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Manajemen Surat
            </div>

            <!-- Nav Item - Surat Masuk -->
            <li class="nav-item">
                <a class="nav-link" href="surat_masuk">
                    <i class="fas fa-fw fa-inbox"></i>
                    <span>Surat Masuk</span></a>
            </li>

            <!-- Nav Item - Semua Surat -->
            <li class="nav-item">
                <a class="nav-link" href="semua_surat">
                    <i class="fas fa-fw fa-envelope"></i>
                    <span>Semua Surat</span></a>
            </li>

            <?php if ($role_login == 'admin') : ?>
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Administrasi
            </div>

            <li class="nav-item">
                <a class="nav-link" href="kelola_user"><i class="fas fa-fw fa-users"></i><span>Kelola User</span></a>
            </li>
            <?php endif; ?>
            <?php endif; ?>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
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

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Detail Surat</h1>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Informasi Surat</h6>
                                </div>
                                <div class="card-body">
                                    <p><strong>ID Surat:</strong> <?php echo htmlspecialchars($surat['id']); ?></p>
                                    <p><strong>Nomor Surat:</strong> <?php echo htmlspecialchars($surat['nomor_surat']); ?></p>
                                    <p><strong>Perihal:</strong> <?php echo htmlspecialchars($surat['perihal']); ?></p>
                                    <p><strong>Pengirim:</strong> <?php echo htmlspecialchars($surat['pengirim']); ?></p>
                                    <p><strong>Tanggal Masuk:</strong> <?php echo date("d-m-Y", strtotime($surat['tanggal_masuk'])); ?></p>
                                    <p><strong>Status Terakhir:</strong> <?php echo htmlspecialchars($surat['status_terakhir']); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <?php if ($surat['status_terakhir'] != 'Selesai'): ?>
                                <div class="card shadow mb-4">
                                    <div class="card-header py-3">
                                        <h6 class="m-0 font-weight-bold text-primary">Update Status / Disposisi</h6>
                                    </div>
                                    <div class="card-body">
                                        <form id="updateStatusForm" action="detail?id=<?php echo $surat_id; ?>" method="POST">
                                            <input type="hidden" name="update_status" value="1">
                                            <div class="form-group">
                                                <label>Status/Aksi Baru:</label>
                                                <select name="status" class="form-control" required>
                                                    <option value="">-- Pilih Status --</option>
                                                    <option value="Diterima">Diterima</option>
                                                    <option value="Didisposisi">Didisposisi</option>
                                                    <option value="Diproses">Diproses</option>
                                                    <option value="Selesai">Selesai</option>
                                                    <option value="Ditunda">Ditunda</option>
                                                    <option value="Ditolak">Ditolak</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Catatan (Opsional):</label>
                                                <textarea name="catatan" class="form-control"></textarea>
                                            </div>
                                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#updateStatusModal">Update Status</button>
                                        </form>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="card shadow mb-4">
                                    <div class="card-header py-3">
                                        <h6 class="m-0 font-weight-bold text-primary">Update Status / Disposisi</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="alert alert-info">Proses untuk surat ini sudah selesai dan tidak dapat diubah lagi.</div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Riwayat Tracking Surat</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Tanggal Aksi</th>
                                            <th>Status</th>
                                            <th>Catatan</th>
                                            <th>Oleh User</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($log = $log_result->fetch_assoc()) : ?>
                                            <tr>
                                                <td><?php echo date("d-m-Y H:i:s", strtotime($log['tanggal_aksi'])); ?></td>
                                                <td><?php echo htmlspecialchars($log['status']); ?></td>
                                                <td><?php echo htmlspecialchars($log['catatan'] ?? ''); ?></td>
                                                <td><?php echo htmlspecialchars($log['oleh_user']); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <a href="<?php echo $back_to_page; ?>" class="btn btn-secondary mt-3">&larr; Kembali</a>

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
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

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

    <!-- Update Status Modal-->
    <div class="modal fade" id="updateStatusModal" tabindex="-1" role="dialog" aria-labelledby="updateStatusModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateStatusModalLabel">Konfirmasi Update Status</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Apakah Anda yakin ingin memperbarui status surat ini? Tindakan ini akan dicatat dalam riwayat.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <a class="btn btn-primary" href="#" id="confirmUpdateBtn">Ya, Update</a>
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

    <!-- Page level plugins -->
    <script src="template/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="template/vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();

            // Handle the click on the modal's confirm button
            $('#confirmUpdateBtn').on('click', function(e) {
                e.preventDefault(); // Prevent default anchor behavior
                // Submit the form
                $('#updateStatusForm').submit();
            });
        });
    </script>

</body>

</html>
<?php if(isset($conn)) { $conn->close(); } ?>
