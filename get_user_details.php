<?php
include 'config.php';

header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    $stmt = $conn->prepare("SELECT nama_lengkap, username, role FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user) {
        echo json_encode($user);
    } else {
        echo json_encode(['error' => 'User tidak ditemukan']);
    }
} else {
    echo json_encode(['error' => 'ID User tidak disediakan']);
}

$conn->close();
?>