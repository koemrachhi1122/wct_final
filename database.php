<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "phone_shop";

$conn = mysqli_connect($host,$user,$pass,$db);

if(!$conn){
    die("Connection Failed");
}

?>