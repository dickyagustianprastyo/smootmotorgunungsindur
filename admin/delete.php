<?php

session_start();

require_once "../../inc/config.php";


if(!isset($_GET['id'])){

die("ID tidak ditemukan");

}


$id=intval($_GET['id']);



$stmt=$conn->prepare("
DELETE FROM smartbike_pendaftaran
WHERE id=?
");


$stmt->bind_param(
"i",
$id
);



if($stmt->execute()){


echo "

<script>

alert('Data berhasil dihapus');

window.location='index.php';

</script>

";


}else{


echo $conn->error;


}


?>