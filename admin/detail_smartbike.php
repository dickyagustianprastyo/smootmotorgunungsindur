<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../inc/config.php";

// 1. VALIDASI ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    include "header_admin.php";
    echo "<div class='page-detail-smartbike'><div class='detail-card'><h3>ID Pengajuan tidak valid atau tidak ditemukan.</h3><a href='smartbike_admin.php' class='btn btn-primary'>← Kembali</a></div></div>";
    include "footer_admin.php";
    exit;
}

$id = intval($_GET['id']);

// 2. PROSES UPDATE STATUS
$message_status = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_update_status'])) {
    $status_baru = $_POST['status_baru'] ?? '';
    
    // SESUAIKAN ENUM
    $allowed_status = ['Verifikasi', 'Lolos', 'Tidak Lolos'];

    if (in_array($status_baru, $allowed_status)) {
        $stmt_update = $conn->prepare("UPDATE smartbike_pendaftaran SET status = ? WHERE id = ?");
        $stmt_update->bind_param("si", $status_baru, $id);
        
        if ($stmt_update->execute()) {
            $message_status = "<div class='alert-success'>✅ Status berhasil diperbarui menjadi <strong>{$status_baru}</strong>!</div>";
        } else {
            $message_status = "<div class='alert-danger'>❌ Gagal memperbarui status di database.</div>";
        }
        $stmt_update->close();
    }
}

include "header_admin.php";

// 3. AMBIL DATA
$stmt = $conn->prepare("SELECT * FROM smartbike_pendaftaran WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<div class='page-detail-smartbike'><div class='detail-card'><h3>Data pendaftaran dengan ID: {$id} tidak ditemukan.</h3><a href='smartbike_admin.php' class='btn btn-primary'>← Kembali</a></div></div>";
    include "footer_admin.php";
    exit;
}

function e($val) {
    return htmlspecialchars($val ?? '-', ENT_QUOTES, 'UTF-8');
}
?>

<!-- Panggil stylesheet khusus detail (tanpa styling tombol) -->
<link rel="stylesheet" href="../assets/css/detail_smartbike.css">

<div class="page-detail-smartbike">
    <div class="detail-smartbike">

        <!-- Header Bar -->
        <div class="detail-header-bar">
            <div>
                <h1>Detail Pengajuan Smartbike</h1>
                <p>ID Pengajuan: #<?= e($data['id']); ?></p>
            </div>
        </div>

        <?= $message_status; ?>

        <!-- Grid 3 Kolom Utama -->
        <div class="detail-grid-3">

            <!-- Kolom 1: Data Pemohon -->
            <div class="detail-card">
                <div class="table-header">
                    <h2>Data Pemohon</h2>
                </div>
                <table class="detail-table">
                    <tbody>
                        <tr><th>Tanggal</th><td><?= date('d-m-Y H:i', strtotime($data['tanggal_pengajuan'] ?? $data['tanggal'])); ?></td></tr>
                        <tr><th>Nama User</th><td><strong><?= e($data['nama_user']); ?></strong></td></tr>
                        <tr><th>Email</th><td><?= e($data['email']); ?></td></tr>
                        <tr><th>WhatsApp</th><td><?= e($data['no_whatsapp']); ?></td></tr>
                        <tr><th>NIK / NIM</th><td><?= e($data['nik_nim']); ?></td></tr>
                        <tr><th>Ibu Kandung</th><td><?= e($data['nama_ibu_kandung']); ?></td></tr>
                        <tr><th>Alamat</th><td><?= nl2br(e($data['alamat'])); ?></td></tr>
                    </tbody>
                </table>
            </div>

            <!-- Kolom 2: Data Sekolah & Unit -->
            <div class="detail-column-stack">
                <div class="detail-card">
                    <div class="table-header">
                        <h2>Data Sekolah</h2>
                    </div>
                    <table class="detail-table">
                        <tbody>
                            <tr><th>Nama Sekolah</th><td><?= e($data['nama_sekolah']); ?></td></tr>
                            <tr><th>Status Pelajar</th><td><?= e($data['status_pelajar']); ?></td></tr>
                            <tr><th>Tahun Ajaran</th><td><?= e($data['tahun_ajaran']); ?></td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="detail-card">
                    <div class="table-header">
                        <h2>Data Unit & Status</h2>
                    </div>
                    <table class="detail-table">
                        <tbody>
                            <tr><th>Tipe Unit</th><td><?= e($data['tipe_unit_rto']); ?></td></tr>
                            <tr><th>Warna Unit</th><td><?= e($data['warna_unit']); ?></td></tr>
                            <tr>
                                <th>Status Saat Ini</th>
                                <td>
                                    <?php
                                    $st = $data['status'] ?? 'Verifikasi';
                                    $cls = 'proses';
                                    if ($st === 'Lolos') {
                                        $cls = 'setuju';
                                    } elseif ($st === 'Tidak Lolos') {
                                        $cls = 'tolak';
                                    }
                                    echo "<span class='badge {$cls}'>".e($st)."</span>";
                                    ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Kolom 3: Dokumen & Form Update Status -->
            <div class="detail-column-stack">
                <div class="detail-card">
                    <div class="table-header">
                        <h2>Dokumen Lampiran</h2>
                    </div>
                    <div class="document-list">
                        <div class="doc-item">
                            <span class="doc-label">Foto Selfie:</span>
                            <?php if (!empty($data['upload_foto_selfie'])): ?>
                                <a href="<?= e($data['upload_foto_selfie']); ?>" target="_blank" class="btn btn-primary btn-full">
                                    Lihat Foto Selfie
                                </a>
                            <?php else: ?>
                                <span class="doc-empty-text">Kosong</span>
                            <?php endif; ?>
                        </div>

                        <div class="doc-item">
                            <span class="doc-label">Kartu Pelajar:</span>
                            <?php if (!empty($data['upload_kartu_pelajar'])): ?>
                                <a href="<?= e($data['upload_kartu_pelajar']); ?>" target="_blank" class="btn btn-success btn-full">
                                    Lihat Kartu Pelajar
                                </a>
                            <?php else: ?>
                                <span class="doc-empty-text">Kosong</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="detail-card">
                    <div class="table-header">
                        <h2>Kelola Status</h2>
                    </div>
                    <form action="" method="POST" class="form-update-status">
                        <label for="status_baru">Ubah Status Pengajuan:</label>
                        <select name="status_baru" id="status_baru">
                            <option value="Verifikasi" <?= ($data['status'] == 'Verifikasi') ? 'selected' : ''; ?>>Verifikasi</option>
                            <option value="Lolos" <?= ($data['status'] == 'Lolos') ? 'selected' : ''; ?>>Lolos</option>
                            <option value="Tidak Lolos" <?= ($data['status'] == 'Tidak Lolos') ? 'selected' : ''; ?>>Tidak Lolos</option>
                        </select>
                        <button type="submit" name="btn_update_status" class="btn-warning btn-full">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
                <div>
                <a href="smartbike_admin.php" class="btn-primary">Kembali</a>
            </div>
        </div>
    </div>
</div>

<?php include "footer_admin.php"; ?>