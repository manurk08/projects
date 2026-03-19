<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $b_id = intval($_POST['booking_id']);
    $u_id = $_SESSION['user_id'];

    // Update status to 'return_pending' to alert Admin
    $sql = "UPDATE bookings SET status = 'return_pending' WHERE id = $b_id AND user_id = $u_id";
    
    if ($conn->query($sql)) {
        header("Location: ../user/dashboard.php?msg=return_requested");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>