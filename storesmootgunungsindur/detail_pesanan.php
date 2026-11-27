<?php
// storesmootgunungsindur/detail_pesanan.php
$title = "Detail Pesanan - Smoot Motor Store";
require_once __DIR__ . '/assets/inc/header.php';

$detail_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$order     = null;
$items     = [];

if ($detail_id > 0 && isset($conn)) {
    $query_detail = "SELECT p.*, mp.nama_metode AS metode_pembayaran_nama
                     FROM pemesanan p
                     LEFT JOIN metode_pembayaran mp ON p.metode_id = mp.id
                     WHERE p.id = ?
                     LIMIT 1";
    $stmt = mysqli_prepare($conn, $query_detail);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $detail_id);
        mysqli_stmt_execute($stmt);
        $res   = mysqli_stmt_get_result($stmt);
        $order = mysqli_fetch_assoc($res) ?: null;
        mysqli_stmt_close($stmt);
    }

    if ($order) {
        $query_item = "SELECT * FROM pemesanan_detail WHERE pemesanan_id = ?";
        $stmt_item  = mysqli_prepare($conn, $query_item);

        if ($stmt_item) {
            mysqli_stmt_bind_param($stmt_item, "i", $detail_id);
            mysqli_stmt_execute($stmt_item);
            $res_item = mysqli_stmt_get_result($stmt_item);

            while ($row = mysqli_fetch_assoc($res_item)) {
                $items[] = $row;
            }

            mysqli_stmt_close($stmt_item);
        }
    }
}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<link rel="stylesheet" href="assets/css/style_store.css">

<div class="detail-container">
    <?php if ($order): ?>
        <?php
        $status      = $order['status'] ?? 'Pending';
        $status_low  = strtolower($status);
        $badge_class = 'bg-pending';

        if ($status_low === 'selesai' || $status_low === 'lunas') {
            $badge_class = 'bg-success';
        } elseif ($status_low === 'dibatalkan') {
            $badge_class = 'bg-danger';
        }

        $total_belanja = 0.0;
        if (!empty($items)) {
            foreach ($items as $item) {
                $total_belanja += (float) ($item['subtotal'] ?? 0);
            }
        } else {
            $total_belanja = (float) ($order['total_bayar'] ?? 0);
        }

        $tanggal_pesan = !empty($order['created_at'])
            ? date('d M Y, H:i', strtotime($order['created_at']))
            : date('d M Y, H:i');
        ?>

        <div class="detail-header-top">
            <h2 class="page-title">
                <i class="fas fa-receipt icon-title-green"></i> Rincian Transaksi
            </h2>
        </div>

        <!-- Kolom Kiri = Produk yang Dibeli, Kolom Kanan = Detail Pesanan -->
        <div class="detail-wrapper">
            <section class="col-produk-kiri">
                <h3 class="section-subtitle">
                    <i class="fas fa-box-open"></i> Produk yang Dibeli
                </h3>

                <div class="table-responsive-wrapper">
                    <table class="detail-table">
                        <thead>
                            <tr>
                                <th class="th-produk">Produk / Unit</th>
                                <th class="th-jumlah text-center">Jumlah</th>
                                <th class="th-subtotal text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($items)): ?>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><?= e($item['nama_produk'] ?? 'Unit Smartbike Smoot'); ?></td>
                                        <td class="text-center"><?= (int) ($item['jumlah'] ?? 0); ?></td>
                                        <td class="text-right">
                                            Rp <?= number_format((float) ($item['subtotal'] ?? 0), 0, ',', '.'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted empty-item-cell">
                                        Unit Pesanan Smartbike Smoot Gunung Sindur
                                        (Total: Rp <?= number_format((float) ($order['total_bayar'] ?? 0), 0, ',', '.'); ?>)
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="total-belanja-row">
                                <td colspan="2" class="text-right"><strong>TOTAL BELANJA</strong></td>
                                <td class="text-right price-highlight">
                                    Rp <?= number_format($total_belanja, 0, ',', '.'); ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            <section class="col-detail-kanan">
                <h3 class="section-subtitle">
                    Detail Pesanan #<?= e($order['no_pesanan'] ?? ''); ?>
                </h3>

                <div class="order-detail-box-custom">
                    <p>
                        <i class="fas fa-calendar-alt"></i>
                        <strong>Tanggal Pesan:</strong>
                        <span><?= e($tanggal_pesan); ?></span>
                    </p>
                    <p>
                        <i class="fas fa-user"></i>
                        <strong>Nama Penerima:</strong>
                        <span><?= e($order['nama'] ?? '-'); ?></span>
                    </p>
                    <p>
                        <i class="fas fa-phone"></i>
                        <strong>No. Telepon:</strong>
                        <span><?= e($order['telepon'] ?? '-'); ?></span>
                    </p>
                    <p>
                        <i class="fas fa-map-marker-alt"></i>
                        <strong>Alamat Tujuan:</strong>
                        <span><?= e($order['alamat'] ?? '-'); ?></span>
                    </p>
                    <p>
                        <i class="fas fa-wallet"></i>
                        <strong>Metode Pembayaran:</strong>
                        <span><?= e($order['metode_pembayaran_nama'] ?? 'Transfer / Instant Payment'); ?></span>
                    </p>
                    <p>
                        <i class="fas fa-info-circle"></i>
                        <strong>Status Pesanan:</strong>
                        <span class="status-badge <?= e($badge_class); ?>"><?= e($status); ?></span>
                    </p>
                    <p class="total-row">
                        <i class="fas fa-money-bill-wave"></i>
                        <strong>Total Pembayaran:</strong>
                        <span class="price-highlight">
                            Rp <?= number_format((float) ($order['total_bayar'] ?? 0), 0, ',', '.'); ?>
                        </span>
                    </p>
                    <a href="riwayat_pesanan.php" class="btn-global btn-primary">
                        Kembali ke Riwayat</a>
                    <a href="cetak_resi.php?id=<?= (int) $order['id']; ?>" class="btn-global btn-dark">
                         Cetak Resi</a>
                </div>
            </section>
        </div>
    <?php else: ?>
        <div class="not-found-box">
            <i class="fas fa-exclamation-triangle not-found-icon"></i>
            <p class="text-danger-bold">Pesanan tidak ditemukan atau sudah dihapus.</p>
            <a href="riwayat_pesanan.php" class="btn-global btn-dark btn-home-inline">
                <i class="fas fa-list"></i> Lihat Semua Riwayat
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/assets/inc/footer.php'; ?>