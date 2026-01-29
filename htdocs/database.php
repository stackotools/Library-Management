<?php
session_start();

// InfinityFree Database Settings
$host = "sql203.infinityfree.com";
$username = "if0_40432081";
$password = "0s7ZA2iHoDm";
$dbname = "if0_40432081_db_library_system";

// Database connection
$conn = mysqli_connect($host, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>