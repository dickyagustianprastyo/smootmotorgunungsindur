<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'inc/config.php';

echo "<h2>1. Uji Koneksi Database</h2>";
if ($conn) {
    echo "<p style='color:green;'>✓ Koneksi Database Berhasil</p>";
} else {
    die("<p style='color:red;'>X Koneksi Gagal: " . mysqli_connect_error() . "</p>");
}

echo "<h2>2. Uji Coba Insert Pesan</h2>";
$user_id_test = isset($_SESSION['users_id']) ? (int)$_SESSION['users_id'] : 1;

$test_insert = mysqli_query($conn, "
    INSERT INTO chat (user_id, admin_id, pesan, pengirim, status_baca)
    VALUES ($user_id_test, 1, 'Pesan Uji Coba System', 'user', 'belum')
");

if ($test_insert) {
    echo "<p style='color:green;'>✓ INSERT data ke tabel 'chat' BERHASIL!</p>";
} else {
    echo "<p style='color:red;'>X INSERT GAGAL. Error SQL: " . mysqli_error($conn) . "</p>";
}

echo "<h2>3. Uji Coba Select Data Chat</h2>";
$test_select = mysqli_query($conn, "SELECT * FROM chat ORDER BY id DESC LIMIT 5");

if ($test_select) {
    echo "<p style='color:green;'>✓ SELECT data BERHASIL. Jumlah baris ditemukan: " . mysqli_num_rows($test_select) . "</p>";
    echo "<table border='1' cellpadding='8' style='border-collapse:collapse;'>
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>Admin ID</th>
                <th>Pesan</th>
                <th>Pengirim</th>
                <th>Waktu</th>
                <th>Status Baca</th>
            </tr>";
    while ($row = mysqli_fetch_assoc($test_select)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['user_id']}</td>
                <td>{$row['admin_id']}</td>
                <td>{$row['pesan']}</td>
                <td>{$row['pengirim']}</td>
                <td>{$row['waktu']}</td>
                <td>{$row['status_baca']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red;'>X SELECT GAGAL. Error SQL: " . mysqli_error($conn) . "</p>";
}