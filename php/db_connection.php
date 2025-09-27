<?php
// db_connection.php

$host = 'localhost';    // Database host (e.g., localhost)
$dbname = 'attendance'; // Your database name
$username = 'root';     // Your database username
$password = '';         // Your database password

// Create a connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set the character set to utf8 (optional but recommended)
$conn->set_charset('utf8');

?>
