<?php
session_start();
include '../inc/config.php';

/* ================== PROTEKSI ADMIN ================== */
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

/* ================== CEK REQUEST ================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']); // Pastikan ID berupa integer untuk keamanan

    // Query hapus data dari riwayat_pemesanan
    $hapus = mysqli_query($conn, "DELETE FROM riwayat_pemesanan WHERE id = $id");

    if ($hapus) {
        // Jika berhasil hapus, kembali ke halaman riwayat dengan pesan sukses
        header("Location: riwayat_pemesanan_admin.php?msg=hapus_sukses");
        exit;
    } else {
        // Jika gagal hapus, tampilkan error
        echo "Gagal menghapus riwayat: " . mysqli_error($conn);
    }
} else {
    // Jika akses langsung tanpa POST, redirect ke halaman riwayat
    header("Location: riwayat_pemesanan_admin.php");
    exit;
}
?>
