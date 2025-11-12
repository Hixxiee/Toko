<?php

$hostname = "localhost";
$username= "root";      
$password = "";         
$databases_name   = "toko_skilat";

$db = mysqli_connect($hostname, $username , $password, $databases_name);

if($db->connect_error)  {
    echo"Koneksi databases rusak"; 
    die("error!");
}
?>