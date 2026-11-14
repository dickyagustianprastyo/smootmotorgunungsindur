<?php
$title = "Smoot DeSultan - Spesifikasi & Pemesanan";
include 'inc/header.php';

// WhatsApp Admin Smoot Gunung Sindur
$wa_admin = "628561912581"; 
$pesan_wa = rawurlencode("Halo Admin Smoot Gunung Sindur, saya berminat untuk pesan motor listrik Smoot DeSultan. Boleh info syarat dan prosedurnya?");
$link_wa  = "https://wa.me/{$wa_admin}?text={$pesan_wa}";
?>

<main class="desultan-page">

  <!-- 1. HERO SECTION -->
  <section class="hero-section hero-desultan-bg">
    <div class="hero-overlay"></div>
    
    <div class="hero-content">
      <img src="<?= $base_url; ?>assets/img/icons/logo desultan putih.png" alt="Logo Smoot DeSultan" class="banner-logo">
    </div>

    <div class="hero-actions">
      <h1 class="section-banner-title">Upgrade 72V</h1>
    </div>

    <div class="desultan-specs-bar">
      <div class="desultan-spec-item">
        <h2>70 km</h2>
        <p>Estimasi Jarak</p>
      </div>
      <div class="desultan-spec-item">
        <h2>75 km/h</h2>
        <p>Kecepatan Max</p>
      </div>
      <div class="desultan-spec-item">
        <h2>9 detik</h2>
        <p>Swap Baterai</p>
      </div>
      <div class="desultan-action">
          <a href="<?= $url_store; ?>detail_produk.php?id=2"class="btn-global btn-global-dark">
            Pesan Sekarang
          </a>
      </div>
    </div>
  </section>
  <!-- 2. BANNER SWAPPABLE BATTERY -->
  <section class="desultan-swappable-section">
    <div class="desultan-container">
      <div class="desultan-swappable-wrapper">
        
        <!-- Gambar Banner/Background (Kiri) -->
        <div class="desultan-swappable-img">
          <img src="<?= $base_url; ?>assets/img/bg/bg swap.png" alt="Swappable Battery Smoot DeSultan" class="desultan-png-transparent">
        </div>

        <!-- Informasi Teks (Kanan) -->
        <div class="desultan-swappable-content">
          <!-- Header dengan Garis Vertikal -->
          <div class="desultan-swappable-header">
            <span class="desultan-line-vertical"></span>
            <div class="desultan-swappable-titles">
              <h2 class="desultan-swappable-title">Swappable<br>Battery</h2>
              <p class="desultan-swappable-subtitle">Garansi Baterai Seumur Hidup</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- 3. VARIAN WARNA & EKSTERIOR -->
  <section class="desultan-section desultan-varian-section">
    <div class="desultan-container">
      
      <!-- Carousel Varian Warna Baru -->
      <div class="desultan-carousel-card">
        <div class="desultan-carousel-wrapper">
          
          <!-- Slide 1 -->
          <div class="desultan-slide active">
            <img src="<?= $base_url; ?>assets/img/products/desultan/variandesultan.jpeg" alt="Varian Warna Baru Smoot DeSultan" class="desultan-slide-img">
            <div class="desultan-slide-caption caption-bottom-left">
              <h3>Varian Warna Baru</h3>
              <p>Pilihan warna elegan untuk gaya berkendara kamu.</p>
            </div>
          </div>

          <!-- Slide 2 -->
          <div class="desultan-slide">
            <img src="<?= $base_url; ?>assets/img/products/desultan/sultan biru.png" alt="Smoot DeSultan Warna Biru" class="desultan-slide-img contain">
            <div class="desultan-slide-caption caption-bottom-right">
              <h3>Tersedia Fitur</h3>
              <p>Lampu Hazard</p>
            </div>
          </div>

          <!-- Slide 3 -->
          <div class="desultan-slide">
            <img src="<?= $base_url; ?>assets/img/products/desultan/sultan gold.png" alt="Smoot DeSultan Warna Gold" class="desultan-slide-img contain">
            <div class="desultan-slide-caption caption-bottom-center">
              <h3>Fitur Mundur</h3>
              <p>Otomatis</p>
            </div>
          </div>

          <!-- Slide 4 -->
          <div class="desultan-slide">
            <img src="<?= $base_url; ?>assets/img/products/desultan/LED desultan.jpeg" alt="Lampu LED Smoot DeSultan" class="desultan-slide-img">
            <div class="desultan-slide-caption caption-top-left">
              <h3>Lampu Utama LED</h3>
              <p>Pencahayaan lebih terang dan hemat energi.</p>
            </div>
          </div>

          <!-- Slide 5 -->
          <div class="desultan-slide">
            <img src="<?= $base_url; ?>assets/img/products/desultan/USB port.png" alt="USB Port Smoot DeSultan" class="desultan-slide-img">
            <div class="desultan-slide-caption caption-top-left">
              <h3>Fitur USB Port</h3>
              <p>Pengisian daya praktis saat perjalanan.</p>
            </div>
          </div>

        </div> <!-- /.desultan-carousel-wrapper -->

        <!-- Dots Indicator (5 Dots untuk 5 Slide) -->
        <div class="desultan-carousel-dots">
          <span class="dot active"></span>
          <span class="dot"></span>
          <span class="dot"></span>
          <span class="dot"></span>
          <span class="dot"></span>
        </div>
      </div>
      <!-- Deskripsi Eksterior & Fitur Baru (Card Belah 2) -->
      <div class="desultan-card-wrapper desultan-eksterior-card">
        <!-- KOLOM KIRI: Judul & Garis Vertikal -->
        <div class="desultan-eksterior-left">
          <div class="desultan-card-header">
            <span class="desultan-line-vertical"></span>
            <div class="desultan-card-titles">
              <h2>Eksterior & Fitur Baru</h2>
              <small>Tampil Gagah Dan Elegan</small>
            </div>
          </div>
        </div>
        <!-- KOLOM KANAN: Deskripsi Teks & Tombol -->
        <div class="desultan-eksterior-right">
          <p class="desultan-main-p">
            Smoot DeSultan hadir dengan desain yang lebih gagah, mewah, dan bertenaga untuk mendukung mobilitas harian Anda dengan gaya yang lebih elegan.
          </p>
          <a href="<?= $url_store; ?>detail_produk.php?id=2"class="btn-global btn-global-outline-dark">
            Pesan Sekarang
          </a>
        </div>
      </div>
  </section>
  <!-- 4. SPESIFIKASI MOTOR -->
  <section class="desultan-dark-section">
    <div class="desultan-container">
      <div class="desultan-spec-wrapper">
        
        <div class="desultan-spec-content">
          <div class="desultan-spec-header">
            <span class="desultan-line-vertical"></span>
            <div class="desultan-spec-titles">
              <img src="<?= $base_url; ?>assets/img/icons/logo desultan putih.png" alt="DeSultan Logo" class="desultan-spec-logo">
              <h3>Spesifikasi</h3>
            </div>
          </div>

          <div class="desultan-spec-grid">
            <div class="desultan-spec-item">
              <h4>Kapasitas Baterai</h4>
              <p>72 V / 30 Ah</p>
            </div>
            <div class="desultan-spec-item">
              <h4>Dimensi</h4>
              <p>1.880 x 705 x 1.100 mm</p>
            </div>
            <div class="desultan-spec-item">
              <h4>Tipe Motor Listrik</h4>
              <p>DC Brushless</p>
            </div>
            <div class="desultan-spec-item">
              <h4>Suspensi</h4>
              <p>Teleskopik (Depan),<br>Dual Shock (Belakang)</p>
            </div>
            <div class="desultan-spec-item">
              <h4>Daya Maksimal</h4>
              <p>2500 Watt</p>
            </div>
            <div class="desultan-spec-item">
              <h4>Berat Kendaraan</h4>
              <p>99 kg</p>
            </div>
            <div class="desultan-spec-item">
              <h4>Ukuran Ban</h4>
              <p>Depan 100/90-12 inch<br>Belakang 110/90-12 inch</p>
            </div>
            <div class="desultan-spec-item">
              <h4>Beban Maksimal</h4>
              <p>150 kg</p>
            </div>
            <div class="desultan-spec-item">
              <h4>Sistem Pengereman</h4>
              <p>CBS</p>
            </div>
            <div class="desultan-spec-item">
              <h4>Tipe Rem</h4>
              <p>Disc Brake Depan & Belakang</p>
            </div>
          </div>
        </div>

        <div class="desultan-spec-image">
          <img src="<?= $base_url; ?>assets/img/products/desultan/sultan silver samping.png" alt="Smoot DeSultan Side View" class="desultan-img-responsive desultan-png-transparent">
        </div>

      </div>
    </div>
  </section>

  <!-- 5. SPESIFIKASI BATERAI SWAP -->
