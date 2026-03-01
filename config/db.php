<?php
// Database Configuration
$host     = "localhost";
$username = "root";
$password = "";
$database = "leftover_love";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn->set_charset("utf8mb4");

// Set timezone to India Standard Time (IST = UTC+5:30)
date_default_timezone_set('Asia/Kolkata');
mysqli_query($conn, "SET time_zone = '+05:30'");
?>