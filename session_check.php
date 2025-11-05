<?php
session_start();

// Jika session user_id tidak ada, tendang ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Kita bisa simpan data user ke variabel agar mudah diakses
$user_id_login = $_SESSION['user_id'];
$username_login = $_SESSION['username'];
$nama_login = $_SESSION['nama_lengkap'];
$role_login = $_SESSION['role'];
