<?php

$host = "localhost";
$user = "root";
$password = "123456"; // mot de passe en dur
$db = "test";

$conn = mysqli_connect($host,$user,$password,$db);

if(!$conn){
echo "connection failed";
}
?>