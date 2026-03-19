<?php
session_start();
require_once '../config/db.php';

// Fetch hubs for the dropdown
$hubs_query = "SELECT * FROM hubs ORDER BY city_name ASC";
$hubs_result = $conn->query($hubs_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Drive Green | Eco-Friendly Vehicle Rentals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --p-green: #2d6a4f; --accent: #52b788; --light-bg: #f8faf9; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--light-bg); }
        
        /* HERO SECTION */
        .hero-section { background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?q=80&w=2070'); background-size: cover; background-position: center; height: 85vh; color: white; display: flex; align-items: center; justify-content: center; text-align: center; }
        
        /* SEARCH BAR */
        .search-box { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.15); margin-top: -80px; position: relative; z-index: 10; width: 85%; max-width: 1000px; }
        
        /* CATEGORY CARDS */
        .cat-card { background: white; border: 1px solid #eee; border-radius: 20px; padding: 30px; transition: 0.3s; cursor: pointer; text-align: center; }
        .cat-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.08); border-color: var(--accent); }
        .cat-icon { font-size: 2.5rem; color: var(--p-green); margin-bottom: 20px; }
        
        /* BIG FOOTER */
        footer { background: #1a1a1a; color: white; padding-top: 80px; }
        footer a { color: #999; text-decoration: none; transition: 0.3s; }
        footer a:hover { color: var(--accent); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-800 text-success fs-3" href="index.php"><i class="fa-solid fa-leaf me-2"></i>DRIVE GREEN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 fw-bold">
                <li class="nav-item"><a class="nav-link active text-success" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="vehicles.php">Fleet</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
            </ul>
            <div class="ms-3">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-dark rounded-pill px-4">Dashboard</a>
                <?php else: ?>
                    <a href="../auth/auth.php" class="btn btn-success rounded-pill px-4">Login / Join</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="hero-section">
    <div class="container">
        <h1 class="display-3 fw-800 mb-3">Drive the Future. Today.</h1>
        <p class="lead mb-0 opacity-75">India's largest network of Eco-Friendly Self-Drive Rentals.</p>
    </div>
</div>

<div class="container d-flex justify-content-center">
    <div class="search-box">
        <form action="vehicles.php" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="fw-bold small text-muted mb-1">PICKUP HUB</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fa fa-map-marker-alt text-success"></i></span>
                    <select name="location" class="form-select border-start-0 ps-0" style="border-left: none;">
                        <option value="">Select City</option>
                        <?php
                        if ($hubs_result->num_rows > 0) {
                            while($hub = $hubs_result->fetch_assoc()) {
                                echo '<option value="' . $hub['city_name'] . '">' . $hub['city_name'] . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="fw-bold small text-muted mb-1">START DATE</label>
                <input type="date" name="pickup_date" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-3">
                <label class="fw-bold small text-muted mb-1">END DATE</label>
                <input type="date" name="dropoff_date" class="form-control" value="<?= date('Y-m-d', strtotime('+1 day')) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-success w-100 py-2 fw-bold rounded-3">SEARCH RIDE</button>
            </div>
        </form>
    </div>
</div>

<div class="container py-5 mt-5">
    <div class="text-center mb-5">
        <h2 class="fw-800">Browse by Category</h2>
        <p class="text-muted">Pick the perfect ride for your lifestyle</p>
    </div>
    
    <div class="row g-4 justify-content-center">
        <?php 
        $cats = ['Car' => 'fa-car', 'Bike' => 'fa-motorcycle', 'Bus' => 'fa-bus', 'Scooter' => 'fa-bolt'];
        foreach($cats as $name => $icon): 
        ?>
        <div class="col-md-3 col-6">
            <a href="category.php?type=<?= $name ?>" class="text-decoration-none text-dark">
                <div class="cat-card h-100">
                    <i class="fa <?= $icon ?> cat-icon"></i>
                    <h5 class="fw-bold mb-1"><?= $name ?></h5>
                    <p class="small text-muted mb-3">Explore our latest fleet</p>
                    <span class="btn btn-outline-success rounded-pill btn-sm px-4">View Models</span>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="bg-white py-5" id="about">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?q=80&w=2070" class="img-fluid rounded-4 shadow-lg" alt="About Us">
            </div>
            <div class="col-md-6 ps-md-5">
                <h6 class="text-success fw-bold uppercase ls-2">WHO WE ARE</h6>
                <h2 class="fw-800 display-5 mb-4">Driving India Towards a Greener Tomorrow</h2>
                <p class="text-muted lead mb-4">We aren't just a rental company; we are a movement. With over 500+ EVs and Hybrids across 80 cities, Drive Green is committed to reducing carbon footprints while providing luxury and comfort.</p>
                <a href="vehicles.php" class="btn btn-dark rounded-pill px-5 mt-4">Read Our Story</a>
            </div>
        </div>
    </div>
</div>

<div class="container py-5 mt-3">
    <div class="text-center mb-5">
        <h6 class="text-success fw-bold uppercase ls-2">TESTIMONIALS</h6>
        <h2 class="fw-800">Trusted by Our Riders</h2>
    </div>

    <div class="row g-4 justify-content-center">
        <?php
        $feed_query = "SELECT f.*, u.name, u.profile_pic FROM feedback f 
                       JOIN users u ON f.user_id = u.id 
                       ORDER BY f.created_at DESC LIMIT 3";
        $feed_res = $conn->query($feed_query);

        if ($feed_res && $feed_res->num_rows > 0) {
            while ($row = $feed_res->fetch_assoc()) {
    // 1. Define the folder where images live
                $folder = "assets/images/"; 
                
                // 2. Get the image name from DB
                $img_name = $row['profile_pic'];

                // 3. Construct path or use default if empty/missing
                if (!empty($img_name) && file_exists($folder . $img_name)) {
                    $pic_path = $folder . $img_name;
                } else {
                    // Fallback to a generic icon if image is missing
                    $pic_path = "https://cdn-icons-png.flaticon.com/512/149/149071.png";
                }
     ?>
                <div class="col-md-4">
                    <div class="p-4 border rounded-4 h-100 bg-white shadow-sm position-relative">
                        <div class="position-absolute top-0 end-0 p-4 text-success opacity-25">
                            <i class="fa-solid fa-quote-right fa-2x"></i>
                        </div>
                        <div class="d-flex align-items-center mb-4">
                            <img src="<?= $pic_path ?>" class="rounded-circle me-3 border" width="60" height="60" style="object-fit: cover;">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($row['name']) ?></h6>
                                <div class="text-warning small">
                                    <?php for($i=1; $i<=5; $i++) echo ($i <= $row['rating']) ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star text-muted opacity-25"></i>'; ?>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted fst-italic mb-0" style="line-height: 1.6;">"<?= htmlspecialchars($row['comment']) ?>"</p>
                        <small class="text-muted opacity-50 d-block mt-3 text-end"><?= date('M d, Y', strtotime($row['created_at'])) ?></small>
                    </div>
                </div>
                <?php
            }
        } else {
            echo '<div class="col-12 text-center py-5"><h5 class="text-muted">No reviews yet. Book a ride and be the first!</h5></div>';
        }
        ?>
    </div>
</div>

<footer>
    <div class="container pb-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <h3 class="fw-800 text-success mb-3"><i class="fa-solid fa-leaf me-2"></i>DRIVE GREEN</h3>
                <p class="text-muted opacity-75">Premium eco-friendly vehicle rentals available across India.</p>
                <div class="d-flex gap-3 mt-4">
                    <a href="#" class="text-white"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-instagram fa-lg"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="fw-bold mb-4 text-white">COMPANY</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="fw-bold mb-4 text-white">SUPPORT</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Terms</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6 class="fw-bold mb-4 text-white">NEWSLETTER</h6>
                <form class="d-flex gap-2">
                    <input type="email" class="form-control rounded-pill" placeholder="Email Address">
                    <button class="btn btn-success rounded-pill px-4">Go</button>
                </form>
            </div>
        </div>
    </div>
    <div class="border-top border-secondary py-4 text-center">
        <p class="mb-0 text-muted small">&copy; 2026 Drive Green India Pvt Ltd. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>