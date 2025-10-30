<?php

function connection(){

$host = "localhost";
$user = "root";
$pass = "";
$database = "crud_sample";

$conn = mysqli_connect($host, $user, $pass, $database);

if(!$conn){
    die("Connection Failed" . mysqli_connect_error());
}else {
    return $conn;
}

}







?>

