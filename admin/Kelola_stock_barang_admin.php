<?php
session_start();
require_once '../inc/config.php';

/* ===== 1. AUTHENTICATION ADMIN ===== */
if (empty($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

/* ===== 2. PROSES UPDATE STOK ===== */
$message_notif = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $id   = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $stok = isset($_POST['stok']) ? (int) $_POST['stok'] : 0;

    if ($id > 0 && $stok >= 0) {
        // Menggunakan Prepared Statement untuk keamanan database
        $stmt_update = $conn->prepare("UPDATE produk_warna SET stok = ? WHERE id = ?");
        $stmt_update->bind_param("ii", $stok, $id);
        
        if ($stmt_update->execute()) {
            $message_notif = "<div class='alert-notif sukses'>✅ Stok berhasil diperbarui!</div>";
        } else {
            $message_notif = "<div class='alert-notif gagal'>❌ Gagal memperbarui stok di database.</div>";
        }
        $stmt_update->close();
    } else {
        $message_notif = "<div class='alert-notif gagal'>❌ Input stok tidak valid.</div>";
    }
}

/* ===== 3. AMBIL DATA STOK (DENGAN LEFT JOIN ANTI-KOSONG) ===== */
$query = mysqli_query($conn, "
    SELECT 
        pw.id,
        COALESCE(p.nama_barang, 'Produk Tidak Ditemukan / Terhapus') AS nama_barang,
        pw.warna,
        pw.stok
    FROM produk_warna pw
    LEFT JOIN produk p ON pw.produk_id = p.id
    ORDER BY p.nama_barang ASC, pw.warna ASC
");

// Helper Sanitasi Output
function e($val) {
    return htmlspecialchars($val ?? '-', ENT_QUOTES, 'UTF-8');
}

include 'header_admin.php';
?>

<!-- PANGGIL CSS DENGAN AUTO-REFRESH CACHE -->
<link rel="stylesheet" href="../assets/css/style_admin.css?v=<?= filemtime('../assets/css/style_admin.css') ?>">

<div class="page-kelola-stok-wrapper">
    <main class="kelola-stok-container">

        <!-- PAGE HEADER -->
        <div class="page-header-bar">
            <div>
                <h1>Kelola Stok Barang</h1>
                <p>Pengaturan dan penyesuaian stok produk berdasarkan varian warna</p>
            </div>
        </div>

        <!-- NOTIFIKASI UMPAN BALIK -->
        <?= $message_notif; ?>

        <!-- TABEL KELOLA STOK -->
        <div class="table-card">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Produk</th>
                        <th>Warna</th>
                        <th>Stok Saat Ini</th>
                        <th style="width: 260px;">Ubah Stok & Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$query || mysqli_num_rows($query) === 0): ?>
                    <tr>
                        <td colspan="5" class="no-data">
                            Data stok produk belum tersedia di database (Tabel <code>produk_warna</code> kosong).
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                    <?php $stok_val = (int)$row['stok']; ?>
                    <tr>
                        <td><strong><?= $no++ ?></strong></td>
                        <td class="product-title"><?= e($row['nama_barang']) ?></td>
                        <td>
                            <span class="badge-warna"><?= ucfirst(e($row['warna'])) ?></span>
                        </td>
                        <td>
                            <!-- Indicator status stok -->
                            <?php if ($stok_val <= 0): ?>
                                <span class="stock-status out-of-stock">0 (Habis)</span>
                            <?php elseif ($stok_val <= 3): ?>
                                <span class="stock-status low-stock"><?= $stok_val ?> (Menipis)</span>
                            <?php else: ?>
                                <span class="stock-status in-stock"><?= $stok_val ?> Unit</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" action="" class="stok-inline-form">
                                <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                <input 
                                    type="number" 
                                    name="stok" 
                                    value="<?= $stok_val ?>" 
                                    min="0"
                                    class="input-stok"
                                    required
                                >
                                <button type="submit" name="simpan" class="btn-outline">Simpan</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- BACK BUTTON FOOTER -->
        <a href="index_admin.php" class="btn-primary">Kembali</a>

    </main>
</div>

<?php include 'footer_admin.php'; ?>