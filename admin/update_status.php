<?php
session_start();
include '../inc/config.php';

/* ================= PROTEKSI ADMIN ================= */
if (!isset($_SESSION['admin'])) {
    header('Location: login_admin.php');
    exit;
}

/* ================= VALIDASI INPUT ================= */
$id     = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if (!$id || !$status) {
    die('Data tidak lengkap.');
}

/* ================= AMBIL DATA PESANAN ================= */
$q = mysqli_query($conn, "SELECT * FROM pemesanan WHERE id=$id");
if (!$q || mysqli_num_rows($q) === 0) {
    die('Pesanan tidak ditemukan.');
}
$row = mysqli_fetch_assoc($q);

/* ================= UPDATE STATUS ================= */
$update = mysqli_query(
    $conn,
    "UPDATE pemesanan SET status='".mysqli_real_escape_string($conn, $status)."' WHERE id=$id"
);

if (!$update) {
    die('Gagal update status.');
}

/* ================= PINDAH KE RIWAYAT (HANYA SELESAI) ================= */
if ($status === 'selesai') {

    $insert = mysqli_query($conn, "
        INSERT INTO riwayat_pemesanan
        (users_id, nama, produk, alamat, nomor_hp, metode_id, total, tanggal, status)
        VALUES (
            '{$row['users_id']}',
            '".mysqli_real_escape_string($conn, $row['nama'])."',
            '".mysqli_real_escape_string($conn, $row['nama_barang'])."',
            '".mysqli_real_escape_string($conn, $row['alamat'])."',
            '".mysqli_real_escape_string($conn, $row['nomor_hp'])."',
            '{$row['metode_id']}',
            '{$row['total']}',
            '{$row['tanggal']}',
            'selesai'
        )
    ");

    if (!$insert) {
        die('Gagal memindahkan ke riwayat.');
    }

    mysqli_query($conn, "DELETE FROM pemesanan WHERE id=$id");
}

/* ================= REDIRECT ================= */
header('Location: update_status_pemesanan.php');
exit;
