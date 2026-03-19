<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: /vehicle_booking_system/login.php");
    exit();
}
