<?php
session_start();
require_once '../inc/config.php';

/* ================= 1. AUTHENTICATION ADMIN ================= */
if (empty($_SESSION['admin'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');

$user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;

if ($user_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'User ID tidak valid.']);
    exit;
}

/* ================= 2. AMBIL KATALOG PRODUK REALTIME ================= */
$query_produk = mysqli_query($conn, "
    SELECT p.nama_barang, p.harga, p.deskripsi, GROUP_CONCAT(CONCAT(pw.warna, ' (stok: ', pw.stok, ')') SEPARATOR ', ') AS varian
    FROM produk p
    LEFT JOIN produk_warna pw ON p.id = pw.produk_id
    GROUP BY p.id
");

$katalog_text = "";
if ($query_produk && mysqli_num_rows($query_produk) > 0) {
    while ($p = mysqli_fetch_assoc($query_produk)) {
        $harga_fmt = number_format($p['harga'] ?? 0, 0, ',', '.');
        $katalog_text .= "- {$p['nama_barang']} (Rp{$harga_fmt}) | Varian: {$p['varian']} | Deskripsi: {$p['deskripsi']}\n";
    }
} else {
    $katalog_text = "- Smoot Tempur (Rp18.500.000) & Smoot Zuzu (Rp19.900.000)\n";
}

/* ================= 3. AMBIL SELURUH RIWAYAT CHAT USER ================= */
$q_chat = mysqli_query($conn, "
    SELECT pengirim, pesan 
    FROM chat 
    WHERE user_id = $user_id 
    ORDER BY id ASC
");

$chat_history = [];
$pesan_terakhir_user = "";

while ($row = mysqli_fetch_assoc($q_chat)) {
    $sender = ($row['pengirim'] === 'admin') ? 'Admin' : 'Pelanggan';
    $chat_history[] = "{$sender}: {$row['pesan']}";
    if ($row['pengirim'] === 'user') {
        $pesan_terakhir_user = trim($row['pesan']);
    }
}

$context_chat = implode("\n", $chat_history);

/* ================= 4. GEMINI API KEY ================= */
$api_key = "YOUR_GEMINI_API_KEY"; // Pastikan diisi dengan Gemini API Key Anda dari Google AI Studio

/* FALLBACK MESIN PINTAR (JIKA API KEY BELUM DIPASANG) */
if ($api_key === "YOUR_GEMINI_API_KEY" || empty($api_key)) {
    $q_lower = strtolower($pesan_terakhir_user);
    $reply = "Terima kasih telah menghubungi Smoot Motor Gunung Sindur. Ada hal spesifik mengenai unit motor listrik yang bisa kami bantu?";

    if (preg_match('/(harga|berapa|biaya|katalog|pricelist)/i', $q_lower)) {
        $reply = "Untuk unit Smoot Motor saat ini tersedia Smoot Tempur dan Smoot Zuzu mulai dari Rp18 jutaan. Ingin kami perlihatkan detail angsuran atau spesifikasinya?";
    } elseif (preg_match('/(stok|warna|ready|tipe)/i', $q_lower)) {
        $reply = "Varian warna dan unit Smoot Motor di showroom Gunung Sindur saat ini ready. Warna apa yang sedang Anda cari?";
    } elseif (preg_match('/(lokasi|alamat|dimana|posisi|showroom)/i', $q_lower)) {
        $reply = "Showroom kami berlokasi di Gunung Sindur. Anda juga dapat langsung melakukan pemesanan unit melalui katalog di website ini.";
    } elseif (preg_match('/(baterai|swap|cas|charger|garansi)/i', $q_lower)) {
        $reply = "Smoot Motor menggunakan teknologi tukar baterai SWAP.id (tanpa cas berjam-jam, cukup 9 detik) dan dilengkapi Garansi Baterai Seumur Hidup!";
    } elseif (preg_match('/(syarat|kredit|cicilan|subsidi)/i', $q_lower)) {
        $reply = "Untuk pengajuan subsidi dan cicilan kredit, Anda hanya perlu menyiapkan KTP & KK. Kami bisa bantu proses pengajuannya hari ini.";
    }

    echo json_encode(['status' => 'success', 'reply' => $reply]);
    exit;
}

/* ================= 5. SYSTEM PROMPT UNTUK BALASAN AI SEPENUHNYA ================= */
$system_instruction = "Kamu adalah Customer Service Admin Showroom 'Smoot Motor Gunung Sindur'.
Tugasmu: Menjawab pesan pelanggan secara Cerdas, Responsif, dan Fleksibel berdasarkan riwayat percakapan.

DATA KATALOG REALTIME DARI DATABASE:
{$katalog_text}

ATURAN BALASAN AI:
1. Pahami alur percakapan dari awal hingga pesan terakhir pelanggan.
2. Jawab LANGSUNG pertanyaan atau keluhan pelanggan tanpa mengulang kalimat pembuka generik (seperti 'Halo ada yang bisa dibantu').
3. Gunakan gaya bahasa yang sopan, ramah, persuasif, dan profesional (1-3 kalimat).
4. Jika pertanyaannya teknis/mengenai produk, gunakan data dari katalog di atas.";

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $api_key;

$data = [
    "system_instruction" => [
        "parts" => [
            ["text" => $system_instruction]
        ]
    ],
    "contents" => [
        [
            "parts" => [
                ["text" => "Riwayat Percakapan Lengkap:\n" . $context_chat . "\n\nBerikan balasan Admin terbaik selanjutnya:"]
            ]
        ]
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
    $ai_text = trim($result['candidates'][0]['content']['parts'][0]['text']);
    echo json_encode(['status' => 'success', 'reply' => $ai_text]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal memproses respon dari AI.']);
}