<?php
require_once '../config/db.php';
// session_start();

// 1. Get the Type (Car, Bike, Bus)
$type = isset($_GET['type']) ? mysqli_real_escape_string($conn, $_GET['type']) : 'Car';

// 2. Fetch Vehicles of this Type ONLY
$sql = "SELECT * FROM vehicles WHERE vehicle_type = '$type'  ORDER BY price_per_day ASC";
$result = $conn->query($sql);

// 3. Dynamic Banner Data (Amazon Style)
$banners = [
    'Car' => ['title' => 'Premium Cars', 'desc' => 'Sedans, SUVs, and Hatchbacks for your family trips.', 'img' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&q=80&w=1000'],
    'Bike' => ['title' => 'Super Bikes & Scooters', 'desc' => 'Beat the traffic with our eco-friendly two-wheelers.', 'img' => 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&q=80&w=1000'],
    'Bus' => ['title' => 'Group Travel Buses', 'desc' => 'Comfortable buses for large groups and corporate events.', 'img' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&q=80&w=1000'],
    'Scooter' => ['title' => 'City Scooters', 'desc' => 'Zip around the city with zero emissions.', 'img' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&q=80&w=1000']
];

// Fallback if type not in array
$info = $banners[$type] ?? $banners['Car'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $type ?> Store | Drive Green</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --p-green: #2d6a4f; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8faf9; }
        
        /* Amazon-style Category Header */
        .cat-header { 
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?= $info['img'] ?>');
            background-size: cover; background-position: center;
            height: 300px; display: flex; align-items: center; justify-content: center; text-align: center; color: white;
            border-bottom: 5px solid var(--p-green);
        }
        
        /* Navbar */
        .navbar { background: white; border-bottom: 1px solid #eee; }
        .navbar-brand { font-weight: 800; color: var(--p-green) !important; }
        
        /* Cards */
        .v-card { background: white; border: 1px solid #eee; border-radius: 15px; transition: 0.3s; overflow: hidden; }
        .v-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); border-color: var(--p-green); }
        .card-img { height: 180px; object-fit: cover; width: 100%; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fa-solid fa-leaf me-2"></i>DRIVE GREEN</a>
        <a href="vehicles.php" class="btn btn-outline-dark rounded-pill btn-sm ms-auto">View All Vehicles</a>
    </div>
</nav>

<div class="cat-header mb-5">
    <div class="container">
        <h1 class="display-4 fw-800"><?= $info['title'] ?></h1>
        <p class="lead opacity-75"><?= $info['desc'] ?></p>
    </div>
</div>

<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Results for "<?= $type ?>"</h4>
        <span class="text-muted"><?= $result->num_rows ?> Items found</span>
    </div>

    <div class="row g-4">
        <?php if($result && $result->num_rows > 0): while($row = $result->fetch_assoc()): ?>
            <div class="col-md-3 col-6"> <div class="v-card h-100">
                    <img src="../assets/uploads/cars/<?= $row['vehicle_image'] ?>" class="card-img" loading="lazy">
                    <div class="p-3">
                        <div class="text-muted small text-uppercase fw-bold mb-1"><?= $row['hub_city'] ?></div>
                        <h6 class="fw-bold text-dark mb-1"><?= $row['model'] ?></h6>
                        <div class="small text-muted mb-3"><?= $row['body_type'] ?> • <?= $row['seating_capacity'] ?> Seats</div>
                        
                        <div class="d-flex justify-content-between align-items-center border-top pt-3">
                            <h5 class="fw-800 text-success mb-0">₹<?= $row['price_per_day'] ?></h5>
                            <a href="payment_gateway.php?id=<?= $row['id'] ?>" class="btn btn-dark btn-sm rounded-pill px-3">Book</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; else: ?>
            <div class="col-12 text-center py-5">
                <i class="fa fa-folder-open fa-3x text-muted opacity-25 mb-3"></i>
                <h3 class="text-muted">Out of Stock</h3>
                <p>We currently don't have any <?= $type ?>s available.</p>
                <a href="vehicles.php" class="btn btn-success rounded-pill mt-2">Check Other Vehicles</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>