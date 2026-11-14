<?php
// storesmootgunungsindur/assets/inc/config.php

// Panggil config.php utama yang ada di folder smootgunungsindur/assets/css/inc/config.php
$main_config = __DIR__ . 'assets/inc/config.php';

if (file_exists($main_config)) {
    require_once $main_config;
} else {
    // Fallback manual jika file config utama tidak terjangkau
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $host     = "localhost";
    $user     = "root";
    $password = "";
    $database = "SMOOT_MOTOR";

    $conn = mysqli_connect($host, $user, $password, $database);

    if (!$conn) {
        die("Koneksi database gagal: " . mysqli_connect_error());
    }

    mysqli_set_charset($conn, "utf8mb4");
}
?>