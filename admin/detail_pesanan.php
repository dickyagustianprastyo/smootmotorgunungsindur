<?php
session_start();
require_once '../inc/config.php';

/* ================= 1. AUTHENTICATION ADMIN ================= */
if (empty($_SESSION['admin'])) {
    header('Location: login_admin.php');
    exit;
}

/* ================= 2. VALIDASI PARAMETER ID ================= */
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: pesanan_masuk.php');
    exit;
}

/* ================= 3. PROSES UPDATE STATUS PESANAN ================= */
$message_status = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_update_status'])) {
    $status_baru = trim($_POST['status'] ?? '');
    $allowed_status = ['pending', 'proses', 'diproses', 'selesai', 'dibatalkan'];

    if (in_array($status_baru, $allowed_status, true)) {

        // --- AMBIL DATA PESANAN DULU ---
        $stmt_check = $conn->prepare("SELECT * FROM pemesanan WHERE id = ? LIMIT 1");
        $stmt_check->bind_param("i", $id);
        $stmt_check->execute();
        $data_current = $stmt_check->get_result()->fetch_assoc();
        $stmt_check->close();

        if ($data_current) {
            // JIKA STATUS DIUBAH KE 'SELESAI': PINDAHKAN KE RIWAYAT & HAPUS DARI PEMESANAN
            if ($status_baru === 'selesai') {
                $produk = $data_current['nama_barang'] ?? $data_current['nama_produk'] ?? '-';

                $stmt_ins = $conn->prepare("
                    INSERT INTO riwayat_pemesanan
                    (users_id, nama_barang, produk, nama, alamat, nomor_hp, metode_id, total, tanggal, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt_ins->bind_param(
                    "issssssiss",
                    $data_current['users_id'],
                    $data_current['nama_barang'],
                    $produk,
                    $data_current['nama'],
                    $data_current['alamat'],
                    $data_current['nomor_hp'],
                    $data_current['metode_id'],
                    $data_current['total'],
                    $data_current['tanggal'],
                    $status_baru
                );
                $stmt_ins->execute();
                $stmt_ins->close();

                // Hapus data dari tabel utama pemesanan
                $stmt_del = $conn->prepare("DELETE FROM pemesanan WHERE id = ?");
                $stmt_del->bind_param("i", $id);
                $stmt_del->execute();
                $stmt_del->close();

                // Redirect ke halaman riwayat pesanan
                header("Location: riwayat_pemesanan_admin.php?msg=selesai");
                exit;

            } else {
                // JIKA STATUS LAIN (proses, diproses, dibatalkan, pending)
                $stmt_update = $conn->prepare("UPDATE pemesanan SET status = ? WHERE id = ?");
                $stmt_update->bind_param("si", $status_baru, $id);

                if ($stmt_update->execute()) {
                    $message_status = "<div class='alert-success'>✅ Status pesanan berhasil diperbarui menjadi <strong>" . ucfirst($status_baru) . "</strong>!</div>";
                } else {
                    $message_status = "<div class='alert-danger'>❌ Gagal memperbarui status di database.</div>";
                }
                $stmt_update->close();
            }
        }
    } else {
        $message_status = "<div class='alert-danger'>❌ Pilihan status tidak valid.</div>";
    }
}

/* ================= 4. QUERY DETAIL PESANAN ================= */
$stmt = $conn->prepare("SELECT * FROM pemesanan WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

// Jika ID tidak ditemukan (mungkin sudah selesai/dihapus)
if (!$data) {
    include 'header_admin.php';
    echo "
    <link rel='stylesheet' href='../assets/css/detail_pesanan.css'>
    <main class='detail-pesanan-container'>
        <div class='detail-card' style='text-align: center; padding: 40px;'>
            <h3>❌ Pesanan dengan ID #{$id} tidak ditemukan atau telah diselesaikan.</h3>
            <br>
            <a href='pesanan_masuk.php' class='btn btn-outline'>← Kembali ke Pesanan Masuk</a>
        </div>
    </main>";
    include 'footer_admin.php';
    exit;
}

// Helper Sanitasi Output
function e($val)
{
    return htmlspecialchars($val ?? '-', ENT_QUOTES, 'UTF-8');
}

include 'header_admin.php';
?>

<!-- Import Assets CSS -->
<link rel="stylesheet" href="../assets/css/detail_pesanan.css">

<main class="detail-pesanan-container">

    <!-- HEADER BAR -->
    <div class="detail-header-bar">
        <div>
            <h1>Detail Pesanan #<?= e($data['id']); ?></h1>
            <p>Rincian informasi pemesanan dan pembaruan status</p>
        </div>
    </div>

    <!-- NOTIFIKASI UMPAN BALIK -->
    <?= $message_status; ?>

    <!-- GRID DUA KOLOM -->
    <div class="detail-grid">

        <!-- CARD 1: INFORMASI RINCIAN TRANSAKSI -->
        <div class="detail-card">
            <div class="card-header-title">
                <h2>Informasi Transaksi</h2>
            </div>

            <table class="detail-table">
                <tbody>
                    <tr>
                        <th>Nama Pemesan</th>
                        <td><strong><?= e($data['nama']); ?></strong></td>
                    </tr>
                    <tr>
                        <th>Produk / Barang</th>
                        <td><?= e($data['nama_barang'] ?? $data['nama_produk'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>No. HP / WhatsApp</th>
                        <td><?= e($data['nomor_hp'] ?? $data['no_whatsapp'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Pesan</th>
                        <td><?= date('d-m-Y H:i', strtotime($data['tanggal'])); ?></td>
                    </tr>
                    <tr>
                        <th>Total Bayar</th>
                        <td><span class="price-tag">Rp<?= number_format($data['total'] ?? 0, 0, ',', '.'); ?></span>
                        </td>
                    </tr>
                    <tr>
                        <th>Alamat Pengiriman</th>
                        <td><?= nl2br(e($data['alamat'])); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- CARD 2: STATUS & KONTROL ADMIN -->
        <div class="detail-card">
            <div class="card-header-title">
                <h2>Status & Cetak Resi/Nota</h2>
            </div>

            <div class="status-group">
                <span class="status-label">Status Saat Ini:</span>
                <?php
                $st = strtolower($data['status'] ?? 'pending');
                $badge_class = 'proses';

                if ($st === 'selesai' || $st === 'disetujui') {
                    $badge_class = 'setuju';
                } elseif ($st === 'dibatalkan' || $st === 'ditolak') {
                    $badge_class = 'tolak';
                }
                ?>
                <span class="badge <?= $badge_class; ?>">
                    <?= ucfirst($st); ?>
                </span>
            </div>

            <!-- FORM UPDATE STATUS -->
            <form action="" method="POST" class="form-update-status">
                <label for="status" class="form-label">Ubah Status Pesanan:</label>
                <div class="form-control-wrapper">
                    <select name="status" id="status" class="select-status">
                        <option value="pending" <?= ($st === 'pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="proses" <?= ($st === 'proses' || $st === 'diproses') ? 'selected' : ''; ?>>Diproses
                        </option>
                        <option value="selesai">Selesai (Pindahkan ke Riwayat)</option>
                        <option value="dibatalkan" <?= ($st === 'dibatalkan') ? 'selected' : ''; ?>>Dibatalkan</option>
                    </select>

                    <button type="submit" name="btn_update_status" class="btn btn-success btn-full">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

            <!-- TOMBOL CETAK RESI / NOTA -->
            <div class="action-print-wrapper">
                <a href="cetak_resi.php?id=<?= $data['id']; ?>" target="_blank" class="btn btn-outline btn-full">
                    Cetak Resi / Nota
                </a>
            </div>
        </div>

    </div>
    <div>
        <a href="pesanan_masuk.php" class="btn btn-primary">Kembali</a>
    </div>
</main>

<?php include 'footer_admin.php'; ?>