<?php
// storesmootgunungsindur/keranjang.php

$title = "Keranjang Belanja - Smoot Motor Store";
include 'assets/inc/header.php';

$action = $_GET['action'] ?? '';
$product_id = isset($_POST['id']) ? intval($_POST['id']) : (isset($_GET['id']) ? intval($_GET['id']) : 0);
$jumlah_input = isset($_POST['jumlah']) ? intval($_POST['jumlah']) : 1;
if ($jumlah_input < 1) $jumlah_input = 1;

// --- PROSES AKSI KERANJANG ---
if ($conn) {
    if ($user_id) {
        // --- LOGIC DATABASE (USER LOGIN) ---
        if ($action == 'add' && $product_id > 0) {
            $chk = mysqli_prepare($conn, "SELECT id, jumlah FROM keranjang WHERE users_id = ? AND produk_id = ?");
            mysqli_stmt_bind_param($chk, "ii", $user_id, $product_id);
            mysqli_stmt_execute($chk);
            $res_chk = mysqli_stmt_get_result($chk);
            
            if ($row_chk = mysqli_fetch_assoc($res_chk)) {
                $new_qty = $row_chk['jumlah'] + $jumlah_input;
                $upd = mysqli_prepare($conn, "UPDATE keranjang SET jumlah = ? WHERE id = ?");
                mysqli_stmt_bind_param($upd, "ii", $new_qty, $row_chk['id']);
                mysqli_stmt_execute($upd);
                mysqli_stmt_close($upd);
            } else {
                $ins = mysqli_prepare($conn, "INSERT INTO keranjang (users_id, produk_id, jumlah) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($ins, "iii", $user_id, $product_id, $jumlah_input);
                mysqli_stmt_execute($ins);
                mysqli_stmt_close($ins);
            }
            mysqli_stmt_close($chk);
            header("Location: keranjang.php");
            exit;
        } elseif ($action == 'delete') {
            $cart_id = isset($_GET['cart_id']) ? intval($_GET['cart_id']) : 0;
            $del = mysqli_prepare($conn, "DELETE FROM keranjang WHERE id = ? AND users_id = ?");
            mysqli_stmt_bind_param($del, "ii", $cart_id, $user_id);
            mysqli_stmt_execute($del);
            mysqli_stmt_close($del);
            header("Location: keranjang.php");
            exit;
        } elseif ($action == 'update') {
            if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
                foreach ($_POST['quantities'] as $c_id => $qty) {
                    $qty = intval($qty);
                    $c_id = intval($c_id);
                    if ($qty > 0) {
                        $upd_qty = mysqli_prepare($conn, "UPDATE keranjang SET jumlah = ? WHERE id = ? AND users_id = ?");
                        mysqli_stmt_bind_param($upd_qty, "iii", $qty, $c_id, $user_id);
                        mysqli_stmt_execute($upd_qty);
                        mysqli_stmt_close($upd_qty);
                    }
                }
            }
            header("Location: keranjang.php");
            exit;
        }
    } else {
        // --- LOGIC SESSION (GUEST) ---
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

        if ($action == 'add' && $product_id > 0) {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['jumlah'] += $jumlah_input;
            } else {
                $p_q = mysqli_query($conn, "SELECT p.*, pf.foto FROM produk p LEFT JOIN produk_foto pf ON p.id = pf.produk_id WHERE p.id = $product_id GROUP BY p.id");
                if ($p_dt = mysqli_fetch_assoc($p_q)) {
                    $_SESSION['cart'][$product_id] = [
                        'id' => $p_dt['id'],
                        'nama_barang' => $p_dt['nama_barang'],
                        'harga' => $p_dt['harga'],
                        'jenis' => $p_dt['jenis'],
                        'gambar' => $p_dt['foto'] ?? 'default.jpg',
                        'jumlah' => $jumlah_input
                    ];
                }
            }
            header("Location: keranjang.php");
            exit;
        } elseif ($action == 'delete') {
            unset($_SESSION['cart'][$product_id]);
            header("Location: keranjang.php");
            exit;
        } elseif ($action == 'update') {
            if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
                foreach ($_POST['quantities'] as $p_id => $qty) {
                    $qty = intval($qty);
                    if ($qty > 0 && isset($_SESSION['cart'][$p_id])) {
                        $_SESSION['cart'][$p_id]['jumlah'] = $qty;
                    }
                }
            }
            header("Location: keranjang.php");
            exit;
        }
    }
}

// --- AMBIL DATA KERANJANG + JENIS PRODUK ---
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

