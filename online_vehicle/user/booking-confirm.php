<?php
require_once '../config/db.php';

// Guard: User must be logged in to checkout
if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/auth.php");
    exit();
}

$u_id = $_SESSION['user_id'];
$v_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$pickup = isset($_GET['start']) ? $_GET['start'] : date('Y-m-d');
$dropoff = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d', strtotime('+1 day'));

// Calculate Days
$date1 = new DateTime($pickup);
$date2 = new DateTime($dropoff);
$days = $date1->diff($date2)->days;
if($days <= 0) $days = 1; 

// FETCH VEHICLE & CATEGORY_ID (Needed for Foreign Key)
$sql = "SELECT v.*, c.id as cat_id FROM vehicles v 
        LEFT JOIN categories c ON v.vehicle_type = c.name 
        WHERE v.id = $v_id";
$res = $conn->query($sql);
$v = $res->fetch_assoc();

if(!$v) { die("Vehicle not found."); }

$total_price = $v['price_per_day'] * $days;

// Handle Final Submission
if(isset($_POST['confirm_booking'])) {
    $booking_no = "DG" . rand(10000, 99999);
    $category_id = $v['cat_id']; // This satisfies the Foreign Key constraint
    
    // UPDATED QUERY: Added category_id and used total_amount
    $ins = $conn->prepare("INSERT INTO bookings (booking_no, user_id, vehicle_id, category_id, pickup_date, dropoff_date, total_amount, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmed')");
    
    // Bind parameters: s=string, i=integer
    $ins->bind_param("siiisss", $booking_no, $u_id, $v_id, $category_id, $pickup, $dropoff, $total_price);
    
    if($ins->execute()) {
        // Update vehicle status
        $conn->query("UPDATE vehicles SET availability_status = 'booked' WHERE id = $v_id");
        header("Location: my-bookings.php?success=1");
        exit();
    } else {
        die("Booking Error: " . $ins->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout | Drive Green India</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --p-green: #2d6a4f; --light-bg: #f8faf9; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--light-bg); }
        .navbar { background: white; border-bottom: 1px solid #eee; padding: 15px 0; }
        .navbar-brand { font-weight: 800; color: var(--p-green) !important; font-size: 1.6rem; }
        .search-info-bar { background: var(--p-green); color: white; padding: 15px 0; margin-bottom: 40px; }
        .checkout-card { background: white; border-radius: 24px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.05); }
        .btn-confirm { background: var(--p-green); color: white; border-radius: 12px; font-weight: 700; border: none; padding: 15px; width: 100%; transition: 0.3s; }
        .btn-confirm:hover { background: #1b4332; transform: translateY(-2px); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fa-solid fa-leaf me-2"></i>DRIVE GREEN</a>
    </div>
</nav>

<div class="search-info-bar">
    <div class="container d-flex justify-content-between">
        <h5 class="mb-0 fw-bold">Review Your Booking</h5>
        <span class="badge bg-white text-success px-3 py-2 rounded-pill fw-bold">Step 2 of 2</span>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="checkout-card p-4 mb-4">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <img src="../assets/uploads/cars/<?= $v['vehicle_image'] ?>" class="img-fluid rounded-4 shadow-sm" loading="lazy">
                    </div>
                    <div class="col-md-8">
                        <span class="badge bg-success-subtle text-success mb-2 px-3"><?= strtoupper($v['fuel_type']) ?></span>
                        <h3 class="fw-bold"><?= htmlspecialchars($v['model']) ?></h3>
                        <p class="text-muted"><i class="fa fa-location-dot me-2"></i>Hub: <?= $v['hub_city'] ?></p>
                        <div class="d-flex gap-3 text-muted small">
                            <span><i class="fa fa-users me-1"></i> <?= $v['seating_capacity'] ?> Seats</span>
                            <span><i class="fa fa-calendar-check me-1"></i> Eco-Friendly</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="checkout-card p-4">
                <h5 class="fw-bold mb-4">Rental Period</h5>
                <div class="row text-center">
                    <div class="col-5">
                        <small class="text-muted fw-bold">PICKUP</small>
                        <h6 class="fw-bold mt-1"><?= date('D, d M Y', strtotime($pickup)) ?></h6>
                    </div>
                    <div class="col-2 d-flex align-items-center justify-content-center">
                        <i class="fa fa-arrow-right text-success"></i>
                    </div>
                    <div class="col-5">
                        <small class="text-muted fw-bold">DROP-OFF</small>
                        <h6 class="fw-bold mt-1"><?= date('D, d M Y', strtotime($dropoff)) ?></h6>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="checkout-card p-4">
                <h5 class="fw-bold mb-4">Price Summary</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Daily Rate</span>
                    <span class="fw-bold">₹<?= number_format($v['price_per_day'], 0) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Days</span>
                    <span class="fw-bold"><?= $days ?> Days</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="h5 fw-bold">Total Amount</span>
                    <span class="h5 fw-bold text-success">₹<?= number_format($total_price, 0) ?></span>
                </div>

                <form method="POST">
                    <button type="submit" name="confirm_booking" class="btn-confirm shadow-sm">
                        CONFIRM & RESERVE
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>