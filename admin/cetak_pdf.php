<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../vendor/autoload.php";
require_once "../../inc/config.php";

use Dompdf\Dompdf;
use Dompdf\Options;

// =====================================
// Ambil Data
// =====================================

$sql = "
SELECT *
FROM smartbike_pendaftaran
ORDER BY id DESC
";

$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Query Error : " . mysqli_error($conn));
}

// =====================================
// Load CSS
// =====================================

$cssFile = __DIR__ . "/css/pdf.css";

$css = "";

if (file_exists($cssFile)) {
    $css = file_get_contents($cssFile);
}

// =====================================
// HTML
// =====================================

ob_start();
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<style>
<?= $css ?>
</style>

</head>

<body>

<div class="header">

    <h2>SMOOT MOTOR LISTRIK GUNUNG SINDUR</h2>

    <h3>Laporan Data Pendaftaran Smartbike</h3>

</div>

<table>

<thead>

<tr>

<th width="5%">No</th>

<th width="18%">Tanggal</th>

<th width="20%">Nama User</th>

<th width="25%">Sekolah</th>

<th width="17%">Unit</th>

<th width="15%">Status</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while ($row = mysqli_fetch_assoc($query)) :

?>

<tr>

<td align="center"><?= $no++ ?></td>

<td align="center">
<?= date('d-m-Y', strtotime($row['tanggal'])) ?>
</td>

<td>
<?= htmlspecialchars($row['nama_user']) ?>
</td>

<td>
<?= htmlspecialchars($row['nama_sekolah']) ?>
</td>

<td>
<?= htmlspecialchars($row['tipe_unit_rto']) ?><br>
<small><?= htmlspecialchars($row['warna_unit']) ?></small>
</td>

<td align="center">
<?= htmlspecialchars($row['status']) ?>
</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

<br>

<div class="footer">

Dicetak :
<?= date('d-m-Y H:i:s') ?>

</div>

</body>

</html>

<?php

$html = ob_get_clean();

// =====================================
// DOMPDF
// =====================================

$options = new Options();

$options->setIsRemoteEnabled(true);
$options->setIsHtml5ParserEnabled(true);
$options->setDefaultFont('Helvetica');

$pdf = new Dompdf($options);

$pdf->loadHtml($html);

$pdf->setPaper('A4', 'landscape');

$pdf->render();

// Bersihkan output sebelum kirim PDF
if (ob_get_length()) {
    ob_end_clean();
}

header("Content-Type: application/pdf");

echo $pdf->output();

exit;