<?php
session_start();
require_once '../inc/config.php';

/* ================== PROTEKSI ADMIN ================== */
if (!isset($_SESSION['admin'])) {
    header('Location: login_admin.php');
    exit;
}

/* ================== VALIDASI ID ================== */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID pesanan tidak valid.');
}

$id = (int) $_GET['id'];

/* ================== AMBIL DATA PESANAN ================== */
$sql = "SELECT * FROM pemesanan WHERE id = $id";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    $sql = "SELECT * FROM riwayat_pemesanan WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($result);
}

if (!$data) {
    die('Pesanan tidak ditemukan.');
}

// Helper sanitasi output
function e($val) {
    return htmlspecialchars($val ?? '-', ENT_QUOTES, 'UTF-8');
}

// Format No. Resi Unik
$tanggal_pesan = !empty($data['tanggal']) ? strtotime($data['tanggal']) : time();
$no_resi       = "SMT-" . date('Ymd', $tanggal_pesan) . "-" . str_pad($data['id'], 4, '0', STR_PAD_LEFT);
$nama_produk   = $data['nama_barang'] ?? $data['produk'] ?? $data['nama_produk'] ?? 'Produk Smoot Motor';
$no_hp         = $data['nomor_hp'] ?? $data['no_whatsapp'] ?? '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resi Pengiriman #<?= e($data['id']); ?> - Smoot Motor Gunung Sindur</title>
    
    <!-- CSS KHUSUS RESI PENGIRIMAN -->
    <link rel="stylesheet" href="../assets/css/cetak_resi.css">
    
    <!-- JSBARCODE (Library Gratis untuk Generate Barcode) -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
</head>

<body class="cetak-resi-page">
    <main class="resi-wrapper">
        <div class="label-container">
            
            <!-- 1. HEADER BRAND & LAYANAN -->
            <div class="label-header">
                <div class="brand-title">SMOOT MOTOR GUNUNG SINDUR</div>
                <div class="service-badge">REGULAR</div>
            </div>

            <!-- 2. ROUTING CODE & METADATA -->
            <div class="routing-bar">
                <div class="routing-code">BGR-GNS</div>
                <div class="routing-info">
                    <div>No. Pesanan: <strong>#<?= e($data['id']); ?></strong></div>
                    <div>Tanggal: <strong><?= date('d/m/Y H:i', $tanggal_pesan); ?></strong></div>
                    <div>Status: <strong><?= strtoupper(e($data['status'])); ?></strong></div>
                </div>
            </div>

            <!-- 3. BARCODE & NO RESI -->
            <div class="barcode-section">
                <svg id="barcode"></svg>
                <div class="tracking-number"><?= $no_resi; ?></div>
            </div>

            <!-- 4. ALAMAT PENERIMA & PENGIRIM -->
            <div class="address-section">
                <div class="penerima-box">
                    <div class="box-title">PENERIMA:</div>
                    <div class="penerima-nama"><?= e($data['nama']); ?></div>
                    <div class="penerima-hp">📞 <?= e($no_hp); ?></div>
                    <div class="penerima-alamat"><?= nl2br(e($data['alamat'])); ?></div>
                </div>
                <div class="pengirim-box">
                    <div class="box-title">PENGIRIM:</div>
                    <div class="pengirim-nama">Smoot Motor Gunung Sindur</div>
                    <div class="pengirim-hp">📞 0856-1912-581</div>
                    <div class="pengirim-kota">Ruko Blossom Park Residance Gunung Sindur, Kab. Bogor</div>
                </div>
            </div>

            <!-- 5. RINCIAN PRODUK -->
            <div class="product-section">
                <table class="product-table">
                    <thead>
                        <tr>
                            <th>Rincian Produk / Barang</th>
                            <th style="text-align: right; width: 40px;">Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="prod-name"><?= e($nama_produk); ?></td>
                            <td style="text-align: right; font-weight: bold;">1</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- 6. METODE PEMBAYARAN & TOTAL -->
            <div class="payment-section">
                <div class="payment-col">
                    <span class="pay-label">METODE PEMBAYARAN</span>
                    <strong class="pay-val">NON-COD (LUNAS)</strong>
                </div>
                <div class="payment-col">
                    <span class="pay-label">TOTAL PEMBAYARAN</span>
                    <strong class="pay-val">Rp<?= number_format($data['total'] ?? 0, 0, ',', '.'); ?></strong>
                </div>
            </div>

            <!-- 7. FOOTER & QR CODE -->
            <div class="label-footer">
                <div class="footer-left">
                    <strong>Catatan Pengiriman:</strong><br>
                    Barang berupa unit/sparepart resmi Smoot Motor. Harap cek kondisi fisik saat menerima.
                </div>
                <div class="footer-right">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= urlencode($no_resi); ?>" alt="QR Code" class="qr-code-img">
                </div>
            </div>

        </div>
    </main>

    <!-- SCRIPT BARCODE & FUNGSIONALITAS KEMBALI -->
    <script>
        // Generate Barcode
        JsBarcode("#barcode", "<?= $no_resi; ?>", {
            format: "CODE128",
            lineColor: "#000",
            width: 2,
            height: 42,
            displayValue: false,
            margin: 0
        });

        // FUNGSI KHUSUS UNTUK KEMBALI KE ADMIN / MENUTUP TAB BARU
        function kembaliKeRiwayat() {
            // Cek jika halaman ini dibuka sebagai tab baru
            if (window.opener || window.history.length <= 1) {
                window.close(); // Otomatis tutup tab baru & balik ke tab riwayat
            } else {
                window.location.href = 'riwayat_pemesanan_admin.php'; // Redirect jika dibuka di tab yang sama
            }
        }
    </script>
        <div class="resi-actions-bar">
        <div class="actions-wrapper">
            <button type="button" onclick="kembaliKeRiwayat()" class="btn-primary" style="cursor: pointer;">
                Kembali
            </button>
            <button type="button" onclick="window.print()" class="btn-outline" style="cursor: pointer;">
                Cetak Resi / Nota
            </button>
        </div>
    </div>
</body>
</html>