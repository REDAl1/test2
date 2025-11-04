<?php
$servername = "MySQL-8.0";
$login = "root";
$password = "";
$dbname = "demo";
$con = mysqli_connect($servername,$login,$password,$dbname);
if(!$con){
    die("Connection failed". mysqli_connect_error());
}
?>