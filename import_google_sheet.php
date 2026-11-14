<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/google.php';

// Spreadsheet ID
$spreadsheetId = '1-hHJi6Sn9PRe3gSP5xD6h4e3KVji3kxkowvRE5Mrmkw';

// Nama Sheet
$range = 'Form Responses 1!A:Q';

// Ambil data
$response = $service->spreadsheets_values->get($spreadsheetId, $range);
$rows = $response->getValues();

if (empty($rows)) {
    exit("Tidak ada data.");
}

// Hapus header
array_shift($rows);

foreach ($rows as $row) {

    $tanggal = trim($row[0] ?? '');
    $email = $conn->real_escape_string($row[1] ?? '');
    $tanggal_pengajuan = trim($row[2] ?? '');

    $kode_salesman = $conn->real_escape_string($row[3] ?? '');
    $nama_salesman = $conn->real_escape_string($row[4] ?? '');
    $nama_user = $conn->real_escape_string($row[5] ?? '');
    $no_whatsapp = $conn->real_escape_string($row[6] ?? '');
    $nama_sekolah = $conn->real_escape_string($row[7] ?? '');
    $alamat = $conn->real_escape_string($row[8] ?? '');
    $status_pelajar = $conn->real_escape_string($row[9] ?? '');
    $tahun_ajaran = $conn->real_escape_string($row[10] ?? '');
    $nik_nim = $conn->real_escape_string($row[11] ?? '');
    $nama_ibu_kandung = $conn->real_escape_string($row[12] ?? '');
    $tipe_unit_rto = $conn->real_escape_string($row[13] ?? '');
    $warna_unit = $conn->real_escape_string($row[14] ?? '');
    $upload_foto_selfie = $conn->real_escape_string($row[15] ?? '');
    $upload_kartu_pelajar = $conn->real_escape_string($row[16] ?? '');

    // ==========================
    // Timestamp
    // ==========================

    $dt = DateTime::createFromFormat('d/m/Y H:i:s', $tanggal);

    if(!$dt){
        $dt = DateTime::createFromFormat('d/m/Y H:i', $tanggal);
    }

    if($dt){
        $tanggal = $dt->format('Y-m-d H:i:s');
    }else{
        $tanggal = date('Y-m-d H:i:s');
    }

    // ==========================
    // Tanggal Pengajuan
    // ==========================

    if($tanggal_pengajuan!=''){

        $dt = DateTime::createFromFormat('d/m/Y',$tanggal_pengajuan);

        if($dt){
            $tanggal_pengajuan = $dt->format('Y-m-d');
        }else{
            $tanggal_pengajuan = NULL;
        }

    }else{

        $tanggal_pengajuan = NULL;

    }

    // Cek data agar tidak dobel
    $cek = mysqli_query($conn,"
        SELECT id
        FROM smartbike_pendaftaran
        WHERE email='$email'
        AND no_whatsapp='$no_whatsapp'
    ");

    if(mysqli_num_rows($cek)==0){

        $sql = "
        INSERT INTO smartbike_pendaftaran
        (
            tanggal,
            email,
            tanggal_pengajuan,
            kode_salesman,
            nama_salesman,
            nama_user,
            no_whatsapp,
            nama_sekolah,
            alamat,
            status_pelajar,
            tahun_ajaran,
            nik_nim,
            nama_ibu_kandung,
            tipe_unit_rto,
            warna_unit,
            upload_foto_selfie,
            upload_kartu_pelajar,
            status
        )
        VALUES
        (
            '$tanggal',
            '$email',
            '$tanggal_pengajuan',
            '$kode_salesman',
            '$nama_salesman',
            '$nama_user',
            '$no_whatsapp',
            '$nama_sekolah',
            '$alamat',
            '$status_pelajar',
            '$tahun_ajaran',
            '$nik_nim',
            '$nama_ibu_kandung',
            '$tipe_unit_rto',
            '$warna_unit',
            '$upload_foto_selfie',
            '$upload_kartu_pelajar',
            'Pending'
        )";

        if(!mysqli_query($conn,$sql)){
            die(mysqli_error($conn));
        }

    }

}

echo "<h2>✅ Sinkronisasi Google Sheets Berhasil</h2>";