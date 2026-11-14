<?php
include 'inc/header.php';

// WhatsApp Admin Smoot Gunung Sindur
$wa_admin = "6281234567890"; 
$pesan_wa = urlencode("Halo Admin Smoot Gunung Sindur, saya berminat untuk info lebih lanjut mengenai Smartbike. Boleh dibantu?");
$link_wa_smartbike = "https://wa.me/{$wa_admin}?text={$pesan_wa}";
?>

<main class="smartbike-page smartbike-page">

  <!-- HERO 1 SECTION (SM001) -->
  <section class="hero-section hero-smartbike">
    <!-- Inner Background untuk Efek Zoom Hover -->
    <div class="hero-bg-zoom" style="background-image: url('assets/img/products/smartbike/sm001/unit%20sm001%20grey.jpeg');"></div>
    <div class="hero-overlay"></div>
    
    <div class="hero-content text-center">
      <!-- LOGO SMARTBIKE -->
      <img src="assets/img/icons/logo smartbike.png" alt="Logo Smoot Smartbike" class="banner-logo">
      <p class="smartbike-subtitle">SM001</p>
      <div class="hero-action-bottom">
        <a href="sm001.php" class="btn-global btn-outline-dark px-4 py-2 btn-smartbike">
          PELAJARI
        </a>
      </div>
    </div>
  </section>

  <!-- HERO 2 SECTION (SM002) -->
  <section class="hero-section hero-smartbike">
    <!-- Inner Background untuk Efek Zoom Hover -->
    <div class="hero-bg-zoom" style="background-image: url('assets/img/products/smartbike/sm002/unit%20sm002%20silver.jpeg');"></div>
    <div class="hero-overlay"></div>
    
    <div class="hero-content text-center">
      <!-- LOGO SMARTBIKE -->
      <img src="assets/img/icons/logo smartbike.png" alt="Logo Smoot Smartbike" class="banner-logo">
      <p class="smartbike-subtitle">SM002</p>
      <div class="hero-action-bottom">
        <a href="sm002.php" class="btn-global btn-outline-dark px-4 py-2 btn-smartbike">
          PELAJARI
        </a>
      </div>
    </div>
  </section>

</main>

<?php
include 'inc/footer.php';
?>