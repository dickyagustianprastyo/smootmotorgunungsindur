<?php
session_start();
include '../inc/config.php';  // path ke config.php dari folder admin

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' LIMIT 1");

    if (mysqli_num_rows($result) === 1) {
        $admin = mysqli_fetch_assoc($result);
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = [
                'id' => $admin['id'],
                'username' => $admin['username']
            ];
            session_regenerate_id(true);
            header('Location: index_admin.php');
            exit;
        } else {
            echo "<script>alert('Password salah'); window.location='login_admin.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Username tidak ditemukan'); window.location='login_admin.php';</script>";
        exit;
    }
} else {
    header('Location: login_admin.php');
    exit;
}
