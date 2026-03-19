<?php 
require_once '../config/db.php'; 
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings | Drive Green</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
        .booking-card { background: white; border-radius: 15px; border: none; transition: 0.3s; }
        .booking-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .status-confirmed { color: #2d6a4f; background: #d8f3dc; padding: 5px 12px; border-radius: 50px; font-size: 0.8rem; font-weight: 700; }
    </style>
</head>
<body>
    <div class="container py-5">
        <h3 class="fw-bold mb-4">My Rental History</h3>
        <?php 
        $res = $conn->query("SELECT b.*, v.model, v.vehicle_image FROM bookings b JOIN vehicles v ON b.vehicle_id = v.id WHERE b.user_id = $user_id ORDER BY b.id DESC");
        while($b = $res->fetch_assoc()): ?>
            <div class="booking-card p-4 mb-3 shadow-sm">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <img src="assets/uploads/cars/<?= $b['vehicle_image'] ?>" class="img-fluid rounded shadow-sm">
                    </div>
                    <div class="col-md-4">
                        <h5 class="fw-bold mb-1"><?= $b['model'] ?></h5>
                        <p class="text-muted small mb-0">Booking ID: #<?= $b['booking_no'] ?></p>
                    </div>
                    <div class="col-md-3">
                        <span class="status-confirmed"><?= strtoupper($b['status']) ?></span>
                    </div>
                    <div class="col-md-3 text-end">
                        <a href="view-invoice.php?id=<?= $b['id'] ?>" target="_blank" class="btn btn-sm btn-outline-success me-2">Invoice</a>
                        <a href="cancel-request.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger">Cancel</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>