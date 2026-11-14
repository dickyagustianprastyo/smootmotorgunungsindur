<?php
session_start();
// Menggunakan '../' karena file ada di dalam folder admin
require_once '../inc/config.php';

if (empty($_SESSION['admin'])) {
    http_response_code(403);
    exit('Unauthorized');
}

$user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

if ($user_id <= 0) {
    echo '<div style="text-align: center; color: #94a3b8; padding: 20px;">User tidak valid.</div>';
    exit;
}

// Tandai pesan dari user ini sebagai sudah dibaca oleh admin
mysqli_query($conn, "UPDATE chat SET status_baca = 'dibaca' WHERE user_id = $user_id AND pengirim = 'user'");

// Ambil riwayat percakapan berdasarkan user_id
$q = mysqli_query($conn, "SELECT * FROM chat WHERE user_id = $user_id ORDER BY waktu ASC");

if (!$q || mysqli_num_rows($q) === 0) {
    echo '<div style="text-align: center; color: #94a3b8; padding: 20px;">Belum ada pesan dari pengguna ini.</div>';
    exit;
}

while ($c = mysqli_fetch_assoc($q)) {
    $isAdmin = ($c['pengirim'] === 'admin');
    $time    = date('H:i', strtotime($c['waktu']));
    
    // Styling bubble chat
    $align = $isAdmin ? 'right' : 'left';
    $bg    = $isAdmin ? '#2563eb' : '#e2e8f0';
    $color = $isAdmin ? '#ffffff' : '#0f172a';
    $label = $isAdmin ? 'Admin / AI' : 'Pelanggan';

    echo '<div style="text-align: ' . $align . '; margin-bottom: 12px;">';
    echo '  <span style="font-size: 11px; color: #64748b; display: block; margin-bottom: 2px;">' . $label . '</span>';
    echo '  <div style="display: inline-block; padding: 10px 14px; background: ' . $bg . '; color: ' . $color . '; border-radius: 10px; max-width: 70%; word-wrap: break-word; text-align: left; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">';
    echo '      <div>' . nl2br(htmlspecialchars($c['pesan'])) . '</div>';
    echo '      <div style="font-size: 10px; opacity: 0.8; text-align: right; margin-top: 4px;">' . $time . '</div>';
    echo '  </div>';
    echo '</div>';
}