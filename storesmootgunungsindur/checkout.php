<?php
$title = "Checkout Pesanan - Smoot Motor Store";
include 'assets/inc/header.php';

// 1. Pastikan user sudah login atau memiliki session cart yang valid
$items_keranjang = [];
$total_belanja = 0;

if ($user_id && $conn) {
    $q_cart = mysqli_prepare($conn, "
        SELECT k.id AS cart_id, p.id AS produk_id, p.nama_barang, p.harga, p.jenis, k.jumlah, pf.foto 
        FROM keranjang k 
        JOIN produk p ON k.produk_id = p.id 
        LEFT JOIN produk_foto pf ON p.id = pf.produk_id 
        WHERE k.users_id = ? 
        GROUP BY p.id
    ");
    if ($q_cart) {
        mysqli_stmt_bind_param($q_cart, "i", $user_id);
        mysqli_stmt_execute($q_cart);
        $res_cart = mysqli_stmt_get_result($q_cart);
        while ($row = mysqli_fetch_assoc($res_cart)) {
            $items_keranjang[] = $row;
        }
        mysqli_stmt_close($q_cart);
    }
} elseif (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $items_keranjang[] = [
            'cart_id' => $item['id'],
            'produk_id' => $item['id'],
            'nama_barang' => $item['nama_barang'],
            'harga' => $item['harga'],
            'jenis' => $item['jenis'] ?? '',
            'jumlah' => $item['jumlah'],
            'foto' => $item['gambar']
        ];
    }
}

// Jika keranjang kosong, arahkan kembali ke keranjang.php
if (empty($items_keranjang)) {
    echo "<script>alert('Keranjang belanja Anda masih kosong!'); window.location.href='keranjang.php';</script>";
    exit;
}

// 2. Hitung total belanja
foreach ($items_keranjang as $item) {
    $total_belanja += ($item['harga'] * $item['jumlah']);
}

// 3. Logika Deteksi Bundling Promo (Sinkron dengan keranjang.php)
$has_motor = false; $has_helm = false; $has_charger = false; $has_jas_hujan = false;
foreach ($items_keranjang as $item) {
    $jp = strtolower($item['jenis'] ?? '');
    if ($jp === 'motor' || $jp === 'smartbike') $has_motor = true;
    if ($jp === 'helm') $has_helm = true;
    if ($jp === 'charger') $has_charger = true;
    if ($jp === 'jas_hujan') $has_jas_hujan = true;
}
$unique_bundle_count = ($has_motor ? 1 : 0) + ($has_helm ? 1 : 0) + ($has_charger ? 1 : 0) + ($has_jas_hujan ? 1 : 0);

$diskon_produk = 0;
$free_ongkir_nominal = 0;
$bundel_rules = [];
if ($conn) {
    $q_promo = mysqli_query($conn, "SELECT * FROM bundel_promo WHERE status = 'aktif'");
    if ($q_promo) {
        while ($p_row = mysqli_fetch_assoc($q_promo)) {
            $bundel_rules[$p_row['id']] = $p_row;
        }
    }
}

if ($has_motor && $unique_bundle_count == 4 && isset($bundel_rules[1])) {
    $diskon_produk = $bundel_rules[1]['potongan_harga'];
    $free_ongkir_nominal = $bundel_rules[1]['gratis_ongkir'];
} elseif ($has_motor && $unique_bundle_count == 3 && isset($bundel_rules[2])) {
    $diskon_produk = $bundel_rules[2]['potongan_harga'];
    $free_ongkir_nominal = $bundel_rules[2]['gratis_ongkir'];
} elseif ($has_motor && $unique_bundle_count == 2 && isset($bundel_rules[3])) {
    $diskon_produk = $bundel_rules[3]['potongan_harga'];
    $free_ongkir_nominal = $bundel_rules[3]['gratis_ongkir'];
}

// ==========================================
// 4. PENENTUAN BIAYA PENGIRIMAN & GRAND TOTAL (Dihitung secara akumulatif transparan)
// ==========================================
$biaya_pengiriman_dasar = 0;
if (isset($_POST['kota_tujuan']) && !empty($_POST['kota_tujuan'])) {
    $tujuan = $_POST['kota_tujuan'];
    if ($tujuan == 'jakarta') {
        $biaya_pengiriman_dasar = 200000;
    } elseif ($tujuan == 'bogor' || $tujuan == 'depok') {
        $biaya_pengiriman_dasar = 150000;
    } elseif ($tujuan == 'tangerang' || $tujuan == 'bekasi') {
        $biaya_pengiriman_dasar = 250000;
    } else {
        $biaya_pengiriman_dasar = 100000; 
    }
} else {
    // Default awal sebelum user memilih kota (bisa diset 0 atau sesuai tarif default)
    $biaya_pengiriman_dasar = 100000; 
}

// 1. Biaya pengiriman yang DITAMPILKAN tetap berupa biaya dasar (tidak langsung di-nol-kan dengan max 0)
$biaya_pengiriman = $biaya_pengiriman_dasar;

