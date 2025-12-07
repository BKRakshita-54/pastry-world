<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "cake_app_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>