// --- HITUNG TOTAL BELANJA DI AWAL ---
foreach ($items_keranjang as $item) {
    $total_belanja += ($item['harga'] * $item['jumlah']);
}

// --- AMBIL ATURAN BUNDEL PROMO DARI DATABASE ---
$bundel_rules = [];
if ($conn) {
    $q_promo = mysqli_query($conn, "SELECT * FROM bundel_promo WHERE status = 'aktif'");
    if ($q_promo) {
        while ($p_row = mysqli_fetch_assoc($q_promo)) {
            $bundel_rules[$p_row['id']] = $p_row;
        }
    }
}

// --- LOGIKA DETEKSI BERDASARKAN ENUM 'JENIS' PRODUK ---
$has_motor = false;
$has_helm = false;
$has_charger = false;
$has_jas_hujan = false;

foreach ($items_keranjang as $item) {
    $jenis_produk = strtolower($item['jenis'] ?? '');
    
    if ($jenis_produk === 'motor' || $jenis_produk === 'smartbike') {
        $has_motor = true;
    }
    if ($jenis_produk === 'helm') {
        $has_helm = true;
    }
    if ($jenis_produk === 'charger') {
        $has_charger = true;
    }
    if ($jenis_produk === 'jas_hujan') {
        $has_jas_hujan = true;
    }
}

$unique_bundle_count = ($has_motor ? 1 : 0) + ($has_helm ? 1 : 0) + ($has_charger ? 1 : 0) + ($has_jas_hujan ? 1 : 0);

$diskon_produk = 0;
$free_ongkir_nominal = 0;
$promo_keterangan = "";

// --- PENGECEKAN ATURAN PROMO BUNDEL ---
if ($has_motor && $has_helm && $has_charger && $has_jas_hujan && $unique_bundle_count == 4) {
    if (isset($bundel_rules[1])) {
        $rule = $bundel_rules[1];
        $diskon_produk = $rule['potongan_harga'];
        $free_ongkir_nominal = $rule['gratis_ongkir']; 
        $total_potongan_promo = $diskon_produk + $free_ongkir_nominal;
        $promo_keterangan = htmlspecialchars($rule['nama_bundel']) . " - Total Diskon Rp " . number_format($total_potongan_promo, 0, ',', '.');
    }
} elseif ($has_motor && $unique_bundle_count == 3) {
    if (isset($bundel_rules[2])) {
        $rule = $bundel_rules[2];
        $diskon_produk = $rule['potongan_harga'];
        $free_ongkir_nominal = $rule['gratis_ongkir'];
        $total_potongan_promo = $diskon_produk + $free_ongkir_nominal;
        $promo_keterangan = htmlspecialchars($rule['nama_bundel']) . " - Total Diskon Rp " . number_format($total_potongan_promo, 0, ',', '.');
    }
} elseif ($has_motor && $unique_bundle_count == 2) {
    if (isset($bundel_rules[3])) {
        $rule = $bundel_rules[3];
        $diskon_produk = $rule['potongan_harga'];
        $free_ongkir_nominal = $rule['gratis_ongkir'];
        $total_potongan_promo = $diskon_produk + $free_ongkir_nominal;
        $promo_keterangan = htmlspecialchars($rule['nama_bundel']) . " - Total Diskon Rp " . number_format($total_potongan_promo, 0, ',', '.');
    }
}

// Hitung total potongan keseluruhan & Grand Total
$total_diskon_keseluruhan = $diskon_produk + $free_ongkir_nominal;
$grand_total = max(0, $total_belanja - $total_diskon_keseluruhan);
?>

<link rel="stylesheet" href="assets/css/style_store.css">

