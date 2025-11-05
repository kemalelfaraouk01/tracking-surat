<?php
session_start();
include 'config.php'; // Sertakan config untuk koneksi db

$error_message = '';

// Logika untuk Lacak Tiket
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['lacak_tiket'])) {
    $nomor_tiket = $_POST['nomor_tiket'];

    if (!empty($nomor_tiket)) {
        $stmt = $conn->prepare("SELECT id FROM surat WHERE ticket_tracking = ?");
        $stmt->bind_param("s", $nomor_tiket);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $surat = $result->fetch_assoc();
            // Redirect ke halaman lacak tanpa menyertakan session check untuk publik
            header("Location: lacak?id=" . $surat['id']);
            exit();
        } else {
            $error_message = "Nomor tiket tidak ditemukan atau tidak valid.";
        }
        $stmt->close();
    } else {
        $error_message = "Silakan masukkan nomor tiket.";
    }
}

// Jika user sudah login, redirect ke dashboard yang sesuai
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: admin_dashboard');
    } else {
        header('Location: staf_dashboard');
    }
    exit();
}
?>
<!DOCTYPE html>
<html class="no-js" lang="">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Aplikasi Tracking Surat</title>
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Place favicon.ico in the root directory -->

    <!-- ========================= CSS here ========================= -->
    <link rel="stylesheet" href="landingpage/assets/css/bootstrap-5.0.0-alpha-2.min.css" />
    <link rel="stylesheet" href="landingpage/assets/css/LineIcons.2.0.css" />
    <link rel="stylesheet" href="landingpage/assets/css/animate.css" />
    <link rel="stylesheet" href="landingpage/assets/css/lindy-uikit.css" />
</head>

