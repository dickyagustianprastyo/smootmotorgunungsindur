<?php
session_start();

// Redirect jika admin sudah login
if (isset($_SESSION['admin'])) {
    header('Location: index_admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../assets/css/style-admin.css">
</head>
<body class="login-admin-page">

    <main class="login-admin-container">
        <form action="proses_login_admin.php" method="POST" autocomplete="off" class="login-form">
            <h1 class="login-title">Login Admin</h1>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required autofocus placeholder="Masukkan username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required placeholder="Masukkan password">
            </div>

            <button type="submit" class="btn-success btn-full">Login</button>
        </form>
    </main>

</body>
</html>