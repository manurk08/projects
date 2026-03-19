<?php
require_once '../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status'];

    // Update the booking status
    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        // If trip is completed, we free up the vehicle automatically
        if ($status == 'completed') {
            $booking = $conn->query("SELECT vehicle_id FROM bookings WHERE id = $id")->fetch_assoc();
            $v_id = $booking['vehicle_id'];
            $conn->query("UPDATE vehicles SET availability_status = 'free' WHERE id = $v_id");
        }
        
        header("Location: ../manage_bookings.php?msg=Status Updated");
    } else {
        echo "Error updating status: " . $conn->error;
    }
}
?>