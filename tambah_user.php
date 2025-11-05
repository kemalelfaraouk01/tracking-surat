<?php
include 'config.php';

// --- Data Pengguna Baru ---
$nama_lengkap = 'Admin';
$username = 'admin';
$password_plain = 'admin123'; // Password yang akan digunakan untuk login
$role = 'admin';
// --------------------------

// Enkripsi password
$password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

// Siapkan dan jalankan query untuk memasukkan pengguna baru
$stmt = $conn->prepare("INSERT INTO users (nama_lengkap, username, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nama_lengkap, $username, $password_hashed, $role);

if ($stmt->execute()) {
    echo "<h1>Pengguna Baru Berhasil Dibuat!</h1>";
    echo "<p>Silakan login dengan detail berikut:</p>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> " . $username . "</li>";
    echo "<li><strong>Password:</strong> " . $password_plain . "</li>";
    echo "</ul>";
    echo "<a href='login.php'>Kembali ke Halaman Login</a>";
} else {
    echo "<h1>Error!</h1>";
    echo "<p>Gagal membuat pengguna baru: " . $stmt->error . "</p>";
}

$stmt->close();
$conn->close();
