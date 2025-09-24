<?php
$host = "localhost";  // or 127.0.0.1
$user = "root";       // your MySQL username
$pass = "";           // your MySQL password
$db   = "streaming_app";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>

