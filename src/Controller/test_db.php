<?php
$host = "localhost";   // or 127.0.0.1
$user = "root";        // default for XAMPP/MAMP
$pass = "";            // leave empty unless you set a password
$db   = "streaming_app"; // your database name

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
} else {
    echo "✅ Connected successfully to database: " . $db;
}

// OPTIONAL: run a query to test
$result = $conn->query("SHOW TABLES");
echo "<br>Tables in $db:<br>";
while ($row = $result->fetch_array()) {
    echo $row[0] . "<br>";
}

$conn->close();
?>
