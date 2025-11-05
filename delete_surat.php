<?php
include 'session_check.php';
include 'config.php';

// Hanya admin yang bisa mengakses halaman ini
if ($role_login != 'admin') {
    header("Location: staf_dashboard");
    exit();
}

if (isset($_GET['id'])) {
    $surat_id = intval($_GET['id']);

    // Mulai transaksi untuk memastikan integritas data
    $conn->begin_transaction();

    try {
        // Hapus entri terkait di tracking_log terlebih dahulu
        $stmt_log = $conn->prepare("DELETE FROM tracking_log WHERE surat_id = ?");
        $stmt_log->bind_param("i", $surat_id);
        $stmt_log->execute();
        $stmt_log->close();

        // Hapus surat dari tabel surat
        $stmt_surat = $conn->prepare("DELETE FROM surat WHERE id = ?");
        $stmt_surat->bind_param("i", $surat_id);
        $stmt_surat->execute();
        $stmt_surat->close();

        $conn->commit(); // Commit transaksi jika berhasil
        $status_message = "Surat berhasil dihapus.";
        $status_type = "success";

    } catch (mysqli_sql_exception $exception) {
        $conn->rollback(); // Rollback transaksi jika ada error
        $status_message = "Gagal menghapus surat: " . $exception->getMessage();
        $status_type = "danger";
    }

    $redirect_to = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'admin_dashboard'; // Default redirect

    // Tambahkan query string dengan benar
    $separator = (parse_url($redirect_to, PHP_URL_QUERY) == NULL) ? '?' : '&';
    $redirect_url = $redirect_to . $separator . "delete_status=" . $status_type . "&message=" . urlencode($status_message);

    header("Location: " . $redirect_url);
    exit();

} else {
    header("Location: admin_dashboard"); // Redirect jika ID tidak ada
    exit();
}
?>