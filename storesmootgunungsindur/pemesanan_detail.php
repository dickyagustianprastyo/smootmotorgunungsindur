<?php
// storesmootgunungsindur/pemesanan_detail.php
$title = "Detail Pesanan - Smoot Motor Store";
include 'assets/inc/header.php';

$detail_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$order = null;
$items = [];

if ($detail_id > 0) {
    // 1. Ambil data utama pesanan
    $query_detail = "SELECT p.*, mp.nama_metode AS metode_pembayaran_nama 
                     FROM pemesanan p 
                     LEFT JOIN metode_pembayaran mp ON p.metode_id = mp.id 
                     WHERE p.id = ?";
    $stmt = mysqli_prepare($conn, $query_detail);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $detail_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $order = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }

    // 2. Ambil daftar item pesanan jika data pesanan ditemukan
    if ($order) {
        $query_item = "SELECT * FROM pemesanan_detail WHERE pemesanan_id = ?";
        $stmt_item = mysqli_prepare($conn, $query_item);
        if ($stmt_item) {
            mysqli_stmt_bind_param($stmt_item, "i", $detail_id);
            mysqli_stmt_execute($stmt_item);
            $res_item = mysqli_stmt_get_result($stmt_item);
            while ($row_item = mysqli_fetch_assoc($res_item)) {
                $items[] = $row_item;
            }
            mysqli_stmt_close($stmt_item);
        }

        // Tentukan warna badge status
        $status = $order['status'] ?? 'Pending';
        $badge_class = 'badge-pending';
        if (in_array(strtolower($status), ['selesai', 'lunas'])) {
            $badge_class = 'badge-success';
        } elseif (strtolower($status) === 'dibatalkan') {
            $badge_class = 'badge-danger';
        }
    }
}
?>

<link rel="stylesheet" href="assets/css/style_store.css">

<div class="detail-container">
    <?php if ($order): ?>
        
        <div class="detail-grid">
            <!-- KOLOM KIRI: INFORMASI PESANAN -->
            <div class="detail-col-left">
                <div class="detail-header">
                    <h2><i class="fas fa-file-invoice"></i> Detail Pesanan #<?= htmlspecialchars($order['no_pesanan']); ?></h2>
                </div>

                <div class="detail-body">
                    <table class="info-table">
                        <tr>
                            <td class="info-label"><i class="fas fa-calendar-alt"></i> Tanggal Pesan</td>
                            <td class="info-sep">:</td>
                            <td class="info-value"><?= date('d M Y, H:i', strtotime($order['created_at'] ?? 'now')); ?></td>
                        </tr>
                        <tr>
                            <td class="info-label"><i class="fas fa-user"></i> Nama Penerima</td>
                            <td class="info-sep">:</td>
                            <td class="info-value"><?= htmlspecialchars($order['nama']); ?></td>
                        </tr>
                        <tr>
                            <td class="info-label"><i class="fas fa-phone"></i> No. Telepon</td>
                            <td class="info-sep">:</td>
                            <td class="info-value"><?= htmlspecialchars($order['telepon'] ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <td class="info-label"><i class="fas fa-map-marker-alt"></i> Alamat Tujuan</td>
                            <td class="info-sep">:</td>
                            <td class="info-value"><?= htmlspecialchars($order['alamat']); ?></td>
                        </tr>
                        <tr>
                            <td class="info-label"><i class="fas fa-wallet"></i> Pembayaran</td>
                            <td class="info-sep">:</td>
                            <td class="info-value"><?= htmlspecialchars($order['metode_pembayaran_nama'] ?? 'Transfer / Instant Payment'); ?></td>
                        </tr>
                        <tr>
                            <td class="info-label"><i class="fas fa-info-circle"></i> Status Pesanan</td>
                            <td class="info-sep">:</td>
                            <td class="info-value">
                                <span class="status-badge <?= $badge_class; ?>"><?= htmlspecialchars($status); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td class="info-label"><i class="fas fa-money-bill-wave"></i> Total Bayar</td>
                            <td class="info-sep">:</td>
                            <td class="info-value info-price">Rp <?= number_format($order['total_bayar'], 0, ',', '.'); ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- KOLOM KANAN: PRODUK YANG DIPESAN -->
            <div class="detail-col-right">
                <div class="detail-header">
                    <h2><i class="fas fa-shopping-bag"></i> Produk yang Dipesan</h2>
                </div>

                <div class="detail-body">
                    <div class="table-scroll">
                        <table class="produk-table">
                            <thead>
                                <tr>
                                    <th class="th-produk">Produk / Unit</th>
                                    <th class="th-jumlah">Jumlah</th>
                                    <th class="th-subtotal">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($items)): ?>
                                    <?php foreach ($items as $item): ?>
                                        <tr>
                                            <td class="td-produk"><?= htmlspecialchars($item['nama_barang'] ?? ''); ?></td>
                                            <td class="td-jumlah"><?= intval($item['jumlah']); ?></td>
                                            <td class="td-subtotal">Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="td-empty">
                                            Unit Pesanan Smartbike Smoot Gunung Sindur<br>
                                            <strong>Total: Rp <?= number_format($order['total_bayar'], 0, ',', '.'); ?></strong>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- FOOTER TOMBOL KEMBALI -->
        <div class="detail-footer">
            <a href="riwayat_pesanan.php" class="btn-global btn-dark">
                Kembali
            </a>
        </div>

    <?php else: ?>
        <!-- TAMPILAN JIKA ID PESANAN TIDAK DITEMUKAN -->
        <div class="detail-not-found">
            <i class="fas fa-exclamation-triangle"></i>
            <p>Pesanan tidak ditemukan atau ID tidak valid.</p>
            <a href="riwayat_pesanan.php" class="btn-global btn-kembali">Lihat Semua Riwayat</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/assets/inc/footer.php'; ?>