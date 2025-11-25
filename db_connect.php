<?php
$servername = "localhost";
$username = "root";  // default XAMPP username
$password = "";      // default kosong
$database = "bloomdb";  // pastikan sama dengan nama DB kau dalam phpMyAdmin

$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
