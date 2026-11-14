<?php
// api_sync.php - Menerima kiriman data dari Google Apps Script
require_once "inc/config.php";

// Terima data JSON dari Google Apps Script
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if ($data) {
    // Ambil data yang dikirim dari Google Sheet
    $tanggal_pengajuan = mysqli_real_escape_string($conn, $data['tanggal'] ?? date('Y-m-d'));
    $email             = mysqli_real_escape_string($conn, $data['email'] ?? '');
    $nama_user         = mysqli_real_escape_string($conn, $data['nama_user'] ?? '');
    $no_whatsapp       = mysqli_real_escape_string($conn, $data['no_whatsapp'] ?? '');
    $nama_sekolah      = mysqli_real_escape_string($conn, $data['nama_sekolah'] ?? '');
    $nama_salesman     = mysqli_real_escape_string($conn, $data['nama_salesman'] ?? '');
    $nik_nim           = mysqli_real_escape_string($conn, $data['nik_nim'] ?? '');
    $alamat            = mysqli_real_escape_string($conn, $data['alamat'] ?? '');
    
    $status_default   = 'Verifikasi';
    $tanggal_sekarang = date('Y-m-d H:i:s');

    // Query simpan ke database
    $query = "INSERT INTO smartbike_pendaftaran 
        (tanggal, email, tanggal_pengajuan, nama_salesman, nama_user, no_whatsapp, nama_sekolah, alamat, nik_nim, status) 
        VALUES 
        ('$tanggal_sekarang', '$email', '$tanggal_pengajuan', '$nama_salesman', '$nama_user', '$no_whatsapp', '$nama_sekolah', '$alamat', '$nik_nim', '$status_default')";

    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success", "message" => "Data berhasil dimasukkan"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak valid"]);
}