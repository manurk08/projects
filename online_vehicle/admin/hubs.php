<?php require_once '../config/db.php'; include 'includes/header.php'; ?>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <header class="top-nav">
            <h5 class="fw-bold mb-0">National Hub Management</h5>
            <button class="btn btn-sm btn-success rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addHub">+ Add New Hub</button>
        </header>

        <div class="glass-card">
            <table class="table align-middle">
                <thead class="small text-muted">
                    <tr>
                        <th>CITY NAME</th>
                        <th>REGION</th>
                        <th>STATE</th>
                        <th>FLEET COUNT</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $res = $conn->query("SELECT h.*, (SELECT COUNT(*) FROM vehicles v WHERE v.hub_city = h.city_name) as fleet_count FROM hubs h ORDER BY region, city_name");
                    while($h = $res->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-bold"><?= $h['city_name'] ?></td>
                        <td><span class="badge bg-light text-dark border"><?= $h['region'] ?></span></td>
                        <td><?= $h['state_name'] ?></td>
                        <td><span class="fw-bold text-success"><?= $h['fleet_count'] ?> Cars</span></td>
                        <td><span class="status-pill bg-success-subtle text-success">Active</span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>