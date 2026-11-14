<?php
// storesmootgunungsindur/detail_produk.php

$title = "Detail Produk - Smoot Motor Store";
include 'assets/inc/header.php';

$produk_id  = isset($_GET['id']) ? intval($_GET['id']) : 0;
$produk     = null;
$list_foto  = [];$list_warna = [];

if ($db_connection &&$produk_id > 0) {
    // 1. Ambil data utama produk
    $stmt = mysqli_prepare($db_connection, "SELECT * FROM produk WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $produk_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $produk = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }

    if ($produk) {
        // 2. Ambil galeri foto produk beserta informasi warnanya dari tabel produk_foto
        $stmt_foto = mysqli_prepare($db_connection, "SELECT foto, warna FROM produk_foto WHERE produk_id = ?");
        if ($stmt_foto) {
            mysqli_stmt_bind_param($stmt_foto, "i", $produk_id);
            mysqli_stmt_execute($stmt_foto);
            $res_foto = mysqli_stmt_get_result($stmt_foto);
            while ($f = mysqli_fetch_assoc($res_foto)) {
                $list_foto[] =$f;
            }
            mysqli_stmt_close($stmt_foto);
        }

        // 3. Ambil daftar variasi warna dan stok dari tabel produk_warna
        $stmt_warna = mysqli_prepare($db_connection, "SELECT warna, stok FROM produk_warna WHERE produk_id = ?");
        if ($stmt_warna) {
            mysqli_stmt_bind_param($stmt_warna, "i", $produk_id);
            mysqli_stmt_execute($stmt_warna);
            $res_warna = mysqli_stmt_get_result($stmt_warna);
            while ($w = mysqli_fetch_assoc($res_warna)) {
                $list_warna[] =$w;
            }
            mysqli_stmt_close($stmt_warna);
        }
    }
}
?>

<link rel="stylesheet" href="assets/css/style_store.css">

<?php if ($produk): ?>
    <div class="product-detail-container">
        
        <!-- Bagian Galeri Gambar -->
        <div class="product-gallery">
            <?php 
            // Tentukan gambar utama dengan aman
            $gambar_utama = 'default.jpg';
            if (!empty($list_foto[0]['foto'])) {
                $gambar_utama =$list_foto[0]['foto'];
            } elseif (!empty($produk['gambar'])) {
                $gambar_utama =$produk['gambar'];
            }
            ?>
            <div class="main-img-wrapper">
                <img id="mainImage" src="assets/img/produk/<?= htmlspecialchars($gambar_utama); ?>" 
                     alt="<?= htmlspecialchars($produk['nama_barang']); ?>" 
                     onerror="this.src='assets/img/default.jpg'">
            </div>
            
            <?php if (count($list_foto) > 1): ?>
                <div class="thumbnail-list">
                    <?php foreach ($list_foto as $index =>$f): ?>
                        <img src="assets/img/produk/<?= htmlspecialchars($f['foto']); ?>" 
                             alt="Thumbnail" 
                             class="thumb-img <?= $index === 0 ? 'active' : ''; ?>"
                             data-warna="<?= htmlspecialchars($f['warna'] ?? ''); ?>"
                             onclick="changeImage('assets/img/produk/<?= htmlspecialchars($f['foto']); ?>', this)">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Bagian Informasi & Aksi Produk -->
        <div class="product-details-info">
            <h1 class="detail-title"><?= htmlspecialchars($produk['nama_barang']); ?></h1>
            <p class="detail-price">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></p>
            
            <!-- Informasi Tambahan (Size & Berat) -->
            <div class="product-meta-specs mb-3">
                <?php if (!empty($produk['size'])): ?>
                    <span class="badge bg-secondary me-2">Size: <?= htmlspecialchars($produk['size']); ?></span>
                <?php endif; ?>
                <?php if (!empty($produk['berat'])): ?>
                    <span class="text-muted small"><i class="fas fa-weight-hanging"></i> Berat: <?= htmlspecialchars($produk['berat']); ?> Kg</span>
                <?php endif; ?>
            </div>

            <div class="product-description">
                <h4>Deskripsi Kendaraan / Produk:</h4>
                <p><?= nl2br(htmlspecialchars($produk['deskripsi'] ?? 'Nikmati performa ramah lingkungan dengan sistem tukar baterai swap dari Smoot Motor.')); ?></p>
            </div>

            <!-- Form Tambah ke Keranjang -->
            <form action="keranjang.php?action=add" method="POST" class="detail-form">
                <input type="hidden" name="id" value="<?= $produk['id']; ?>">
                
                <!-- Pilihan Warna Berdasarkan tabel produk_warna -->
                <?php if (!empty($list_warna)): ?>
                    <div class="color-selection-group mb-3">
                        <label class="option-label">Pilih Warna:</label>
                        <div class="color-text-options">
                            <?php foreach ($list_warna as $idx =>$w): ?>
                                <label class="color-chip <?= $w['stok'] <= 0 ? 'disabled' : ''; ?>">
                                    <input type="radio" name="warna_pilihan" 
                                           value="<?= htmlspecialchars($w['warna']); ?>" 
                                           <?= $idx === 0 ? 'checked' : ''; ?> 
                                           <?= $w['stok'] <= 0 ? 'disabled' : ''; ?>
                                           onchange="updateSelectedColor(this)">
                                    <span><?= htmlspecialchars($w['warna']); ?> 
                                        <small class="text-muted">(Stok: <?= $w['stok']; ?>)</small>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="action-row">
                    <div class="quantity-selector">
                        <button type="button" onclick="this.parentNode.querySelector('input').stepDown()">-</button>
                        <input type="number" name="jumlah" value="1" min="1" max="100">
                        <button type="button" onclick="this.parentNode.querySelector('input').stepUp()">+</button>
                    </div>

                    <button type="submit" class="btn-global btn-dark btn-add-cart">
                        <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                    </button>
                    <div class="breadcrumb-nav">
                        <a href="produk.php" class="btn-global btn-outline-dark">Kembali ke Katalog</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function changeImage(src, element) {
            document.getElementById('mainImage').src = src;
            document.querySelectorAll('.thumb-img').forEach(img => img.classList.remove('active'));
            if (element) element.classList.add('active');
        }

        // Otomatis mengubah gambar utama jika ada thumbnail yang cocok dengan warna yang dipilih
        function updateSelectedColor(radio) {
            const selectedWarna = radio.value;
            const matchingThumb = document.querySelector(`.thumb-img[data-warna="${selectedWarna}"]`);
            if (matchingThumb) {
                matchingThumb.click();
            }
        }
    </script>
<?php else: ?>
    <div class="no-product-found">
        <h3>Produk tidak ditemukan</h3>
        <p>Maaf, produk Smoot Motor yang Anda cari tidak tersedia.</p>
        <a href="produk.php" class="btn-global btn-dark">Kembali ke Katalog</a>
    </div>
<?php endif; ?>

<?php 
// Konsisten menggunakan include untuk footer
include 'assets/inc/footer.php'; 
?>