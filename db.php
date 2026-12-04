<?php
// Database connection settings (XAMPP default)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "mydb";   // tukar ikut nama database kau

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>