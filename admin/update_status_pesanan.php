<?php
session_start();
include '../inc/config.php';
include 'header_admin.php';

/* ================= PROTEKSI ADMIN ================= */
if (!isset($_SESSION['admin'])) {
    header('Location: login_admin.php');
    exit;
}

/* ================= AMBIL DATA PESANAN ================= */
$query = mysqli_query(
    $conn,
    "SELECT id, nama, tanggal, status, total 
     FROM pemesanan 
     ORDER BY tanggal DESC"
);
?>

<main class="update-container">
    <h2 class="page-title">Update Status Pemesanan</h2>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) === 0): ?>
                    <tr>
                        <td colspan="5" class="no-data">
                            Belum ada pesanan
                        </td>
                    </tr>
                <?php else: ?>
                    <?php while ($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td>#<?= $row['id'] ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])) ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td class="price">
                                Rp <?= number_format($row['total'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <form class="inline-form" method="POST" action="update_status.php">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                    <select name="status" required>
                                        <?php
                                        $statusList = ['pending','diproses','proses','selesai','batal'];
                                        foreach ($statusList as $status):
                                        ?>
                                            <option value="<?= $status ?>"
                                                <?= $row['status'] === $status ? 'selected' : '' ?>>
                                                <?= ucfirst($status) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <button type="submit" class="btn btn-simpan">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="dashboard_admin.php" class="btn btn-back">
      Kembali ke Dashboard
    </a>
</main>

<?php include 'footer_admin.php'; ?>
