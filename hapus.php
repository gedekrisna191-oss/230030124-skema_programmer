<?php

include_once "service/guideService.php";

$service = new guideService();

$id = $_GET['id'];

$service->hapus($id);

header("location:index.php");

?>