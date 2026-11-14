<?php
// storesmootgunungsindur/detail_pesanan.php
$title = "Detail Pesanan - Smoot Motor Store";
include 'assets/inc/header.php';

// Ambil parameter ID pesanan dari URL (contoh: detail_pesanan.php?id=1)
$detail_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($detail_id <= 0) {
    echo "<script>window.location.href='riwayat_pesanan.php';</script>";
    exit;
}
?>

<link rel="stylesheet" href="assets/css/style_store.css">
<link rel="stylesheet" href="assets/css/detail_pesanan.css">

<div class="detail-container">
    
    <?php
    // Query mengambil detail spesifik pesanan berdasarkan ID
    $query_detail = "SELECT p.*, mp.nama_metode AS metode_pembayaran_nama 
                     FROM pemesanan p 
                     LEFT JOIN metode_pembayaran mp ON p.metode_id = mp.id 
                     WHERE p.id = ?";
    $stmt = mysqli_prepare($conn, $query_detail);
    $order = null;

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $detail_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $order = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
    ?>

    <?php if ($order): ?>
        <div class="detail-header-top">
            <h2><i class="fas fa-file-invoice"></i> Detail Pesanan #<?= htmlspecialchars($order['no_pesanan']); ?></h2>
            <a href="riwayat_pesanan.php" class="btn-global btn-dark btn-back-small"><i class="fas fa-arrow-left"></i> Kembali ke Riwayat</a>
        </div>

        <div class="order-detail-box-custom">
            <p><i class="fas fa-calendar-alt"></i> <strong>Tanggal Pesan:</strong> <?= date('d M Y, H:i', strtotime($order['created_at'] ?? 'now')); ?></p>
            <p><i class="fas fa-user"></i> <strong>Nama Penerima:</strong> <?= htmlspecialchars($order['nama']); ?></p>
            <p><i class="fas fa-phone"></i> <strong>No. Telepon:</strong> <?= htmlspecialchars($order['telepon'] ?? '-'); ?></p>
            <p><i class="fas fa-map-marker-alt"></i> <strong>Alamat Tujuan:</strong> <?= htmlspecialchars($order['alamat']); ?></p>
            <p><i class="fas fa-wallet"></i> <strong>Metode Pembayaran:</strong> <?= htmlspecialchars($order['metode_pembayaran_nama'] ?? 'Transfer / Instant Payment'); ?></p>
            <p><i class="fas fa-info-circle"></i> <strong>Status Pesanan:</strong> 
                <?php 
                    $status = $order['status'] ?? 'Pending';
                    $badge_class = 'bg-pending'; // Default pending
                    if (strtolower($status) == 'selesai' || strtolower($status) == 'lunas') $badge_class = 'bg-success';
                    elseif (strtolower($status) == 'dibatalkan') $badge_class = 'bg-danger';
                ?>
                <span class="status-badge <?= $badge_class; ?>"><?= htmlspecialchars($status); ?></span>
            </p>
            <p><i class="fas fa-money-bill-wave"></i> <strong>Total Pembayaran:</strong> <span class="price-highlight">Rp <?= number_format($order['total_bayar'], 0, ',', '.'); ?></span></p>
        </div>

        <!-- Bagian Item Produk yang Dipesan -->
        <h3 class="section-title">Produk yang Dipesan</h3>
        <div class="table-responsive-wrapper">
            <table class="detail-table">
                <thead>
                    <tr>
                        <th>Produk / Unit</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query_item = "SELECT * FROM detail_pemesanan WHERE pemesanan_id = ?";
                    $stmt_item = mysqli_prepare($conn, $query_item);
                    $has_items = false;
                    if ($stmt_item) {
                        mysqli_stmt_bind_param($stmt_item, "i", $detail_id);
                        mysqli_stmt_execute($stmt_item);
                        $res_item = mysqli_stmt_get_result($stmt_item);
                        while ($item = mysqli_fetch_assoc($res_item)) {
                            $has_items = true;
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($item['nama_produk'] ?? 'Unit Smartbike Smoot') . "</td>";
                            echo "<td class='text-center'>" . intval($item['jumlah']) . "</td>";
                            echo "<td class='text-right'>Rp " . number_format($item['subtotal'], 0, ',', '.') . "</td>";
                            echo "</tr>";
                        }
                        mysqli_stmt_close($stmt_item);
                    }
                    if (!$has_items) {
                        echo "<tr><td colspan='3' class='text-center text-muted' style='padding: 15px;'>Unit Pesanan Smartbike Smoot Gunung Sindur (Total: Rp " . number_format($order['total_bayar'], 0, ',', '.') . ")</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    <?php else: ?>
        <div class="not-found-box">
            <p class="text-danger-bold">Pesanan tidak ditemukan.</p>
            <a href="riwayat_pesanan.php" class="btn-global btn-dark btn-home-inline">Lihat Semua Riwayat</a>
        </div>
    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/assets/inc/footer.php'; ?>