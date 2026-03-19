<?php require_once '../config/db.php'; include 'includes/header.php'; ?>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-800 mb-0">National Fleet Overview</h3>
                <a href="add_vehicle.php" class="btn btn-green rounded-pill btn-sm px-4">+ Add New</a>
            </div>
            
            <table class="table align-middle">
                <thead class="text-muted small">
                    <tr>
                        <th>VEHICLE</th>
                        <th>CATEGORY</th> <th>SPECS</th>
                        <th>CITY HUB</th>
                        <th>DAILY RATE</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $res = $conn->query("SELECT * FROM vehicles ORDER BY created_at DESC");
                    while($v = $res->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="../assets/uploads/cars/<?= $v['vehicle_image'] ?>" class="rounded me-3 border" width="80" height="50" style="object-fit: cover;" loading="lazy">
                                <div class="fw-bold"><?= htmlspecialchars($v['model']) ?></div>
                            </div>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3">
                                <?= $v['vehicle_type'] ?>
                            </span>
                        </td>
                        <td>
                            <small class="badge bg-light text-dark border"><?= $v['body_type'] ?></small>
                            <small class="badge bg-light text-dark border ms-1"><?= $v['seating_capacity'] ?></small>
                        </td>
                        <td><i class="fa fa-map-marker-alt text-success me-1"></i> <?= $v['hub_city'] ?></td>
                        <td class="fw-bold text-success">₹<?= number_format($v['price_per_day'], 0) ?></td>
                        <td>
                            <a href="edit_vehicle.php?id=<?= $v['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Edit</a>
                            <a href="delete_vehicle.php?id=<?= $v['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Delete this vehicle permanently?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>