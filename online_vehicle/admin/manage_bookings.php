<?php 
require_once '../config/db.php'; 
include 'includes/header.php'; 
?>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-800 mb-0">Booking Management</h3>
                    <p class="text-muted small">Monitor active trips and process vehicle returns.</p>
                </div>
                <div class="btn-group">
                    <a href="manage_bookings.php" class="btn btn-outline-success btn-sm active">All</a>
                    <a href="manage_bookings.php?status=return_pending" class="btn btn-outline-warning btn-sm">Returns Pending</a>
                    <a href="manage_bookings.php?status=confirmed" class="btn btn-outline-primary btn-sm">Active</a>
                </div>
            </div>

            <?php if(isset($_GET['msg'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa fa-check-circle me-2"></i> <?= htmlspecialchars(urldecode($_GET['msg'])) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead class="text-muted small bg-light">
                        <tr>
                            <th>BOOKING ID</th>
                            <th>CUSTOMER</th>
                            <th>VEHICLE</th>
                            <th>DATES</th>
                            <th>AMOUNT</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Filter Logic
                        $filter = "";
                        if(isset($_GET['status'])) {
                            $s = mysqli_real_escape_string($conn, $_GET['status']);
                            $filter = "WHERE b.status = '$s'";
                        }

                        // Join Bookings, Users, and Vehicles
                        // We alias 'u.phone' as 'contact_no' so the rest of your HTML code works without changes
                        $sql = "SELECT b.*, u.name as user_name, u.phone as contact_no, v.model, v.vehicle_image, v.hub_city 
                                FROM bookings b 
                                JOIN users u ON b.user_id = u.id 
                                JOIN vehicles v ON b.vehicle_id = v.id 
                                $filter 
                                ORDER BY b.created_at DESC";
                        
                        $res = $conn->query($sql);

                        if($res && $res->num_rows > 0):
                            while($b = $res->fetch_assoc()): 
                        ?>
                        <tr>
                            <td class="fw-bold text-success">#<?= $b['booking_no'] ?></td>
                            
                            <td>
                                <div class="fw-bold"><?= htmlspecialchars($b['user_name']) ?></div>
                                <small class="text-muted"><i class="fa fa-phone me-1"></i> <?= $b['contact_no'] ?></small>
                            </td>
                            
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="../assets/uploads/cars/<?= $b['vehicle_image'] ?>" class="rounded border me-2" width="50" height="35" style="object-fit: cover;" loading="lazy">
                                    <div>
                                        <div class="small fw-bold"><?= htmlspecialchars($b['model']) ?></div>
                                        <small class="text-muted" style="font-size: 0.75rem;"><?= $b['hub_city'] ?></small>
                                    </div>
                                </div>
                            </td>
                            
                            <td>
                                <div class="small fw-bold text-dark"><?= date('d M', strtotime($b['pickup_date'])) ?> <i class="fa fa-arrow-right text-muted mx-1"></i> <?= date('d M', strtotime($b['dropoff_date'])) ?></div>
                                <?php if($b['actual_return_date']): ?>
                                    <small class="text-danger d-block">Returned: <?= date('d M H:i', strtotime($b['actual_return_date'])) ?></small>
                                <?php endif; ?>
                            </td>
                            
                            <td>
                                <div class="fw-bold">₹<?= number_format($b['total_amount']) ?></div>
                                <?php if($b['penalty_amount'] > 0): ?>
                                    <small class="badge bg-danger-subtle text-danger border border-danger-subtle">+ ₹<?= $b['penalty_amount'] ?> Fine</small>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php 
                                $badge = "bg-secondary";
                                if($b['status'] == 'confirmed') $badge = "bg-primary-subtle text-primary";
                                if($b['status'] == 'completed') $badge = "bg-success-subtle text-success";
                                if($b['status'] == 'cancelled') $badge = "bg-danger-subtle text-danger";
                                if($b['status'] == 'return_pending') $badge = "bg-warning text-dark border border-warning";
                                ?>
                                <span class="badge rounded-pill <?= $badge ?> px-3 py-2"><?= strtoupper(str_replace('_', ' ', $b['status'])) ?></span>
                            </td>

                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle shadow-sm" type="button" data-bs-toggle="dropdown">
                                        <i class="fa fa-ellipsis-v text-muted"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                        
                                        <?php if($b['status'] == 'confirmed' || $b['status'] == 'return_pending'): ?>
                                            <li>
                                                <form action="../api/finalize_return.php" method="POST" onsubmit="return confirm('Confirm vehicle inspection passed? This will calculate any late fines.');">
                                                    <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                                    <button type="submit" class="dropdown-item text-success fw-bold">
                                                        <i class="fa fa-check-circle me-2"></i> Finalize Return
                                                    </button>
                                                </form>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                        <?php endif; ?>

                                        <?php if($b['status'] == 'confirmed'): ?>
                                            <li>
                                                <a href="../cancel_booking.php?id=<?= $b['id'] ?>" class="dropdown-item text-danger" onclick="return confirm('Cancel this booking? This cannot be undone.')">
                                                    <i class="fa fa-times-circle me-2"></i> Cancel Booking
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                        
                                        <li><a class="dropdown-item" href="../user/view-invoice.php"><i class="fa fa-print me-2"></i> Print Invoice</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa fa-folder-open fa-2x mb-3 opacity-25"></i>
                                    <p>No bookings found matching this criteria.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>