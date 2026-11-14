<!-- storesmootgunungsindur/assets/inc/footer.php -->
</main> <!-- Menutup tag <main class="container main-content"> dari header.php -->

<footer class="site-footer">
  <div class="container footer-container">
    <!-- Kolom 1: Logo -->
    <div class="footer-col footer-brand">
      <img src="<?= isset($base_url) ? $base_url : '../'; ?>assets/img/icons/logo smoot powered by swap hitam.png" 
           alt="Smoot Elektrik Logo" 
           class="footer-logo"
           onerror="this.src='../assets/img/logo.png'">
    </div>

    <!-- Kolom 2: Download Swap App -->
    <div class="footer-col">
      <p class="footer-title">Download Swap App</p>
      <div class="app-buttons">
        <a href="#" class="app-icon" aria-label="Apple App Store"><i class="fab fa-apple"></i></a>
        <a href="#" class="app-icon" aria-label="Google Play Store"><i class="fab fa-google-play"></i></a>
      </div>
    </div>

    <!-- Kolom 3: Navigasi / Links -->
    <div class="footer-col footer-links">
      <p class="footer-title">Informasi</p>
      <a href="<?= isset($base_url) ? $base_url : '../'; ?>tentang_kami.php">Tentang Kami</a>
      <a href="<?= isset($base_url) ? $base_url : '../'; ?>service.php">Layanan Service</a>
      <a href="<?= isset($base_url) ? $base_url : '../'; ?>kontak.php">Hubungi Kami</a>
    </div>

    <!-- Kolom 4: Media Sosial -->
    <div class="footer-col">
      <p class="footer-title">Ikuti Kami</p>
      <div class="social-icons">
        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
      </div>
    </div>
  </div>

  <hr class="footer-divider">

  <!-- Hak Cipta -->
  <div class="footer-bottom">
    <p>&copy; <?= date('Y') ?> Smoot Motor Gunung Sindur. All Rights Reserved.</p>
  </div>
</footer>

</body>
</html>