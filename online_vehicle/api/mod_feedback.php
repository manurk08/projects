<?php
require_once '../config/db.php';

if(isset($_GET['id']) && $_GET['action'] == 'delete') {
    $id = intval($_GET['id']);
    
    $stmt = $conn->prepare("DELETE FROM feedback WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()) {
        header("Location: ../admin/feedback_mod.php?msg=Review Removed");
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: ../feedback_mod.php");
}
?>