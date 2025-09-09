<?php
// Database connection parameters
$servername = "localhost";
$username   = "root";
$password   = ""; // Empty password for XAMPP
$dbname     = "crude";

// Create connection using the standard $mysqli variable name
$mysqli = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($mysqli->connect_error) {
    // If connection fails, stop the script and display the error
    die("Connection failed: " . $mysqli->connect_error);
}

// Optional: Set character set to UTF-8 for proper handling of special characters
$mysqli->set_charset("utf8mb4");

?>