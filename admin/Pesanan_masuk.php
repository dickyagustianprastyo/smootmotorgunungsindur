<?php
session_start();
include '../inc/config.php';

/* ===== CEK LOGIN ADMIN ===== */
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

$admin = $_SESSION['admin'];

/* ===== AMBIL DATA PEMESANAN ===== */
$query = mysqli_query($conn, "SELECT * FROM pemesanan ORDER BY tanggal DESC");

// Helper Sanitasi Output
function e($val) {
    return htmlspecialchars($val ?? '-', ENT_QUOTES, 'UTF-8');
}
?>

<!-- Panggil CSS Khusus Pesanan Masuk / Tabel -->
<link rel="stylesheet" href="../assets/css/pesanan_masuk.css?v=1.1">

<?php include 'header_admin.php'; ?>

<div class="page-header-admin">
    <h1 class="page-title">Daftar Pesanan Masuk</h1>
    <p class="page-subtitle">Kelola dan tinjau seluruh pesanan pelanggan Smoot Motor</p>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th width="60">ID</th>
                    <th>Nama Pemesan</th>
                    <th>Produk</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$query || mysqli_num_rows($query) === 0): ?>
                    <tr>
                        <td colspan="8" class="no-data">
                            Belum ada pemesanan masuk.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php while ($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td class="text-center font-bold">#<?= $row['id'] ?></td>
                            <td><strong><?= e($row['nama']) ?></strong></td>
                            <td><?= e($row['nama_produk'] ?? $row['nama_barang'] ?? '-') ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                            <td class="font-bold text-dark">Rp <?= number_format($row['total'] ?? 0, 0, ',', '.') ?></td>
                            <td class="address-col"><?= nl2br(e($row['alamat'])) ?></td>
                            <td class="text-center">
                                <?php
                                $st = strtolower($row['status'] ?? 'pending');
                                $badge_class = 'badge-pending';
                                
                                if (in_array($st, ['selesai', 'disetujui', 'lolos'])) {
                                    $badge_class = 'badge-success';
                                } elseif (in_array($st, ['dibatalkan', 'ditolak'])) {
                                    $badge_class = 'badge-danger';
                                } elseif ($st === 'proses') {
                                    $badge_class = 'badge-warning';
                                }
                                ?>
                                <span class="badge <?= $badge_class ?>">
                                    <?= ucfirst($st) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="detail_pesanan.php?id=<?= $row['id']; ?>" class="btn-primary" title="Tinjau & Ubah Status">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer_admin.php'; ?>