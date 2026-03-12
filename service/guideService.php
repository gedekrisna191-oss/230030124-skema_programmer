<?php

include_once "config/Database.php";
include_once "interface/CrudInterface.php";
include_once "model/guide.php";

class guideService extends Database implements CrudInterface {

    private $conn;

    public function __construct(){

        $db = new Database();
        $this->conn = $db->connect();

    }

    public function tampil(){

        return mysqli_query($this->conn,"SELECT * FROM guide");

    }

    public function tambah($data){

        $ktp = $data['ktp'];
        $nama = $data['nama'];
        $bahasa_dikuasai = $data['bahasa_dikuasai'];

        mysqli_query($this->conn,
        "INSERT INTO guide(ktp,nama,bahasa_dikuasai)
        VALUES('$ktp','$nama','$bahasa_dikuasai')");

    }

    public function hapus($id){

        mysqli_query($this->conn,
        "DELETE FROM guide WHERE id='$id'");

    }

    public function edit($id,$data){

    $ktp = $data['ktp'];
    $nama = $data['nama'];
    $bahasa_dikuasai = $data['bahasa_dikuasai'];

    mysqli_query($this->conn,
    "UPDATE guide SET
    ktp='$ktp',
    nama='$nama',
    bahasa_dikuasai='$bahasa_dikuasai'
    WHERE id='$id'");

}

}

?>