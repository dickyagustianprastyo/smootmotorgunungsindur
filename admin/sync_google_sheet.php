<?php
// admin/sync_google_sheet.php
require_once "../inc/config.php";

header("Content-Type: application/json");

$inputRaw = file_get_contents("php://input");
$data = json_decode($inputRaw, true);

if (!$data) {
    echo json_encode(["status" => "error", "message" => "Data kosong"]);
    exit;
}

$email               = mysqli_real_escape_string($conn, $data['email'] ?? '');
$tanggal_pengajuan   = mysqli_real_escape_string($conn, $data['tanggal_pengajuan'] ?? date('Y-m-d'));
$kode_salesman       = mysqli_real_escape_string($conn, $data['kode_salesman'] ?? '');
$nama_salesman       = mysqli_real_escape_string($conn, $data['nama_salesman'] ?? '');
$nama_user           = mysqli_real_escape_string($conn, $data['nama_user'] ?? '');
$no_whatsapp         = mysqli_real_escape_string($conn, $data['no_whatsapp'] ?? '');
$nama_sekolah        = mysqli_real_escape_string($conn, $data['nama_sekolah'] ?? '');
$alamat              = mysqli_real_escape_string($conn, $data['alamat'] ?? '');
$status_pelajar      = mysqli_real_escape_string($conn, $data['status_pelajar'] ?? '');
$tahun_ajaran        = mysqli_real_escape_string($conn, $data['tahun_ajaran'] ?? '');
$nik_nim             = mysqli_real_escape_string($conn, $data['nik_nim'] ?? '');
$nama_ibu_kandung    = mysqli_real_escape_string($conn, $data['nama_ibu_kandung'] ?? '');
$tipe_unit_rto       = mysqli_real_escape_string($conn, $data['tipe_unit_rto'] ?? '');
$warna_unit          = mysqli_real_escape_string($conn, $data['warna_unit'] ?? '');
$upload_foto_selfie  = mysqli_real_escape_string($conn, $data['upload_foto_selfie'] ?? '');
$upload_kartu_pelajar= mysqli_real_escape_string($conn, $data['upload_kartu_pelajar'] ?? '');

// Ambil status dari Google Sheet, jika kosong default ke 'Verifikasi'
$status              = mysqli_real_escape_string($conn, $data['status'] ?? 'Verifikasi');
if (empty($status)) {
    $status = 'Verifikasi';
}

// Cek apakah data sudah pernah dimasukkan sebelumnya
$check = mysqli_query($conn, "SELECT id FROM smartbike_pendaftaran WHERE email='$email' AND nik_nim='$nik_nim'");

if (mysqli_num_rows($check) > 0) {
    $query = "UPDATE smartbike_pendaftaran SET 
                kode_salesman='$kode_salesman',
                nama_salesman='$nama_salesman',
                nama_user='$nama_user',
                no_whatsapp='$no_whatsapp',
                nama_sekolah='$nama_sekolah',
                alamat='$alamat',
                status_pelajar='$status_pelajar',
                tahun_ajaran='$tahun_ajaran',
                nama_ibu_kandung='$nama_ibu_kandung',
                tipe_unit_rto='$tipe_unit_rto',
                warna_unit='$warna_unit',
                upload_foto_selfie='$upload_foto_selfie',
                upload_kartu_pelajar='$upload_kartu_pelajar',
                status='$status'
              WHERE email='$email' AND nik_nim='$nik_nim'";
} else {
    $query = "INSERT INTO smartbike_pendaftaran 
              (tanggal, tanggal_pengajuan, email, kode_salesman, nama_salesman, nama_user, no_whatsapp, nama_sekolah, alamat, status_pelajar, tahun_ajaran, nik_nim, nama_ibu_kandung, tipe_unit_rto, warna_unit, upload_foto_selfie, upload_kartu_pelajar, status) 
              VALUES 
              (NOW(), '$tanggal_pengajuan', '$email', '$kode_salesman', '$nama_salesman', '$nama_user', '$no_whatsapp', '$nama_sekolah', '$alamat', '$status_pelajar', '$tahun_ajaran', '$nik_nim', '$nama_ibu_kandung', '$tipe_unit_rto', '$warna_unit', '$upload_foto_selfie', '$upload_kartu_pelajar', '$status')";
}

if (mysqli_query($conn, $query)) {
    echo json_encode(["status" => "success", "message" => "Sinkronisasi berhasil"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>