<?php
session_start();
require_once '../config/db.php';

// SECURITY: Ensure Admin is logged in
// if(!isset($_SESSION['admin_id'])) { header("Location: index.php"); exit(); }

// 1. Calculate Key Metrics
$total_revenue = $conn->query("SELECT SUM(total_amount) as total FROM bookings WHERE status = 'Completed'")->fetch_assoc()['total'];
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_vehicles = $conn->query("SELECT COUNT(*) as count FROM vehicles")->fetch_assoc()['count'];

// 2. Fetch Booking Status Distribution for Charts
$status_query = $conn->query("SELECT status, COUNT(*) as count FROM bookings GROUP BY status");
$status_data = [];
while($row = $status_query->fetch_assoc()) {
    $status_data[] = $row;
}

// 3. Top 5 Most Popular Vehicles
$top_cars = $conn->query("
    SELECT v.model, v.hub_city, COUNT(b.id) as trip_count 
    FROM bookings b 
    JOIN vehicles v ON b.vehicle_id = v.id 
    GROUP BY v.id 
    ORDER BY trip_count DESC 
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Analytics Reports | Drive Green Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8fafc; font-family: sans-serif; }
        .sidebar { width: 260px; height: 100vh; background: #2d6a4f; position: fixed; color: white; padding: 20px; }
        .sidebar a { color: rgba(255,255,255,0.8); text-decoration: none; display: block; padding: 12px; border-radius: 8px; margin-bottom: 5px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: white; }
        .main-content { margin-left: 260px; padding: 30px; }
        .stat-card { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: none; }
        .icon-square { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 15px; }
        
        /* Simple Bar Chart CSS */
        .bar-chart { display: flex; align-items: flex-end; height: 200px; gap: 20px; margin-top: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .bar { width: 50px; background: #52b788; border-radius: 5px 5px 0 0; position: relative; transition: height 0.5s; }
        .bar:hover { background: #2d6a4f; }
        .bar-label { position: absolute; bottom: -25px; width: 100%; text-align: center; font-size: 12px; color: #666; }
        .bar-value { position: absolute; top: -25px; width: 100%; text-align: center; font-weight: bold; }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="fw-bold mb-5"><i class="fa-solid fa-leaf me-2"></i>Admin Panel</h4>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_bookings.php">Bookings</a>
    <a href="manage_vehicles.php">Vehicles</a>
    <a href="users.php">Users</a>
    <a href="reports.php" class="active">Reports & Analytics</a>
    <a href="logout.php" class="text-danger mt-5">Logout</a>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold">System Reports</h2>
        <button onclick="window.print()" class="btn btn-outline-dark rounded-pill"><i class="fa fa-print me-2"></i>Print Report</button>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="icon-square bg-success text-white"><i class="fa fa-indian-rupee-sign"></i></div>
                <h3 class="fw-bold">₹<?= number_format($total_revenue) ?></h3>
                <p class="text-muted mb-0">Total Revenue</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="icon-square bg-primary text-white"><i class="fa fa-car-side"></i></div>
                <h3 class="fw-bold"><?= $total_bookings ?></h3>
                <p class="text-muted mb-0">Total Bookings</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="icon-square bg-warning text-white"><i class="fa fa-users"></i></div>
                <h3 class="fw-bold"><?= $total_users ?></h3>
                <p class="text-muted mb-0">Registered Users</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="icon-square bg-info text-white"><i class="fa fa-check-circle"></i></div>
                <h3 class="fw-bold"><?= $total_vehicles ?></h3>
                <p class="text-muted mb-0">Fleet Size</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="stat-card h-100">
                <h5 class="fw-bold mb-4">Booking Status Overview</h5>
                <div class="bar-chart ps-4 pe-4">
                    <?php 
                    // Calculate max for scaling
                    $max = 0;
                    foreach($status_data as $d) if($d['count'] > $max) $max = $d['count'];
                    
                    foreach($status_data as $d): 
                        // Avoid division by zero
                        $height = ($max > 0) ? ($d['count'] / $max) * 100 : 0;
                    ?>
                    <div class="bar" style="height: <?= $height ?>%;">
                        <div class="bar-value"><?= $d['count'] ?></div>
                        <div class="bar-label"><?= $d['status'] ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <p class="text-center text-muted small mt-4">Distribution of booking statuses</p>
            </div>
        </div>

        <div class="col-md-5">
            <div class="stat-card h-100">
                <h5 class="fw-bold mb-3">Top 5 Popular Vehicles</h5>
                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead class="text-muted small text-uppercase">
                            <tr>
                                <th>Vehicle Model</th>
                                <th>Hub</th>
                                <th class="text-end">Trips</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($car = $top_cars->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($car['model']) ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($car['hub_city']) ?></td>
                                <td class="text-end fw-bold text-success"><?= $car['trip_count'] ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>