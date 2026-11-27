<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

// Ganti dengan nomor WhatsApp marketing (format internasional tanpa +, awali 62)
$wa_marketing = "6281234567890";

// Daftar unit motor/produk tanpa database (sesuaikan nama & harga OTR)
$produk_list = [
    ["nama_barang" => "Smoot Zuzu", "harga" => 20400000],
    ["nama_barang" => "Smoot DeSultan", "harga" => 26650000],
];

$pesan_sukses = "";
$pesan_error = "";
$wa_link = "";
$ringkasan = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajukan_cicilan'])) {
    $nama              = trim($_POST['nama'] ?? '');
    $email             = trim($_POST['email'] ?? '');
    $no_wa             = trim($_POST['no_wa'] ?? '');
    $alamat            = trim($_POST['alamat'] ?? '');
    $produk_pilihan    = trim($_POST['produk_nama'] ?? '');
    $harga_otr         = (float) ($_POST['harga_otr'] ?? 0);
    $dp_nominal        = (float) ($_POST['dp_nominal'] ?? 0);
    $tenor_bulan       = (int) ($_POST['tenor'] ?? 12);
    $estimasi_cicilan  = (float) ($_POST['estimasi_cicilan_val'] ?? 0);

    if (empty($nama) || empty($email) || empty($no_wa) || empty($alamat) || empty($produk_pilihan) || $harga_otr <= 0) {
        $pesan_error = "Pilih unit dan lengkapi Nama, Email, No. Telepon/WhatsApp, serta Alamat terlebih dahulu.";
    } else {
        $ringkasan = [
            'nama'             => $nama,
            'email'            => $email,
            'no_wa'            => $no_wa,
            'alamat'           => $alamat,
            'produk_pilihan'   => $produk_pilihan,
            'harga_otr'        => $harga_otr,
            'dp_nominal'       => $dp_nominal,
            'tenor_bulan'      => $tenor_bulan,
            'estimasi_cicilan' => $estimasi_cicilan,
        ];

        $teks_wa = "Halo Marketing Smoot Motor Gunung Sindur, saya ingin mengajukan simulasi cicilan:\n\n"
                 . "*Unit:* {$produk_pilihan}\n"
                 . "*Harga OTR:* Rp " . number_format($harga_otr, 0, ',', '.') . "\n"
                 . "*DP:* Rp " . number_format($dp_nominal, 0, ',', '.') . "\n"
                 . "*Tenor:* {$tenor_bulan} Bulan\n"
                 . "*Estimasi Cicilan:* Rp " . number_format($estimasi_cicilan, 0, ',', '.') . "/bulan\n\n"
                 . "*Data Pemohon:*\n"
                 . "1. Nama: {$nama}\n"
                 . "2. Email: {$email}\n"
                 . "3. No. WA: {$no_wa}\n"
                 . "4. Alamat: {$alamat}";

        $wa_link = "https://wa.me/" . $wa_marketing . "?text=" . urlencode($teks_wa);
        $pesan_sukses = "Data simulasi dan kontak Anda sudah tercatat di sesi ini. Tim marketing Smoot Motor Gunung Sindur akan menghubungi nomor WhatsApp Anda, atau Anda juga bisa langsung kirim pesan otomatis ke WhatsApp marketing.";
    }
}

$title = "Smoot Motor Gunung Sindur - Dealer Resmi";
require_once __DIR__ . '/inc/header.php';
?>

