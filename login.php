<?php
// Konfigurasi keamanan session
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
// Jika menggunakan HTTPS, uncomment baris di bawah
// ini_set('session.cookie_secure', 1);
ini_set('session.cookie_samesite', 'Strict');

session_start();
include 'config.php';

$error_msg = "";

// --- Pencegahan Brute-force ---
const MAX_LOGIN_ATTEMPTS = 5;
const LOCKOUT_TIME = 300; // 5 menit
if (isset($_SESSION['last_login_attempt']) && (time() - $_SESSION['last_login_attempt'] > LOCKOUT_TIME)) {
    unset($_SESSION['login_attempts']);
    unset($_SESSION['last_login_attempt']);
}
// -----------------------------

// --- Pencegahan CSRF ---
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
// --------------------

// Jika sudah login, redirect ke dashboard yang sesuai
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin_dashboard");
    } else {
        header("Location: staf_dashboard");
    }
    exit();
}

// Proses login jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Validasi CSRF Token
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error_msg = "Aksi tidak valid (Token tidak sesuai). Silakan muat ulang dan coba lagi.";
        unset($_SESSION['csrf_token']);

    // 2. Cek apakah akun sedang terkunci (Brute-force)
    } elseif (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= MAX_LOGIN_ATTEMPTS) {
        $time_left = LOCKOUT_TIME - (time() - $_SESSION['last_login_attempt']);
        $error_msg = "Terlalu banyak percobaan login. Silakan coba lagi dalam " . ceil($time_left / 60) . " menit.";

    } else {
        // Sanitasi input
        $username = htmlspecialchars(trim($_POST['username']));
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                unset($_SESSION['login_attempts']);
                unset($_SESSION['last_login_attempt']);
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                // Redirect based on role
                if ($user['role'] == 'admin') {
                    header("Location: admin_dashboard");
                } else {
                    header("Location: staf_dashboard");
                }
                exit();
            }
        }

        $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
        $_SESSION['last_login_attempt'] = time();
        $error_msg = "Username atau password salah.";
        if($stmt){ $stmt->close();}
    }
}
if($conn){$conn->close();}
?>
<!doctype html>
<html lang="id">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="templatelogin/fonts/icomoon/style.css">

    <link rel="stylesheet" href="templatelogin/css/owl.carousel.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="templatelogin/css/bootstrap.min.css">
    
    <!-- Style -->
    <link rel="stylesheet" href="templatelogin/css/style.css">

    <title>Login - Aplikasi Tracking Surat</title>
  </head>
  <body>
  
  <div class="content">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <img src="templatelogin/images/undraw_remotely_2j6y.svg" alt="Image" class="img-fluid">
        </div>
        <div class="col-md-6 contents">
          <div class="row justify-content-center">
            <div class="col-md-8">
              <div class="mb-4">
              <h3>Aplikasi Tracking Surat</h3>
              <p class="mb-4">Silakan masuk untuk melanjutkan.</p>
            </div>

            <?php if (!empty($error_msg)) : ?>
                <div class="alert alert-danger text-center">
                    <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>

            <form action="login" method="post">
              <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
              <div class="form-group first">
                <label for="username">Username</label>
                <input type="text" class="form-control" name="username" required>

              </div>
              <div class="form-group last mb-4">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password" required>
                
              </div>

              <button type="submit" class="btn btn-block btn-primary">Log In</button>

              <div class="text-center mt-4">
                <a href="index" class="small text-muted">← Kembali ke Landing Page</a>
              </div>

            </form>
            </div>
          </div>
          
        </div>
        
      </div>
    </div>
  </div>

  
    <script src="templatelogin/js/jquery-3.3.1.min.js"></script>
    <script src="templatelogin/js/popper.min.js"></script>
    <script src="templatelogin/js/bootstrap.min.js"></script>
    <script src="templatelogin/js/main.js"></script>
  </body>
</html>