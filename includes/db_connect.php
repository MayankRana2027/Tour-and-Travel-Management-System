<?php
$servername = "localhost";
$username   = "root";
$password   = "";          // or your actual MySQL password
$dbname     = "tour_travel";
$port       = 3307;        // your MySQL port

$conn = mysqli_connect($servername, $username, $password, $dbname, $port);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>