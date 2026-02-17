<?php
// Database connection details
$servername = "localhost";  // Usually 'localhost' for local development
$username = "root";         // Default username for XAMPP/MAMP
$password = "";             // Default password for XAMPP/MAMP (blank)
$dbname = "crud_demo";      // Name of your database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
