<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();

require_once "../../inc/config.php";


if(!isset($_GET['id'])){

    die("ID tidak ditemukan");

}


$id=intval($_GET['id']);



$stmt=$conn->prepare("
SELECT *
FROM smartbike_pendaftaran
WHERE id=?
");


$stmt->bind_param(
"i",
$id
);


$stmt->execute();


$data=$stmt->get_result()->fetch_assoc();



if(!$data){

    die("Data tidak ditemukan");

}




if(isset($_POST['update'])){


$status=$_POST['status'];



$update=$conn->prepare("
UPDATE smartbike_pendaftaran
SET status=?
WHERE id=?
");


$update->bind_param(
"si",
$status,
$id
);



if($update->execute()){


echo "

<script>

alert('Status berhasil diubah');

window.location='index.php';

</script>

";


}else{


echo $conn->error;


}


}


?>



<!DOCTYPE html>
<html>

<head>

<title>Edit Status</title>

<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>


<body>


<div class="container mt-5">


<div class="card shadow">


<div class="card-header bg-warning">

<h4>Edit Status Smartbike</h4>

</div>


<div class="card-body">


<form method="POST">


<label>
Nama User
</label>


<input 
class="form-control mb-3"
value="<?=htmlspecialchars($data['nama_user'])?>"
readonly>



<label>Status</label>


<select 
name="status"
class="form-select mb-3">


<?php

$status_list=[
"Pending",
"Diproses",
"Disetujui",
"Ditolak",
"Selesai"
];


foreach($status_list as $s){

?>


<option
value="<?=$s?>"
<?=($data['status']==$s)?'selected':''?>
>

<?=$s?>

</option>


<?php } ?>


</select>


<button 
name="update"
class="btn btn-primary">

Simpan

</button>


<a href="index.php"
class="btn btn-secondary">

Kembali

</a>


</form>


</div>


</div>


</div>


</body>
</html>