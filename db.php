<?php
$host = "127.0.0.1";   // or "localhost"
$user = "root";
$pass = "root";        // default MAMP password
$dbname = "ecommerce"; // your actual database name
$port = 8889;          // confirmed port

$conn = new mysqli($host, $user, $pass, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
