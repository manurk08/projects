<?php require_once '../config/db.php'; include 'includes/header.php'; ?>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <header class="top-nav">
            <h5 class="fw-bold mb-0">Public Feedback & Moderation</h5>
        </header>

        <div class="glass-card">
            <?php 
            // Select profile_pic specifically from the users table
            $fb = $conn->query("SELECT f.*, u.name, u.profile_pic 
                               FROM feedback f 
                               JOIN users u ON f.user_id = u.id 
                               ORDER BY f.created_at DESC");

            if($fb->num_rows > 0):
                while($f = $fb->fetch_assoc()): 
                    // Set a fallback if the user has no profile picture
                    $user_img = !empty($f['profile_pic']) ? $f['profile_pic'] : 'default.png';
                ?>
                <div class="p-4 border rounded-4 mb-3 d-flex justify-content-between align-items-center bg-white shadow-sm">
                    <div class="d-flex align-items-start">
                        <img src="../assets/uploads/profiles/<?= $user_img ?>" 
                             class="rounded-circle me-3 border" 
                             width="50" height="50" 
                             style="object-fit: cover;">
                        <div>
                            <div class="fw-bold"><?= htmlspecialchars($f['name']) ?> 
                                <span class="text-warning ms-2"><?= str_repeat('★', $f['rating']) ?></span>
                            </div>
                            <p class="text-muted mb-1">"<?= htmlspecialchars($f['comment']) ?>"</p>
                        </div>
                    </div>
                    <div>
                        <a href="../api/mod_feedback.php?id=<?= $f['id'] ?>&action=delete" 
                           class="btn btn-sm btn-outline-danger rounded-pill px-3"
                           onclick="return confirm('Delete this review?')">
                            <i class="fa fa-trash me-1"></i> Delete
                        </a>
                    </div>
                </div>
            <?php endwhile; else: ?>
                <div class="text-center py-5 text-muted">No reviews found.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>