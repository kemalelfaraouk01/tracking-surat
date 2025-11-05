<?php
$host = 'localhost';
$db   = 'db_tracking_surat'; // Ganti dengan nama DB Anda
$user = 'root'; // Ganti dengan username DB Anda
$pass = ''; // Ganti dengan password DB Anda

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
