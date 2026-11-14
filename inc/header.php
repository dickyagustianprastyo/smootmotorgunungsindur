<?php
// Deteksi halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);

// Base URL relatif terhadap root project
$base_url  = "/smootgunungsindur/";
$url_store = "/smootgunungsindur/storesmootgunungsindur/";

// Load config.php yang sejajar di folder inc/
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? htmlspecialchars($title) : 'Smoot Motor Gunung Sindur'; ?></title>
    
    <!-- Fonts & Font Awesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- CSS Utama -->
    <link rel="stylesheet" href="<?= $base_url; ?>assets/css/style_user.css?v=<?= time(); ?>">
</head>
<body>

<header class="main-header">
  <div class="header-container">
    <a href="<?= $base_url; ?>index.php" class="logo">
      <img src="<?= $base_url; ?>assets/img/icons/logosmoot.png" alt="Smoot Motor Logo" class="logo-img">
    </a>

    <nav class="nav-menu">
      <a href="<?= $base_url; ?>tentang_kami.php" class="<?= ($current_page === 'tentang_kami.php') ? 'active' : ''; ?>">Tentang Kami</a>
      <a href="<?= $base_url; ?>smartbike.php" class="<?= ($current_page === 'smartbike.php') ? 'active' : ''; ?>">Smartbike</a>
      <a href="<?= $base_url; ?>cicilan.php" class="<?= ($current_page === 'cicilan.php') ? 'active' : ''; ?>">Cicilan</a>
      <a href="<?= $base_url; ?>service.php" class="<?= ($current_page === 'service.php') ? 'active' : ''; ?>">Service</a>
      
      <!-- Tombol Mengarah ke Store Terpisah -->
      <a href= <?= "http://localhost/smootgunungsindur/storesmootgunungsindur/produk.php"?> class="btn-global btn-dark">Store</a>
    </nav>
  </div>
</header>