// 2. Akumulasi Grand Total: Total Belanja + Ongkir - Diskon Produk - Potongan Free Ongkir
$grand_total = max(0, ($total_belanja + $biaya_pengiriman) - $diskon_produk - $free_ongkir_nominal);
// ==========================================

// Ambil data profil user jika sudah login untuk autofill
$user_data = ['nama' => '', 'email' => '', 'telepon' => '', 'alamat' => ''];
if ($user_id && $conn) {
    $q_user = mysqli_prepare($conn, "SELECT nama, email, nomor_hp AS telepon FROM users WHERE id = ?");
    if ($q_user) {
        mysqli_stmt_bind_param($q_user, "i", $user_id);
        mysqli_stmt_execute($q_user);
        $res_user = mysqli_stmt_get_result($q_user);
        if ($u_row = mysqli_fetch_assoc($res_user)) {
            $user_data['nama'] = $u_row['nama'];
            $user_data['email'] = $u_row['email'];
            $user_data['telepon'] = $u_row['telepon'];
            $user_data['alamat'] = ''; 
        }
        mysqli_stmt_close($q_user);
    }
}

// Ambil data metode pembayaran dari database
$query_mp = "SELECT * FROM metode_pembayaran";
$result_mp = mysqli_query($conn, $query_mp);

// Data ekspedisi
$lokasi_user = "JABODETABEK"; 
$jarak_km = 40;               
$query = "SELECT * FROM ekspedisi";
$result = mysqli_query($conn, $query);
?>

<link rel="stylesheet" href="assets/css/style_store.css">

