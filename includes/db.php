<?php
// Database connection settings
$host = "localhost";
$user = "root";        // default username for XAMPP
$pass = "";            // leave blank unless you set a MySQL password
$db   = "traction_ideas";

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Start session (used for login, user tracking)
session_start();
?>
