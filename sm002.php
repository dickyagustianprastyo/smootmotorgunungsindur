<?php
$title = "Smartbike SM001 - Spesifikasi & Pemesanan";
include 'inc/header.php';

// WhatsApp Admin Smoot Gunung Sindur
$wa_admin = "628561912581"; 
$pesan_wa = rawurlencode("Halo Admin Smoot Gunung Sindur, saya berminat untuk pesan motor listrik Smartbike SM001. Boleh info syarat dan prosedurnya?");
$link_wa  = "https://wa.me/{$wa_admin}?text={$pesan_wa}";
?>

<main class="sm002-page">

  <!-- 1. HERO SECTION -->
  <section class="hero-section hero-sm002-bg">
    <div class="hero-overlay"></div>
    
    <div class="hero-content">
      <img src="<?= $base_url; ?>assets/img/icons/logo smartbike.png" alt="Logo Smartbike SM002" class="banner-logo-sm002">
    </div>

    <div class="hero-actions">
      <h1 class="section-banner-title">SM002</h1>
    </div>

    <div class="sm002-specs-bar">
      <div class="sm002-spec-item">
        <h2>50 km</h2>
        <p>Estimasi Jarak</p>
      </div>
      <div class="sm002-spec-item">
        <h2>45 km/h</h2>
        <p>Kecepatan Max</p>
      </div>
      <div class="sm002-spec-item">
        <h2>840 Watt</h2>
        <p>Daya Listrik Motor</p>
      </div>
      <div class="sm002-action">
        <a href="<?= $link_wa; ?>" target="_blank" rel="noopener noreferrer" class="btn-global btn-dark">
          Pesan Sekarang
        </a>
      </div>
    </div>
  </section>

  <!-- CONTAINER BANNER GAMBAR -->
  <div class="sm002-container-img">

    <!-- 2. A SMARTER SM001 -->
    <div class="sm002-img-block">
      <img src="<?= $base_url; ?>assets/img/products/smartbike/sm002/bg awal sm002.jpeg" alt="A smarter SM002">
    </div>
      <!-- 3. VARIAN WARNA & EKSTERIOR -->
  <section class="sm002-section sm002-varian-section">
    <div class="sm002-container">
      
      <!-- Carousel Varian Warna -->
      <div class="sm002-carousel-card">
        <div class="sm002-carousel-wrapper">
          
          <!-- Slide 1 -->
          <div class="sm002-slide active">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm002/2 varian.jpeg" alt="Varian Warna Smartbike sm002" class="sm002-slide-img">
            <div class="sm002-slide-caption caption-bottom">
              <h3>2 VARIAN WARNA</h3>
              <p>silver & Grey</p>
            </div>
          </div>
          <!-- Slide 2 -->
          <div class="sm002-slide">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm002/3 mode.jpeg" alt="Smartbike sm002 3 mode" class="sm002-slide-img">
            <div class="sm002-slide-caption-right caption-top-right">
              <h3>3 Mode</h3>
              <p>Eco, Standrt, Spoort</p>
            </div>
          </div>
          <!-- Slide 3 -->
          <div class="sm002-slide">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm002/bagasi.jpeg" alt="Bagasi Extra Luas" class="sm002-slide-img">
            <div class="sm002-slide-caption-right caption-top-right">
              <h3>Bagasi</h3>
              <p>Extra Luas</p>
            </div>
          </div>
          <!-- Slide 4 -->
          <div class="sm002-slide">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm002/lampu LED.jpeg" alt="Lampu LED Smoot sm002" class="sm002-slide-img">
            <div class="sm002-slide-caption-left caption-top-left">
              <h3>LED</h3>
              <p>Lampu Utama</p>
            </div>
          </div>
          <!-- Slide 5 -->
         <div class="sm002-slide">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm002/digital speedometer.jpeg" alt="Speedometer Digital" class="sm002-slide-img">
            <div class="sm002-slide-caption-right caption-top-right">
              <h3>Digital</h3>
              <p>Speedometer</p>
            </div>
          </div>
          <!-- Slide 6 -->
        <div class="sm002-slide">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm002/keyless app.jpeg" alt="Keyless" class="sm002-slide-img">
            <div class="sm002-slide-caption-right caption-top-right">
              <h3>SMART</h3>
              <p>Keyless Sistem</p>
            </div>
          </div>
          <!-- Slide 7 -->
        <div class="sm002-slide">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm002/mode R.jpeg" alt="Mode R Mundur" class="sm002-slide-img">
            <div class="sm002-slide-caption-left caption-top-left">
              <h3>REVERSE</h3>
              <p>Dilengkapi Fitur Mundur</p>
            </div>
          </div>
        </div>

        <!-- Dots Indicator -->
        <div class="sm002-carousel-dots">
          <span class="dot active"></span>
          <span class="dot"></span>
          <span class="dot"></span>
          <span class="dot"></span>
          <span class="dot"></span>
          <span class="dot"></span>
          <span class="dot"></span>
        </div>
      </div>

      <!-- Deskripsi Eksterior & Fitur -->
      <div class="sm002-card-wrapper sm002-eksterior-card">
        <div class="sm002-eksterior-left">
          <div class="sm002-card-header">
            <span class="sm002-line-vertical"></span>
            <div class="sm002-card-titles">
              <h2>Eksterior & Fitur Pintar</h2>
              <small>Didesain Untuk Tampil Kekinian</small>
            </div>
          </div>
        </div>
        <div class="sm002-eksterior-right">
          <p class="sm002-main-p">
            SmartBike adalah sepeda listrik pintar yang menggabungkan desain modern dengan teknologi yang mudah digunakan. Berbagai fitur dapat diakses melalui aplikasi untuk memberikan pengalaman berkendara yang lebih praktis. Dengan desain yang menyerupai motor listrik, SmartBike tampil lebih kokoh, nyaman, dan berbeda dari sepeda listrik pada umumnya.
          </p>
          <a href="<?= $link_wa; ?>" target="_blank" rel="noopener noreferrer" class="btn-global btn-dark"">
            Pesan Sekarang
          </a>
        </div>
      </div>
    </div>
  </section>

   <!-- 4. SPESIFIKASI MOTOR (NATIVE LAYOUT) -->
