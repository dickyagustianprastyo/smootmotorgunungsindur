<?php
// storesmootgunungsindur/riwayat_pesanan.php
$title = "Riwayat Pesanan - Smoot Motor Store";
include 'assets/inc/header.php';
?>

<link rel="stylesheet" href="assets/css/style_store.css">

<div class="riwayat-container">
    <div class="riwayat-header-center">
        <h2 class="page-title"><i class="fas fa-list-alt icon-title-green"></i> Riwayat Pesanan Anda</h2>
    </div>

    <div class="riwayat-table-wrapper">
        <table class="riwayat-table">
            <thead>
                <tr>
                    <th class="th-no-pesanan">No. Pesanan</th>
                    <th class="th-penerima">Penerima</th>
                    <th class="th-total">Total</th>
                    <th class="th-status">Status</th>
                    <th class="th-aksi">Aksi</th>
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
                        
                        if (strtolower($status) == 'selesai' || strtolower($status) == 'lunas') {
                            $badge_class = 'bg-success';
                        } elseif (strtolower($status) == 'dibatalkan') {
                            $badge_class = 'bg-danger';
                        }
                ?>
                        <tr>
                            <td class="td-no-pesanan">#<?= htmlspecialchars($row['no_pesanan']); ?></td>
                            <td class="td-penerima"><?= htmlspecialchars($row['nama']); ?></td>
                            <td class="td-total">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                            <td class="td-status">
                                <span class="status-badge status-badge-list <?= $badge_class; ?>">
                                    <?= htmlspecialchars($status); ?>
                                </span>
                            </td>
                            <td class="td-aksi">
                                <a href="detail_pesanan.php?id=<?= $row['id']; ?>" class="btn-action-view">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="5" class="td-empty-state">Belum ada riwayat pesanan yang tercatat.</td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="footer-action-center">
        <a href="index.php" class="btn-global btn-dark btn-home-block">Kembali</a>
    </div>
</div>

<?php require_once __DIR__ . '/assets/inc/footer.php'; ?>