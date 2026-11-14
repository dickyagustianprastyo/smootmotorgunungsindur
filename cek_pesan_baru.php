<?php
session_start();
include 'inc/config.php';

if (!isset($_SESSION['users_id'])) exit;
$user_id = (int) $_SESSION['users_id'];

$q = mysqli_query($conn,"
    SELECT COUNT(*) as total 
    FROM chat 
    WHERE user_id=$user_id 
    AND pengirim='admin' 
    AND status_baca='belum'
");

$data = mysqli_fetch_assoc($q);
echo $data['total'];