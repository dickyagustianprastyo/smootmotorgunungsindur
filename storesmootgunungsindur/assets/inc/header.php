<?php
// storesmootgunungsindur/assets/inc/header.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sertakan file konfigurasi
$config_file = __DIR__ . '/config.php';
if (file_exists($config_file)) {
    require_once $config_file;
}

// Normalisasi koneksi database
$db_connection = $conn ?? $koneksi ?? $db ?? null;

// Ambil ID User dari session
$user_id = $_SESSION['user_id'] ?? $_SESSION['users_id'] ?? null;

// Hitung total item di keranjang
$cart_count = 0;

if ($user_id && $db_connection) {
    // Gunakan Prepared Statement untuk keamanan dari SQL Injection
    $stmt = mysqli_prepare($db_connection, "SELECT SUM(jumlah) AS total_items FROM keranjang WHERE users_id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($result)) {
            $cart_count = intval($row['total_items'] ?? 0);
        }
        mysqli_stmt_close($stmt);
    }
} elseif (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    // Hitung dari Session jika User belum login (Guest)
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += intval($item['jumlah'] ?? 1);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Smoot Gunung Sindur Store'); ?></title>
    
    <!-- CSS Toko -->
    <link rel="stylesheet" href="/smootgunungsindur/storesmootgunungsindur/assets/css/style_login.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header class="store-header">
    <div class="container header-container">
        <!-- Logo / Link ke Halaman Utama -->
        <a href="../index.php" class="logo">
            <img src="assets/img/produk/logosmoot.png" alt="Smoot Motor Logo" class="logo-img">
        </a>

        <!-- Navigasi Utama -->
        <nav class="store-nav">
            <a href="produk.php" class="nav-link">
                <i class="fas fa-store"></i>
                <span>Katalog Produk</span>
            </a>
            <!-- Link Keranjang -->
             <a href="keranjang.php" class="cart-link">
                <i class="fas fa-shopping-cart"></i> 
                <span>Keranjang</span>
                <?php if ($user_id && $cart_count > 0): ?>
                    <span class="badge"><?= $cart_count; ?></span>
                <?php endif; ?>
            </a>
            <!-- Area Autentikasi User -->
            <?php if ($user_id): ?>
                <a href="profil_user.php" class="user-link">
                    <i class="fas fa-user-circle"></i> 
                    <span><?= htmlspecialchars($_SESSION['user_nama'] ?? $_SESSION['nama'] ?? 'User'); ?></span>
                </a>
                <a href="logout.php" class="btn-global btn-nav-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            <?php else: ?>
                <a href="login_user.php" class="btn-global btn-nav-login">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login / Register</span>
                </a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container main-content">