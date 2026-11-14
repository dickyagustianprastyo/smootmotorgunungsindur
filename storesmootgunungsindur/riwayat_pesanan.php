<?php
// storesmootgunungsindur/riwayat_pesanan.php
$title = "Riwayat Pesanan - Smoot Motor Store";
include 'assets/inc/header.php';

// Ambil parameter ID pesanan opsional jika user ingin melihat detail spesifik
$detail_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
?>

<link rel="stylesheet" href="assets/css/style_store.css">

<div class="riwayat-container">
    
    <?php if ($detail_id > 0): ?>
        <!-- ================= TAMPILAN DETAIL PESANAN SPESIFIK ================= -->
        <?php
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
            <div class="riwayat-detail-top">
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

            <!-- Bagian Item Pesanan -->
            <h3 style="font-size: 1.1rem; margin-bottom: 10px;">Produk yang Dipesan</h3>
            <div class="table-responsive-wrapper">
                <table class="riwayat-table">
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
                <a href="riwayat_pesanan.php" class="btn-global btn-dark" style="margin-top: 10px; display: inline-block;">Lihat Semua Riwayat</a>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <!-- ================= TAMPILAN DAFTAR SEMUA PESANAN ================= -->
        <div class="riwayat-header-center">
            <h2><i class="fas fa-list-alt" style="color: #27ae60;"></i> Riwayat Pesanan Anda</h2>
            <p>Daftar transaksi dan status pemesanan unit di Smoot Motor Store.</p>
        </div>

        <div>
            <table class="riwayat-table">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Penerima</th>
                        <th>Total</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query_list = "SELECT p.*, mp.nama_metode AS metode_pembayaran_nama 
                                   FROM pemesanan p 
                                   LEFT JOIN metode_pembayaran mp ON p.metode_id = mp.id 
                                   ORDER BY p.id DESC LIMIT 15";
                    
                    $result_list = mysqli_query($conn, $query_list);
                    
                    if ($result_list && mysqli_num_rows($result_list) > 0) {
                        while ($row = mysqli_fetch_assoc($result_list)) {
                            $status = $row['status'] ?? 'Pending';
                            $badge_class = 'bg-pending';
                            if (strtolower($status) == 'selesai' || strtolower($status) == 'lunas') $badge_class = 'bg-success';
                            elseif (strtolower($status) == 'dibatalkan') $badge_class = 'bg-danger';

                            echo "<tr>";
                            echo "<td style='font-weight: bold;'>#" . htmlspecialchars($row['no_pesanan']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                            echo "<td class='text-danger-bold'>Rp " . number_format($row['total_bayar'], 0, ',', '.') . "</td>";
                            echo "<td class='text-center'><span class='status-badge status-badge-list {$badge_class}'>" . htmlspecialchars($status) . "</span></td>";
                            echo "<td class='text-center'>";
                            echo "<a href='riwayat_pesanan.php?id=" . $row['id'] . "' class='btn-action-view'><i class='fas fa-eye'></i> Detail</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center text-muted' style='padding: 30px;'>Belum ada riwayat pesanan yang tercatat.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="footer-action-center">
            <a href="index.php" class="btn-global btn-dark btn-home-block"><i class="fas fa-home"></i> Kembali ke Beranda</a>
        </div>
    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/assets/inc/footer.php'; ?>