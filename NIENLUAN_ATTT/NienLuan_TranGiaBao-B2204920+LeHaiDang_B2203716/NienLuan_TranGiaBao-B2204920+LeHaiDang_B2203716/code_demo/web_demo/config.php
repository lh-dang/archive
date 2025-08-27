<?php
session_start();

$host     = "localhost";    // Host name
$user     = "dang";         // User
$password = "kali123456";   // Password
$dbname   = "todo_app";     // Database name

$con = mysqli_connect($host, $user, $password, $dbname);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set UTF-8 charset
mysqli_set_charset($con, "utf8mb4");
?>
