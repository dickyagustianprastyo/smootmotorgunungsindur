<?php
$title = "Registrasi - Smoot Motor";
require_once 'assets/inc/header.php';

// Redirect jika user sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: keranjang.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $nomor_hp  = trim($_POST['nomor_hp'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm_p = $_POST['confirm_password'] ?? '';

    // Validasi Input
    if (empty($nama) || empty($email) || empty($nomor_hp) || empty($password)) {
        $error = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif ($password !== $confirm_p) {
        $error = "Konfirmasi password tidak cocok.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal terdiri dari 6 karakter.";
    } else {
        // Cek apakah email sudah terdaftar
        $check_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($check_stmt, "s", $email);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = "Email sudah digunakan oleh akun lain.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $created_at      = date('Y-m-d H:i:s');

            // Insert user baru ke database
            $insert_stmt = mysqli_prepare($conn, "INSERT INTO users (nama, email, password, nomor_hp, created_at) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($insert_stmt, "sssss", $nama, $email, $hashed_password, $nomor_hp, $created_at);

            if (mysqli_stmt_execute($insert_stmt)) {
                mysqli_stmt_close($insert_stmt);
                header("Location: login_user.php?status=registered");
                exit();
            } else {
                $error = "Gagal mendaftarkan akun. Silakan coba lagi.";
            }
        }
        mysqli_stmt_close($check_stmt);
    }
}
?>

<!-- Link CSS Auth Terpisah -->
<link rel="stylesheet" href="assets/css/style_login.css">

<div class="auth-container">
    <h2 class="auth-title">Registrasi Akun</h2>

    <?php if (!empty($error)): ?>
        <div class="alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form action="registrasi.php" method="POST">
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($_POST['nama'] ?? ''); ?>" required autofocus>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="nomor_hp">Nomor HP / WhatsApp</label>
            <input type="tel" id="nomor_hp" name="nomor_hp" value="<?= htmlspecialchars($_POST['nomor_hp'] ?? ''); ?>" placeholder="08xxxxxxxxxx" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="6" required>
        </div>

        <div class="form-group">
            <label for="confirm_password">Konfirmasi Password</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="6" required>
        </div>

        <button type="submit" class="btn-submit">Daftar</button>
    </form>

    <div class="auth-footer-text">
        Sudah punya akun? <a href="login_user.php">Masuk di sini</a>
    </div>
</div>

<?php require_once 'assets/inc/footer.php'; ?>