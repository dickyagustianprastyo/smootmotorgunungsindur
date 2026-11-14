<?php
session_start();
require_once '../inc/config.php';

if (empty($_SESSION['admin'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$admin_id = (int)$_SESSION['admin'];
$user_id  = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
$pesan    = isset($_POST['pesan']) ? trim($_POST['pesan']) : '';

if ($user_id > 0 && !empty($pesan)) {
    $pesan_clean = mysqli_real_escape_string($conn, $pesan);
    
    $query = "INSERT INTO chat (user_id, admin_id, pesan, pengirim, status_baca) 
              VALUES ($user_id, $admin_id, '$pesan_clean', 'admin', 'belum')";

    if (mysqli_query($conn, $query)) {
        echo json_encode(['status' => 'success']);
        exit;
    }
}

echo json_encode(['status' => 'error']);