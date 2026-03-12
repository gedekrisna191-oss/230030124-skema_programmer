<?php

class Database {

    public function connect(){

        $host = "localhost";
        $user = "root";
        $password = "";
        $db = "db_guide";

        $conn = mysqli_connect($host,$user,$password,$db);

        if(!$conn){
            die("Koneksi gagal : " . mysqli_connect_error());
        }

        return $conn;

    }

}

?>