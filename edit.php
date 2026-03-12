<?php

include_once "service/guideService.php";

$service = new guideService();

$id = $_GET['id'];

$data = mysqli_query($service->connect(),"SELECT * FROM guide WHERE id='$id'");
$row = mysqli_fetch_array($data);

$bahasa_dikuasai = array("inggris","spanyol","jepang");

if(isset($_POST['update'])){

$input = [
"nim" => $_POST['nim'],
"nama" => $_POST['nama'],
"bahasa_dikuasai" => $_POST['bahasa_dikuasai']
];

$service->edit($id,$input);

header("location:index.php");

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit guide</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f6f8;
}

.card{
border:none;
border-radius:12px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card shadow-sm">

<div class="card-body p-4">

<h4 class="mb-4">Edit guide</h4>

<form method="POST">

<div class="mb-3">

<label>Ktp</label>
<input type="text" name="ktp" class="form-control" value="<?= $row['ktp'] ?>">

</div>

<div class="mb-3">

<label>Nama</label>
<input type="text" name="nama" class="form-control" value="<?= $row['nama'] ?>">

</div>

<div class="mb-3">

<label>Bahasa Dikuasai</label>

<select name="bahasa_dikuasai" class="form-control">

<?php

foreach($bahasa_dikuasai as $j){

$selected = ($j == $row['bahasa_dikuasai']) ? "selected" : "";

echo "<option $selected>$j</option>";

}

?>

</select>

</div>

<button class="btn btn-dark" name="update">

Update

</button>

<a href="index.php" class="btn btn-light border">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>
</html>