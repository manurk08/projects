<?php
require_once '../config/db.php';
// session_start();

// 1. Capture Filters
$location = isset($_GET['location']) ? htmlspecialchars($_GET['location']) : '';
$cat_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
$pickup_date = isset($_GET['pickup_date']) ? $_GET['pickup_date'] : date('Y-m-d');
$dropoff_date = isset($_GET['dropoff_date']) ? $_GET['dropoff_date'] : date('Y-m-d', strtotime('+1 day'));

// NEW: Capture the Toggle State
$show_available = isset($_GET['available_only']) ? true : false;
// Fetch all cities/hubs from the database
// CHANGE 'hub_name' to whatever your column name is (e.g., 'city', 'location', 'name')
$hubs_query = "SELECT * FROM hubs ORDER BY city_name ASC";
$hubs_result = $conn->query($hubs_query);
// 2. Base Query
$v_query = "SELECT v.*, c.name as category_name 
            FROM vehicles v 
            LEFT JOIN categories c ON v.vehicle_type = c.name 
            WHERE 1=1"; 

// 3. Apply Filters
if(!empty($location)) {
    $loc_filter = mysqli_real_escape_string($conn, $location);
    $v_query .= " AND v.hub_city LIKE '%$loc_filter%'";
}
if($cat_id > 0) {
    $v_query .= " AND c.id = $cat_id";
}

// TOGGLE LOGIC: If checked, hide booked cars
if($show_available) {
    $v_query .= " AND v.availability_status = 'free'";
}

