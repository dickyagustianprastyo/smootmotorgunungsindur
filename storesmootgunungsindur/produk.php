<?php
// ==========================================
// KELOLA KATALOG PRODUK - SMOOT MOTOR STORE
// ==========================================

$title = "Katalog Produk - Smoot Motor Store";
include 'assets/inc/header.php';

// Pastikan koneksi database tersedia ($conn / $koneksi / $db)
$db_connection = null;
if (isset($conn) && $conn) {
    $db_connection = $conn;
} elseif (isset($koneksi) && $koneksi) {
    $db_connection = $koneksi;
} elseif (isset($db) && is_a($db, 'mysqli')) {
    $db_connection = $db;
}
?>

<!-- Pemanggilan File CSS Toko -->
<link rel="stylesheet" href="assets/css/style_store.css">

<div class="store-container">
    <h2 class="page-title">Katalog Produk Smoot Motor</h2>

    <div class="product-grid">
        <?php if ($db_connection): ?>
            <?php 
            // Subquery untuk mengambil tepat 1 foto utama per produk secara aman
            $query = "SELECT p.*, (
                          SELECT pf.foto 
                          FROM produk_foto pf 
                          WHERE pf.produk_id = p.id 
                          LIMIT 1
                      ) AS gambar 
                      FROM produk p 
                      ORDER BY p.id DESC";
                      
            $result = mysqli_query($db_connection, $query);

            if ($result && mysqli_num_rows($result) > 0): 
                while ($row = mysqli_fetch_assoc($result)): 
                    $gambar = !empty($row['gambar']) ? $row['gambar'] : 'default.jpg';
            ?>
                    <div class="product-card">
                        <div class="card-img-wrapper">
                            <img src="assets/img/produk/<?= htmlspecialchars($gambar); ?>" 
                                 alt="<?= htmlspecialchars($row['nama_barang']); ?>" 
                                 onerror="this.src='assets/img/default.jpg'">
                        </div>
                        <div class="product-info">
                            <h3><?= htmlspecialchars($row['nama_barang']); ?></h3>
                            <p class="price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>

                            <div class="card-actions">
                                <a href="detail_produk.php?id=<?= $row['id']; ?>" class="btn-global btn-outline-dark">Detail</a>
                                <a href="keranjang.php?action=add&id=<?= $row['id']; ?>" class="btn-global btn-primary">Keranjang</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-data">Belum ada produk yang tersedia di tabel <code>produk</code> saat ini.</p>
            <?php endif; ?>
        <?php else: ?>
            <p class="error-msg">Koneksi database terputus. Pastikan koneksi database dikirimkan ke variabel <code>\$db_connection</code>.</p>
        <?php endif; ?>
    </div>
</div>

<?php 
// Sertakan file footer
include 'assets/inc/footer.php'; 
?>