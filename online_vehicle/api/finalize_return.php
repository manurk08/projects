<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = intval($_POST['booking_id']);
    
    // 1. Get the Vehicle ID associated with this booking
    // We MUST join the tables to find out which car to release
    $query = "SELECT b.vehicle_id, v.price_per_day, b.dropoff_date 
              FROM bookings b 
              JOIN vehicles v ON b.vehicle_id = v.id 
              WHERE b.id = $booking_id";
              
    $result = $conn->query($query);
    $data = $result->fetch_assoc();

    if (!$data) { die("Error: Booking not found."); }

    $v_id = $data['vehicle_id'];
    $price = $data['price_per_day'];
    $scheduled_drop = new DateTime($data['dropoff_date']);
    $actual_return = new DateTime(); // Current Time
    
    // 2. Calculate Late Fines (Optional but recommended)
    $penalty = 0;
    if ($actual_return > $scheduled_drop) {
        $diff = $scheduled_drop->diff($actual_return);
        if ($diff->days > 0) {
            $penalty = $diff->days * $price; // Simple logic: 1 day late = 1 day rent
        }
    }

    // 3. Mark Booking as COMPLETED
    $date_str = $actual_return->format('Y-m-d H:i:s');
    $sql_booking = "UPDATE bookings SET 
                    status = 'completed', 
                    actual_return_date = '$date_str', 
                    penalty_amount = '$penalty' 
                    WHERE id = $booking_id";

    // 4. CRITICAL: Release the Vehicle back to 'free'
    $sql_vehicle = "UPDATE vehicles SET availability_status = 'free' WHERE id = $v_id";

    if ($conn->query($sql_booking) && $conn->query($sql_vehicle)) {
        header("Location: ../admin/manage_bookings.php?msg=Vehicle Released Successfully");
    } else {
        echo "Database Error: " . $conn->error;
    }
}
?>