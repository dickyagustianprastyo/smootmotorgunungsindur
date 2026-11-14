<?php
// Mencegah output warning/error HTML merusak response JSON
ob_start();
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');

// Tangkap request JSON dari frontend
$input = json_decode(file_get_contents('php://input'), true);
$userMessage = $input['message'] ?? '';

if (empty($userMessage)) {
    ob_end_clean();
    echo json_encode(['reply' => 'Maaf, pesan tidak boleh kosong.']);
    exit;
}

// Load file konfigurasi database
if (file_exists('inc/config.php')) {
    include_once 'inc/config.php';
}

// Bersihkan buffer output
ob_end_clean();

// 1. Ambil Data Produk & Stok Warna langsung dari Database SMOOT_MOTOR
$contextData = "BERIKUT ADALAH DATA RESMI DATABASE SHOWROOM SMOOT MOTOR GUNUNG SINDUR:\n";

$dbConnection = isset($conn) ? $conn : (isset($koneksi) ? $koneksi : null);

if ($dbConnection) {
    // Query disesuaikan persis dengan struktur tabel produk & produk_warna
    $querySql = "SELECT p.id, p.nama_barang, p.harga, p.jenis, p.deskripsi, 
                 GROUP_CONCAT(CONCAT(pw.warna, ' (Stok: ', pw.stok, ')') SEPARATOR ', ') AS varian_warna
                 FROM produk p 
                 LEFT JOIN produk_warna pw ON p.id = pw.produk_id 
                 GROUP BY p.id";
    
    $query = mysqli_query($dbConnection, $querySql);

    if ($query && mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            $hargaFormatted = "Rp " . number_format($row['harga'], 0, ',', '.');
            $warnaInfo = !empty($row['varian_warna']) ? $row['varian_warna'] : 'Tersedia';
            
            $contextData .= "- Produk: " . $row['nama_barang'] . "\n";
            $contextData .= "  Harga: " . $hargaFormatted . "\n";
            $contextData .= "  Kategori: " . $row['jenis'] . "\n";
            $contextData .= "  Varian Warna & Stok: " . $warnaInfo . "\n";
            $contextData .= "  Deskripsi/Spesifikasi: " . str_replace("\r\n", " ", $row['deskripsi']) . "\n\n";
        }
    } else {
        $contextData .= "(Data produk tidak ditemukan di database)\n";
    }
} else {
    $contextData .= "(Koneksi database belum terhubung)\n";
}

// 2. System Prompt & Rules untuk Mistral AI
$systemPrompt = "Kamu adalah Customer Service AI resmi Smoot Motor Gunung Sindur.\n\n"
    . "TUGAS UTAMA:\n"
    . "Jawab pertanyaan pengguna secara akurat, ramah, dan profesional HANYA berdasarkan DATA RESMI DATABASE di bawah ini.\n\n"
    . "PERATURAN KETAT:\n"
    . "1. JANGAN PERNAH mengarang harga, stok, varian warna, spesifikasi, atau promo yang tidak tercantum dalam Data Resmi Database.\n"
    . "2. Jika pertanyaan pengguna TIDAK ADA pada data di bawah, katakan dengan sopan: 'Maaf, informasi mengenai hal tersebut tidak tersedia dalam sistem kami. Silakan hubungi tim CS kami langsung.'\n"
    . "3. Berikan jawaban yang rapi, ramah, dan mudah dibaca.\n"
    . "4. Di akhir setiap jawaban (terutama saat memberikan informasi produk/pemesanan), sertakan kalimat penutup resmi berikut:\n\n"
    . "Ingin pemesanan atau informasi lebih lanjut? Hubungi tim Customer Service Smoot Motor Gunung Sindur! 🚀\n"
    . "📍 **Lokasi Showroom** **SMOOT MOTOR GUNUNG SINDUR** Ruko Blossom Park Residance, Cibinong, Gunung Sindur, Kab. Bogor\n"
    . "📞 **Nomor Customer Servis / WhatsApp** 0856-1912-581\n\n"
    . $contextData;

// 3. Konfigurasi Mistral API
$apiKey = '7s1Xw8tYkaXTPJN8rZdlwnAYDxHKbMGB'; 
$url = 'https://api.mistral.ai/v1/chat/completions';

$payload = [
    'model' => 'open-mistral-7b',
    'messages' => [
        ['role' => 'system', 'content' => $systemPrompt],
        ['role' => 'user', 'content' => $userMessage]
    ],
    'temperature' => 0.1
];

// 4. Eksekusi cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    'Authorization: Bearer ' . $apiKey
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
$curlError = curl_error($ch);
curl_close($ch);

if ($curlError) {
    echo json_encode(['reply' => 'Koneksi cURL Error: ' . $curlError]);
    exit;
}

$responseData = json_decode($response, true);

// 5. Output Response
if (isset($responseData['choices'][0]['message']['content'])) {
    $aiReply = $responseData['choices'][0]['message']['content'];
} elseif (isset($responseData['message'])) {
    $aiReply = 'Mistral API Error: ' . $responseData['message'];
} else {
    $aiReply = 'Maaf, terjadi masalah pada respons layanan AI.';
}

echo json_encode(['reply' => $aiReply]);