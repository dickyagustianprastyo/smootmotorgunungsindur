<?php
// inc/ai_helper.php
// Helper AI CS Smoot Motor Gunung Sindur

function triggerAIReply($conn, $user_id) {
    $user_id = (int)$user_id;

    // 1. Ambil pesan TERAKHIR dari user
    $q_last = mysqli_query($conn, "
        SELECT pesan FROM chat 
        WHERE user_id = $user_id AND pengirim = 'user' 
        ORDER BY id DESC LIMIT 1
    ");

    if (!$q_last || mysqli_num_rows($q_last) === 0) {
        return false;
    }

    $row = mysqli_fetch_assoc($q_last);
    $pesan_user = strtolower(trim($row['pesan']));

    // 2. Generate Balasan AI
    $jawaban_ai = generateAIResponse($conn, $pesan_user);

    if (empty($jawaban_ai)) {
        $jawaban_ai = "Terima kasih telah menghubungi Smoot Motor Gunung Sindur. Pesan Anda telah kami catat, tim kami akan segera membalas pertanyaan Anda.";
    }

    // 3. Simpan balasan AI ke database
    $jawaban_clean = mysqli_real_escape_string($conn, $jawaban_ai);
    $query = "INSERT INTO chat (user_id, admin_id, pesan, pengirim, status_baca) 
              VALUES ($user_id, 1, '$jawaban_clean', 'admin', 'belum')";

    return mysqli_query($conn, $query);
}

function generateAIResponse($conn, $pesan) {
    
    // 1. KATALOG / PRODUK BERGAMBAR
    if (strpos($pesan, 'katalog') !== false || strpos($pesan, 'produk') !== false || strpos($pesan, 'tipe') !== false || strpos($pesan, 'unit') !== false) {
        
        $q_produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id ASC");

        if (!$q_produk) {
            return "Maaf, terjadi kendala saat mengambil katalog produk.";
        }

        if (mysqli_num_rows($q_produk) > 0) {
            $text = "<p class='ai-intro'>Berikut katalog unit Smoot Motor yang tersedia di Showroom Gunung Sindur:</p>";
            $text .= "<div class='katalog-container'>";

            while ($p = mysqli_fetch_assoc($q_produk)) {
                $nama  = isset($p['nama_produk']) ? $p['nama_produk'] : (isset($p['nama']) ? $p['nama'] : 'Unit Smoot');
                $harga_val = isset($p['harga']) ? $p['harga'] : (isset($p['harga_produk']) ? $p['harga_produk'] : 0);
                $harga = "Rp " . number_format($harga_val, 0, ',', '.');
                $desk  = !empty($p['deskripsi']) ? $p['deskripsi'] : 'Motor listrik irit, canggih, dan bebas ribet nge-cas.';
                
                $foto_file = !empty($p['foto']) ? $p['foto'] : 'default.jpg';
                $url_foto  = "assets/img/produk/" . $foto_file;

                $text .= "<div class='katalog-card'>";
                $text .= "   <div class='katalog-img-wrapper'>";
                $text .= "       <img src='{$url_foto}' alt='{$nama}' class='katalog-img' onerror=\"this.src='assets/img/produk/default.jpg'\">";
                $text .= "   </div>";
                $text .= "   <div class='katalog-content'>";
                $text .= "       <h4 class='katalog-title'>{$nama}</h4>";
                $text .= "       <div class='katalog-price'>{$harga}</div>";
                $text .= "       <p class='katalog-desc'>{$desk}</p>";
                $text .= "   </div>";
                $text .= "</div>";
            }

            $text .= "</div>";
            $text .= "<p class='ai-outro'>Silakan tanyakan spesifikasi unit, keunggulan baterai SWOP, atau simulasi kredit untuk motor pilihan Anda!</p>";
            return $text;
        } else {
            return "Saat ini katalog produk belum tersedia di sistem kami.";
        }
    }

    // 2. DAFTAR HARGA OTR
    elseif (strpos($pesan, 'harga') !== false || strpos($pesan, 'berapa') !== false) {
        $q_produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id ASC");

        if (!$q_produk) {
            return "Maaf, kendala sistem database saat mengambil data harga.";
        }
        
        if (mysqli_num_rows($q_produk) > 0) {
            $text = "<b>Daftar Harga OTR Unit Smoot Motor Gunung Sindur:</b><br><br>";
            while ($p = mysqli_fetch_assoc($q_produk)) {
                $nama  = isset($p['nama_produk']) ? $p['nama_produk'] : (isset($p['nama']) ? $p['nama'] : 'Unit Smoot');
                $harga_val = isset($p['harga']) ? $p['harga'] : (isset($p['harga_produk']) ? $p['harga_produk'] : 0);
                $harga = "Rp " . number_format($harga_val, 0, ',', '.');
                
                $text .= "• <b>{$nama}</b>: {$harga}<br>";
            }
            $text .= "<br><i>*Tersedia juga program subsidi pemerintah & pilihan simulasi cicilan kredit menarik!</i>";
            return $text;
        } else {
            return "Daftar harga saat ini belum tersedia di sistem.";
        }
    } 

    // 3. INFORMASI BATERAI & TUKAR SWOP
    elseif (strpos($pesan, 'baterai') !== false || strpos($pesan, 'swop') !== false || strpos($pesan, 'cas') !== false || strpos($pesan, 'charge') !== false) {
        return "Motor listrik Smoot menggunakan teknologi <b>Tukar Baterai SWOP</b>.<br><br>Tanpa perlu cas lama, cukup tukar baterai kosong di SWOP Station terdekat dalam <b>9 detik</b>. Garansi baterai seumur hidup!";
    } 

    // 4. LOKASI SHOWROOM
    elseif (strpos($pesan, 'lokasi') !== false || strpos($pesan, 'alamat') !== false || strpos($pesan, 'dealer') !== false || strpos($pesan, 'showroom') !== false) {
        return "Showroom resmi kami berlokasi di <b>Smoot Motor Gunung Sindur</b>.<br><br>Silakan mampir untuk <i>test ride</i> gratis!";
    } 

    // 5. KREDIT
    elseif (strpos($pesan, 'kredit') !== false || strpos($pesan, 'cicilan') !== false || strpos($pesan, 'dp') !== false || strpos($pesan, 'angsuran') !== false) {
        return "Kami menyediakan fasilitas kredit melalui leasing resmi.<br><br>Silakan infokan rencana <b>DP</b> dan <b>tenor (bulan)</b> yang Anda inginkan.";
    } 

    // 6. GREETING
    elseif (strpos($pesan, 'halo') !== false || strpos($pesan, 'hai') !== false || strpos($pesan, 'pagi') !== false || strpos($pesan, 'siang') !== false || strpos($pesan, 'sore') !== false || strpos($pesan, 'malam') !== false || strpos($pesan, 'p') === 0) {
        return "Halo! Selamat datang di Customer Service AI <b>Smoot Motor Gunung Sindur</b>.<br><br>Ketik <b>'Katalog'</b> untuk melihat daftar unit motor listrik kami.";
    } 

    // DEFAULT
    else {
        return "Terima kasih telah menghubungi Smoot Motor Gunung Sindur. Pesan Anda telah kami catat, tim admin kami akan segera membalas.";
    }
}