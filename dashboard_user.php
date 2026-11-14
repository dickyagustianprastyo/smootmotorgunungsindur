<?php
session_start();
include 'inc/config.php';

if (!isset($_SESSION['users_id'])) {
    header("Location: login_user.php");
    exit;
}

$user_id = (int) $_SESSION['users_id'];
$q = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id LIMIT 1");
$user = mysqli_fetch_assoc($q);

if (!$user) exit("User tidak ditemukan!");

include 'inc/header.php';
?>

<main>
    <section class="welcome-box">
        <h2>Selamat Datang di Website Smoot Motor Gunung Sindur, <?= htmlspecialchars($user['nama']); ?>!</h2>

        <h3>Kenapa Memilih Smoot Motor?</h3>
        <br>
        <p class="intro">
            Smoot Motor hadir sebagai solusi kendaraan listrik modern yang praktis,
            hemat, dan nyaman untuk mendukung mobilitas Anda setiap hari.
        </p>

        <ul class="alasan-smoot">
            <li>
                <strong> Mobilitas Tanpa Menunggu</strong>
                <p>
                    Dengan sistem penukaran baterai pada model yang mendukung layanan ini,
                    Anda dapat kembali melanjutkan perjalanan tanpa harus menunggu proses
                    pengisian daya yang memakan waktu.
                </p>
            </li>

            <li>
                <strong> Lebih Hemat untuk Penggunaan Harian</strong>
                <p>
                    Biaya energi dan perawatan motor listrik lebih efisien sehingga
                    membantu mengurangi pengeluaran transportasi Anda setiap hari.
                </p>
            </li>

            <li>
                <strong> Tidak Perlu Khawatir Soal Baterai</strong>
                <p>
                    Skema layanan baterai pada model tertentu memberikan kenyamanan
                    lebih sehingga Anda dapat berkendara dengan tenang tanpa harus
                    memikirkan penurunan performa baterai.
                </p>
            </li>

            <li>
                <strong> Pilihan Tepat untuk Masa Depan</strong>
                <p>
                    Smoot Motor menghadirkan kendaraan listrik yang efisien, modern,
                    dan mendukung gaya hidup yang lebih ramah lingkungan.
                </p>
            </li>
        </ul>
    </section>

    <!-- TAUTAN LANGSUNG KE GOOGLE FORM -->
    <a href="https://docs.google.com/forms/d/e/1FAIpQLSd4SaYVOT2kQ9lxIzBE3g1ZAbSf44M-u0xKMJKkkHH91VoTaQ/viewform" target="_blank" rel="noopener noreferrer" class="box-link">
        <section class="produk unggulan-box clickable">
            <h2>Sewa Hak Milik Smartbike SM001</h2>
            <p>
                Dapatkan Sewa Hak milik Khusus Pelajar
                SMP, SMA, & MAHASISWA AKTIF
            </p>
            <span class="btn btn-outline">Registrasi</span>
        </section>
    </a>

    <a href="produk.php" class="box-link">
        <section class="produk unggulan-box clickable">
            <h2>Produk Unggulan</h2>
            <p>
                Temukan berbagai pilihan motor listrik Smoot yang sesuai
                dengan kebutuhan Anda.
            </p>
            <span class="btn btn-warning">Lihat Produk</span>
        </section>
    </a>
</main>

<?php include 'inc/footer.php'; ?>