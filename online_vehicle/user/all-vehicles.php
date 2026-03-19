<?php
require_once '../config/db.php';

/** * THE NATIONAL QUERY: 
 * We remove the "WHERE hub_city = ..." restriction to show everything.
 * We join categories to get the category name for the badge.
 */
$v_query = "SELECT v.*, c.name as cat_name 
            FROM vehicles v 
            LEFT JOIN categories c ON v.vehicle_type = c.name 
            WHERE v.availability_status = 'free'
            ORDER BY v.id DESC";

$vehicles = $conn->query($v_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>National Fleet | Drive Green India</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --p-green: #2d6a4f; --light-bg: #f8faf9; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--light-bg); }
        
        .navbar { background: white; border-bottom: 1px solid #eee; padding: 15px 0; }
        .navbar-brand { font-weight: 800; color: var(--p-green) !important; font-size: 1.6rem; }

        /* Vehicle Card Styling */
        .v-card { 
            background: white; border-radius: 24px; border: 1px solid #eee; 
            transition: 0.3s; overflow: hidden; height: 100%; display: flex; flex-direction: column;
        }
        .v-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
        .card-img-top { height: 200px; object-fit: cover; width: 100%; }
        .price-tag { font-size: 1.6rem; font-weight: 800; color: var(--p-green); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fa-solid fa-leaf me-2"></i>DRIVE GREEN</a>
        <div class="ms-auto">
            <a href="index.php" class="btn btn-outline-success rounded-pill px-4 fw-bold me-2">Search Hubs</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Explore Our Full Fleet</h1>
        <p class="text-muted">Available across all 80 Indian Hubs</p>
    </div>

    <div class="row g-4">
        <?php if($vehicles && $vehicles->num_rows > 0): while($car = $vehicles->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4">
                <div class="v-card shadow-sm">
                    <img src="../assets/uploads/cars/<?= $car['vehicle_image'] ?>" class="card-img-top" loading="lazy">
                    
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                                <?= strtoupper($car['vehicle_type']) ?>
                            </span>
                            <span class="text-muted small fw-bold">
                                <i class="fa fa-location-dot text-success me-1"></i> <?= $car['hub_city'] ?>
                            </span>
                        </div>
                        
                        <h4 class="fw-bold mb-1"><?= htmlspecialchars($car['model']) ?></h4>
                        <p class="text-muted small mb-4"><?= $car['body_type'] ?> • <?= $car['seating_capacity'] ?> Seats</p>
                        
                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <span class="price-tag">₹<?= number_format($car['price_per_day'], 0) ?></span>
                                <small class="text-muted">/day</small>
                            </div>
                            <a href="booking-confirm.php?id=<?= $car['id'] ?>&start=<?= date('Y-m-d') ?>&end=<?= date('Y-m-d', strtotime('+1 day')) ?>" class="btn btn-success px-4 rounded-pill fw-bold">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; else: ?>
            <div class="col-12 text-center py-5">
                <h3 class="text-muted">No vehicles are currently available.</h3>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>