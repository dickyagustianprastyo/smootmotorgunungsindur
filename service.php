<?php
// Set Judul Halaman
$title = "Layanan Service - Smoot Motor Gunung Sindur";
include 'inc/header.php';
include 'inc/config.php';

// 1. Ambil Data Lokasi Service Center dari Database & Kelompokkan berdasarkan Region
$locations = [];
$query_center = mysqli_query($conn, "SELECT * FROM service_center ORDER BY region ASC, name ASC");

while ($row = mysqli_fetch_assoc($query_center)) {
    $locations[$row['region']][] = $row;
}

// 2. Ambil Data Jenis Layanan Service & Detail Pekerjaan dari Database
$services = [];
$query_service = mysqli_query($conn, "SELECT * FROM service ORDER BY id ASC");

while ($service = mysqli_fetch_assoc($query_service)) {
    $service_id = $service['id'];
    
    // Ambil detail pekerjaan per kategori
    $query_details = mysqli_query($conn, "SELECT detail_item FROM service_detail WHERE service_id = '$service_id'");
    $details = [];
    while ($detail = mysqli_fetch_assoc($query_details)) {
        $details[] = $detail['detail_item'];
    }
    
    $services[$service['category']] = [
        "desc" => $service['description'],
        "details" => $details
    ];
}
?>

<!-- Hero Section -->
<section class="service-hero">
    <div class="service-hero-overlay"></div>
    <div class="service-hero-content">
        <h1>Layanan Service & Maintenance</h1>
        <p>Temukan lokasi Service Center terdekat untuk perawatan dan pemeliharaan motor listrik Smoot Anda.</p>
    </div>
</section>

<div class="service-container">
    <!-- Option bagi User yang Tinggal Jauh -->
    <div class="wa-banner">
        <div>
            <h3><i class="fa-solid fa-location-dot"></i> Lokasi Anda Jauh dari Service Center?</h3>
            <p>Jangan khawatir! Hubungi tim bantuan teknis resmi kami melalui WhatsApp untuk konsultasi kendala unit Anda.</p>
        </div>
        <a href="https://wa.me/6281943583388?text=Halo%20Smoot%20Service%20Center,%20saya%20ingin%20berkonsultasi%20mengenai%20kendala%20service%20motor%20listrik." target="_blank" rel="noopener noreferrer" class="btn-wa-direct">
            <i class="fa-brands fa-whatsapp"></i> Chat WhatsApp
        </a>
    </div>

    <!-- Daftar Lokasi Service Center -->
    <h3 class="location-section-title">Daftar Lokasi Service Center Resmi</h3>
    <div class="location-grid">
        <?php if (!empty($locations)): ?>
            <?php foreach ($locations as $region => $centers): ?>
                <?php foreach ($centers as $center): ?>
                    <!-- Mengirim parameter code_id ke detail_service.php -->
                    <a href="detail_service.php?id=<?= urlencode($center['code_id']); ?>" class="location-card-link">
                        <div class="location-card">
                            <!-- Elemen Gambar Card -->
                            <div class="location-card-image">
                                <img src="<?= htmlspecialchars($center['image']); ?>" alt="<?= htmlspecialchars($center['name']); ?>">
                                <span class="region-tag"><?= htmlspecialchars($region); ?></span>
                            </div>
                            
                            <!-- Elemen Detail Konten -->
                            <div class="location-card-body">
                                <h4><?= htmlspecialchars($center['name']); ?></h4>
                                <p class="address">
                                    <i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($center['address']); ?>
                                </p>
                                <div class="hours">
                                    <i class="fa-regular fa-clock"></i> Jam Buka: <?= htmlspecialchars($center['hours']); ?>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Data lokasi service center belum tersedia.</p>
        <?php endif; ?>
    </div>
</div>

<?php 
// Load Footer
include 'inc/footer.php'; 
?>