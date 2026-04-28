<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "dishdairy";
$connect = mysqli_connect($host, $username, $password, $database);
if (!$connect) {
    echo "<script>console.log('we cant connect To DataBase')</script>";
} else {
    echo "<script>console.log('DataBase connected')</script>";
}

?>