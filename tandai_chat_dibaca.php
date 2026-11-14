<?php
session_start();
include 'inc/config.php';

if (!isset($_SESSION['users_id'])) exit;
$user_id = (int)$_SESSION['users_id'];

mysqli_query($conn, "
    UPDATE chat SET status_baca='dibaca'
    WHERE user_id=$user_id
    AND pengirim='admin'
    AND status_baca='belum'
");
