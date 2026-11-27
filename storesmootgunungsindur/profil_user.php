<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi halaman: Wajib login
if (!isset($_SESSION['user_id'])) {
    header("Location: login_user.php");
    exit();
}

$title = "Profil Saya - Smoot Motor";
require_once __DIR__ . '/assets/inc/header.php';

// Deteksi koneksi database
$db_connection = $conn ?? $koneksi ?? $db ?? null;
$user_id       = (int) $_SESSION['user_id'];
$success_msg   = '';
$error_msg     = '';
$user_data     = [];

if (!$db_connection) {
    $error_msg = "Koneksi database bermasalah.";
} else {
    // 1. PROSES FORM (POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        // A. Proses Update Profil & Alamat Utama
        if ($action === 'update_profile') {
            $nama     = trim($_POST['nama'] ?? '');
            $nomor_hp = trim($_POST['nomor_hp'] ?? '');
            $alamat   = trim($_POST['alamat'] ?? '');

            if (empty($nama) || empty($nomor_hp)) {
                $error_msg = "Nama dan Nomor HP tidak boleh kosong.";
            } else {
                $stmt = mysqli_prepare($db_connection, "UPDATE users SET nama = ?, nomor_hp = ?, alamat = ? WHERE id = ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "sssi", $nama, $nomor_hp, $alamat, $user_id);
                    if (mysqli_stmt_execute($stmt)) {
                        $_SESSION['user_nama'] = $nama;
                        $success_msg           = "Profil dan alamat pengiriman berhasil disimpan!";
                    } else {
                        $error_msg = "Gagal memperbarui profil.";
                    }
                    mysqli_stmt_close($stmt);
                }
            }
        }

        // B. Proses Ubah Password
        if ($action === 'change_password') {
            $pass_lama = $_POST['pass_lama'] ?? '';
            $pass_baru = $_POST['pass_baru'] ?? '';

            if (empty($pass_lama) || empty($pass_baru)) {
                $error_msg = "Semua field password harus diisi.";
            } elseif (strlen($pass_baru) < 6) {
                $error_msg = "Password baru minimal 6 karakter.";
            } else {
                $stmt = mysqli_prepare($db_connection, "SELECT password FROM users WHERE id = ? LIMIT 1");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "i", $user_id);
                    mysqli_stmt_execute($stmt);
                    $res = mysqli_stmt_get_result($stmt);
                    $u   = mysqli_fetch_assoc($res);
                    mysqli_stmt_close($stmt);

                    if ($u && password_verify($pass_lama, $u['password'])) {
                        $hash_baru = password_hash($pass_baru, PASSWORD_BCRYPT);
                        $stmt_up   = mysqli_prepare($db_connection, "UPDATE users SET password = ? WHERE id = ?");
                        if ($stmt_up) {
                            mysqli_stmt_bind_param($stmt_up, "si", $hash_baru, $user_id);
                            if (mysqli_stmt_execute($stmt_up)) {
                                $success_msg = "Password berhasil diubah!";
                            } else {
                                $error_msg = "Gagal mengubah password.";
                            }
                            mysqli_stmt_close($stmt_up);
                        }
                    } else {
                        $error_msg = "Password lama Anda salah.";
                    }
                }
            }
        }
    }

    // 2. AMBIL DATA USER TERBARU (Termasuk kolom alamat)
    $stmt = mysqli_prepare($db_connection, "SELECT id, nama, email, nomor_hp, alamat FROM users WHERE id = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $res       = mysqli_stmt_get_result($stmt);
        $user_data = mysqli_fetch_assoc($res) ?? [];
        mysqli_stmt_close($stmt);
    }
}
?>

<link rel="stylesheet" href="assets/css/style_store.css">

<div class="container profile-wrapper">
    <h2><i class="fas fa-user"></i> Profil Saya</h2>

    <?php if (!empty($success_msg)): ?>
        <div class="alert-box alert-success-custom">
            <?= htmlspecialchars($success_msg); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error_msg)): ?>
        <div class="alert-box alert-danger-custom">
            <?= htmlspecialchars($error_msg); ?>
        </div>
    <?php endif; ?>

    <div class="profile-container">
        <!-- Sidebar Kiri: Info Ringkas Akun -->
        <aside class="profile-sidebar">
            <div class="profile-card">
                <i class="fas fa-user-circle profile-avatar"></i>
                <h4><?= htmlspecialchars($user_data['nama'] ?? 'Pengguna'); ?></h4>
                <p class="profile-email"><?= htmlspecialchars($user_data['email'] ?? '-'); ?></p>
                <hr class="profile-divider">

                <a href="keranjang.php" class="btn-global btn-dark profile-sidebar-btn">
                    <i class="fas fa-shopping-cart"></i> Lihat Keranjang
                </a>
                <a href="riwayat_pesanan.php" class="btn-global btn-dark profile-sidebar-btn">
                    <i class="fas fa-history"></i> Riwayat Pesanan
                </a>
                <a href="logout.php" class="btn-global btn-danger profile-sidebar-btn">
                    <i class="fas fa-sign-out-alt"></i> Keluar / Logout
                </a>
            </div>
        </aside>

        <!-- Kolom Kanan: Form Edit Profil & Ganti Password -->
        <main class="profile-content">
            <!-- Form Edit Data Diri -->
            <div class="profile-card">
                <h3><i class="fas fa-user-edit"></i> Edit Data Pribadi</h3>
                <form action="profil_user.php" method="POST">
                    <input type="hidden" name="action" value="update_profile">

                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($user_data['nama'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email (Tidak dapat diubah)</label>
                        <input type="email" id="email" value="<?= htmlspecialchars($user_data['email'] ?? ''); ?>" disabled class="input-disabled">
                    </div>

                    <div class="form-group">
                        <label for="nomor_hp">Nomor Telepon / WhatsApp</label>
                        <input type="tel" id="nomor_hp" name="nomor_hp" value="<?= htmlspecialchars($user_data['nomor_hp'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat Pengiriman Utama</label>
                        <textarea id="alamat" name="alamat" rows="3" class="textarea-profile" placeholder="Masukkan alamat lengkap beserta patokan..."><?= htmlspecialchars($user_data['alamat'] ?? ''); ?></textarea>
                    </div>

                    <button type="submit" class="btn-submit btn-fit">Simpan Perubahan</button>
                </form>
            </div>

            <!-- Form Ubah Password -->
            <div class="profile-card">
                <h3><i class="fas fa-key"></i> Ubah Kata Sandi</h3>
                <form action="profil_user.php" method="POST">
                    <input type="hidden" name="action" value="change_password">

                    <div class="form-group">
                        <label for="pass_lama">Password Saat Ini</label>
                        <input type="password" id="pass_lama" name="pass_lama" required>
                    </div>

                    <div class="form-group">
                        <label for="pass_baru">Password Baru</label>
                        <input type="password" id="pass_baru" name="pass_baru" minlength="6" required>
                    </div>

                    <button type="submit" class="btn-submit btn-fit btn-secondary-dark">Ganti Password</button>
                </form>
            </div>
        </main>
    </div>
</div>

<?php require_once __DIR__ . '/assets/inc/footer.php'; ?>