<section class="sm002-spec-section">
  <div class="sm002-spec-container">
    
    <!-- KOLOM KIRI: TEKS, SPESIFIKASI, & TOMBOL -->
    <div class="sm002-spec-left">
      
      <!-- HEADER DENGAN GARIS VERTIKAL -->
      <div class="sm002-spec-header">
        <div class="sm002-line-vertical"></div>
        <div class="sm002-header-text">
          <img src="<?= $base_url; ?>assets/img/icons/logo smartbike.png" alt="Smartbike" class="sm002-spec-logo">
          <h2 class="sm002-spec-title">Spesifikasi</h2>
        </div>
      </div>

      <!-- GRID 2 KOLOM SPESIFIKASI -->
      <div class="sm002-spec-grid">
        <div class="sm002-spec-item">
          <h4>Tipe Baterai</h4>
          <p>Lithium Ion 48V 24AH</p>
        </div>
        <div class="sm002-spec-item">
          <h4>Mode Perjalanan</h4>
          <p>3 Mode (Eco, Normal, Sport)</p>
        </div>
        <div class="sm002-spec-item">
          <h4>Daya Listrik</h4>
          <p>800 watt</p>
        </div>
        <div class="sm002-spec-item">
          <h4>Jarak Tempuh</h4>
          <p>50 km+</p>
        </div>
        <div class="sm002-spec-item">
          <h4>Kecepatan Maksimum</h4>
          <p>45 km/h</p>
        </div>
        <div class="sm002-spec-item">
          <h4>Berat Kendaraan</h4>
          <p>65 kg</p>
        </div>
        <div class="sm002-spec-item">
          <h4>Ukuran Ban</h4>
          <p>Tubeless Tire 3.00-10</p>
        </div>
        <div class="sm002-spec-item">
          <h4>Beban Maksimal</h4>
          <p>150 kg</p>
        </div>
        <div class="sm002-spec-item">
          <h4>Lampu Motor</h4>
          <p>LED</p>
        </div>
        <div class="sm002-spec-item">
          <h4>Tipe Rem</h4>
          <p>Dual Disc Brake</p>
        </div>
      </div>

      <!-- TOMBOL AKSI -->
      <div class="btn-global">
        <a href="<?= $link_wa; ?>" target="_blank" rel="noopener noreferrer" class="btn-global btn-outline-dark">
          Pesan Sekarang
        </a>
        <a href="<?= $base_url; ?>assets/pdf/BukuPedomanSmartbike002.pdf" target="_blank" rel="noopener noreferrer" class="btn-global btn-outline-dark">
          Buku Pedoman
        </a>
      </div>

    </div> <!-- AKHIR KOLOM KIRI -->

    <!-- KOLOM KANAN: GAMBAR MOTOR -->
    <div class="sm002-spec-right">
      <img src="<?= $base_url; ?>assets/img/products/smartbike/sm002/sm002_serong_depan_kanan.png" alt="Smoot Smartbike SM002" class="sm002-motor-img">
    </div>

  </div>
