<?php 
require_once 'config/db.php'; 
// Ensure user is logged in (User side auth)
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$u = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

// Logic for Profile Update
if(isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $conn->query("UPDATE users SET name='$name', phone='$phone' WHERE id=$user_id");
    header("Location: my-account.php?msg=Profile Updated");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Account | Drive Green</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --p-green: #2d6a4f; --soft-bg: #f8fafc; }
        body { background-color: var(--soft-bg); font-family: 'Plus Jakarta Sans', sans-serif; }
        .account-card { background: white; border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .nav-pills .nav-link { color: #64748b; font-weight: 600; border-radius: 10px; padding: 12px 20px; }
        .nav-pills .nav-link.active { background-color: var(--p-green); color: white; }
        .booking-item { border-left: 4px solid var(--p-green); background: #fff; transition: 0.3s; }
        .booking-item:hover { transform: translateX(5px); }
        .status-badge { font-size: 0.75rem; padding: 5px 12px; border-radius: 50px; font-weight: 700; text-transform: uppercase; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">DRIVE<span class="text-success">GREEN</span></a>
        <a href="auth/logout.php" class="btn btn-outline-light btn-sm rounded-pill">Logout</a>
    </div>
</nav>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="account-card p-4">
                <div class="text-center mb-4">
                    <img src="assets/uploads/profiles/<?= $u['profile_pic'] ?>" class="rounded-circle border mb-3" width="80" height="80" style="object-fit: cover;">
                    <h6 class="fw-bold mb-0"><?= $u['name'] ?></h6>
                    <small class="text-muted"><?= $u['email'] ?></small>
                </div>
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist">
                    <button class="nav-link active mb-2 text-start" data-bs-toggle="pill" data-bs-target="#bookings" type="button"><i class="fa fa-calendar-check me-2"></i> My Bookings</button>
                    <button class="nav-link mb-2 text-start" data-bs-toggle="pill" data-bs-target="#settings" type="button"><i class="fa fa-user-cog me-2"></i> Settings</button>
                    <a href="contact.php" target="_blank" class="nav-link text-start"><i class="fa fa-headset me-2"></i> Help Center</a>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="tab-content" id="v-pills-tabContent">
                
                <div class="tab-pane fade show active" id="bookings">
                    <h4 class="fw-bold mb-4">Your Rental History</h4>
                    <?php 
                    $bookings = $conn->query("SELECT b.*, v.model, v.vehicle_image FROM bookings b JOIN vehicles v ON b.vehicle_id = v.id WHERE b.user_id = $user_id ORDER BY b.id DESC");
                    if($bookings->num_rows > 0):
                    while($b = $bookings->fetch_assoc()): ?>
                        <div class="account-card p-3 mb-3 booking-item">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="assets/uploads/cars/<?= $b['vehicle_image'] ?>" class="img-fluid rounded border">
                                </div>
                                <div class="col-md-4">
                                    <div class="fw-bold"><?= $b['model'] ?></div>
                                    <small class="text-muted">Booking #<?= $b['booking_no'] ?></small>
                                </div>
                                <div class="col-md-3">
                                    <div class="small text-muted">Trip Dates</div>
                                    <div class="small fw-bold"><?= date('M d', strtotime($b['pickup_date'])) ?> - <?= date('M d', strtotime($b['dropoff_date'])) ?></div>
                                </div>
                                <div class="col-md-3 text-end">
                                    <span class="status-badge bg-success-subtle text-success"><?= $b['status'] ?></span>
                                    <a href="invoice.php?id=<?= $b['id'] ?>" target="_blank" class="btn btn-sm btn-light ms-2"><i class="fa fa-file-invoice"></i></a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; else: ?>
                        <div class="text-center py-5 account-card">
                            <p class="text-muted">No bookings found. Ready for a road trip?</p>
                            <a href="vehicles.php" class="btn btn-success rounded-pill px-4">Browse Cars</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="tab-pane fade" id="settings">
                    <div class="account-card p-4">
                        <h4 class="fw-bold mb-4">Profile Settings</h4>
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Full Name</label>
                                    <input type="text" name="name" class="form-control" value="<?= $u['name'] ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Phone Number</label>
                                    <input type="text" name="phone" class="form-control" value="<?= $u['phone'] ?>" placeholder="Add Phone">
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" name="update_profile" class="btn btn-success rounded-pill px-4">Save Changes</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>