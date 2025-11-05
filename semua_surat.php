<?php
include 'session_check.php'; // Proteksi halaman & ambil data sesi
include 'config.php';

// Tentukan dashboard link berdasarkan role
$dashboard_link = ($role_login == 'admin') ? 'admin_dashboard' : 'staf_dashboard';



// Fungsi untuk mendapatkan kelas badge berdasarkan status
function getBadgeClass($status) {
    switch ($status) {
        case 'Diterima': return 'badge-primary';
        case 'Didisposisi': return 'badge-info';
        case 'Diproses': return 'badge-warning';
        case 'Selesai': return 'badge-success';
        case 'Ditunda': return 'badge-secondary';
        case 'Ditolak': return 'badge-danger';
        default: return 'badge-light';
    }
}

// Ambil data surat yang berstatus 'Selesai'
$result_surat = $conn->query("SELECT * FROM surat WHERE status_terakhir = 'Selesai' ORDER BY id DESC");

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Semua Surat - Manajemen Surat</title>

    <!-- Custom fonts for this template-->
    <link href="template/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="template/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="template/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff !important;
        }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo $dashboard_link; ?>">
                <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-envelope-open-text"></i></div>
                <div class="sidebar-brand-text mx-3">Manajemen Surat</div>
            </a>
            <hr class="sidebar-divider my-0">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $dashboard_link; ?>"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a>
            </li>
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Manajemen Surat</div>
            <li class="nav-item">
                <a class="nav-link" href="surat_masuk"><i class="fas fa-fw fa-inbox"></i><span>Surat Masuk</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="semua_surat"><i class="fas fa-fw fa-envelope"></i><span>Semua Surat</span></a>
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
                    <h1 class="h3 mb-4 text-gray-800">Semua Surat</h1>

                    <?php if (isset($_GET['delete_status'])) : ?>
                        <div class="alert alert-<?php echo htmlspecialchars($_GET['delete_status']); ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars(urldecode($_GET['message'])); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Daftar Surat Selesai</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nomor Tiket</th>
                                            <th>Nomor Surat</th>
                                            <th>Perihal</th>
                                            <th>Pengirim</th>
                                            <th>Tanggal Masuk</th>
                                            <th>Status Terakhir</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1; while ($surat = $result_surat->fetch_assoc()) : ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo htmlspecialchars($surat['ticket_tracking'] ?? '-'); ?></td>
                                                <td><?php echo htmlspecialchars($surat['nomor_surat']); ?></td>
                                                <td><?php echo htmlspecialchars($surat['perihal']); ?></td>
                                                <td><?php echo htmlspecialchars($surat['pengirim']); ?></td>
                                                <td><?php echo date("d-m-Y", strtotime($surat['tanggal_masuk'])); ?></td>
                                                <td><span class="badge <?php echo getBadgeClass($surat['status_terakhir']); ?>"><?php echo htmlspecialchars($surat['status_terakhir']); ?></span></td>
                                                <td>
                                                    <a href="detail?id=<?php echo $surat['id']; ?>" class="btn btn-info btn-sm">Detail</a> 
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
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
    <script src="template/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="template/vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();

            // Auto-hide alerts after 5 seconds
            $('.alert').delay(5000).fadeOut('slow');
        });
    </script>
</body>

</html>
<?php $conn->close(); ?>