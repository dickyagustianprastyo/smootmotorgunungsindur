<?php
session_start();
require_once '../inc/config.php'; // Sesuaikan path file koneksi database Anda

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login_admin.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['error_admin'] = 'Username dan password wajib diisi.';
    header('Location: login_admin.php');
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT id, username, password FROM admin WHERE username = ? LIMIT 1");

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = [
            'id'       => $admin['id'],
            'username' => $admin['username']
        ];
        header('Location: index_admin.php');
        exit;
    }
}

$_SESSION['error_admin'] = 'Username atau password salah.';
header('Location: login_admin.php');
exit;