<body>
    <!--[if lte IE 9]>
      <p class="browserupgrade">
        You are using an <strong>outdated</strong> browser. Please
        <a href="https://browsehappy.com/">upgrade your browser</a> to improve
        your experience and security.
      </p>
    <![endif]-->

    <!-- ========================= preloader start ========================= -->
    <div class="preloader">
        <div class="loader">
            <div class="spinner">
                <div class="spinner-container">
                    <div class="spinner-rotator">
                        <div class="spinner-left">
                            <div class="spinner-circle"></div>
                        </div>
                        <div class="spinner-right">
                            <div class="spinner-circle"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ========================= preloader end ========================= -->

    <!-- ========================= hero-section-wrapper-2 start ========================= -->
    <section id="home" class="hero-section-wrapper-2">

        <!-- ========================= header-2 start ========================= -->
        <header class="header header-2">
            <div class="navbar-area">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-12">
                            <nav class="navbar navbar-expand-lg">
                                <a class="navbar-brand" href="index.php">
                                    <img src="landingpage/assets/img/logo/logo.svg" alt="Logo" />
                                </a>
                                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent2" aria-controls="navbarSupportedContent2" aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="toggler-icon"></span>
                                    <span class="toggler-icon"></span>
                                    <span class="toggler-icon"></span>
                                </button>

                                <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent2">
                                    <ul id="nav2" class="navbar-nav ml-auto">
                                        <li class="nav-item">
                                            <a class="page-scroll" href="#home">Home</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="page-scroll" href="#services">Services</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="page-scroll" href="#about">About</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="page-scroll" href="#tracking">Lacak Surat</a>
                                        </li>
                                    </ul>
                                    <a href="../login" class="button button-sm radius-10 d-none d-lg-flex">Masuk Aplikasi</a>
                                </div>
                                <!-- navbar collapse -->
                            </nav>
                            <!-- navbar -->
                        </div>
                    </div>
                    <!-- row -->
                </div>
                <!-- container -->
            </div>
            <!-- navbar area -->
        </header>
        <!-- ========================= header-2 end ========================= -->

        <!-- ========================= hero-2 start ========================= -->
        <div class="hero-section hero-style-2">
            <div class="container">
                <div class="row align-items-end">
                    <div class="col-lg-6">
                        <div class="hero-content-wrapper">
                            <h4 class="wow fadeInUp" data-wow-delay=".2s">Selamat Datang di</h4>
                            <h2 class="mb-30 wow fadeInUp" data-wow-delay=".4s">Aplikasi Tracking Surat</h2>
                            <p class="mb-50 wow fadeInUp" data-wow-delay=".6s">Kelola dan lacak surat masuk Anda dengan mudah dan efisien. Klik tombol di bawah untuk masuk ke aplikasi.</p>
                            <div class="buttons">
                                <a href="login" class="button button-lg radius-10 wow fadeInUp" data-wow-delay=".7s">Masuk Aplikasi</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-image">
                            <img src="landingpage/assets/img/hero/hero-2/hero-img.svg" alt="" class="wow fadeInRight" data-wow-delay=".2s">
                            <img src="landingpage/assets/img/hero/hero-2/paattern.svg" alt="" class="shape shape-1">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ========================= hero-2 end ========================= -->

    </section>
    <!-- ========================= hero-section-wrapper-2 end ========================= -->

    <!-- ========================= feature style-2 start ========================= -->
    <section id="services" class="feature-section feature-style-2">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-xl-7 col-lg-10 col-md-9">
                            <div class="section-title mb-60">
                                <h3 class="mb-15 wow fadeInUp" data-wow-delay=".2s">Fitur Unggulan Kami</h3>
                                <p class="wow fadeInUp" data-wow-delay=".4s">Aplikasi kami dirancang untuk memberikan kemudahan dan efisiensi dalam manajemen surat-menyurat.</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="single-feature wow fadeInUp" data-wow-delay=".2s">
                                <div class="icon">
                                    <i class="lni lni-vector"></i>
                                </div>
                                <div class="content">
                                    <h5 class="mb-25">Pencatatan Digital</h5>
                                    <p>Catat semua surat masuk ke dalam sistem secara digital.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="single-feature wow fadeInUp" data-wow-delay=".4s">
                                <div class="icon">
                                    <i class="lni lni-layers"></i>
                                </div>
                                <div class="content">
                                    <h5 class="mb-25">Pelacakan Real-time</h5>
                                    <p>Lacak posisi dan status surat Anda kapan saja.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="single-feature wow fadeInUp" data-wow-delay=".6s">
                                <div class="icon">
                                    <i class="lni lni-layout"></i>
                                </div>
                                <div class="content">
                                    <h5 class="mb-25">Laporan Histori</h5>
                                    <p>Lihat riwayat perjalanan setiap surat dengan lengkap.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="single-feature wow fadeInUp" data-wow-delay=".8s">
                                <div class="icon">
                                    <i class="lni lni-display"></i>
                                </div>
                                <div class="content">
                                    <h5 class="mb-25">Manajemen Pengguna</h5>
                                    <p>Atur hak akses untuk admin dan staf dengan mudah.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="feature-img wow fadeInLeft" data-wow-delay=".2s">
            <img src="landingpage/assets/img/feature/feature-2-1.svg" alt="">
        </div>
    </section>
    <!-- ========================= feature style-2 end ========================= -->

    <!-- ========================= about style-3 start ========================= -->
    <section id="about" class="about-section about-style-3">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="about-image wow fadeInLeft" data-wow-delay=".2s">
              <img src="landingpage/assets/img/about/about-3/about-img.jpg" alt="">
            </div>
          </div>
          <div class="col-lg-6">
            <div class="about-content-wrapper">
              <div class="section-title mb-40">
                <h3 class="mb-25 wow fadeInUp" data-wow-delay=".2s">Tentang Aplikasi Ini</h3>
                <p class="wow fadeInUp" data-wow-delay=".4s">Aplikasi Tracking Surat adalah solusi modern untuk menggantikan pencatatan surat manual. Memudahkan admin dan staf dalam mengelola, memonitor, dan melacak setiap surat yang masuk dengan efisien dan transparan.</p>
              </div>
              <div class="counter-up-wrapper mb-40 wow fadeInUp" data-wow-delay=".6s">
                <div class="single-counter">
                  <h4 class="countup" id="secondo1" cup-end="100" cup-append="%">100%</h4>
                  <h6>Digital</h6>
                </div>
                <div class="single-counter">
                  <h4 class="countup" id="secondo2" cup-end="24" cup-append="/7">24/7</h4>
                  <h6>Dapat Diakses</h6>
                </div>
                <div class="single-counter">
                  <h4 class="countup" id="secondo3" cup-end="1" cup-append="">1</h4>
                  <h6>Platform Terpusat</h6>
                </div>
              </div>
              <a href="#tracking" class="button button-lg radius-3 wow fadeInUp page-scroll" data-wow-delay=".7s">Lacak Surat Anda</a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ========================= about style-3 end ========================= -->

    <!-- ========================= tracking style-6 start ========================= -->
    <section id="tracking" class="contact-section contact-style-6" style="background-color: #f4f7fa; padding: 100px 0;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center mb-40">
                        <h3 class="mb-15 wow fadeInUp" data-wow-delay=".2s">Lacak Status Surat Anda</h3>
                        <p class="wow fadeInUp" data-wow-delay=".4s">Masukkan nomor tiket yang Anda miliki untuk melihat posisi dan status terakhir surat Anda.</p>
                    </div>
                    <div class="contact-form-wrapper wow fadeInUp" data-wow-delay=".5s" style="max-width: 700px; margin: auto;">
                        <form action="index#tracking" method="POST">
                            <input type="hidden" name="lacak_tiket" value="1">
                            <div class="row">
                                <div class="col-12">
                                    <div class="single-input">
                                        <label for="nomor_tiket">Nomor Tiket</label>
                                        <input type="text" id="nomor_tiket" name="nomor_tiket" class="form-input" placeholder="Contoh: #0103112025" required>
                                        <i class="lni lni-ticket-alt"></i>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-button text-center">
                                        <button type="submit" class="button radius-10">Lacak Sekarang <i class="lni lni-search-alt"></i></button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <?php if (!empty($error_message)): ?>
                            <p class="text-danger text-center mt-3"><?php echo $error_message; ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= tracking style-6 end ========================= -->

    <!-- ========================= footer style-1 start ========================= -->
    <footer class="footer footer-style-1">
        <div class="container">
            <div class="copyright-wrapper wow fadeInUp" data-wow-delay=".2s">
                <p>Dibuat dengan ❤️ untuk manajemen surat yang lebih baik.</p>
            </div>
        </div>
    </footer>
    <!-- ========================= footer style-1 end ========================= -->

    <!-- ========================= scroll-top start ========================= -->
    <a href="#" class="scroll-top"> <i class="lni lni-chevron-up"></i> </a>
    <!-- ========================= scroll-top end ========================= -->


    <!-- ========================= JS here ========================= -->
    <script src="landingpage/assets/js/bootstrap.5.0.0.alpha-2-min.js"></script>
    <script src="landingpage/assets/js/count-up.min.js"></script>
    <script src="landingpage/assets/js/wow.min.js"></script>
    <script src="landingpage/assets/js/main.js"></script>
</body>

</html>