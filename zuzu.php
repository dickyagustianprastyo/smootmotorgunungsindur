<?php
$title = "Smoot Zuzu - Spesifikasi & Pemesanan";
include 'inc/header.php';

// WhatsApp Admin Smoot Gunung Sindur
$wa_admin = "628561912581"; 
$pesan_wa = rawurlencode("Halo Admin Smoot Gunung Sindur, saya berminat untuk pesan motor listrik Smoot Zuzu. Boleh info syarat dan prosedurnya?");
$link_wa  = "https://wa.me/{$wa_admin}?text={$pesan_wa}";
?>

<main class="zuzu-page">

  <!-- 1. HERO SECTION -->
  <section class="hero-section hero-zuzu-bg">
    <div class="hero-overlay"></div>
    
    <div class="hero-content">
      <img src="<?= $base_url; ?>assets/img/icons/logo_zuzu_putih.png" alt="Logo Smoot Zuzu" class="banner-logo">
    </div>

    <div class="hero-actions">
      <h1 class="section-banner-title">Desain Klasik & Futuristis</h1>
    </div>

    <div class="zuzu-specs-bar">
      <div class="zuzu-spec-item">
        <h2>80 km</h2>
        <p>Estimasi Jarak</p>
      </div>
      <div class="zuzu-spec-item">
        <h2>70 km/h</h2>
        <p>Kecepatan Max</p>
      </div>
      <div class="zuzu-spec-item">
        <h2>9 detik</h2>
        <p>Swap Baterai</p>
      </div>
      <div class="zuzu-action">
          <a href="<?= $url_store; ?>detail_produk.php?id=1"class="btn-global btn-global-dark">
            Pesan Sekarang
          </a>
      </div>
    </div>
  </section>

  <!-- 2. BANNER SWAPPABLE BATTERY -->
  <section class="zuzu-swappable-section">
    <div class="zuzu-container">
      <div class="zuzu-swappable-wrapper">
        
        <!-- Gambar Banner/Background (Kiri) -->
        <div class="zuzu-swappable-img">
          <img src="<?= $base_url; ?>assets/img/icons/swap_zuzu_new.png" alt="Swappable Battery Smoot Zuzu" class="zuzu-png-transparent">
        </div>

        <!-- Informasi Teks (Kanan) -->
        <div class="zuzu-swappable-content">
          <div class="zuzu-swappable-header">
            <span class="zuzu-line-vertical"></span>
            <div class="zuzu-swappable-titles">
              <h2 class="zuzu-swappable-title">Swappable<br>Battery</h2>
              <p class="zuzu-swappable-subtitle">Garansi Baterai Seumur Hidup</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- 3. VARIAN WARNA & EKSTERIOR -->
  <section class="zuzu-section zuzu-varian-section">
    <div class="zuzu-container">
      
      <!-- Carousel Varian Warna -->
      <div class="zuzu-carousel-card">
        <div class="zuzu-carousel-wrapper">
          
          <!-- Slide 1 -->
          <div class="zuzu-slide active">
            <img src="<?= $base_url; ?>assets/img/products/zuzu/varianzuzu.jpeg" alt="Varian Warna Smoot Zuzu" class="zuzu-slide-img">
            <div class="zuzu-slide-caption caption-bottom-left">
              <h3>Varian Warna</h3>
              <p>Pilihan warna kekinian yang sesuai dengan gaya kamu.</p>
            </div>
          </div>
          <!-- Slide 2 -->
          <div class="zuzu-slide">
            <img src="<?= $base_url; ?>assets/img/products/zuzu/zuzu putih.png" alt="Smoot Zuzu Warna Biru" class="zuzu-slide-img contain">
            <div class="zuzu-slide-caption caption-bottom-right">
              <h3>Desain Ikonik</h3>
              <p>Tampil unik dan bergaya di jalanan</p>
            </div>
          </div>
          <!-- Slide 3 -->
          <div class="zuzu-slide">
            <img src="<?= $base_url; ?>assets/img/products/zuzu/LED zuzu.jpeg" alt="Lampu LED Smoot Zuzu" class="zuzu-slide-img">
            <div class="zuzu-slide-caption caption-top-left">
              <h3>Lampu Utama LED</h3>
              <p>Pencahayaan futuristis yang lebih terarah dan cerah.</p>
            </div>
          </div>
          <!-- Slide 4 -->
          <div class="zuzu-slide">
            <img src="<?= $base_url; ?>assets/img/products/zuzu/speed zuzu.jpeg" alt="USB Port Smoot Zuzu" class="zuzu-slide-img">
            <div class="zuzu-slide-caption caption-top-left">
              <h3>TIGA SPEED</h3>
              <p>Eco, Standrt, Spoort</p>
            </div>
          </div>

        </div>

        <!-- Dots Indicator -->
        <div class="zuzu-carousel-dots">
          <span class="dot active"></span>
          <span class="dot"></span>
          <span class="dot"></span>
          <span class="dot"></span>
          <span class="dot"></span>
        </div>
      </div>

      <!-- Deskripsi Eksterior & Fitur -->
      <div class="zuzu-card-wrapper zuzu-eksterior-card">
        <div class="zuzu-eksterior-left">
          <div class="zuzu-card-header">
            <span class="zuzu-line-vertical"></span>
            <div class="zuzu-card-titles">
              <h2>Eksterior & Desain Retro</h2>
              <small>Klasik, Bergaya, dan Ramah Lingkungan</small>
            </div>
          </div>
        </div>
        <div class="zuzu-eksterior-right">
          <p class="zuzu-main-p">
            Smoot Zuzu mengusung gaya klasik-modern yang memadukan estetika retro dengan efisiensi teknologi kendaraan listrik masa depan.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. SPESIFIKASI MOTOR -->
  <section class="zuzu-dark-section">
    <div class="zuzu-container">
      <div class="zuzu-spec-wrapper">
        
        <div class="zuzu-spec-content">
          <div class="zuzu-spec-header">
            <span class="zuzu-line-vertical"></span>
            <div class="zuzu-spec-titles">
              <img src="<?= $base_url; ?>assets/img/icons/logo zuzu putih.png" alt="Zuzu Logo" class="zuzu-spec-logo">
              <h3>Spesifikasi</h3>
            </div>
          </div>

          <div class="zuzu-spec-grid">
            <div class="zuzu-spec-item">
              <h4>Kapasitas Baterai</h4>
              <p>64 V / 21,5 Ah</p>
            </div>
            <div class="zuzu-spec-item">
              <h4>Dimensi</h4>
              <p>1.765 x 690 x 1.145 mm</p>
            </div>
            <div class="zuzu-spec-item">
              <h4>Tipe Motor Listrik</h4>
              <p>DC Brushless</p>
            </div>
            <div class="zuzu-spec-item">
              <h4>Suspensi</h4>
              <p>Teleskopik (Depan),<br>Dual Shock (Belakang)</p>
            </div>
            <div class="zuzu-spec-item">
              <h4>Daya Maksimal</h4>
              <p>1500 Watt</p>
            </div>
            <div class="zuzu-spec-item">
              <h4>Berat Kendaraan</h4>
              <p>98,5 kg</p>
            </div>
            <div class="zuzu-spec-item">
              <h4>Ukuran Ban</h4>
              <p>Depan 90/90-12 inch<br>Belakang 110/70-12 inch</p>
            </div>
            <div class="zuzu-spec-item">
              <h4>Beban Maksimal</h4>
              <p>150 kg</p>
            </div>
            <div class="zuzu-spec-item">
              <h4>Sistem Pengereman</h4>
              <p>Disc Brake</p>
            </div>
            <div class="zuzu-spec-item">
              <h4>Tipe Rem</h4>
              <p>Disc Brake Depan & Belakang</p>
            </div>
          </div>
        </div>

        <div class="zuzu-spec-image">
          <img src="<?= $base_url; ?>assets/img/products/zuzu/zuzu serong depan Mint.jpg" alt="Smoot Zuzu Side View" class="zuzu-img-responsive zuzu-png-transparent">
        </div>
        <div class="btn-global">
        <a href="<?= $base_url; ?>assets/pdf/zuzu spect.pdf" target="_blank" rel="noopener noreferrer" class="btn-global btn-global-outline-dark">
          Download Spect
        </a>
      </div>
      </div>
    </div>
  </section>

  <!-- 5. SPESIFIKASI BATERAI SWAP -->
  <section class="zuzu-battery-spec-section">
    <div class="zuzu-container">
      <div class="zuzu-battery-wrapper">
        
        <div class="zuzu-battery-img">
          <img src="<?= $base_url; ?>assets/img/icons/baterai_72Volt.png" alt="Baterai SWAP" class="zuzu-png-transparent">
        </div>

        <div class="zuzu-battery-info">
          <div class="zuzu-battery-header">
            <span class="zuzu-line-vertical"></span>
            <div class="zuzu-battery-titles">
              <img src="<?= $base_url; ?>assets/img/icons/SWAP new.png" alt="SWAP Logo" class="zuzu-swap-logo">
              <h2>Spesifikasi</h2>
            </div>
          </div>

          <div class="zuzu-battery-grid">
            <div class="battery-spec-item">
              <h4>Kapasitas Baterai</h4>
              <p>64 V / 21,5 Ah</p>
            </div>

            <div class="battery-spec-item">
              <h4>Tipe</h4>
              <p>Lithium-Ion</p>
            </div>

            <div class="battery-spec-item">
              <h4>Berat Baterai</h4>
              <p>12 kg</p>
            </div>

            <div class="battery-spec-item">
              <h4>Sertifikasi</h4>
              <p>IP67, CE, IEC 62133, UN 38.3</p>
            </div>
          </div>

          <div class="zuzu-battery-action">
            <a href="https://swap.id"class="btn-global btn-global-outline-dark"">
              Tentang Swap
            </a>
          <div class="btn-global">
        <a href="<?= $base_url; ?>assets/pdf/Baterai-Spect.pdf" target="_blank" rel="noopener noreferrer" class="btn-global btn-global-outline-dark">
          Download Spect Baterai
        </a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- 6. TERHUBUNG DENGAN APLIKASI SWAP -->
  <section class="zuzu-app-section">
    <div class="zuzu-container">
      <div class="zuzu-app-wrapper">
        
        <div class="zuzu-app-info">
          <div class="zuzu-app-header">
            <span class="zuzu-line-vertical"></span>
            <h2>Terhubung dengan Aplikasi SWAP</h2>
          </div>

          <p class="zuzu-subdesc">Dibuat dengan fitur khusus untuk pengendara motor listrik, berikut adalah fungsi-fungsi yang tersedia dalam Aplikasi SWAP:</p>
          
          <ol class="zuzu-app-list">
            <li>Mencari SWAP Station terdekat</li>
            <li>Booking Baterai SWAP</li>
            <li>Top Up kuota perjalanan</li>
            <li>Menemukan lokasi motor listrik</li>
            <li>Sistem keamanan motor listrik</li>
            <li>Melihat riwayat transaksi dan perjalanan</li>
          </ol>

          <div class="zuzu-store-badges">
            <a href="https://play.google.com" target="_blank" rel="noopener noreferrer">
              <img src="<?= $base_url; ?>assets/img/icons/googleplay.png" alt="Get it on Google Play">
            </a>
            <a href="https://apple.com" target="_blank" rel="noopener noreferrer">
              <img src="<?= $base_url; ?>assets/img/icons/Appstore.png" alt="Available on the App Store">
            </a>
          </div>
        </div>

        <div class="zuzu-app-image">
          <img src="<?= $base_url; ?>assets/img/icons/apk_swap.png" alt="Aplikasi SWAP Smoot Zuzu" class="zuzu-png-transparent">
        </div>

      </div>
    </div>
  </section>

  <!-- 7. SWAP STATION TITIK -->
  <section class="zuzu-swap-station">
    <div class="zuzu-container">
      <div class="zuzu-card-wrapper">
        
        <div class="zuzu-swap-img">
          <img src="<?= $base_url; ?>assets/img/icons/titik penukaran.jpeg" alt="Titik Swap Station">
        </div>

        <div class="zuzu-swap-text">
          <div class="zuzu-card-header">
            <span class="zuzu-line-vertical"></span>
            <div class="zuzu-card-titles">
              <small>Didukung Lebih Dari</small>
              <h2>1.500 Titik Swap Station</h2>
            </div>
          </div>
          <p class="zuzu-card-desc">
            Smoot Elektrik yang ditenagai oleh Swap Baterai menghadirkan sistem yang paling mudah digunakan & dijumpai sebagai infrastruktur motor listrik di Indonesia.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- 8. BIAYA KUOTA KILOMETER -->
  <section class="zuzu-kuota-section">
    <div class="zuzu-container">
      <div class="zuzu-card-wrapper">
        
        <div class="zuzu-speedo-img">
          <img src="<?= $base_url; ?>assets/img/products/zuzu/harga KM zuzu.jpeg" alt="Speedometer & Kuota Smoot Zuzu" class="zuzu-png-transparent">
        </div>

        <div class="zuzu-kuota-info">
          <div class="zuzu-card-header">
            <span class="zuzu-line-vertical"></span>
            <h2>Biaya Kuota Kilometer Smoot Zuzu</h2>
          </div>

          <div class="zuzu-price-cards">
            <div class="price-card">
              <div class="price-head">
                <strong>Unlimited</strong>
                <span class="badge">1 hari masa aktif</span>
              </div>
              <div class="price-body">
                <h3>Rp 25.000</h3>
                <small>(Unlimited Km)</small>
              </div>
            </div>

            <div class="price-card">
              <div class="price-head">
                <strong>Unlimited</strong>
                <span class="badge">3 hari masa aktif</span>
              </div>
              <div class="price-body">
                <h3>Rp 65.000</h3>
                <small>(Unlimited Km)</small>
              </div>
            </div>

            <div class="price-card highlighted">
              <div class="price-head">
                <strong>400 km</strong>
                <span class="badge">30 hari masa aktif</span>
              </div>
              <div class="price-body">
                <h3>Rp 70.000</h3>
                <small>(Rp 175/km)</small>
              </div>
            </div>

            <div class="price-card highlighted">
              <div class="price-head">
                <strong>500 km</strong>
                <span class="badge">60 hari masa aktif</span>
              </div>
              <div class="price-body">
                <h3>Rp 90.000</h3>
                <small>(Rp 180/km)</small>
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>
  </section>

      <!-- Deskripsi Eksterior & Fitur -->
      <div class="zuzu-card-wrapper zuzu-eksterior-card">
        <div class="zuzu-eksterior-left">
          <div class="zuzu-card-header">
            <span class="zuzu-line-vertical"></span>
            <div class="zuzu-card-titles">
              <h2>Miliki Unit Smoot Zuzu</h2>
              <small>Order Sekarang</small>
            </div>
          </div>
        </div>
        <div class="zuzu-eksterior-right">
          <p class="zuzu-main-p">
            Miliki Smoot Zuzu dengan potongan harga sebesar 500.000 Ribu rupiah. Segera pesan sekarang kouta potongan harga terbatas dan jumlah stock terbatas!! 
          </p>
          <a href="<?= $url_store; ?>detail_produk.php?id=1"class="btn-global btn-global-outline-dark">
            Pesan Sekarang
          </a>
        </a>
        </div>
      </div>
    </div>

  <!-- 9. PRE-ORDER BANNER -->
  <section class="zuzu-section zuzu-preorder-section">
    <div class="zuzu-container">
      <div class="zuzu-card-banner">
        <div class="zuzu-banner-wrapper">
          <img src="<?= $base_url; ?>assets/img/products/zuzu/zuzu order.jpeg" alt="Pre-Order Smoot Zuzu" class="zuzu-banner-img">
        </div>
      </div>
    </div>
  </section>

</main>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll(".zuzu-slide");
    const dots = document.querySelectorAll(".zuzu-carousel-dots .dot");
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