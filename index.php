<?php
$title = "Smoot Motor Gunung Sindur - Dealer Resmi";
require_once __DIR__ . '/inc/header.php';

// WhatsApp Admin
$wa_admin = "628561912581"; 
$pesan_wa = urlencode("Halo Admin Smoot Gunung Sindur, saya berminat dengan Program Sewa Hak Milik Smartbike Khusus Pelajar. Boleh info syarat dan ketentuannya?");
$link_wa_smartbike = "https://wa.me/{$wa_admin}?text={$pesan_wa}";
?>

<main class="home-container">

  <!-- SECTION 1: HERO UTAMA (DESULTAN MAIN) -->
  <section class="hero-section hero-main-desultan">
    <div class="hero-overlay-dashboard"></div>
    
    <div class="hero-content-dashboard">
      <h1 class="hero-title-dashboard">Motor Listrik Pintar<br>Tanpa Cas!</h1>
    </div>

    <div class="hero-actions-dashboard">
      <p class="hero-subtitle-dashboard">Smoot Motor Gunung Sindur didukung <strong>1500+</strong> titik penukaran Baterai</p>
      <div class="btn-group">
        <a href= <?= "http://localhost/smootgunungsindur/storesmootgunungsindur/produk.php"?> class="btn-global btn-outline-dark">Pesan Sekarang</a>
      </div>
    </div>
  </section>

  <!-- SECTION 2: BANNER ZUZU -->
  <section class="hero-section hero-zuzu-bg">
    <div class="hero-overlay"></div>
    
    <div class="hero-content">
      <img src="<?= $base_url;?>assets/img/icons/logo zuzu putih.png" alt="Logo Smoot Zuzu" class="banner-logo">
    </div>

    <div class="hero-actions">
      <h2 class="section-banner-title">Upgrade 72V</h2>
      <p class="section-banner-subtitle">Gaya Klasik & Performa Masa Kini</p>
      <div class="btn-group">
        <a href="<?= $base_url; ?>zuzu.php" class="btn-global btn-outline-dark">Pelajari</a>
        <a href="<?= $url_store; ?>detail_produk.php?id=1" class="btn-global btn-dark">Beli Sekarang</a>
      </div>
    </div>
  </section>

  <!-- SECTION 3: BANNER DE SULTAN -->
  <section class="hero-section hero-desultan-bg">
    <div class="hero-overlay"></div>
    
    <div class="hero-content">
      <img src="<?= $base_url; ?>assets/img/icons/Logo desultan putih.png" alt="Logo Smoot De Sultan" class="banner-logo">
    </div>

    <div class="hero-actions">
      <h2 class="section-banner-title">UNIT NEW</h2>
      <p class="section-banner-subtitle">Kenyamanan Maksimal & Desain Mewah Ergonomis</p>
      <div class="btn-group">
        <a href="<?= $base_url; ?>desultan.php" class="btn-global btn-outline-dark">Pelajari</a>
        <a href="<?= $url_store; ?>detail_produk.php?id=2" class="btn-global btn-dark">Beli Sekarang</a>
      </div>
    </div>
  </section>

  <!-- SECTION 4: BANNER SMARTBIKE (KHUSUS PELAJAR) -->
  <section class="hero-section hero-smartbike-bg">
    <div class="hero-overlay"></div>
    
    <div class="hero-content">
      <img src="<?= $base_url; ?>assets/img/icons/Logo Smartbike.png" alt="Logo Smartbike Technology" class="banner-logo">
    </div>

    <div class="hero-actions">
      <h2 class="section-banner-title">Program Sewa Hak Milik Pelajar</h2>
      <p class="section-banner-subtitle">Solusi Hemat Berkendara Khusus Pelajar & Mahasiswa</p>
      <div class="btn-group">
        <a href="<?= $base_url; ?>smartbike.php" class="btn-global btn-outline-dark">Pelajari Program</a>
        <a href="<?= $link_wa_smartbike; ?>" target="_blank" class="btn-global btn-dark">Daftar via WhatsApp</a>
      </div>
    </div>
  </section>

  <!-- SECTION 5: 3 FITUR UTAMA -->
  <section class="features-section">
    <div class="container">
      <div class="features-grid">

        <div class="feature-card">
          <div class="feature-icon">⚡</div>
          <h3>Powered By SWAP</h3>
          <p>Tukar baterai hanya dalam waktu 9 detik di 1500+ titik penukaran terdekat tanpa perlu menunggu cas.</p>
        </div>

        <div class="feature-card">
          <div class="feature-icon">📱</div>
          <h3>Terhubung Dengan Aplikasi</h3>
          <p>Pantau status baterai, kunci motor otomatis, lacak lokasi GPS, hingga beli kuota kilometer lewat smartphone.</p>
        </div>

        <div class="feature-card">
          <div class="feature-icon">🛠️</div>
          <h3>Aksesoris & Merchandise</h3>
          <p>Lengkapi gaya berkendara Anda dengan pilihan aksesoris resmi dan merchandise original Smoot Motor.</p>
        </div>

      </div>
    </div>
  </section>

</main>

<?php require_once __DIR__ . '/inc/footer.php'; ?>