<?php 
require_once '../auth/auth_check.php'; 
require_once '../config/db.php'; 
include 'includes/header.php'; 
?>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="glass-card">
            <h3 class="fw-bold mb-4">Hub Distribution Analysis</h3>
            <table class="table align-middle">
                <thead class="bg-light">
                    <tr><th>CITY HUB</th><th>REGION</th><th>TOTAL BOOKINGS</th><th>FLEET UTILIZATION</th></tr>
                </thead>
                <tbody>
                    <?php 
                    $hubs = $conn->query("SELECT h.city_name, h.region, COUNT(b.id) as bookings 
                                         FROM hubs h LEFT JOIN vehicles v ON h.city_name = v.hub_city 
                                         LEFT JOIN bookings b ON v.id = b.vehicle_id 
                                         GROUP BY h.city_name ORDER BY bookings DESC");
                    while($h = $hubs->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-bold"><?= $h['city_name'] ?></td>
                        <td><span class="badge bg-success-subtle text-success"><?= $h['region'] ?></span></td>
                        <td><?= $h['bookings'] ?> Trips</td>
                        <td>
                            <div class="progress" style="height: 8px; width: 100px;">
                                <div class="progress-bar bg-success" style="width: <?= min($h['bookings']*10, 100) ?>%"></div>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>