<div class="cicilan-wrapper">
    <div class="cicilan-header">
        <h2>Simulasi & Pengajuan Kredit</h2>
        <p>Hitung estimasi cicilan unit impian Anda dan isi formulir di bawah ini agar marketing kami dapat menghubungi Anda via WhatsApp.</p>
    </div>

    <?php if (!empty($pesan_sukses)): ?>
        <div class="alert-box alert-success">
            <strong>Berhasil!</strong> <?= htmlspecialchars($pesan_sukses); ?>
            <?php if (!empty($ringkasan)): ?>
                <div style="margin-top: 10px; font-size: 13px; line-height: 1.6;">
                    <div><strong>Unit:</strong> <?= htmlspecialchars($ringkasan['produk_pilihan']); ?> — Estimasi <strong>Rp <?= number_format($ringkasan['estimasi_cicilan'], 0, ',', '.'); ?>/bln</strong> (<?= (int) $ringkasan['tenor_bulan']; ?> bln)</div>
                    <div><strong>Pemohon:</strong> <?= htmlspecialchars($ringkasan['nama']); ?> (<?= htmlspecialchars($ringkasan['no_wa']); ?>)</div>
                    <div><strong>Alamat:</strong> <?= htmlspecialchars($ringkasan['alamat']); ?></div>
                </div>
            <?php endif; ?>
            <?php if (!empty($wa_link)): ?>
                <div style="margin-top: 12px;">
                    <a href="<?= htmlspecialchars($wa_link); ?>" target="_blank" rel="noopener noreferrer" class="btn-submit-cicilan" style="display: inline-block; width: auto; padding: 10px 18px; text-decoration: none;">
                        Buka Chat WhatsApp Marketing
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($pesan_error)): ?>
        <div class="alert-box alert-error">
            <strong>Perhatian!</strong> <?= htmlspecialchars($pesan_error); ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" class="cicilan-grid">
        <!-- BAGIAN 1: SIMULASI CICILAN -->
        <div class="glass-card">
            <h3 class="card-title">1. Simulasi Cicilan</h3>

            <div class="form-group">
                <label for="select_produk">Pilih Unit Motor / Produk</label>
                <select id="select_produk" required onchange="updateSimulasi()">
                    <option value="" data-harga="0">-- Pilih Unit --</option>
                    <?php foreach ($produk_list as $p): ?>
                        <option value="<?= htmlspecialchars($p['nama_barang']); ?>" data-harga="<?= $p['harga']; ?>">
                            <?= htmlspecialchars($p['nama_barang']); ?> - Rp <?= number_format($p['harga'], 0, ',', '.'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="hidden" name="produk_nama" id="produk_nama">
                <input type="hidden" name="harga_otr" id="harga_otr">
            </div>

            <div class="form-group">
                <label for="input_dp">Uang Muka / DP (Rp)</label>
                <input type="number" name="dp_nominal" id="input_dp" value="3000000" required oninput="updateSimulasi()">
                <small class="hint-text">Minimal DP Rp 3.000.000</small>
            </div>

            <div class="form-group">
                <label for="select_tenor">Tenor Cicilan (Bulan)</label>
                <select name="tenor" id="select_tenor" onchange="updateSimulasi()">
                    <option value="6">6 Bulan</option>
                    <option value="9" selected>9 Bulan</option>
                    <option value="12">12 Bulan</option>
                    <option value="15">15 Bulan</option>
                    <option value="18">18 Bulan</option>
                    <option value="24">24 Bulan</option>
                </select>
            </div>

            <div class="hasil-simulasi-box">
                <div class="simulasi-row">
                    <span>Harga OTR:</span>
                    <strong id="tampil_harga">Rp 0</strong>
                </div>
                <div class="simulasi-row">
                    <span>Pokok Pinjaman:</span>
                    <strong id="tampil_pokok">Rp 0</strong>
                </div>
                <hr class="divider-neon">
                <div class="simulasi-total">
                    <span>Estimasi Angsuran / Bulan:</span>
                    <h2 id="tampil_cicilan">Rp 0</h2>
                </div>
                <input type="hidden" name="estimasi_cicilan_val" id="estimasi_cicilan_val" value="0">
                <small class="disclaimer-text">*Simulasi bersifat estimasi (bunga flat 2%/bulan). Rincian final akan diinfokan via WhatsApp.</small>
            </div>
        </div>

        <!-- BAGIAN 2: FORM DATA PEMOHON (WAJIB DIISI) -->
        <div class="glass-card">
            <h3 class="card-title">2. Data Diri Pemohon</h3>
            <p class="subtitle-form">Tertarik dengan hitungan di samping? Lengkapi data berikut agar marketing kami dapat menghubungi Anda via WhatsApp.</p>

            <div class="form-group">
                <label for="nama">1. Nama Lengkap *</label>
                <input type="text" name="nama" id="nama" placeholder="Masukkan nama sesuai KTP" required>
            </div>

            <div class="form-group">
                <label for="email">2. Email *</label>
                <input type="email" name="email" id="email" placeholder="contoh@email.com" required>
            </div>

            <div class="form-group">
                <label for="no_wa">3. No. Telepon / WhatsApp *</label>
                <input type="tel" name="no_wa" id="no_wa" placeholder="0812xxxxxxxx" required>
            </div>

            <div class="form-group">
                <label for="alamat">4. Alamat Lengkap *</label>
                <textarea name="alamat" id="alamat" rows="3" placeholder="Masukkan alamat lengkap domisili (Jalan, RT/RW, Kecamatan, Kota)" required></textarea>
            </div>

            <button type="submit" name="ajukan_cicilan" class="btn-submit-cicilan">
                Ajukan Cicilan & Hubungi Saya via WA
            </button>
        </div>
    </form>
</div>

<script>
function formatRupiah(angka) {
    return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function updateSimulasi() {
    const selectProduk = document.getElementById('select_produk');
    const selectedOption = selectProduk.options[selectProduk.selectedIndex];

    const namaProduk = selectedOption.value;
    const hargaOTR = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
    const dp = parseFloat(document.getElementById('input_dp').value) || 0;
    const tenor = parseInt(document.getElementById('select_tenor').value) || 12;

    document.getElementById('produk_nama').value = namaProduk;
    document.getElementById('harga_otr').value = hargaOTR;
    document.getElementById('tampil_harga').innerText = formatRupiah(hargaOTR);

    if (hargaOTR <= 0) {
        document.getElementById('tampil_pokok').innerText = 'Rp 0';
        document.getElementById('tampil_cicilan').innerText = 'Rp 0';
        document.getElementById('estimasi_cicilan_val').value = 0;
        return;
    }

    let pokokPinjaman = hargaOTR - dp;
    if (pokokPinjaman < 0) pokokPinjaman = 0;

    // Bunga flat simulasi 1.5% per bulan
    const bungaBulanan = 0.015;
    const totalBunga = pokokPinjaman * bungaBulanan * tenor;
    const totalBayar = pokokPinjaman + totalBunga;
    const cicilanPerBulan = totalBayar / tenor;

    document.getElementById('tampil_pokok').innerText = formatRupiah(pokokPinjaman);
    document.getElementById('tampil_cicilan').innerText = formatRupiah(cicilanPerBulan);
    document.getElementById('estimasi_cicilan_val').value = Math.round(cicilanPerBulan);
}
</script>

<?php require_once __DIR__ . '/inc/footer.php'; ?>