<div class="cart-container">
    <h2 class="page-title"><i class="fas fa-shopping-cart"></i> Keranjang Belanja Anda</h2>

    <?php if (!empty($items_keranjang)): ?>
        <?php if (!empty($promo_keterangan)): ?>
            <div class="alert-promo">
                <i class="fas fa-tag"></i> <strong>Promo Bundling Otomatis Aktif:</strong><br>
                <span><?= $promo_keterangan; ?></span>
            </div>
        <?php endif; ?>

        <form action="keranjang.php?action=update" method="POST">
            <div class="cart-table-wrapper">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th class="col-qty">Jumlah</th>
                            <th>Subtotal</th>
                            <th class="col-action">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items_keranjang as $item): 
                            $subtotal = $item['harga'] * $item['jumlah'];
                            $img_file = !empty($item['foto']) ? $item['foto'] : 'default.jpg';
                            $key_id = $user_id ? $item['cart_id'] : $item['produk_id'];
                        ?>
                            <tr data-key="<?= $key_id; ?>">
                                <td class="product-info-cell">
                                    <img src="assets/img/produk/<?= htmlspecialchars($img_file); ?>" alt="" class="cart-product-img" onerror="this.src='assets/img/default.jpg'">
                                    <span class="product-name"><?= htmlspecialchars($item['nama_barang']); ?></span>
                                </td>
                                <td class="product-price" data-harga="<?= $item['harga']; ?>">Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <div class="qty-input-group">
                                        <input type="number" name="quantities[<?= $key_id; ?>]" value="<?= $item['jumlah']; ?>" min="1" class="cart-qty-input" data-key="<?= $key_id; ?>">
                                    </div>
                                </td>
                                <td class="product-subtotal" id="subtotal-<?= $key_id; ?>">Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                                <td class="product-action-cell">
                                    <a href="keranjang.php?action=delete&<?= $user_id ? 'cart_id=' . $item['cart_id'] : 'id=' . $item['produk_id']; ?>" onclick="return confirm('Hapus produk ini dari keranjang?');" class="btn-delete" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="cart-footer-actions">
                    <div class="cart-summary-box">
                        <div class="cart-summary-row">
                            <span>Subtotal Belanja:</span>
                            <span class="cart-total-price" id="grand-total">Rp <?= number_format($total_belanja, 0, ',', '.'); ?></span>
                        </div>
                        
                        <?php if ($diskon_produk > 0): ?>
                            <div class="cart-summary-row discount-row">
                                <span>Diskon Produk:</span>
                                <span>Rp <?= number_format($diskon_produk, 0, ',', '.'); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($free_ongkir_nominal > 0): ?>
                            <div class="cart-summary-row discount-row">
                                <span>Free Ongkir:</span>
                                <span>Rp <?= number_format($free_ongkir_nominal, 0, ',', '.'); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="cart-summary-row total-row">
                            <span>Total Pembayaran:</span>
                            <span class="cart-grand-total" id="payment-total">Rp <?= number_format($grand_total, 0, ',', '.'); ?></span>
                        </div>

                        <div class="cart-action-buttons">
                            <a href="produk.php" class="btn-global btn-outline-dark">Lanjut Belanja</a>
                            <a href="checkout.php" class="btn-global btn-primary">Lanjut ke Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php else: ?>
        <div class="cart-empty-state">
            <i class="fas fa-shopping-cart empty-cart-icon"></i>
            <h3 class="empty-cart-title">Keranjang Belanja Kosong</h3>
            <p class="empty-cart-desc">Belum ada produk pilihan Smoot Motor yang dimasukkan ke keranjang.</p>
            <a href="produk.php" class="btn-global btn-dark">Mulai Belanja Sekarang</a>
        </div>
    <?php endif; ?>
</div>

<!-- Tambahkan script jQuery untuk Real-Time Calculation & Background AJAX Update -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    $('.cart-qty-input').on('input change', function() {
        var input = $(this);
        var keyId = input.data('key');
        var qty = parseInt(input.val()) || 1;
        
        if (qty < 1) {
            qty = 1;
            input.val(1);
        }

        var row = input.closest('tr');
        var harga = parseFloat(row.find('.product-price').data('harga'));
        var subtotalBaru = harga * qty;

        // 1. Update Subtotal Produk Terkait Seketika
        $('#subtotal-' + keyId).text(formatRupiah(subtotalBaru));

        // 2. Hitung Ulang Subtotal Belanja Keseluruhan
        var subtotalBelanja = 0;
        $('.cart-qty-input').each(function() {
            var r = $(this).closest('tr');
            var h = parseFloat(r.find('.product-price').data('harga'));
            var q = parseInt($(this).val()) || 0;
            subtotalBelanja += (h * q);
        });

        // Update Tampilan Subtotal Belanja
        $('#grand-total').text(formatRupiah(subtotalBelanja));

        // Jika ada diskon bundling, hitung ulang total pembayarannya secara proporsional
        var diskonTotal = <?= $total_diskon_keseluruhan; ?>;
        var finalPayment = Math.max(0, subtotalBelanja - diskonTotal);
        $('#payment-total').text(formatRupiah(finalPayment));

        // 3. Kirim data otomatis ke backend via AJAX agar database/session ikut terupdate
        $.ajax({
            url: 'keranjang.php?action=update',
            method: 'POST',
            data: {
                quantities: {
                    [keyId]: qty
                }
            },
            success: function(response) {
                console.log("Kuantitas keranjang berhasil disinkronkan.");
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/assets/inc/footer.php'; ?>