<section class="desultan-battery-spec-section">
  <div class="desultan-container">
    <div class="desultan-battery-wrapper">
      
      <!-- GAMBAR BATERAI (KIRI) -->
      <div class="desultan-battery-img">
        <img src="<?= $base_url; ?>assets/img/icons/Baterai_72Volt.png" alt="Baterai SWAP 72V" class="desultan-png-transparent">
      </div>

      <!-- INFORMASI TEKS (KANAN) -->
      <div class="desultan-battery-info">
        
        <!-- Header dengan Garis Vertikal & Logo -->
        <div class="desultan-battery-header">
          <span class="desultan-line-vertical"></span>
          <div class="desultan-battery-titles">
            <img src="<?= $base_url; ?>assets/img/icons/SWAP new.png" alt="SWAP Logo" class="desultan-swap-logo">
            <h2>Spesifikasi</h2>
          </div>
        </div>

        <!-- Grid Spesifikasi Baterai -->
        <div class="desultan-battery-grid">
          <div class="battery-spec-item">
            <h4>Kapasitas Baterai</h4>
            <p>72 V / 30 Ah</p>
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

        <!-- Tombol Aksi -->
        <div class="desultan-battery-action">
          <a href="https://swap.id" target="_blank" rel="noopener noreferrer" class="btn-global btn-global-outline-dark">
            Tentang Swap
          </a>
        </div>

      </div>

    </div>
  </div>
