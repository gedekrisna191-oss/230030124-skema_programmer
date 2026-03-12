<?php

include_once "service/guideService.php";

$service = new guideService();

$bahasa_dikuasai = array("inggris","spanyol","jepang");

if(isset($_POST['simpan'])){

$data = [
"ktp" => $_POST['ktp'],
"nama" => $_POST['nama'],
"bahasa_dikuasai" => $_POST['bahasa_dikuasai']
];

$service->tambah($data);

header("location:index.php");

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Guide</title>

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

<h4 class="mb-4">Tambah Guide</h4>

<form method="POST">

<div class="mb-3">

<label class="form-label">KTP</label>

<input type="text" name="ktp" class="form-control">

</div>

<div class="mb-3">

<label class="form-label">Nama</label>

<input type="text" name="nama" class="form-control">

</div>

<div class="mb-3">

<label class="form-label">Bahasa Dikuasai</label>

<select name="bahasa_dikuasai" class="form-control">

<?php

foreach($bahasa_dikuasai as $j){echo "<option>$j</option>";}

?>
</select></div><div class="mt-4"><button class="btn btn-dark" name="simpan">

Simpan

</button>

<a href="index.php" class="btn btn-light border">
Kembali
</a></div></form></div></div></div></body>
</html>