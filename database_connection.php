<?php
// MySQL database connection

$servername = "localhost";
$username = "";     // Your DB username
$password = "";         // Your DB password
$dbname = ""; // Your DB name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4"); // UTF-8 encoding
?>
