<?php
// IMPORTANT: Run this file ONCE to reset the entire database
// After running, DELETE this file for security

$servername = "localhost";
$username = "root";
$password = "";

// Create connection without selecting a database
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// DROP the existing database to start fresh
$sql = "DROP DATABASE IF EXISTS cafe_ordering";
if ($conn->query($sql) === TRUE) {
    echo "Database dropped successfully.<br>";
} else {
    echo "Error dropping database: " . $conn->error . "<br>";
}

// Close connection and reconnect to create new database
$conn->close();

// Now include db_connect.php which will recreate everything
include 'db_connect.php';

echo "Database recreated successfully!<br>";
echo "Admin User: admin / admin123<br>";
echo "Rider User: rider / rider123<br>";
echo "You can now delete this reset_database.php file.<br>";
?>
