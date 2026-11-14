<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

require "../../vendor/autoload.php";

require_once "../../inc/config.php";


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$excel=new Spreadsheet();
$sheet=$excel->getActiveSheet();


$sheet->setCellValue('A1','No');
$sheet->setCellValue('B1','Tanggal');
$sheet->setCellValue('C1','Nama User');
$sheet->setCellValue('D1','WhatsApp');
$sheet->setCellValue('E1','Sekolah');
$sheet->setCellValue('F1','Sales');
$sheet->setCellValue('G1','Unit');
$sheet->setCellValue('H1','Status');



$data=mysqli_query($conn,"

SELECT *
FROM smartbike_pendaftaran
ORDER BY id DESC

");



$no=1;
$row=2;


while($d=mysqli_fetch_assoc($data)){


$sheet->setCellValue(
"A".$row,
$no
);


$sheet->setCellValue(
"B".$row,
$d['tanggal']
);


$sheet->setCellValue(
"C".$row,
$d['nama_user']
);


$sheet->setCellValue(
"D".$row,
$d['no_whatsapp']
);


$sheet->setCellValue(
"E".$row,
$d['nama_sekolah']
);


$sheet->setCellValue(
"F".$row,
$d['nama_salesman']
);


$sheet->setCellValue(
"G".$row,
$d['tipe_unit_rto']
);


$sheet->setCellValue(
"H".$row,
$d['status']
);


$row++;
$no++;

}



header(
"Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
);


header(
"Content-Disposition: attachment;filename=Smartbike.xlsx"
);



$writer=new Xlsx($excel);


$writer->save("php://output");

exit;

?>