</section>

<!-- 5. TERHUBUNG DENGAN APLIKASI (NATIVE LAYOUT) -->
    <section class="sm002-app-section">
      <div class="sm002-app-container">
        
<!-- Terhubung dengan APLIKASI smartbike -->
        <div class="sm002-app-left">
          <div class="sm002-app-double-img">
            <!-- Gambar 1 -->
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm002/apk smartbikesm002.png" alt="Aplikasi Smartbike" class="img-app-phone-sm002">
            
            <!-- Gambar 2 -->
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm002/unit sm002 samping.png" alt="Smoot Smartbike SM001" class="img-app-bike-sm002">
          </div>
        </div>

        <!-- KOLOM KANAN: DESKRIPSI & FITUR -->
        <div class="sm002-app-right">
          <h2 class="sm002-app-title">Terhubung dengan<br>Aplikasi</h2>
          
          <p class="sm002-app-desc">
            Dibuat dengan fitur khusus untuk pengendara sepeda listrik, berikut adalah fitur yang tersedia dalam aplikasi Smartbike:
          </p>

          <ol class="sm002-app-features">
            <li>Fitur keyless menyalakan smartbike tanpa kunci</li>
            <li>Fitur sharing pengguna tanpa perlu kunci</li>
            <li>Fitur membuka jok motor via aplikasi</li>
            <li>Fitur Geo Fencing</li>
            <li>Fitur GPS Tracking</li>
            <li>Fitur Alarm</li>
          </ol>

          <!-- BADGE GOOGLE PLAY -->
          <div class="sm002-app-store">
            <a href="https://play.google.com/store" target="_blank" rel="noopener noreferrer">
              <img src="<?= $base_url; ?>assets/img/icons/googleplay.png" alt="Get it on Google Play" class="google-play-badge">
            </a>
          </div>
        </div>

      </div>
    </section>

    <!-- 6. PRE-ORDER BANNER IMAGE -->
    <div class="sm002-img-block">
      <a href="<?= $link_wa; ?>" target="_blank" rel="noopener noreferrer">
        <img src="<?= $base_url; ?>assets/img/products/smartbike/sm002/bg akhir sm002.jpeg" alt="Pre-Order Smartbike SM002">
      </a>
    </div>

  </div>

</main>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll(".sm002-slide");
    const dots = document.querySelectorAll(".sm002-carousel-dots .dot");
    let currentIndex = 0;

    function showSlide(index) {
      slides.forEach((slide, i) => {
        slide.classList.remove("active");
        if (dots[i]) dots[i].classList.remove("active");
      });

      slides[index].classList.add("active");
      if (dots[index]) dots[index].classList.add("active");
    }

    dots.forEach((dot, index) => {
      dot.addEventListener("click", () => {
        currentIndex = index;
        showSlide(currentIndex);
      });
    });

    setInterval(() => {
      currentIndex = (currentIndex + 1) % slides.length;
      showSlide(currentIndex);
    }, 4000);
  });
</script>
<?php
include 'inc/footer.php';
?>