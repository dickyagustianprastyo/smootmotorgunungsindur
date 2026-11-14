<?php
// storesmootgunungsindur/proses_checkout.php
session_start();
require_once __DIR__ . '/assets/inc/config.php'; // Sesuaikan jalur file koneksi database Anda

// Aktifkan error reporting untuk debugging jika diperlukan
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: keranjang.php");
    exit;
}

$user_id = $_SESSION['user_id'] ?? null;

// Ambil data POST dari form checkout
$nama_penerima     = mysqli_real_escape_string($conn, $_POST['nama_penerima'] ?? '');
$telepon_penerima  = mysqli_real_escape_string($conn, $_POST['telepon_penerima'] ?? '');
$email_penerima    = mysqli_real_escape_string($conn, $_POST['email_penerima'] ?? ''); // Disimpan untuk referensi jika dibutuhkan
$alamat_lengkap    = mysqli_real_escape_string($conn, $_POST['alamat_lengkap'] ?? '');
$metode_pembayaran = intval($_POST['metode_pembayaran'] ?? 0);
$id_ekspedisi      = intval($_POST['id_ekspedisi'] ?? 0);

if (empty($nama_penerima) || empty($telepon_penerima) || empty($alamat_lengkap) || empty($metode_pembayaran) || empty($id_ekspedisi)) {
    echo "<script>alert('Semua kolom data pengiriman dan pembayaran wajib diisi!'); window.history.back();</script>";
    exit;
}

// Ambil ulang item keranjang untuk validasi & perhitungan harga secara aman di server
$items_keranjang = [];
$total_belanja = 0;

if ($user_id && $conn) {
    $q_cart = mysqli_prepare($conn, "
        SELECT k.id AS cart_id, p.id AS produk_id, p.nama_barang, p.harga, p.jenis, k.jumlah 
        FROM keranjang k 
        JOIN produk p ON k.produk_id = p.id 
        WHERE k.users_id = ? 
        GROUP BY p.id
    ");
    mysqli_stmt_bind_param($q_cart, "i", $user_id);
    mysqli_stmt_execute($q_cart);
    $res_cart = mysqli_stmt_get_result($q_cart);
    while ($row = mysqli_fetch_assoc($res_cart)) {
        $items_keranjang[] = $row;
    }
    mysqli_stmt_close($q_cart);
} elseif (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $items_keranjang[] = [
            'cart_id' => $item['id'],
            'produk_id' => $item['id'],
            'nama_barang' => $item['nama_barang'],
            'harga' => $item['harga'],
            'jenis' => $item['jenis'] ?? '',
            'jumlah' => $item['jumlah']
        ];
    }
}

if (empty($items_keranjang)) {
    echo "<script>alert('Keranjang Anda kosong!'); window.location.href='keranjang.php';</script>";
    exit;
}

foreach ($items_keranjang as $item) {
    $total_belanja += ($item['harga'] * $item['jumlah']);
}

// Hitung Bundling Promo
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

$biaya_pengiriman = 200000; // Sesuaikan dengan logika ongkir Anda
$grand_total = max(0, ($total_belanja + $biaya_pengiriman) - $diskon_produk - $free_ongkir_nominal);

// Generate Nomor Pesanan Unik (Contoh: ORD-YYYYMMDD-XXXXX)
$no_pesanan = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 5));

// Mulai Transaksi Database
mysqli_begin_transaction($conn);

try {
    // 1. Ambil ringkasan nama barang pertama atau gabungan untuk kolom nama_barang di tabel pemesanan
    $nama_barang_utama = $items_keranjang[0]['nama_barang'] ?? 'Produk Smoot';
    $total_jumlah_item = array_sum(array_column($items_keranjang, 'jumlah'));

    // 2. Insert ke tabel `pemesanan` (sesuai struktur tabel asli Anda)
    $query_pemesanan = "INSERT INTO pemesanan (no_pesanan, users_id, nama_barang, jumlah, nama, alamat, nomor_hp, metode_id, total, tanggal, status, ongkir, total_bayar, total_pembayaran) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'pending', ?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $query_pemesanan);
    $uid_val = $user_id ? $user_id : 0;
    
    mysqli_stmt_bind_param(
        $stmt, 
        "sisissisiiii", 
        $no_pesanan, 
        $uid_val, 
        $nama_barang_utama, 
        $total_jumlah_item, 
        $nama_penerima, 
        $alamat_lengkap, 
        $telepon_penerima, 
        $metode_pembayaran, 
        $total_belanja, 
        $biaya_pengiriman, 
        $grand_total, 
        $grand_total
    );
    
    mysqli_stmt_execute($stmt);
    $order_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    // 3. Insert ke tabel `pemesanan_detail` (sesuai struktur tabel detail Anda)
    $query_detail = "INSERT INTO pemesanan_detail (pemesanan_id, nama_barang, produk_id, harga, jumlah, subtotal) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_detail = mysqli_prepare($conn, $query_detail);

    foreach ($items_keranjang as $item) {
        $p_id = $item['produk_id'];
        $n_brg = $item['nama_barang'];
        $jml = $item['jumlah'];
        $hrg = $item['harga'];
        $subtotal = $hrg * $jml;
        
        mysqli_stmt_bind_param($stmt_detail, "isiiii", $order_id, $n_brg, $p_id, $hrg, $jml, $subtotal);
        mysqli_stmt_execute($stmt_detail);
    }
    mysqli_stmt_close($stmt_detail);

    // 4. Kosongkan keranjang belanja pengguna
    if ($user_id) {
        $q_clear = mysqli_prepare($conn, "DELETE FROM keranjang WHERE users_id = ?");
        mysqli_stmt_bind_param($q_clear, "i", $user_id);
        mysqli_stmt_execute($q_clear);
        mysqli_stmt_close($q_clear);
    } else {
        unset($_SESSION['cart']);
    }

    // Commit transaksi jika sukses
    mysqli_commit($conn);

    // Arahkan ke halaman sukses checkout dengan membawa ID pesanan
    header("Location: checkout_sukses.php?order_id=" . $order_id);
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo "<script>alert('Terjadi kesalahan saat memproses pesanan: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
    exit;
}