<?php
// Core logic to check if a car is busy during specific dates
function isVehicleAvailable($conn, $vehicle_id, $pickup, $dropoff) {
    $sql = "SELECT COUNT(*) as count FROM bookings 
            WHERE vehicle_id = $vehicle_id 
            AND status != 'cancelled'
            AND (('$pickup' BETWEEN pickup_date AND dropoff_date) 
            OR ('$dropoff' BETWEEN pickup_date AND dropoff_date))";
    
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return ($row['count'] == 0);
}
?>