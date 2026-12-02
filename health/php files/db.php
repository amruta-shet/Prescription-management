<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "hospital";

// Create connection
$conn = mysqli_connect($host, $user, $password, $database);

// Check connection
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>