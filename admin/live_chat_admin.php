<?php
session_start();
require_once '../inc/config.php'; 

if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

// Ambil semua daftar user yang memiliki riwayat percakapan dengan AI
$users_chat = mysqli_query($conn, "
    SELECT DISTINCT u.id, u.nama, 
           (SELECT pesan FROM chat WHERE user_id = u.id ORDER BY waktu DESC LIMIT 1) as pesan_terakhir,
           (SELECT waktu FROM chat WHERE user_id = u.id ORDER BY waktu DESC LIMIT 1) as waktu_terakhir
    FROM users u
    INNER JOIN chat c ON u.id = c.user_id
    ORDER BY waktu_terakhir DESC
");

include 'header_admin.php'; 
?>

<div style="display: flex; gap: 20px; padding: 20px; font-family: sans-serif;">

    <!-- SIDEBAR KIRI: DAFTAR PELANGGAN -->
    <div style="width: 280px; border-right: 1px solid #ccc; padding-right: 15px;">
        <h3>🤖 Monitoring Chat AI</h3>
        <p style="font-size: 12px; color: #666;">Daftar pelanggan yang berinteraksi dengan AI CS</p>
        <hr>
        <ul style="list-style: none; padding: 0;">
            <?php if (!$users_chat || mysqli_num_rows($users_chat) === 0) : ?>
                <li style="color: #888; text-align: center;">Belum ada percakapan</li>
            <?php else : ?>
                <?php while ($u = mysqli_fetch_assoc($users_chat)) : ?>
                    <li onclick="selectUser(this, <?= $u['id']; ?>, '<?= htmlspecialchars($u['nama'], ENT_QUOTES); ?>')" 
                        class="user-item" 
                        style="padding: 10px; cursor: pointer; border-bottom: 1px solid #eee; border-radius: 6px; margin-bottom: 5px;">
                        👤 <b><?= htmlspecialchars($u['nama']); ?></b>
                        <div style="font-size: 11px; color: #777; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <?= htmlspecialchars($u['pesan_terakhir']); ?>
                        </div>
                    </li>
                <?php endwhile; ?>
            <?php endif; ?>
        </ul>
    </div>

    <!-- AREA KANAN: PANTAI CHAT (READ-ONLY) -->
    <div style="flex: 1;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px;">
            <h3 id="chat-title" style="margin: 0;">Pilih pelanggan di sebelah kiri</h3>
            <span style="background: #10b981; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px;">● AI Active</span>
        </div>

        <div id="chat-box" style="height: 450px; border: 1px solid #ccc; border-radius: 8px; padding: 15px; overflow-y: auto; background: #fafafa;">
            <div style="text-align: center; color: #888; margin-top: 100px;">
                Silakan pilih pelanggan untuk memantau percakapan dengan AI secara real-time.
            </div>
        </div>
    </div>

</div>

<script>
let selectedUserId = null;

function selectUser(element, userId, userName) {
    document.querySelectorAll('.user-item').forEach(el => el.style.background = 'transparent');
    element.style.background = '#e2e8f0';

    selectedUserId = userId;
    document.getElementById('chat-title').innerText = 'Pemantauan Chat: ' + userName;
    loadChatAdmin();
}

function loadChatAdmin() {
    if (!selectedUserId) return;

    fetch('load_chat_admin.php?user_id=' + selectedUserId)
        .then(res => res.text())
        .then(html => {
            const box = document.getElementById('chat-box');
            box.innerHTML = html;
            box.scrollTop = box.scrollHeight;
        });
}

// Reload percakapan otomatis setiap 2 detik agar admin bisa melihat live chat antara AI & User
setInterval(loadChatAdmin, 2000);
</script>

<?php include 'footer_admin.php'; ?>