$v_query .= " ORDER BY v.availability_status ASC, v.id DESC";
$vehicles = $conn->query($v_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fleet | Drive Green</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root { --p-green: #2d6a4f; --accent: #52b788; --light-bg: #f8faf9; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: white; color: #333; }
        
        .navbar { background: var(--p-green); padding: 15px 0; }
        .navbar-brand { font-weight: 800; color: white !important; font-size: 1.5rem; }
        .nav-link { color: rgba(255,255,255,0.85) !important; font-weight: 600; }
        
        /* Sidebar */
        .filter-sidebar { border-right: 1px solid #eee; min-height: 100vh; padding-right: 25px; background: #fff; }
        .filter-header { color: var(--p-green); font-weight: 800; font-size: 1.1rem; margin-bottom: 20px; border-bottom: 2px solid #eef2f0; padding-bottom: 10px; }
        .filter-section { margin-bottom: 25px; }
        .filter-title { font-size: 0.85rem; font-weight: 700; color: #666; text-transform: uppercase; margin-bottom: 10px; display: block; }
        
        /* Inputs & Toggles */
        .form-control { border-radius: 8px; border: 1px solid #eee; background: #fcfcfc; font-size: 0.9rem; padding: 10px; }
        .form-check-input:checked { background-color: var(--p-green); border-color: var(--p-green); }
        
        /* Available Toggle Switch */
        .form-switch .form-check-input { width: 3em; height: 1.5em; cursor: pointer; }
        .form-switch .form-check-label { font-weight: 700; margin-left: 10px; padding-top: 3px; cursor: pointer; }

        /* Vehicle Card */
        .v-card { border: 1px solid #eee; border-radius: 16px; overflow: hidden; transition: 0.3s; background: white; height: 100%; display: flex; flex-direction: column; position: relative; }
        .v-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.08); border-color: var(--accent); }
        
        .card-img-wrap { position: relative; height: 190px; overflow: hidden; }
        .card-img-top { width: 100%; height: 100%; object-fit: cover; transition: 0.3s; }
        
        /* Status Badge */
        .status-badge { position: absolute; top: 12px; right: 12px; font-size: 0.75rem; font-weight: 800; padding: 5px 12px; border-radius: 30px; text-transform: uppercase; z-index: 2; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .badge-free { background: #d8f3dc; color: #1b4332; }
        .badge-booked { background: #fff; color: #dc3545; border: 1px solid #dc3545; }

        /* Booked Visuals */
        .is-booked .card-img-top { filter: grayscale(100%); opacity: 0.7; }
        .is-booked .v-card { border-color: #eee !important; box-shadow: none !important; }
        
        .btn-book { background: var(--p-green); color: white; width: 100%; font-weight: 700; padding: 10px; border-radius: 12px; border: none; }
        .btn-disabled { background: #eee; color: #999; cursor: not-allowed; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="index.php"><i class="fa-solid fa-leaf me-2"></i>DRIVE GREEN</a>
        <div class="ms-auto">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="nav-link">My Dashboard</a>
            <?php else: ?>
                <a href="../auth/auth.php" class="nav-link">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container-fluid px-4 py-4">
    <div class="row">
        
        <div class="col-lg-2 d-none d-lg-block filter-sidebar">
            <div class="filter-header">Filter Fleet</div>
            
            <form action="vehicles.php" method="GET" id="filterForm">
                
                <div class="filter-section p-3 bg-light rounded-3 border">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" name="available_only" value="1" id="availToggle" <?= $show_available ? 'checked' : '' ?> onchange="this.form.submit()">
                        <label class="form-check-label text-success small" for="availToggle">Available Only</label>
                    </div>
                </div>

                <div class="filter-section">
                    <label for="location" class="form-label">Select City</label>
                        <select name="location" id="location" class="form-select" style="border-color: #28a745;">
                            <option value="">All Cities</option>
                            <?php
                            if ($hubs_result->num_rows > 0) {
                                while($hub = $hubs_result->fetch_assoc()) {
                                    // IMPORTANT: Replace 'hub_name' with your actual database column name
                                    $hub_name = $hub['city_name']; 
                                    
                                    // Keep selected after search
                                    $selected = (isset($_GET['location']) && $_GET['location'] == $hub_name) ? 'selected' : '';
                                    
                                    echo '<option value="' . $hub_name . '" ' . $selected . '>' . $hub_name . '</option>';
                                }
                            }
                            ?>
                        </select>         
            </div>

                <div class="filter-section">
                    <span class="filter-title">Dates</span>
                    <input type="date" name="pickup_date" class="form-control mb-2" value="<?= $pickup_date ?>">
                    <input type="date" name="dropoff_date" class="form-control" value="<?= $dropoff_date ?>">
                </div>

                <div class="filter-section">
                    <span class="filter-title">Vehicle Type</span>
                    <div class="d-flex flex-column gap-2 mt-2">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="category_id" value="0" id="cat_all" <?= $cat_id == 0 ? 'checked' : '' ?> onchange="this.form.submit()">
                            <label class="form-check-label small fw-bold" for="cat_all">All Models</label>
                        </div>
                        <?php 
                        $c_res = $conn->query("SELECT * FROM categories ORDER BY name");
                        while($c = $c_res->fetch_assoc()): 
                        ?>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="category_id" value="<?= $c['id'] ?>" id="cat_<?= $c['id'] ?>" <?= $cat_id == $c['id'] ? 'checked' : '' ?> onchange="this.form.submit()">
                            <label class="form-check-label small" for="cat_<?= $c['id'] ?>"><?= $c['name'] ?></label>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <button type="submit" class="btn btn-dark w-100 rounded-pill btn-sm">Apply Filters</button>
            </form>
        </div>

        <div class="col-lg-10 ps-lg-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div>
                    <h4 class="fw-800 mb-0 text-dark">
                        <?= $show_available ? 'Available Vehicles' : 'Full Fleet' ?>
                    </h4>
                    <?php if($show_available): ?>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Showing Free Cars Only</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row g-4">
                <?php if($vehicles && $vehicles->num_rows > 0): while($car = $vehicles->fetch_assoc()): 
                    $is_booked = ($car['availability_status'] != 'free');
                ?>
                    <div class="col-md-6 col-xl-4 <?= $is_booked ? 'is-booked' : '' ?>">
                        <div class="v-card">
                            <div class="card-img-wrap">
                                <img src="../assets/uploads/cars/<?= $car['vehicle_image'] ?>" class="card-img-top" loading="lazy">
                                <?php if($is_booked): ?>
                                    <span class="status-badge badge-booked">Out of Stock</span>
                                <?php else: ?>
                                    <span class="status-badge badge-free">Available</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="mb-2">
                                    <small class="text-success fw-bold text-uppercase ls-1" style="font-size:0.7rem;">
                                        <?= $car['vehicle_type'] ?>
                                    </small>
                                </div>
                                
                                <h5 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($car['model']) ?></h5>
                                <p class="text-muted small mb-3">
                                    <i class="fa fa-map-marker-alt me-1"></i> <?= $car['hub_city'] ?>
                                </p>
                                
                                <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                                    <div class="fw-800 text-success fs-5">₹<?= number_format($car['price_per_day']) ?><small class="text-muted fs-6 fw-normal">/day</small></div>

                                    <?php if($is_booked): ?>
                                        <button class="btn btn-disabled px-4" disabled>Booked</button>
                                    <?php else: ?>
                                        <a href="payment_gateway.php?id=<?= $car['id'] ?>&start=<?= $pickup_date ?>&end=<?= $dropoff_date ?>" class="btn btn-book px-4 shadow-sm">
                                            Book Now
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; else: ?>
                    <div class="col-12 py-5 text-center">
                        <i class="fa fa-filter fa-3x text-muted opacity-25 mb-3"></i>
                        <h4 class="fw-bold text-muted">No matches found.</h4>
                        <p class="text-muted">Try turning off "Available Only" or changing filters.</p>
                        <a href="vehicles.php" class="btn btn-outline-success rounded-pill mt-2">Reset Filters</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>