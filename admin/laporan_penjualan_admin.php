<?php
session_start();
include '../inc/config.php';

/* ===== CEK LOGIN ADMIN ===== */
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

/* ===== FILTER TANGGAL ===== */
$where = "";
if (!empty($_GET['dari']) && !empty($_GET['sampai'])) {
    $dari   = $_GET['dari'] . " 00:00:00";
    $sampai = $_GET['sampai'] . " 23:59:59";
    $where  = "WHERE rp.tanggal BETWEEN '$dari' AND '$sampai'";
}

/* ===== QUERY DATA ===== */
$query = mysqli_query($conn, "
    SELECT rp.*, mp.nama_metode
    FROM riwayat_pemesanan rp
    LEFT JOIN metode_pembayaran mp ON rp.metode_id = mp.id
    $where
    ORDER BY rp.tanggal DESC
");

/* ===== TOTAL OMZET ===== */
$qTotal = mysqli_query($conn, "
    SELECT SUM(total) AS total_omzet
    FROM riwayat_pemesanan rp
    $where
");
$total = mysqli_fetch_assoc($qTotal);

include 'header_admin.php';
?>
<main class="laporan-admin-container container">
    <header class="dashboard-header">
        <h1>Laporan Penjualan</h1>
        <p class="welcome">Rekap penjualan berdasarkan periode</p>
    </header>
    <!-- FILTER -->
    <form method="GET" class="filter" style="margin-bottom:20px;">
        Dari:
        <input type="date" name="dari" value="<?= $_GET['dari'] ?? '' ?>">
        Sampai:
        <input type="date" name="sampai" value="<?= $_GET['sampai'] ?? '' ?>">
        <button type="submit" class="btn btn-filter">Filter</button>
        <button type="button" onclick="window.print()" class="btn btn-cetak">Cetak</button>
    </form>
    <!-- TABLE -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Pembeli</th>
                    <th>Produk</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$query || mysqli_num_rows($query) === 0): ?>
                    <tr>
                        <td colspan="9" class="no-data">Data tidak ditemukan</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td class="address"><?= nl2br(htmlspecialchars($row['alamat'])) ?></td>
                        <td><?= htmlspecialchars($row['nomor_hp']) ?></td>
                        <td><?= $row['nama_metode'] ?? '-' ?></td>
                        <td>Rp<?= number_format($row['total'], 0, ',', '.') ?></td>
                        <td><?= ucfirst($row['status']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- TOTAL OMZET -->
    <div class="total" style="margin-top:20px; font-weight:bold;">
        Total Omset:
        Rp<?= number_format($total['total_omzet'] ?? 0, 0, ',', '.') ?>
    </div>
<!-- BACK BUTTON -->
<div class="back-wrapper" style="margin-top:25px;">
    <a href="index_admin.php" class="btn btn-back">Kembali</a>
</div>

</main>

<?php include 'footer_admin.php'; ?>
