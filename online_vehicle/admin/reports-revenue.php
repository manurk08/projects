<?php 
require_once '../auth/auth_check.php'; 
require_once '../config/db.php'; 
include 'includes/header.php'; 
?>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="glass-card">
            <h3 class="fw-bold text-success mb-4">Financial Reports</h3>
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="p-4 bg-light rounded-4 border">
                        <small class="text-muted fw-bold">TOTAL REVENUE</small>
                        <?php $rev = $conn->query("SELECT SUM(total_price) as total FROM bookings WHERE status='completed'")->fetch_assoc(); ?>
                        <h2 class="fw-bold mt-2">₹<?= number_format($rev['total'], 0) ?></h2>
                    </div>
                </div>
            </div>
            <table class="table">
                <thead><tr><th>DATE</th><th>BOOKING #</th><th>HUB</th><th>AMOUNT</th></tr></thead>
                <tbody>
                    <?php 
                    $data = $conn->query("SELECT b.*, v.hub_city FROM bookings b JOIN vehicles v ON b.vehicle_id = v.id WHERE b.status='completed' ORDER BY b.id DESC");
                    while($r = $data->fetch_assoc()): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                        <td>#<?= $r['booking_no'] ?></td>
                        <td><?= $r['hub_city'] ?></td>
                        <td class="fw-bold text-success">₹<?= number_format($r['total_price'], 0) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>