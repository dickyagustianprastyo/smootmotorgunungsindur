<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['admin'])) {
    header('Location: index_admin.php');
    exit;
}

$error =$_SESSION['error_admin'] ?? '';
unset($_SESSION['error_admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Smoot Motor</title>
    <link rel="stylesheet" href="assets/css/style_login.css">
</head>
<body class="login-admin-page lamp-blue">

    <!-- Efek Cahaya Latar Belakang -->
    <div class="ambient-glow"></div>

    <!-- Lampu Gantung & Tali Sakelar -->
    <div class="lamp-wrapper" id="lampControl" title="Klik / tarik tali untuk ganti warna lampu">
        <div class="lamp-wire"></div>
        <div class="lamp-shade"></div>
        <div class="lamp-bulb"></div>
        <div class="pull-cord" id="pullCord">
            <div class="cord-line"></div>
            <div class="cord-knob"></div>
        </div>
    </div>

    <main class="login-admin-container">
        <form action="proses_login_admin.php" method="POST" autocomplete="off" class="login-form">
            <h1 class="login-title">Login Admin</h1>
            <p class="login-subtitle">Smoot Motor Gunung Sindur</p>

            <?php if (!empty($error)): ?>
                <div class="alert-error">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required autofocus placeholder="Masukkan username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required placeholder="Masukkan password">
            </div>

            <button type="submit" class="btn-global btn-success btn-full">Login</button>
        </form>
    </main>

    <script>
        const body = document.body;
        const lampControl = document.getElementById('lampControl');
        const pullCord = document.getElementById('pullCord');
        const lampStatus = document.getElementById('lampStatus');

        // Urutan siklus mode lampu
        const modes = [
            { className: 'lamp-blue', label: 'Biru Muda' },
            { className: 'lamp-green', label: 'Hijau Muda' },
            { className: 'lamp-gold', label: 'Gold' },
            { className: '', label: 'OFF' }
        ];

        let currentIndex = 0;

        lampControl.addEventListener('click', () => {
            // Hapus class warna sebelumnya
            if (modes[currentIndex].className) {
                body.classList.remove(modes[currentIndex].className);
            }

            // Pindah ke mode berikutnya
            currentIndex = (currentIndex + 1) % modes.length;

            // Terapkan class warna baru
            if (modes[currentIndex].className) {
                body.classList.add(modes[currentIndex].className);
            }

            // Update teks indikator kecil
            lampStatus.textContent = modes[currentIndex].label;

            // Animasi tarikan tali
            pullCord.classList.add('pulled');
            setTimeout(() => {
                pullCord.classList.remove('pulled');
            }, 250);
        });
    </script>

</body>
</html>