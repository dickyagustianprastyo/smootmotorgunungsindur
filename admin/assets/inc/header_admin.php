<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Smoot Motor Gunung Sindur</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style_admin.css?v=<?= @filemtime(__DIR__ . '/../assets/css/style_admin.css') ?: time(); ?>">
</head>
<body class="admin-dashboard-page lamp-blue">

<div class="dashboard-ambient-glow"></div>

<div class="dashboard-lamp-wrapper" id="dashboardLampControl" title="Tarik tali untuk ganti warna lampu">
    <div class="lamp-wire"></div>
    <div class="lamp-shade"></div>
    <div class="lamp-bulb"></div>
    <div class="pull-cord" id="dashboardPullCord">
        <div class="cord-line"></div>
        <div class="cord-knob"></div>
    </div>
    <span class="lamp-status" id="dashboardLampStatus">Biru Muda</span>
</div>

<div class="dashboard-wrapper">
    <aside class="dashboard-sidebar">
        <div class="dashboard-brand">
            <h2 class="dashboard-logo">Smoot Motor Gunung Sindur</h2>
            <span class="dashboard-subtitle">HALLO, <?= htmlspecialchars($_SESSION['admin']['username'] ?? 'Admin', ENT_QUOTES, 'UTF-8'); ?></span>
        </div>

        <nav class="dashboard-nav">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="index_admin.php" class="nav-link <?= ($current_page == 'index_admin.php') ? 'active' : ''; ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a href="Pesanan_masuk.php" class="nav-link <?= ($current_page == 'Pesanan_masuk.php') ? 'active' : ''; ?>">Daftar Pesanan Masuk</a>
                </li>
                <li class="nav-item">
                    <a href="smartbike_admin.php" class="nav-link <?= ($current_page == 'smartbike_admin.php') ? 'active' : ''; ?>">Data Smartbike</a>
                </li>
                <li class="nav-item">
                    <a href="Kelola_stock_barang_admin.php" class="nav-link <?= ($current_page == 'Kelola_stock_barang_admin.php') ? 'active' : ''; ?>">Kelola Stock Barang</a>
                </li>
                <li class="nav-item">
                    <a href="live_chat_admin.php" class="nav-link <?= ($current_page == 'live_chat_admin.php') ? 'active' : ''; ?>">Live Chat</a>
                </li>
                <li class="nav-item">
                    <a href="riwayat_pemesanan_admin.php" class="nav-link <?= ($current_page == 'riwayat_pemesanan_admin.php') ? 'active' : ''; ?>">Riwayat</a>
                </li>
                <li class="nav-item">
                    <a href="laporan_penjualan_admin.php" class="nav-link <?= ($current_page == 'laporan_penjualan_admin.php') ? 'active' : ''; ?>">Laporan</a>
                </li>
            </ul>

            <div class="nav-logout-wrapper">
                <a href="logout_admin.php" class="btn btn-logout btn-full">Logout</a>
            </div>
        </nav>
    </aside>

    <div class="dashboard-main-wrapper">
        <main class="dashboard-content">