<div class="checkout-container">
    <div class="checkout-header">
        <h2><i class="fas fa-file-invoice-dollar"></i> Checkout Pengiriman & Pembayaran</h2>
        <p>Lengkapi detail alamat pengiriman dan pilih metode pembayaran untuk menyelesaikan pesanan Smoot Motor Anda.</p>
    </div>

    <form action="proses_checkout.php" method="POST" class="checkout-grid-layout">
        
        <!-- BAGIAN 1: Alamat Pengiriman (Kiri Atas) -->
        <div class="checkout-card">
            <h3><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</h3>
            <div class="form-group">
                <label for="nama_penerima">Nama Lengkap Penerima</label>
                <input type="text" id="nama_penerima" name="nama_penerima" value="<?= htmlspecialchars($user_data['nama']); ?>" required placeholder="Masukkan nama lengkap">
            </div>
            <div class="form-row">
                <div class="form-group half">
                    <label for="telepon_penerima">Nomor WhatsApp / Telepon</label>
                    <input type="text" id="telepon_penerima" name="telepon_penerima" value="<?= htmlspecialchars($user_data['telepon'] ?? ''); ?>" required placeholder="Contoh: 081234567890">
                </div>
                <div class="form-group half">
                    <label for="email_penerima">Email</label>
                    <input type="email" id="email_penerima" name="email_penerima" value="<?= htmlspecialchars($user_data['email'] ?? ''); ?>" required placeholder="email@domain.com">
                </div>
            </div>
            <div class="form-group">
                <label for="alamat_lengkap">Alamat Lengkap Pengiriman</label>
                <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3" required placeholder="Nama Jalan, RT/RW, Kecamatan, Kota/Kabupaten, Kode Pos"><?= htmlspecialchars($user_data['alamat'] ?? ''); ?></textarea>
            </div>
        </div>
        
        <!-- BAGIAN 2: Ringkasan Pesanan -->
        <div class="checkout-card order-summary-card">
            <h3><i class="fas fa-receipt"></i> Ringkasan Pesanan</h3>
            
            <div class="summary-items-list">
                <?php foreach ($items_keranjang as $item): ?>
                    <div class="summary-item">
                        <span class="item-name"><?= htmlspecialchars($item['nama_barang']); ?> <small>x<?= $item['jumlah']; ?></small></span>
                        <span class="item-subtotal">Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <hr class="summary-divider">

            <div class="summary-calculation">
                <div class="calc-row">
                    <span>Total Belanja</span>
                    <span>Rp <?= number_format($total_belanja, 0, ',', '.'); ?></span>
                </div>
                <div class="calc-row">
                    <span>Biaya Pengiriman</span>
                    <span>Rp <?= number_format($biaya_pengiriman, 0, ',', '.'); ?></span>
                </div>
                <?php if ($diskon_produk > 0): ?>
                    <div class="calc-row discount">
                        <span>Diskon Bundling Promo</span>
                        <span>- Rp <?= number_format($diskon_produk, 0, ',', '.'); ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($free_ongkir_nominal > 0): ?>
                    <div class="calc-row discount">
                        <span>Potongan Free Ongkir</span>
                        <span>- Rp <?= number_format($free_ongkir_nominal, 0, ',', '.'); ?></span>
                    </div>
                <?php endif; ?>
            </div>
            <hr class="summary-divider">
            <div class="calc-row grand-total-row">
                <span>Total Tagihan</span>
                <span class="final-price">Rp <?= number_format($grand_total, 0, ',', '.'); ?></span>
            </div>
            <button type="submit" class="btn-global btn-dark"> Buat Pesanan Sekarang</button>
            <div class="checkout-security-note" style="margin-top: 10px; text-align: center; font-size: 0.85rem; color: #666;">
                <i class="fas fa-shield-alt"></i> Transaksi aman dan terenkripsi secara profesional.
            </div>
        </div>

        <!-- BAGIAN 3: Metode Pembayaran -->
        <div class="checkout-card">
            <h3><i class="fas fa-wallet"></i> Metode Pembayaran</h3>
            <div class="payment-methods-grid">
                <?php if ($result_mp && mysqli_num_rows($result_mp) > 0): ?>
                    <?php while ($mp = mysqli_fetch_assoc($result_mp)): 
                        $logo_path = "assets/img/" . htmlspecialchars($mp['logo']);
                    ?>
                        <label class="payment-card">
                            <input type="radio" name="metode_pembayaran" value="<?= htmlspecialchars($mp['id']); ?>" required>
                            <div class="payment-content">
                                <div class="payment-logo-wrapper">
                                    <img src="<?= $logo_path; ?>" alt="<?= htmlspecialchars($mp['nama_metode']); ?>" onerror="this.src='assets/img/default.png'">
                                </div>
                                <div class="payment-details">
                                    <span class="pm-title"><?= htmlspecialchars($mp['nama_metode']); ?></span>
                                    <span class="pm-desc">
                                        <?php if (!empty($mp['nomor_rekening'])): ?>
                                            No. Rek: <strong><?= htmlspecialchars($mp['nomor_rekening']); ?></strong> 
                                            <?= !empty($mp['atas_nama']) ? '<br><small>a.n ' . htmlspecialchars($mp['atas_nama']) . '</small>' : ''; ?>
                                        <?php else: ?>
                                            Instant Payment / E-Wallet / QRIS
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>
                        </label>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-muted" style="font-size: 0.9rem; text-align: center; padding: 15px;">Belum ada metode pembayaran yang tersedia.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- BAGIAN 4: Ekspedisi -->
        <div class="checkout-card">
            <h3><i class="fas fa-shipping-fast"></i> Ekspedisi</h3>
            <div class="shipping-options">
                <?php 
                    $ada_pilihan = false;
                    if ($result && mysqli_num_rows($result) > 0): 
                        while ($row = mysqli_fetch_assoc($result)): 
                            $id = $row['id_ekspedisi'];
                            $tampilkan = false;
                            $biaya_ekspedisi_tampil = 200000;

                            if ($lokasi_user === "JABODETABEK") {
                                if ($jarak_km <= 50) {
                                    if (in_array($id, [11, 1, 2])) {
                                        $tampilkan = true;
                                        if ($id == 11) $biaya_ekspedisi_tampil = 200000;
                                    }
                                } else {
                                    if (in_array($id, [3, 4, 5, 1, 2])) {
                                        $tampilkan = true;
                                    }
                                }
                            } else {
                                if (in_array($id, [6, 7, 8, 9, 10])) {
                                    $tampilkan = true;
                                    $biaya_ekspedisi_tampil = 250000;
                                }
                            }
                            if ($tampilkan):
                                $ada_pilihan = true;
                                $is_armada_toko = ($id == 11);
                ?>
                            <label class="shipping-option-card <?= $is_armada_toko ? 'store-delivery' : ''; ?>">
                                <input type="radio" name="id_ekspedisi" value="<?= $id; ?>" required>
                                <div class="shipping-info">
                                    <span class="shipping-name">
                                        <?= htmlspecialchars($row['nama_ekspedisi']); ?> <?= htmlspecialchars($row['nama_layanan']); ?>
                                    </span>
                                    <span class="shipping-desc">
                                        Jenis Layanan: <?= htmlspecialchars($row['jenis_layanan']); ?> 
                                        <?= $is_armada_toko ? '(Khusus JABODETABEK Max 50km)' : '(Aman & Berasuransi)'; ?>
                                    </span>
                                </div>
                                <span class="shipping-price">Rp <?= number_format($biaya_ekspedisi_tampil, 0, ',', '.'); ?></span>
                            </label>
                <?php 
                            endif;
                        endwhile; 
                        
                        if (!$ada_pilihan):
                ?>
                            <p class="text-muted">Tidak ada pilihan kurir yang tersedia untuk wilayah Anda.</p>
                <?php 
                        endif;
                    else: 
                ?>
                    <p class="text-muted">Data ekspedisi belum tersedia di database.</p>
                <?php endif; ?>
            </div>
        </div>

    </form>
</div>

<?php require_once __DIR__ . '/assets/inc/footer.php'; ?>