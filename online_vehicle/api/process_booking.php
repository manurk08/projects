<?php
require_once '../config/db.php';
// session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u_id = $_SESSION['user_id'];
    $v_id = intval($_POST['vehicle_id']);
    $start = mysqli_real_escape_string($conn, $_POST['start_date']);
    $end = mysqli_real_escape_string($conn, $_POST['end_date']);
    $method = $_POST['payment_method'];
    $vpa = isset($_POST['vpa_id']) ? mysqli_real_escape_string($conn, $_POST['vpa_id']) : '';

    // 1. Generate Custom Booking ID (e.g., DG49201)
    $booking_no = "DG" . mt_rand(10000, 99999);

    // 2. Calculate Costs (Secure Server-Side)
    // IMPORTANT: Fix for the "category_id" error you had earlier - We JOIN tables
    $query = "SELECT v.price_per_day, c.id as cat_id 
              FROM vehicles v 
              LEFT JOIN categories c ON v.vehicle_type = c.name 
              WHERE v.id = $v_id";
    $v_data = $conn->query($query)->fetch_assoc();
    
    // Default category to 0 if missing (prevents crash)
    $cat_id = isset($v_data['cat_id']) ? $v_data['cat_id'] : 0;
    
    $days = (strtotime($end) - strtotime($start)) / 86400;
    if($days < 1) $days = 1;
    
    $base_price = $days * $v_data['price_per_day'];
    $tax = $base_price * 0.18; 
    $total_amount = $base_price + $tax;

    // 3. Transaction Details
    $txn_details = ($method == 'upi') ? "UPI: $vpa" : "Pay on Arrival";

    // 4. INSERT Query (Added 'booking_no')
    // We try to insert 'category_id' if your table still has it. If you deleted it as suggested, remove that word.
    $sql = "INSERT INTO bookings (booking_no, user_id, vehicle_id, category_id, pickup_date, dropoff_date, total_amount, status, transaction_id) 
            VALUES ('$booking_no', '$u_id', '$v_id', '$cat_id', '$start', '$end', '$total_amount', 'confirmed', '$txn_details')";

    if($conn->query($sql)) {
        // Lock the car
        $conn->query("UPDATE vehicles SET availability_status = 'booked' WHERE id = $v_id");
        header("Location: ../user/dashboard.php?msg=booked_success");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>