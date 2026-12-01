<?php
$title = "Smartbike SM001 - Spesifikasi & Pemesanan";
include 'inc/header.php';

// WhatsApp Admin Smoot Gunung Sindur
$wa_admin = "628561912581"; 
$pesan_wa = rawurlencode("Halo Admin Smoot Gunung Sindur, saya berminat untuk pesan motor listrik Smartbike SM001. Boleh info syarat dan prosedurnya?");
$link_wa  = "https://wa.me/{$wa_admin}?text={$pesan_wa}";
?>

<main class="sm001-page">

  <!-- 1. HERO SECTION -->
  <section class="hero-sm001-bg">
    <div class="hero-overlay"></div>
    
    <div class="hero-content-sm001">
      <img src="<?= $base_url; ?>assets/img/icons/logo smartbike.png" alt="Logo Smartbike SM001" class="logo-sm001">
    </div>

    <div class="hero-actions-sm001">
      <h1 class="section-banner-title-sm001">SM001</h1>
    </div>

    <div class="sm001-specs-bar">
      <div class="sm001-spec-item">
        <h2>50 km</h2>
        <p>Estimasi Jarak</p>
      </div>
      <div class="sm001-spec-item">
        <h2>45 km/h</h2>
        <p>Kecepatan Max</p>
      </div>
      <div class="sm001-spec-item">
        <h2>840 Watt</h2>
        <p>Daya Listrik Motor</p>
      </div>
      <div class="sm001-action">
        <a href="<?= $link_wa; ?>" target="_blank" rel="noopener noreferrer" class="btn-global btn-dark">
          Pesan Sekarang
        </a>
      </div>
    </div>
  </section>

  <!-- CONTAINER BANNER GAMBAR -->
  <div class="sm001-container-img">

    <!-- 2. A SMARTER SM001 -->
    <div class="sm001-img-block">
      <img src="<?= $base_url; ?>assets/img/products/smartbike/sm001/bg awal sm001.png" alt="A smarter SM001">
    </div>
      <!-- 3. VARIAN WARNA & EKSTERIOR -->
  <section class="sm001-section sm001-varian-section">
    <div class="sm001-container">
      
      <!-- Carousel Varian Warna -->
      <div class="sm001-carousel-card">
        <div class="sm001-carousel-wrapper">
          
          <!-- Slide 1 -->
          <div class="sm001-slide active">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm001/varian warna.jpeg" alt="Varian Warna Smartbike sm001" class="sm001-slide-img">
            <div class="sm001-slide-caption caption-bottom">
              <h3>2 VARIAN WARNA</h3>
              <p>silver & Grey</p>
            </div>
          </div>
          <!-- Slide 2 -->
          <div class="sm001-slide">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm001/3 Mode.jpeg" alt="Smartbike sm001 silver" class="sm001-slide-img">
            <div class="sm001-slide-caption-right caption-top-right">
              <h3>3 Mode</h3>
              <p>Eco, Standrt, Spoort</p>
            </div>
          </div>
          <!-- Slide 3 -->
          <div class="sm001-slide">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm001/Bagasi.jpeg" alt="Lampu LED Smoot sm001" class="sm001-slide-img">
            <div class="sm001-slide-caption-right caption-top-right">
              <h3>Bagasi</h3>
              <p>Extra Luas</p>
            </div>
          </div>
          <!-- Slide 4 -->
          <div class="sm001-slide">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm001/lampu LED.jpeg" alt="USB Port Smoot sm001" class="sm001-slide-img">
            <div class="sm001-slide-caption-left caption-top-left">
              <h3>LED</h3>
              <p>Lampu Utama</p>
            </div>
          </div>
          <!-- Slide 5 -->
         <div class="sm001-slide">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm001/spedometer digital.jpeg" alt="Speedometer Digital" class="sm001-slide-img">
            <div class="sm001-slide-caption-right caption-top-right">
              <h3>Digital</h3>
              <p>Speedometer</p>
            </div>
          </div>
          <!-- Slide 6 -->
        <div class="sm001-slide">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm001/apk smartbike.jpeg" alt="Keyless" class="sm001-slide-img">
            <div class="sm001-slide-caption-right caption-top-right">
              <h3>SMART</h3>
              <p>Keyless Sistem</p>
            </div>
          </div>
          <!-- Slide 7 -->
        <div class="sm001-slide">
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm001/mode mundur sm001.jpeg" alt="Mode R Mundur" class="sm001-slide-img">
            <div class="sm001-slide-caption-right caption-top-right">
              <h3>REVERSE</h3>
              <p>Dilengkapi Fitur Mundur</p>
            </div>
          </div>
        </div>

        <!-- Dots Indicator -->
        <div class="sm001-carousel-dots">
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
      <div class="sm001-card-wrapper sm001-eksterior-card">
        <div class="sm001-eksterior-left">
          <div class="sm001-card-header">
            <span class="sm001-line-vertical"></span>
            <div class="sm001-card-titles">
              <h2>Eksterior & Fitur Pintar</h2>
              <small>Didesain Untuk Tampil Kekinian</small>
            </div>
          </div>
        </div>
        <div class="sm001-eksterior-right">
          <p class="sm001-main-p">
            SmartBike adalah sepeda listrik pintar yang menggabungkan desain modern dengan teknologi yang mudah digunakan. Berbagai fitur dapat diakses melalui aplikasi untuk memberikan pengalaman berkendara yang lebih praktis. Dengan desain yang menyerupai motor listrik, SmartBike tampil lebih kokoh, nyaman, dan berbeda dari sepeda listrik pada umumnya.
          </p>
          <a href="<?= $link_wa; ?>" target="_blank" rel="noopener noreferrer" class="btn-global btn-dark">
            Pesan Sekarang
          </a>
        </div>
      </div>
    </div>
  </section>

    <!-- 3. SPESIFIKASI MOTOR (NATIVE LAYOUT) -->
    <section class="sm001-spec-section">
      <div class="sm001-spec-container">
        
        <!-- KOLOM KIRI: TEKS & SPESIFIKASI -->
        <div class="sm001-spec-left">
          
          <!-- HEADER DENGAN GARIS VERTIKAL -->
          <div class="sm001-spec-header">
            <div class="sm001-line-vertical"></div>
            <div class="sm001-header-text">
              <img src="<?= $base_url; ?>assets/img/icons/logo smartbike.png" alt="Smartbike" class="sm001-spec-logo">
              <h2 class="sm001-spec-title">Spesifikasi</h2>
            </div>
          </div>

          <!-- GRID 2 KOLOM SPESIFIKASI -->
          <div class="sm001-spec-grid">
            <div class="sm001-spec-item">
              <h4>Tipe Baterai</h4>
              <p>Lithium Ion 48V 24AH</p>
            </div>
            <div class="sm001-spec-item">
              <h4>Mode Perjalanan</h4>
              <p>3 Mode (Eco, Normal, Sport)</p>
            </div>
            <div class="sm001-spec-item">
              <h4>Daya Listrik</h4>
              <p>800 watt</p>
            </div>
            <div class="sm001-spec-item">
              <h4>Jarak Tempuh</h4>
              <p>50 km+</p>
            </div>
            <div class="sm001-spec-item">
              <h4>Kecepatan Maksimum</h4>
              <p>45 km/h</p>
            </div>
            <div class="sm001-spec-item">
              <h4>Berat Kendaraan</h4>
              <p>65 kg</p>
            </div>
            <div class="sm001-spec-item">
              <h4>Ukuran Ban</h4>
              <p>Tubeless Tire 3.00-10</p>
            </div>
            <div class="sm001-spec-item">
              <h4>Beban Maksimal</h4>
              <p>150 kg</p>
            </div>
            <div class="sm001-spec-item">
              <h4>Lampu Motor</h4>
              <p>LED</p>
            </div>
            <div class="sm001-spec-item">
              <h4>Tipe Rem</h4>
              <p>Dual Disc Brake</p>
            </div>
          </div>

      <!-- TOMBOL AKSI -->
       <div class="sm001-spec-action">
        <a href="<?= $link_wa; ?>" target="_blank" rel="noopener noreferrer" class="btn-global btn-outline-dark">
          Pesan Sekarang
        </a>
        <a href="<?= $base_url; ?>assets/pdf/BukuPedomanSmartbike001.pdf" target="_blank" rel="noopener noreferrer" class="btn-global btn-outline-dark">
          Buku Pedoman
        </a>
      </div>
        </div>
        <!-- KOLOM KANAN: GAMBAR MOTOR -->
        <div class="sm001-spec-right">
          <img src="<?= $base_url; ?>assets/img/products/smartbike/sm001/SM001 SILVER DEPAN.png" alt="Smoot Smartbike SM001" class="sm001-motor-img">
        </div>

      </div>
    </section>
    <!-- 4. CHARGING -->
    <div class="sm001-img-block">
        <img src="<?= $base_url; ?>assets/img/products/smartbike/sm001/Charging sm001.png" alt="Pre-Order Smartbike SM001">
      </a>
    </div>
