<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Panggil file config.php terlebih dahulu agar variabel $conn tercipta
require_once __DIR__ . '/assets/inc/config.php';

// Redirect jika user sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: keranjang.php");
    exit();
}

$title = "Login - Smoot Motor";

// 2. Pastikan variabel koneksi menggunakan $conn yang dihasilkan dari config.php
$db_connection = $conn ?? null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_input = trim($_POST['login_input'] ?? '');
    $password    = $_POST['password'] ?? '';

    if (empty($login_input) || empty($password)) {
        $error = "Harap isi Email/No. Telepon dan Password.";
    } elseif (!$db_connection) {
        $error = "Koneksi database tidak terhubung.";
    } else {
        $phone_input = $login_input;
        if (!filter_var($login_input, FILTER_VALIDATE_EMAIL)) {
            $clean_phone = preg_replace('/[^0-9]/', '', $login_input);
            if (substr($clean_phone, 0, 2) === '62') {
                $phone_input = '0' . substr($clean_phone, 2);
            } else {
                $phone_input = $clean_phone;
            }
        }

        $alt_phone = (substr($phone_input, 0, 1) === '0') ? '62' . substr($phone_input, 1) : $phone_input;

        $query = "SELECT id, nama, email, nomor_hp, password FROM users 
                  WHERE email = ? OR nomor_hp = ? OR nomor_hp = ? LIMIT 1";

        $stmt = mysqli_prepare($db_connection, $query);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sss", $login_input, $phone_input, $alt_phone);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($user = mysqli_fetch_assoc($result)) {
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id']    = $user['id'];
                    $_SESSION['user_nama']  = $user['nama'];
                    $_SESSION['user_email'] = $user['email'];

                    session_write_close();
                    header("Location: keranjang.php");
                    exit();
                } else {
                    $error = "Password yang Anda masukkan salah.";
                }
            } else {
                $error = "Email atau Nomor Telepon tidak terdaftar.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Terjadi kesalahan pada sistem database: " . mysqli_error($db_connection);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="assets/css/style_login.css">
</head>
<body>

<div class="auth-container">
    <h2 class="auth-title">Login Akun</h2>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'registered'): ?>
        <div class="alert-success">Pendaftaran berhasil! Silakan login.</div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form action="login_user.php" method="POST">
        <div class="form-group">
            <label for="login_input">Email / Nomor Telepon</label>
            <input type="text" id="login_input" name="login_input" value="<?= htmlspecialchars($_POST['login_input'] ?? ''); ?>" placeholder="Masukkan email / Nomor Telepon" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn-login btn-dark">Masuk</button>
    </form>
    
    <div class="auth-divider">
        <p>Atau masuk dengan:</p>
        <a href="google_login.php" class="btn-google">
            <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google Logo" style="width: 18px; height: 18px;">
            Lanjutkan dengan Google
        </a>
    </div>

    <div class="auth-footer-text">
        Belum punya akun? <a href="registrasi.php">Daftar sekarang</a>
    </div>
</div>

</body>
</html>