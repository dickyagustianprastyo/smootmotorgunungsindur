<?php
session_start();
require_once '../inc/config.php';

/* ================= 1. AUTH ADMIN ================= */
if (empty($_SESSION['admin'])) {
    header('Location: login_admin.php');
    exit;
}

/* ================= 2. AMBIL DATA RIWAYAT ================= */
$query = mysqli_query($conn, "SELECT * FROM riwayat_pemesanan ORDER BY tanggal DESC");

// Helper Sanitasi Output
function e($val) {
    return htmlspecialchars($val ?? '-', ENT_QUOTES, 'UTF-8');
}

include 'header_admin.php';
?>

<!-- Import CSS -->
<link rel="stylesheet" href="../assets/css/riwayat_pemesanan.css">

<main class="riwayat-pesanan-container">

    <!-- PAGE HEADER BAR -->
    <div class="page-header-bar">
        <div>
            <h1>Riwayat Pemesanan</h1>
            <p>Daftar seluruh transaksi yang telah selesai atau diarsipkan</p>
    </div>

    <!-- NOTIFIKASI UMPAN BALIK -->
    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] === 'hapus_sukses'): ?>
            <div class="alert-notif sukses">
                Data riwayat pemesanan berhasil dihapus.
            </div>
        <?php elseif ($_GET['msg'] === 'selesai'): ?>
            <div class="alert-notif sukses">
                🎉 Pesanan berhasil diselesaikan dan dipindahkan ke riwayat pemesanan!
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- TABEL DATA -->
    <div class="table-card">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th width="50">ID</th>
                        <th>Nama Pemesan</th>
                        <th>Nama Barang / Produk</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Alamat</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th width="150" style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$query || mysqli_num_rows($query) === 0): ?>
                        <tr>
                            <td colspan="9" class="no-data">Belum ada data riwayat pemesanan.</td>
                        </tr>
                    <?php else: ?>
                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                            <tr>
                                <td><strong>#<?= e($row['id']); ?></strong></td>
                                <td><strong><?= e($row['nama']); ?></strong></td>
                                <td><?= e($row['produk'] ?? $row['nama_barang'] ?? '-'); ?></td>
                                <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])); ?></td>
                                <td class="price-text">Rp<?= number_format($row['total'] ?? 0, 0, ',', '.'); ?></td>
                                <td class="address-cell"><?= nl2br(e($row['alamat'])); ?></td>
                                <td><?= e($row['nomor_hp']); ?></td>
                                <td>
                                    <?php $st = strtolower($row['status'] ?? 'selesai'); ?>
                                    <span class="badge-status <?= ($st === 'selesai') ? 'selesai' : 'dibatalkan'; ?>">
                                        <?= ucfirst($st); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="actions-cell">
                                        <a href="cetak_resi.php?id=<?= $row['id']; ?>" class="btn btn-outline" target="_blank" title="Cetak Resi">
                                            Cetak
                                        </a>
                                        <form action="hapus_riwayat.php" method="POST" style="display:inline;"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus riwayat transaksi ini?');">
                                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                            <button type="submit" class="menu-btn danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- NAVIGATION FOOTER -->
    <div class="bottom-nav-bar">
        <a href="dashboard_admin.php" class="btn btn-primary">Kembali ke Dashboard</a>
        <a href="pesanan_masuk.php" class="btn btn-outline">Lihat Pesanan Masuk</a>
    </div>

</main>

<?php include 'footer_admin.php'; ?>