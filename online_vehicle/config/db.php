<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$conn = new mysqli("localhost", "root", "", "vehicle_booking_system");
if ($conn->connect_error) {
    die("DB connection failed");
}
