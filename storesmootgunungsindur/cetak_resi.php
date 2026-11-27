<?php
// storesmootgunungsindur/cetak_resi.php
require_once __DIR__ . '/assets/inc/header.php';

$resi_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$order   = null;
$items   = [];

if ($resi_id > 0 && isset($conn)) {
    $query_detail = "SELECT p.*, mp.nama_metode AS metode_pembayaran_nama
                     FROM pemesanan p
                     LEFT JOIN metode_pembayaran mp ON p.metode_id = mp.id
                     WHERE p.id = ?
                     LIMIT 1";
    $stmt = mysqli_prepare($conn, $query_detail);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $resi_id);
        mysqli_stmt_execute($stmt);
        $res   = mysqli_stmt_get_result($stmt);
        $order = mysqli_fetch_assoc($res) ?: null;
        mysqli_stmt_close($stmt);
    }

    if ($order) {
        $query_item = "SELECT * FROM pemesanan_detail WHERE pemesanan_id = ?";
        $stmt_item  = mysqli_prepare($conn, $query_item);

        if ($stmt_item) {
            mysqli_stmt_bind_param($stmt_item, "i", $resi_id);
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

$total_belanja = 0.0;
if ($order) {
    if (!empty($items)) {
        foreach ($items as $item) {
            $total_belanja += (float) ($item['subtotal'] ?? 0);
        }
    } else {
        $total_belanja = (float) ($order['total_bayar'] ?? 0);
    }
}

$tanggal_pesan = ($order && !empty($order['created_at']))
    ? date('d M Y, H:i', strtotime($order['created_at']))
    : date('d M Y, H:i');
?>

<link rel="stylesheet" href="assets/css/style_store.css">

<div class="resi-wrapper">
    <?php if ($order): ?>

        <div class="resi-card">
            <div class="resi-header">
                <div class="resi-brand">
                    <h2><i class="fas fa-motorcycle"></i> Smoot Motor Store Gunung Sindur</h2>
                    <p>Cabang Gunung Sindur</p>
                </div>
                <div class="resi-meta">
                    <div><strong>No. Pesanan:</strong> #<?= e($order['no_pesanan'] ?? $order['id']); ?></div>
                    <div><strong>Tanggal:</strong> <?= e($tanggal_pesan); ?></div>
                    <div><strong>Status:</strong> <?= e($order['status'] ?? 'Pending'); ?></div>
                </div>
            </div>

            <div class="resi-grid">
                <div class="resi-box">
                    <h4>Pengirim</h4>
                    <p><strong>Smoot Motor Store</strong></p>
                    <p>Gunung Sindur, Kabupaten Bogor</p>
                </div>
                <div class="resi-box">
                    <h4>Penerima</h4>
                    <p><strong><?= e($order['nama'] ?? '-'); ?></strong></p>
                    <p><strong>Telp:</strong> <?= e($order['telepon'] ?? '-'); ?></p>
                    <p><strong>Alamat:</strong> <?= e($order['alamat'] ?? '-'); ?></p>
                </div>
            </div>

            <table class="resi-table">
                <thead>
                    <tr>
                        <th>Produk / Unit</th>
                        <th class="resi-th-center">Jumlah</th>
                        <th class="resi-th-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($items)): ?>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= e($item['nama_produk'] ?? 'Unit Smartbike Smoot'); ?></td>
                                <td class="resi-td-center"><?= (int) ($item['jumlah'] ?? 0); ?></td>
                                <td class="resi-td-right">
                                    Rp <?= number_format((float) ($item['subtotal'] ?? 0), 0, ',', '.'); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="resi-td-center">
                                Unit Pesanan Smartbike Smoot Gunung Sindur
                                (Total: Rp <?= number_format((float) ($order['total_bayar'] ?? 0), 0, ',', '.'); ?>)
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="resi-summary">
                <div>
                    <strong>Metode Pembayaran:</strong>
                    <span><?= e($order['metode_pembayaran_nama'] ?? 'Transfer / Instant Payment'); ?></span>
                </div>
                <div>
                    <strong>Total Pembayaran:</strong>
                    <span class="price-total">
                        Rp <?= number_format((float) ($order['total_bayar'] ?? $total_belanja), 0, ',', '.'); ?>
                    </span>
                </div>
            </div>

            <div class="resi-footer">
                Simpan resi ini sebagai bukti transaksi dan pengiriman unit Smoot Motor Store Gunung Sindur.
            </div>
            <div class="resi-actions">
            <a href="detail_pesanan.php?id=<?= (int) $order['id']; ?>" class="btn-global btn-primary">
                Kembali ke Detail
            </a>
            <button type="button" onclick="window.print()" class="btn-global btn-dark">
                Cetak Sekarang
            </button>
        </div>
        </div>
    <?php else: ?>
        <div class="not-found-box">
            <i class="fas fa-exclamation-triangle not-found-icon"></i>
            <p class="text-danger-bold">Data resi tidak ditemukan atau ID pesanan tidak valid.</p>
            <a href="riwayat_pesanan.php" class="btn-global btn-dark btn-home-inline">
                <i class="fas fa-list"></i> Kembali ke Riwayat Pesanan
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/assets/inc/footer.php'; ?>