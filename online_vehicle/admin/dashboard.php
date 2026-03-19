<?php
require_once '../config/db.php';
include '../auth/auth_check.php'; 
// Fetch Stats for Widgets
$total_vehicles = $conn->query("SELECT COUNT(*) as count FROM vehicles")->fetch_assoc()['count'];
$active_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'confirmed'")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total_amount) as total FROM bookings WHERE status = 'completed'")->fetch_assoc()['total'];
$pending_feedback = $conn->query("SELECT COUNT(*) as count FROM feedback WHERE status = 'pending'")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Drive Green India</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --p-green: #2d6a4f; --sidebar-bg: #1b4332; --main-bg: #f8fafc; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--main-bg); overflow-x: hidden; }
        
        /* SIDEBAR STYLING */
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); position: fixed; left: 0; top: 0; padding: 25px; color: white; transition: 0.3s; z-index: 1000; }
        .sidebar .nav-link { color: rgba(255,255,255,0.7); padding: 12px 15px; border-radius: 12px; margin-bottom: 5px; transition: 0.3s; font-weight: 500; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
        .sidebar .nav-link i { width: 25px; margin-right: 10px; }

        /* MAIN CONTENT */
        .main-content { margin-left: 260px; padding: 30px; }
        .top-nav { background: white; border-bottom: 1px solid #e2e8f0; padding: 15px 30px; margin: -30px -30px 30px -30px; display: flex; justify-content: space-between; align-items: center; }

        /* WIDGETS */
        .stat-card { background: white; border-radius: 20px; padding: 25px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.03); transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .icon-box { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        
        .table-card { background: white; border-radius: 24px; padding: 30px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
        .status-pill { padding: 6px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
    </style>
</head>
<body>

<div class="sidebar shadow-lg">
    <div class="mb-5 text-center">
        <h4 class="fw-800"><i class="fa-solid fa-leaf me-2 text-success"></i>DRIVE GREEN</h4>
        <small class="opacity-50">Admin Console v2.1</small>
    </div>
    <nav class="nav flex-column">
        <a href="dashboard.php" class="nav-link active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="manage_vehicles.php" class="nav-link"><i class="fa-solid fa-car"></i>Fleet Management</a>
        <a href="manage_bookings.php" class="nav-link"><i class="fa-solid fa-calendar-check"></i> All Bookings</a>
        <a href="hubs.php" class="nav-link"><i class="fa-solid fa-map-location-dot"></i> Regional Hubs</a>
        <a href="users.php" class="nav-link"><i class="fa-solid fa-users"></i> Customers</a>
        <a href="feedback_mod.php" class="nav-link"><i class="fa-solid fa-comment-dots"></i> Feedback Mod</a>
        <a href="reports.php" class="nav-link"><i class="fa-solid fa-comment-dots"></i> Reports</a>
        
        <hr class="opacity-10 my-4">
        <a href="logout.php" class="nav-link text-danger"><i class="fa-solid fa-power-off"></i> Logout</a>
    </nav>
</div>

<div class="main-content">
    <header class="top-nav">
        <h5 class="fw-bold mb-0">System Overview</h5>
        <div class="d-flex align-items-center">
            <span class="me-3 fw-bold small text-muted">India Standard Time</span>
            <img src="../assets/uploads/profiles/admin.png" class="rounded-circle border" width="40" height="40">
        </div>
    </header>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-bold">TOTAL VEHICLES</small>
                        <h2 class="fw-800 mb-0"><?= $total_vehicles ?></h2>
                    </div>
                    <div class="icon-box bg-success-subtle text-success"><i class="fa fa-car-side"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-bold">ACTIVE BOOKINGS</small>
                        <h2 class="fw-800 mb-0"><?= $active_bookings ?></h2>
                    </div>
                    <div class="icon-box bg-primary-subtle text-primary"><i class="fa fa-calendar-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-bold">REVENUE (₹)</small>
                        <h2 class="fw-800 mb-0">₹<?= number_format($total_revenue, 0) ?></h2>
                    </div>
                    <div class="icon-box bg-warning-subtle text-warning"><i class="fa fa-indian-rupee-sign"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-bold">PENDING REVIEWS</small>
                        <h2 class="fw-800 mb-0"><?= $pending_feedback ?></h2>
                    </div>
                    <div class="icon-box bg-info-subtle text-info"><i class="fa fa-comments"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="table-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Recent Nationwide Bookings</h5>
                    <a href="manage_bookings.php" class="btn btn-sm btn-light rounded-pill">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="small text-muted text-uppercase">
                            <tr>
                                <th>Booking #</th>
                                <th>Customer</th>
                                <th>Vehicle</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $recent = $conn->query("SELECT b.*, u.name, v.model FROM bookings b JOIN users u ON b.user_id = u.id JOIN vehicles v ON b.vehicle_id = v.id ORDER BY b.created_at DESC LIMIT 6");
                            while($row = $recent->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold text-success">#<?= $row['booking_no'] ?></td>
                                <td><?= $row['name'] ?></td>
                                <td><?= $row['model'] ?></td>
                                <td class="fw-bold">₹<?= number_format($row['total_amount'], 0) ?></td>
                                <td><span class="status-pill bg-success-subtle text-success"><?= $row['status'] ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="table-card">
                <h5 class="fw-bold mb-4">Top Regional Hubs</h5>
                <?php 
                $hubs = $conn->query("SELECT hub_city, COUNT(*) as count FROM vehicles GROUP BY hub_city ORDER BY count DESC LIMIT 5");
                while($h = $hubs->fetch_assoc()): ?>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center">
                        <div class="p-2 bg-light rounded-3 me-3"><i class="fa fa-location-dot text-success"></i></div>
                        <span class="fw-bold small"><?= $h['hub_city'] ?></span>
                    </div>
                    <span class="badge bg-light text-dark border"><?= $h['count'] ?> Vehicles</span>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>