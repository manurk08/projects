<?php
require_once '../config/db.php'; // Contains mysqli $conn and session_start()

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/auth.php");
    exit();
}

$user_id = $_SESSION['user_id'];
// Fetch user details
$user_res = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_res->fetch_assoc(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Drive Green</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #2d6a4f;
            --accent-green: #52b788;
            --dark-green: #1b4332;
            --light-mint: #f0f7f4;
            --sidebar-width: 280px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            margin: 0;
        }

        /* Fixed Top Navigation Bar */
        .main-navbar {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1100;
        }
        .navbar-brand { font-weight: 800; color: var(--primary-green) !important; font-size: 1.5rem; }

        /* Full Height Sidebar like Amazon/Klook Admin Panels */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 60px; /* Offset for top nav */
            background: white;
            border-right: 1px solid #e2e8f0;
            padding: 2rem 1.5rem;
            z-index: 1000;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            margin-top: 60px; /* Offset for top nav */
        }

        /* Modern Nav Bar */
        .top-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 2rem;
            border-radius: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Sidebar Links */
        .nav-brand-sidebar { font-weight: 800; color: var(--primary-green); font-size: 1.2rem; margin-bottom: 2rem; display: block; text-decoration: none; }
        .side-link {
            display: flex;
            align-items: center;
            padding: 0.8rem 1rem;
            color: #64748b;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            transition: 0.3s;
            font-weight: 600;
        }
        .side-link:hover, .side-link.active {
            background: var(--light-mint);
            color: var(--primary-green);
        }
        .side-link i { margin-right: 12px; font-size: 1.2rem; }

        /* Dashboard Cards */
        .glass-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Interactive Star Rating */
        .rating-wrapper {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            gap: 10px;
        }
        .rating-wrapper input { display: none; }
        .rating-wrapper label {
            font-size: 2rem;
            color: #cbd5e1;
            cursor: pointer;
            transition: 0.2s;
        }
        .rating-wrapper label:hover,
        .rating-wrapper label:hover ~ label,
        .rating-wrapper input:checked ~ label {
            color: #fbbf24;
        }

        .btn-green {
            background: var(--primary-green);
            color: white;
            border-radius: 12px;
            padding: 12px;
            border: none;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-green:hover { background: var(--dark-green); transform: translateY(-2px); }

        /* Status Badges */
        .badge-confirmed { background: #dcfce7; color: #166534; padding: 6px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; }
    </style>
</head>
<body>

<nav class="main-navbar">
    <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="index.php"><i class="fa-solid fa-leaf me-2"></i>Drive Green</a>
        <div class="d-flex align-items-center">
            <span class="me-3 small fw-bold text-muted">India | Tamil Nadu | Coimbatore</span>
            <a href="../auth/logout.php" class="btn btn-sm btn-outline-danger rounded-pill px-3">Logout</a>
        </div>
    </div>
</nav>

<aside class="sidebar d-none d-lg-block">
    <a href="index.php" class="nav-brand-sidebar"><i class="fa-solid fa-gauge-high me-2"></i>Control Panel</a>
    
    <nav>
        <a href="index.php" class="side-link"><i class="fa-solid fa-house"></i> Home</a>
        <a href="dashboard.php" class="side-link active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="profile.php" class="side-link"><i class="fa-solid fa-user-gear"></i> Profile Setup</a>
        <a href="bookings.php" class="side-link"><i class="fa-solid fa-car"></i> My Bookings</a>
        <a href="feedback.php" class="side-link"><i class="fa-solid fa-comment-dots"></i> My Reviews</a>
        <hr class="my-4">
        <a href="../auth/logout.php" class="side-link text-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>
</aside>

<main class="main-content">
    
    <header class="top-nav">
        <h4 class="fw-bold mb-0">Overview</h4>
        <div class="d-flex align-items-center">
            <span class="me-3 fw-600">Hi, <?= htmlspecialchars($user['name']) ?></span>
            <img src="../assets/uploads/profiles/<?= $user['profile_pic'] ?>" class="rounded-circle" width="45" height="45" style="object-fit: cover; border: 2px solid var(--accent-green);">
        </div>
    </header>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="glass-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Recent Activity</h5>
                    <a href="bookings.php" class="text-success text-decoration-none small fw-bold">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th>BOOKING #</th>
                                <th>MODEL</th>
                                <th>DATE</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $res = $conn->query("SELECT b.*, v.model FROM bookings b LEFT JOIN vehicles v ON b.vehicle_id = v.id WHERE b.user_id = $user_id ORDER BY b.created_at DESC LIMIT 5");
                            while($row = $res->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-bold text-primary">#<?= $row['booking_no'] ?></td>
                                    <td><?= $row['model'] ?? '<span class="text-muted">Auto-Assigning...</span>' ?></td>
                                    <td class="small"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                                    <td><span class="badge-confirmed"><?= ucfirst($row['status']) ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass-card">
                <h5 class="fw-bold mb-3">Rate Your Trip</h5>
                <p class="text-muted small mb-4">Your feedback helps us grow greener.</p>
                
                <form action="../api/submit_feedback.php" method="POST">
                    <div class="rating-wrapper mb-4">
                        <input type="radio" name="rating" id="star5" value="5" required><label for="star5" class="fa-solid fa-star"></label>
                        <input type="radio" name="rating" id="star4" value="4"><label for="star4" class="fa-solid fa-star"></label>
                        <input type="radio" name="rating" id="star3" value="3"><label for="star3" class="fa-solid fa-star"></label>
                        <input type="radio" name="rating" id="star2" value="2"><label for="star2" class="fa-solid fa-star"></label>
                        <input type="radio" name="rating" id="star1" value="1"><label for="star1" class="fa-solid fa-star"></label>
                    </div>
                    
                    <div class="mb-3">
                        <textarea name="comment" class="form-control border-0 bg-light" rows="4" placeholder="Share your experience..." style="border-radius: 12px;"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-green w-100">Submit Review</button>
                </form>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>