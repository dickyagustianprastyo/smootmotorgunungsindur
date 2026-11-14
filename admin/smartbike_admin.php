<?php
require_once "../inc/config.php";

// ===================================================
// 1. HITUNG STATISTIK (Dihitung dalam 1 Query)
// ===================================================
$query_stats = "SELECT 
    COUNT(*) AS total,
    SUM(CASE WHEN status = 'Verifikasi' THEN 1 ELSE 0 END) AS verifikasi,
    SUM(CASE WHEN status = 'Lolos' THEN 1 ELSE 0 END) AS lolos,
    SUM(CASE WHEN status = 'Tidak Lolos' THEN 1 ELSE 0 END) AS tidak_lolos
FROM smartbike_pendaftaran";

$res_stats = mysqli_query($conn, $query_stats);
$stats     = mysqli_fetch_assoc($res_stats);

$total_data       = $stats['total'] ?? 0;
$total_verifikasi = $stats['verifikasi'] ?? 0;
$total_lolos      = $stats['lolos'] ?? 0;
$total_tidak_lolos = $stats['tidak_lolos'] ?? 0;

// ===================================================
// 2. AMBIL DATA TERBARU (20 Data)
// ===================================================
$query = mysqli_query($conn, "SELECT * FROM smartbike_pendaftaran ORDER BY id DESC LIMIT 20");

// Helper Sanitasi Output
function e($val) {
    return htmlspecialchars($val ?? '-', ENT_QUOTES, 'UTF-8');
}

include "header_admin.php";
?>

<div class="dashboard-smartbike">

    <!-- TITLE PAGE -->
    <div class="page-title">
        <h1>Data Pengajuan Smartbike</h1>
        <p>Monitoring Data Pengajuan Smartbike & Response Google Form</p>
    </div>

    <!-- CARD STATISTIK (STATUS BARU) -->
    <div class="card-wrapper">
        <div class="card blue">
            <h2><?= number_format($total_data); ?></h2>
            <span>Total Pengajuan</span>
        </div>
            <div class="card green">
            <h2><?= number_format($total_lolos); ?></h2>
            <span>Lolos</span>
        </div>
        <div class="card orange">
            <h2><?= number_format($total_verifikasi); ?></h2>
            <span>Verifikasi</span>
        </div>
        <div class="card red">
            <h2><?= number_format($total_tidak_lolos); ?></h2>
            <span>Tidak Lolos</span>
        </div>
    </div>

    <!-- MENU TOMBOL AKSI -->
    <div class="menu-smartbike">
        <a href="smartbike/export_excel.php" class="menu-btn success">Export Excel</a>
        <a href="smartbike/cetak_pdf.php" class="menu-btn danger">Cetak PDF</a>
        <a href="https://docs.google.com/spreadsheets/d/1-hHJi6Sn9PRe3gSP5xD6h4e3KVji3kxkowvRE5Mrmkw/edit?gid=1935198663#gid=1935198663" target="_blank" class="menu-btn warning">Sinkronisasi Google Sheet</a>
    </div>

    <!-- TABEL DATA TERBARU -->
    <div class="table-smartbike">
        <div class="table-header">
            <h2>20 Pengajuan Terbaru</h2>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Tanggal</th>
                    <th>Nama User</th>
                    <th>WhatsApp</th>
                    <th>Sekolah</th>
                    <th>Salesman</th>
                    <th>Status</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            if (!$query || mysqli_num_rows($query) === 0):
            ?>
                <tr>
                    <td colspan="8" class="no-data" style="text-align: center; padding: 20px;">
                        Belum ada data pengajuan.
                    </td>
                </tr>
            <?php 
            else:
                while ($row = mysqli_fetch_assoc($query)): 
                    // Format Tanggal
                    $tgl_raw = $row['tanggal_pengajuan'] ?? $row['tanggal'];
                    $tgl_fmt = (!empty($tgl_raw) && $tgl_raw !== '0000-00-00') ? date('d-m-Y', strtotime($tgl_raw)) : '-';
                    
                    // Kolom Nama Salesman
                    $sales_name = !empty($row['nama_salesman']) ? $row['nama_salesman'] : ($row['nama_sales'] ?? '-');
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $tgl_fmt; ?></td>
                    <td><strong><?= e($row['nama_user']); ?></strong></td>
                    <td><?= e($row['no_whatsapp']); ?></td>
                    <td><?= e($row['nama_sekolah']); ?></td>
                    <td><?= e($sales_name); ?></td>
                    <td>
                        <?php
                        $st = $row['status'] ?? 'Verifikasi';
                        switch ($st) {
                            case 'Lolos':
                                echo "<span class='badge setuju'>Lolos</span>";
                                break;
                            case 'Tidak Lolos':
                                echo "<span class='badge tolak'>Tidak Lolos</span>";
                                break;
                            case 'Verifikasi':
                            default:
                                echo "<span class='badge proses'>Verifikasi</span>";
                                break;
                        }
                        ?>
                    </td>
                    <td>
                        <a href="detail_smartbike.php?id=<?= $row['id']; ?>" class="btn-primary" title="Lihat detail pengajuan">
                            Detail
                        </a>
                    </td>
                </tr>
            <?php 
                endwhile; 
            endif;
            ?>
            </tbody>
        </table>
    </div>

</div>

<?php include "footer_admin.php"; ?>