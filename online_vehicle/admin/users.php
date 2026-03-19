<?php 
require_once '../config/db.php'; 

// --- EMBEDDED DELETE LOGIC ---
if (isset($_POST['delete_user'])) {
    $user_id = intval($_POST['user_id']);
    
    // 1. Fetch profile pic to delete file
    $stmt = $conn->prepare("SELECT profile_pic FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_data = $result->fetch_assoc();

    if ($user_data && $user_data['profile_pic'] != 'default.png') {
        $path = "../assets/uploads/profiles/" . $user_data['profile_pic'];
        if (file_exists($path)) unlink($path);
    }

    // 2. Delete the user
    $del_stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'user'");
    $del_stmt->bind_param("i", $user_id);
    
    if ($del_stmt->execute()) {
        $msg = "User removed successfully.";
    }
}

include 'includes/header.php'; 
?>

<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <header class="top-nav">
            <h5 class="fw-bold mb-0">Customer Management</h5>
            <?php if(isset($msg)) echo "<span class='badge bg-success'>$msg</span>"; ?>
        </header>

        <div class="glass-card">
            <table class="table align-middle">
                <thead>
                    <tr class="small text-muted">
                        <th>CUSTOMER</th>
                        <th>EMAIL</th>
                        <th>PHONE</th>
                        <th class="text-end">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $users = $conn->query("SELECT * FROM users WHERE role='user' ORDER BY created_at DESC");
                    while($u = $users->fetch_assoc()): 
                        $user_img = !empty($u['profile_pic']) ? $u['profile_pic'] : 'default.png';
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="../assets/uploads/profiles/<?= $user_img ?>" class="rounded-circle me-3 border" width="40" height="40" style="object-fit: cover;">
                                <div class="fw-bold"><?= htmlspecialchars($u['name']) ?></div>
                            </div>
                        </td>
                        <td><?= $u['email'] ?></td>
                        <td><?= $u['phone'] ?? 'N/A' ?></td>
                        <td class="text-end">
                            <form method="POST" onsubmit="return confirm('Permanently delete this customer?');" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <button type="submit" name="delete_user" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                    <i class="fa fa-trash-can"></i> Remove
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>