</section>

<!-- 6. TERHUBUNG DENGAN APLIKASI SWAP -->
  <section class="desultan-app-section">
    <div class="desultan-container">
      <div class="desultan-app-wrapper">
        
        <!-- INFORMASI TEKS (KIRI) -->
        <div class="desultan-app-info">
          
          <!-- Header dengan Garis Vertikal -->
          <div class="desultan-app-header">
            <span class="desultan-line-vertical"></span>
            <h2>Terhubung dengan Aplikasi SWAP</h2>
          </div>

          <p class="desultan-subdesc">Dibuat dengan fitur khusus untuk pengendara motor listrik, berikut adalah fungsi-fungsi yang tersedia dalam Aplikasi SWAP:</p>
          
          <ol class="desultan-app-list">
            <li>Mencari SWAP Station terdekat</li>
            <li>Booking Baterai SWAP</li>
            <li>Top Up kuota perjalanan</li>
            <li>Menemukan lokasi motor listrik</li>
            <li>Sistem keamanan motor listrik</li>
            <li>Melihat riwayat transaksi dan perjalanan</li>
          </ol>

          <div class="desultan-store-badges">
            <a href="https://play.google.com" target="_blank" rel="noopener noreferrer">
              <img src="<?= $base_url; ?>assets/img/icons/googleplay.png" alt="Get it on Google Play">
            </a>
            <a href="https://apple.com" target="_blank" rel="noopener noreferrer">
              <img src="<?= $base_url; ?>assets/img/icons/Appstore.png" alt="Available on the App Store">
            </a>
          </div>
        </div>

        <!-- GAMBAR APLIKASI (KANAN) -->
        <div class="desultan-app-image">
          <img src="<?= $base_url; ?>assets/img/icons/apk_swap.png" alt="Aplikasi SWAP Smoot DeSultan" class="desultan-png-transparent">
        </div>

      </div>
    </div>
  </section>

  <!-- 7. SWAP STATION TITIK -->
  <section class="desultan-swap-station">
    <div class="desultan-container">
      <div class="desultan-card-wrapper">
        
        <!-- Gambar Titik Penukaran (Kiri) -->
        <div class="desultan-swap-img">
          <img src="<?= $base_url; ?>assets/img/icons/titik penukaran.jpeg" alt="Titik Swap Station">
        </div>

        <!-- Informasi Teks (Kanan) -->
        <div class="desultan-swap-text">
          <div class="desultan-card-header">
            <span class="desultan-line-vertical"></span>
            <div class="desultan-card-titles">
              <small>Didukung Lebih Dari</small>
              <h2>1.500 Titik Swap Station</h2>
            </div>
          </div>
          <p class="desultan-card-desc">
            Smoot Elektrik yang ditenagai oleh Swap Baterai menghadirkan sistem yang paling mudah digunakan & dijumpai sebagai infrastruktur motor listrik di Indonesia.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- 8. BIAYA KUOTA KILOMETER -->
  <section class="desultan-kuota-section">
    <div class="desultan-container">
      <div class="desultan-card-wrapper">
        
        <!-- Gambar Speedometer (Kiri) -->
        <div class="desultan-speedo-img">
          <img src="<?= $base_url; ?>assets/img/products/desultan/KM desultan.jpeg" alt="Speedometer & Kuota Smoot DeSultan" class="desultan-png-transparent">
        </div>

        <!-- Informasi Harga Kuota (Kanan) -->
        <div class="desultan-kuota-info">
          <div class="desultan-card-header">
            <span class="desultan-line-vertical"></span>
            <h2>Biaya Kuota Kilometer Smoot DeSultan</h2>
          </div>

          <div class="desultan-price-cards">
            <!-- Kartu Opsi 1 -->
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
            <!-- Kartu Opsi 2 -->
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
            <!-- Kartu Opsi 2 (Highlighted) -->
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
              <!-- Kartu Opsi 2 (Higlighte) -->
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
    </div>
  </section>
  <!-- 9. PRE-ORDER BANNER -->
  <section class="desultan-section desultan-preorder-section">
    <div class="desultan-container">
      
      <!-- Card Container bertema Kartu Gelap -->
      <div class="desultan-card-banner">
        <div class="desultan-banner-wrapper">
          
          <img src="<?= $base_url; ?>assets/img/products/desultan/grab it fast.png" alt="Pre-Order Smoot DeSultan" class="desultan-banner-img">
        </div>
      </div>

    </div>
  </section>

</main>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll(".desultan-slide");
    const dots = document.querySelectorAll(".desultan-carousel-dots .dot");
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

    // Auto-slide setiap 4 detik
    setInterval(() => {
      currentIndex = (currentIndex + 1) % slides.length;
      showSlide(currentIndex);
    }, 4000);
  });
</script>

<?php
include 'inc/footer.php';
?>