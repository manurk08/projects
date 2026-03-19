<?php
session_start();
require_once '../config/db.php';

// 1. SECURITY: Check if ID is present in URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No booking ID provided. <a href='dashboard.php'>Go Back</a>");
}

$booking_id = intval($_GET['id']); // Sanitize input

// 2. FETCH BOOKING DETAILS
// We join 3 tables: bookings, vehicles, and users to get full invoice data
$sql = "SELECT b.*, v.model, v.vehicle_no, v.hub_city, v.price_per_day, u.name, u.email, u.mobile 
        FROM bookings b 
        JOIN vehicles v ON b.vehicle_id = v.id 
        JOIN users u ON b.user_id = u.id 
        WHERE b.id = $booking_id";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Error: Invoice not found.");
}

$row = $result->fetch_assoc();

// Calculate duration for the invoice
$start = new DateTime($row['from_date']);
$end = new DateTime($row['to_date']);
$days = $end->diff($start)->format("%a");
// If booked for same day, count as 1 day
if($days == 0) $days = 1; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $row['booking_number'] ?> | Drive Green</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8faf9; padding: 40px; }
        .invoice-card { background: white; max-width: 800px; margin: auto; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .logo-text { color: #2d6a4f; font-weight: 800; font-size: 24px; text-decoration: none; }
        .table thead th { background-color: #f1f3f5; color: #666; font-weight: 600; border: none; }
        .total-row { font-size: 1.2rem; font-weight: 800; color: #2d6a4f; }
        @media print {
            body { background: white; padding: 0; }
            .invoice-card { box-shadow: none; padding: 0; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>

<div class="invoice-card">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div class="logo-text">DRIVE GREEN</div>
        <div class="text-end">
            <h4 class="fw-bold mb-1">INVOICE</h4>
            <div class="text-muted small">#<?= $row['booking_number'] ?></div>
            <div class="text-muted small">Date: <?= date('d M, Y', strtotime($row['created_at'])) ?></div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-6">
            <h6 class="fw-bold text-uppercase text-muted small">BILLED TO</h6>
            <h5 class="fw-bold mb-1"><?= htmlspecialchars($row['name']) ?></h5>
            <div class="text-muted"><?= htmlspecialchars($row['email']) ?></div>
            <div class="text-muted"><?= htmlspecialchars($row['mobile']) ?></div>
        </div>
        <div class="col-6 text-end">
            <h6 class="fw-bold text-uppercase text-muted small">FROM</h6>
            <h5 class="fw-bold mb-1">Drive Green India Pvt Ltd</h5>
            <div class="text-muted">Tech Park, Chennai</div>
            <div class="text-muted">support@drivegreen.in</div>
        </div>
    </div>

    <div class="table-responsive mb-4">
        <table class="table table-borderless">
            <thead class="rounded-3">
                <tr>
                    <th class="py-3 ps-3 rounded-start">Vehicle Description</th>
                    <th class="py-3 text-center">Dates</th>
                    <th class="py-3 text-center">Duration</th>
                    <th class="py-3 text-end rounded-end pe-3">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="ps-3">
                        <div class="fw-bold"><?= htmlspecialchars($row['model']) ?></div>
                        <div class="small text-muted">Hub: <?= htmlspecialchars($row['hub_city']) ?></div>
                    </td>
                    <td class="text-center">
                        <div class="small"><?= date('d M', strtotime($row['from_date'])) ?> to</div>
                        <div class="small"><?= date('d M', strtotime($row['to_date'])) ?></div>
                    </td>
                    <td class="text-center"><?= $days ?> Days</td>
                    <td class="text-end pe-3 fw-bold">₹<?= number_format($row['total_price']) ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="border-top pt-3">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Status: 
                <span class="badge bg-success-subtle text-success rounded-pill px-3"><?= $row['status'] ?></span>
            </div>
            <div class="text-end">
                <div class="text-muted small mb-1">Grand Total</div>
                <div class="total-row">₹<?= number_format($row['total_price']) ?></div>
            </div>
        </div>
    </div>

    <div class="mt-5 text-center text-muted small">
        <p class="mb-1">Thank you for choosing eco-friendly travel!</p>
        <p>For support, contact +91 98765 43210</p>
    </div>

    <div class="text-center mt-4 btn-print">
        <button onclick="window.print()" class="btn btn-dark rounded-pill px-4"><i class="fa fa-print me-2"></i> Print Invoice</button>
        <a href="dashboard.php" class="btn btn-outline-secondary rounded-pill px-4 ms-2">Back to Dashboard</a>
    </div>
</div>

</body>
</html><?php
session_start();
require_once '../config/db.php';

// 1. SECURITY: Check if ID is present in URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No booking ID provided. <a href='dashboard.php'>Go Back</a>");
}

$booking_id = intval($_GET['id']); // Sanitize input

// 2. FETCH BOOKING DETAILS
// We join 3 tables: bookings, vehicles, and users to get full invoice data
$sql = "SELECT b.*, v.model, v.vehicle_no, v.hub_city, v.price_per_day, u.name, u.email, u.mobile 
        FROM bookings b 
        JOIN vehicles v ON b.vehicle_id = v.id 
        JOIN users u ON b.user_id = u.id 
        WHERE b.id = $booking_id";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Error: Invoice not found.");
}

$row = $result->fetch_assoc();

// Calculate duration for the invoice
$start = new DateTime($row['from_date']);
$end = new DateTime($row['to_date']);
$days = $end->diff($start)->format("%a");
// If booked for same day, count as 1 day
if($days == 0) $days = 1; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $row['booking_number'] ?> | Drive Green</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8faf9; padding: 40px; }
        .invoice-card { background: white; max-width: 800px; margin: auto; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .logo-text { color: #2d6a4f; font-weight: 800; font-size: 24px; text-decoration: none; }
        .table thead th { background-color: #f1f3f5; color: #666; font-weight: 600; border: none; }
        .total-row { font-size: 1.2rem; font-weight: 800; color: #2d6a4f; }
        @media print {
            body { background: white; padding: 0; }
            .invoice-card { box-shadow: none; padding: 0; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>

<div class="invoice-card">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div class="logo-text">DRIVE GREEN</div>
        <div class="text-end">
            <h4 class="fw-bold mb-1">INVOICE</h4>
            <div class="text-muted small">#<?= $row['booking_number'] ?></div>
            <div class="text-muted small">Date: <?= date('d M, Y', strtotime($row['created_at'])) ?></div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-6">
            <h6 class="fw-bold text-uppercase text-muted small">BILLED TO</h6>
            <h5 class="fw-bold mb-1"><?= htmlspecialchars($row['name']) ?></h5>
            <div class="text-muted"><?= htmlspecialchars($row['email']) ?></div>
            <div class="text-muted"><?= htmlspecialchars($row['mobile']) ?></div>
        </div>
        <div class="col-6 text-end">
            <h6 class="fw-bold text-uppercase text-muted small">FROM</h6>
            <h5 class="fw-bold mb-1">Drive Green India Pvt Ltd</h5>
            <div class="text-muted">Tech Park, Chennai</div>
            <div class="text-muted">support@drivegreen.in</div>
        </div>
    </div>

    <div class="table-responsive mb-4">
        <table class="table table-borderless">
            <thead class="rounded-3">
                <tr>
                    <th class="py-3 ps-3 rounded-start">Vehicle Description</th>
                    <th class="py-3 text-center">Dates</th>
                    <th class="py-3 text-center">Duration</th>
                    <th class="py-3 text-end rounded-end pe-3">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="ps-3">
                        <div class="fw-bold"><?= htmlspecialchars($row['model']) ?></div>
                        <div class="small text-muted">Hub: <?= htmlspecialchars($row['hub_city']) ?></div>
                    </td>
                    <td class="text-center">
                        <div class="small"><?= date('d M', strtotime($row['from_date'])) ?> to</div>
                        <div class="small"><?= date('d M', strtotime($row['to_date'])) ?></div>
                    </td>
                    <td class="text-center"><?= $days ?> Days</td>
                    <td class="text-end pe-3 fw-bold">₹<?= number_format($row['total_price']) ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="border-top pt-3">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Status: 
                <span class="badge bg-success-subtle text-success rounded-pill px-3"><?= $row['status'] ?></span>
            </div>
            <div class="text-end">
                <div class="text-muted small mb-1">Grand Total</div>
                <div class="total-row">₹<?= number_format($row['total_price']) ?></div>
            </div>
        </div>
    </div>

    <div class="mt-5 text-center text-muted small">
        <p class="mb-1">Thank you for choosing eco-friendly travel!</p>
        <p>For support, contact +91 98765 43210</p>
    </div>

    <div class="text-center mt-4 btn-print">
        <button onclick="window.print()" class="btn btn-dark rounded-pill px-4"><i class="fa fa-print me-2"></i> Print Invoice</button>
        <a href="dashboard.php" class="btn btn-outline-secondary rounded-pill px-4 ms-2">Back to Dashboard</a>
    </div>
</div>

</body>
</html> 