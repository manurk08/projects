<?php
require_once '../config/db.php';

// Security: Ensure user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/auth.php");
    exit();
}

$u_id = $_SESSION['user_id'];

// Fetch User Data
$user_res = $conn->query("SELECT * FROM users WHERE id = $u_id");
$user = $user_res->fetch_assoc();

// Fetch Booking Statistics
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE user_id = $u_id")->fetch_assoc()['count'];
$active_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE user_id = $u_id AND status IN ('confirmed', 'return_pending')")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Drive Green India</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root { --p-green: #2d6a4f; --accent: #52b788; --light-bg: #f8faf9; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--light-bg); color: #333; }
        
        /* Sidebar Styling */
        .sidebar { width: 280px; background: white; height: 100vh; position: fixed; border-right: 1px solid #eee; padding: 30px; }
        .nav-link { color: #666; font-weight: 600; padding: 12px 20px; border-radius: 12px; margin-bottom: 5px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: var(--p-green); color: white !important; }
        
        .main-content { margin-left: 280px; padding: 40px; }
        /* Star Rating Styles for Dashboard */
            .star-rating {
                direction: rtl; /* Right to left to make the filling logic easier */
                display: inline-flex;
                font-size: 2rem;
            }
            .star-rating input {
                display: none;
            }
            .star-rating label {
                color: #ddd; /* Grey by default */
                cursor: pointer;
                transition: color 0.2s;
            }
            .star-rating label:hover,
            .star-rating label:hover ~ label,
            .star-rating input:checked ~ label {
                color: #ffc107; /* Yellow when hovered or clicked */
            }
        /* Stats Cards */
        .stat-card { background: white; border-radius: 24px; padding: 25px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .icon-box { width: 50px; height: 50px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        
        /* Table Styling */
        .glass-table-card { background: white; border-radius: 24px; padding: 30px; box-shadow: 0 15px 35px rgba(0,0,0,0.05); }
        .table thead th { border-top: none; color: #999; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; }
        .vehicle-img { width: 60px; height: 40px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>

<div class="sidebar d-none d-lg-block">
    <a class="navbar-brand h4 fw-800 text-success mb-5 d-block" href="index.php">
        <i class="fa-solid fa-leaf me-2"></i>DRIVE GREEN
    </a>
    <nav class="nav flex-column mt-4">
        
        <a class="nav-link" href="index.php"><i class="fa fa-th-large me-2"></i> Home</a>
        <a class="nav-link hover" href="dashboard.php"><i class="fa fa-th-large me-2"></i> Dashboard</a>

        <a class="nav-link" href="vehicles.php"><i class="fa fa-car me-2"></i> Book a Ride</a>
        <a class="nav-link" href="profile-settings.php"><i class="fa fa-user-gear me-2"></i> Settings</a>
        <a class="nav-link text-danger mt-5" href="../auth/logout.php"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-800">Welcome back, <?= htmlspecialchars($user['name']) ?>!</h2>
            <p class="text-muted">Manage your green journeys and fleet rentals.</p>
        </div>
        <img src="../assets/uploads/profiles/<?= $user['profile_pic'] ?? 'default.png' ?>" class="rounded-circle shadow-sm" width="55" height="55" loading="lazy">
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center">
                <div class="icon-box bg-success-subtle text-success me-3"><i class="fa fa-calendar-check"></i></div>
                <div><h4 class="fw-bold mb-0"><?= $total_bookings ?></h4><small class="text-muted">Total Trips</small></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center border-start border-success border-4">
                <div class="icon-box bg-primary-subtle text-primary me-3"><i class="fa fa-route"></i></div>
                <div><h4 class="fw-bold mb-0"><?= $active_bookings ?></h4><small class="text-muted">Active Rentals</small></div>
            </div>
        </div>
    </div>

    <div class="glass-table-card">
        <h5 class="fw-bold mb-4">My Recent Bookings</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Vehicle</th>
                        <th>Trip Dates</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $bookings = $conn->query("SELECT b.*, v.model, v.vehicle_image, v.hub_city 
                                             FROM bookings b 
                                             JOIN vehicles v ON b.vehicle_id = v.id 
                                             WHERE b.user_id = $u_id 
                                             ORDER BY b.created_at DESC");
                    
                    if($bookings->num_rows > 0):
                        while($row = $bookings->fetch_assoc()): 
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="../assets/uploads/cars/<?= $row['vehicle_image'] ?>" class="vehicle-img me-3 border" loading="lazy">
                                <div>
                                    <div class="fw-bold"><?= htmlspecialchars($row['model']) ?></div>
                                    <small class="text-muted"><i class="fa fa-location-dot me-1"></i> <?= $row['hub_city'] ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <small class="fw-bold"><?= date('d M', strtotime($row['pickup_date'])) ?> - <?= date('d M', strtotime($row['dropoff_date'])) ?></small>
                        </td>
                        <td class="fw-bold text-success">₹<?= number_format($row['total_amount'], 0) ?></td>
                        <td>
                            <?php if($row['status'] == 'confirmed'): ?>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3">Confirmed</span>
                            <?php elseif($row['status'] == 'return_pending'): ?>
                                <span class="badge bg-warning-subtle text-warning rounded-pill px-3">Return Pending</span>
                            <?php else: ?>
                                <span class="badge bg-light text-muted rounded-pill px-3"><?= ucfirst($row['status']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($row['status'] == 'confirmed'): ?>
                                <form action="../api/request_return.php" method="POST">
                                    <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold" onclick="return confirm('Initiate return request at the Hub?')">
                                        Return Ride
                                    </button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-light btn-sm rounded-pill px-3 disabled">No Action</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">No rides booked yet. <a href="vehicles.php">Book now</a></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card border-0 shadow-sm rounded-4 mt-4">
    <div class="card-body p-4 text-center">
        <h5 class="fw-bold mb-2">Rate Your Experience</h5>
        <p class="text-muted small">How was your journey with Drive Green?</p>
        
        <form action="../api/submit_feedback.php" method="POST">
            <div class="mb-3">
                <div class="star-rating">
                    <input type="radio" name="rating" id="star5" value="5">
                    <label for="star5" title="Excellent"><i class="fa-solid fa-star"></i></label>
                    
                    <input type="radio" name="rating" id="star4" value="4">
                    <label for="star4" title="Good"><i class="fa-solid fa-star"></i></label>
                    
                    <input type="radio" name="rating" id="star3" value="3">
                    <label for="star3" title="Average"><i class="fa-solid fa-star"></i></label>
                    
                    <input type="radio" name="rating" id="star2" value="2">
                    <label for="star2" title="Poor"><i class="fa-solid fa-star"></i></label>
                    
                    <input type="radio" name="rating" id="star1" value="1">
                    <label for="star1" title="Terrible"><i class="fa-solid fa-star"></i></label>
                </div>
            </div>

            <div class="mb-3">
                <textarea name="comment" class="form-control bg-light border-0" rows="3" placeholder="Write a short review..." required></textarea>
            </div>
            
            <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold">Submit Review</button>
        </form>
    </div>
</div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>