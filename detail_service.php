<?php
$title = "Detail Service Center - Smoot Motor Gunung Sindur";
include 'inc/header.php';
include 'inc/config.php'; // Menggunakan koneksi $conn dari config.php

// 1. Tangkap parameter ID dari URL
$selected_id = isset($_GET['id']) ? trim($_GET['id']) : '';
$location_detail = null;

// 2. Query data lokasi berdasarkan code_id (Prepared Statement)
if (!empty($selected_id)) {
    // KOREKSI: Menggunakan $conn (sesuai config.php)
    $stmt = $conn->prepare("SELECT * FROM service_center WHERE LOWER(code_id) = LOWER(?) LIMIT 1");
    $stmt->bind_param("s", $selected_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $location_detail = $result->fetch_assoc();
    }
    $stmt->close();
}

// 3. Query data Jenis Service & Detail Pekerjaan
$services = [];
// KOREKSI: Menggunakan $conn
$query_service = mysqli_query($conn, "
    SELECT s.id AS service_id, s.category, s.description, sd.detail_item 
    FROM service s 
    LEFT JOIN service_detail sd ON s.id = sd.service_id 
    ORDER BY s.id ASC
");

if ($query_service) {
    while ($row = mysqli_fetch_assoc($query_service)) {
        $category = $row['category'];
        
        // Inisialisasi kategori jika belum ada
        if (!isset($services[$category])) {
            $services[$category] = [
                "desc" => $row['description'],
                "details" => [] // KOREKSI: Konsisten menggunakan key 'details'
            ];
        }
        
        // Tambahkan item detail jika ada
        if (!empty($row['detail_item'])) {
            $services[$category]['details'][] = $row['detail_item'];
        }
    }
}

// Format nomor HP untuk WhatsApp
$clean_phone = '';
if ($location_detail && !empty($location_detail['phone'])) {
    // Menghapus karakter non-angka dan nol di awal
    $clean_phone = ltrim(preg_replace('/[^0-9]/', '', $location_detail['phone']), '0');
}
?>

<div class="service-container">
    <?php if ($location_detail): ?>
        <div class="detail-layout">
            <!-- Sidebar / Card Informasi Utama -->
            <div class="detail-sidebar">
                <div class="detail-image-box">
                    <img src="<?= htmlspecialchars($location_detail['image']); ?>" alt="<?= htmlspecialchars($location_detail['name']); ?>">
                    <span class="region-tag"><?= htmlspecialchars($location_detail['region']); ?></span>
                </div>
                
                <div class="detail-info-card">
                    <h2><?= htmlspecialchars($location_detail['name']); ?></h2>
                    
                    <div class="info-list">
                        <div class="info-item-alamat">
                            <i class="fa-solid fa-location-dot"></i>
                            <div>
                                <strong>Alamat Lengkap:</strong>
                                <p><?= htmlspecialchars($location_detail['address']); ?></p>
                            </div>
                        </div>

                        <div class="info-item-jam">
                            <i class="fa-regular fa-clock"></i>
                            <div>
                                <strong>Jam Operasional:</strong>
                                <p><?= htmlspecialchars($location_detail['hours']); ?></p>
                            </div>
                        </div>

                        <div class="info-item-kontak">
                            <i class="fa-solid fa-phone"></i>
                            <div>
                                <strong>Kontak Telepon / WhatsApp:</strong>
                                <p>
                                    <a href="https://wa.me/62<?= htmlspecialchars($clean_phone); ?>" target="_blank" rel="noopener noreferrer">
                                        <?= htmlspecialchars($location_detail['phone']); ?>
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons & Google Maps Embed -->
                    <div class="action-buttons">
                        <?php if (!empty($location_detail['maps_url'])): ?>
                            <?php 
                            if (strpos($location_detail['maps_url'], 'google.com/maps/embed') !== false) {
                                $embed_src = $location_detail['maps_url'];
                            } else {
                                $search_query = urlencode($location_detail['name'] . ', ' . $location_detail['address']);
                                $embed_src = "https://maps.google.com/maps?q={$search_query}&t=&z=15&ie=UTF8&iwloc=&output=embed";
                            }
                            ?>

                            <!-- Tampilan Peta Titik Lokasi Interaktif -->
                            <div class="map-embed-container" style="margin-bottom: 15px; border-radius: 8px; overflow: hidden; border: 1px solid #e9ecef; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                                <iframe 
                                    src="<?= htmlspecialchars($embed_src); ?>" 
                                    width="100%" 
                                    height="220" 
                                    style="border:0; display: block;" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        <?php endif; ?>

                        <!-- Tombol Buka Petunjuk Arah ke Aplikasi Google Maps -->
                        <a href="<?= htmlspecialchars($location_detail['maps_url']); ?>" target="_blank" rel="noopener noreferrer" class="btn-global btn-dark">
                            <i class="fa-solid fa-map-location-dot"></i> Google Maps
                        </a>

                        <!-- Tombol WhatsApp -->
                        <a href="https://wa.me/62<?= htmlspecialchars($clean_phone); ?>?text=Halo%20<?= urlencode($location_detail['name']); ?>,%20saya%20ingin%20berkonsultasi%20mengenai%20service%20motor%20listrik." target="_blank" rel="noopener noreferrer" class="btn-global btn-primary">
                            <i class="fa-brands fa-whatsapp"></i> Hubungi Service Center via WhatsApp
                        </a>

                        <!-- Tombol Kembali Tambahan di Sidebar (Opsional) -->
                        <a href="service.php" class="btn-global btn-outline-dark">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content Utama: Keterangan Layanan Service -->
            <div class="detail-content">
                <h3>KATEGORI LAYANAN & SERVICE</h3>
                <p class="service-intro">Berikut adalah daftar penanganan service yang tersedia di lokasi ini:</p>

                <div class="service-category-list">
                    <?php foreach ($services as $cat_name => $cat_data): ?>
                        <div class="service-cat-card">
                            <h4>Service <?= htmlspecialchars($cat_name); ?></h4>
                            <p><?= htmlspecialchars($cat_data['desc']); ?></p>
                            
                            <?php if (!empty($cat_data['details'])): ?>
                                <ul>
                                    <?php foreach ($cat_data['details'] as $item): ?>
                                        <li><i class="fa-solid fa-check"></i> <?= htmlspecialchars($item); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- Tampilan Jika Data Lokasi Tidak Ditemukan -->
        <div class="not-found-container" style="text-align: center; padding: 50px 20px;">
            <i class="fa-solid fa-triangle-exclamation" style="font-size: 48px; color: #e74c3c; margin-bottom: 15px;"></i>
            <h2>Lokasi Service Center Tidak Ditemukan</h2>
            <p>Mohon periksa kembali link yang Anda buka atau pilih lokasi dari daftar service center kami.</p>
            <br>
            <a href="service.php" class="btn-global btn-dark">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Service
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include 'inc/footer.php'; ?>