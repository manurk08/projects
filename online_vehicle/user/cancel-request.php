<?php 
require_once 'config/db.php'; 
$id = $_GET['id'];
if(isset($_POST['cancel'])){
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    $conn->query("UPDATE bookings SET status='cancelled', cancel_reason='$reason' WHERE id=$id");
    header("Location: my-bookings.php?msg=Cancelled");
}
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="card border-0 shadow mx-auto" style="max-width: 450px; border-radius: 20px;">
            <div class="card-body p-4 text-center">
                <h4 class="fw-bold text-danger">Cancel Booking?</h4>
                <p class="text-muted small">Please tell us why you are cancelling.</p>
                <form method="POST">
                    <textarea name="reason" class="form-control mb-3" rows="3" placeholder="Reason..." required></textarea>
                    <button type="submit" name="cancel" class="btn btn-danger w-100 rounded-pill p-2">Confirm Cancellation</button>
                    <a href="my-bookings.php" class="btn btn-link text-muted mt-2">Go Back</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>