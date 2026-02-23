<?php
// Database connection file
// This file establishes connection with MySQL database

// Database configuration constants
define('DB_HOST', 'localhost');     // Database host (XAMPP default)
define('DB_USER', 'root');          // Database username (XAMPP default)
define('DB_PASS', '');              // Database password (empty for XAMPP default)
define('DB_NAME', 'marksheet_system'); // Database name

// Create database connection using mysqli (procedural approach)
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check if connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to handle special characters properly
mysqli_set_charset($conn, "utf8");
?>
