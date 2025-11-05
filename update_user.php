<?php
include 'session_check.php';
include 'config.php';

// Hanya admin yang bisa mengakses
if ($role_login != 'admin') {
    header("Location: staf_dashboard");
    exit();
}

// Logika untuk Update User
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_user'])) {
    $user_id = intval($_POST['user_id']);
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $role = $_POST['role'];
    $password_plain = $_POST['password'];

    if (!empty($password_plain)) {
        // Jika password baru diisi, update password
        $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET nama_lengkap = ?, username = ?, password = ?, role = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nama_lengkap, $username, $password_hashed, $role, $user_id);
    } else {
        // Jika password kosong, jangan update password
        $stmt = $conn->prepare("UPDATE users SET nama_lengkap = ?, username = ?, role = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nama_lengkap, $username, $role, $user_id);
    }

    if ($stmt->execute()) {
        $status_message = "Data user berhasil diperbarui.";
        $status_type = "success";
    } else {
        $status_message = "Gagal memperbarui data: " . $stmt->error;
        $status_type = "danger";
    }
    $stmt->close();

    header("Location: kelola_user?status=" . $status_type . "&message=" . urlencode($status_message));
    exit();
} else {
    // Jika diakses langsung, redirect
    header("Location: kelola_user");
    exit();
}
?>