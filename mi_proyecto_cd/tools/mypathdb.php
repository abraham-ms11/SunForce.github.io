<?php
// Default connection settings for local XAMPP
$serverName = "localhost";
$userName = "root";
$password = "";
$dbName = "ventas";

if (isset($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] === 'localhost') {
    $serverName = "localhost";
}

//crear la conexion
$conn = mysqli_connect($serverName, $userName, $password, $dbName);
mysqli_set_charset($conn, 'utf8');
//chquear la conexion
if (!$conn) {
    $data = array("error" => '3');
    die(json_encode($data));
}