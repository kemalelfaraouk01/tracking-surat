<?php
include 'session_check.php';
include 'config.php';

// Hanya admin yang bisa mengakses halaman ini
if ($role_login != 'admin') {
    header("Location: staf_dashboard");
    exit();
}

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    // Hindari admin menghapus diri sendiri
    if ($user_id == $_SESSION['user_id']) {
        $status_message = "Anda tidak dapat menghapus akun Anda sendiri.";
        $status_type = "danger";
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        if ($stmt->execute()) {
            $status_message = "User berhasil dihapus.";
            $status_type = "success";
        } else {
            $status_message = "Gagal menghapus user: " . $stmt->error;
            $status_type = "danger";
        }
        $stmt->close();
    }

    header("Location: kelola_user?status=" . $status_type . "&message=" . urlencode($status_message));
    exit();

} else {
    header("Location: kelola_user");
    exit();
}
?>