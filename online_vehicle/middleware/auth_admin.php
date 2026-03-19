<?php
if (!isset($_SESSION['admin_id'])) {
    header("Location: /vehicle_booking_system/login.php");
    exit();
}