<!-- 5. TERHUBUNG DENGAN APLIKASI (NATIVE LAYOUT) -->
    <section class="sm001-app-section">
      <div class="sm001-app-container">
        
<!-- Terhubung dengan APLIKASI smartbike -->
        <div class="sm001-app-left">
          <div class="sm001-app-double-img">
            <!-- Gambar 1 -->
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm001/Apk_smartbike_sm001.png" alt="Aplikasi Smartbike" class="img-app-phone-sm001">
            
            <!-- Gambar 2 -->
            <img src="<?= $base_url; ?>assets/img/products/smartbike/sm001/SM001 SILVER SAMPING.png" alt="Smoot Smartbike SM001" class="img-app-bike-sm001">
          </div>
        </div>

        <!-- KOLOM KANAN: DESKRIPSI & FITUR -->
        <div class="sm001-app-right">
          <h2 class="sm001-app-title">Terhubung dengan Aplikasi</h2>
          <p class="sm001-app-desc">
            Dibuat dengan fitur khusus untuk pengendara sepeda listrik, berikut adalah fitur yang tersedia dalam aplikasi Smartbike:
          </p>

          <ol class="sm001-app-features">
            <li>Fitur keyless menyalakan smartbike tanpa kunci</li>
            <li>Fitur sharing pengguna tanpa perlu kunci</li>
            <li>Fitur membuka jok motor via aplikasi</li>
            <li>Fitur Geo Fencing</li>
            <li>Fitur GPS Tracking</li>
            <li>Fitur Alarm</li>
          </ol>

          <!-- BADGE GOOGLE PLAY -->
          <div class="sm001-app-store">
            <a href="https://play.google.com/store" target="_blank" rel="noopener noreferrer">
              <img src="<?= $base_url; ?>assets/img/icons/googleplay.png" alt="Get it on Google Play" class="google-play-badge">
            </a>
          </div>
        </div>

      </div>
    </section>

    <!-- 6. PRE-ORDER BANNER IMAGE -->
    <div class="sm001-img-block">
      <a href="<?= $link_wa; ?>" target="_blank" rel="noopener noreferrer">
        <img src="<?= $base_url; ?>assets/img/products/smartbike/sm001/Bg akhir sm001.png" alt="Pre-Order Smartbike SM001">
      </a>
    </div>

  </div>

</main>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll(".sm001-slide");
    const dots = document.querySelectorAll(".sm001-carousel-dots .dot");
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