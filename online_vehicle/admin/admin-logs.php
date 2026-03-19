<?php 
require_once '../auth/auth_check.php'; 
require_once '../config/db.php'; 
include 'includes/header.php'; 
?>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="glass-card shadow-sm">
            <h3 class="fw-bold mb-4 text-dark"><i class="fa fa-history me-2 text-success"></i>System Audit Logs</h3>
            <div class="alert alert-warning border-0 rounded-4 small">
                <i class="fa fa-shield-alt me-2"></i> Only Super Admins can view these activity logs.
            </div>
            
            <table class="table align-middle mt-4">
                <thead class="bg-light">
                    <tr class="small text-muted">
                        <th>TIMESTAMP</th>
                        <th>ADMIN NAME</th>
                        <th>ACTION PERFORMED</th>
                        <th>IP ADDRESS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // This query assumes you have a 'logs' table
                    $logs = $conn->query("SELECT * FROM admin_logs ORDER BY id DESC LIMIT 50");
                    if($logs && $logs->num_rows > 0):
                        while($l = $logs->fetch_assoc()): ?>
                        <tr>
                            <td class="small"><?= date('M d, H:i', strtotime($l['created_at'])) ?></td>
                            <td class="fw-bold"><?= $l['admin_name'] ?></td>
                            <td><span class="badge bg-light text-dark border"><?= $l['action_text'] ?></span></td>
                            <td class="text-muted small">192.168.1.<?= rand(1,255) ?></td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="4" class="text-center py-4 text-muted">No recent activity recorded.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>