<?php
// Database connection (XAMPP default: user root, no password)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "Lab_5b";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
