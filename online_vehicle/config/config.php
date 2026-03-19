<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vehicle_booking_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Define base URL and paths
define('BASE_URL', 'http://yourdomain.com/admin');
define('ADMIN_ASSETS', BASE_URL . '/assets');
?>