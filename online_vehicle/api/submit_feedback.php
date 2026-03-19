<?php
session_start();
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/auth.php");
        exit();
    }

    $user_id = $_SESSION['user_id'];
    // Default to 0 if nothing selected
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0; 
    $comment = trim($_POST['comment']);

    if ($rating < 1 || $rating > 5) {
        // Redirect back with error if they didn't click a star
        header("Location: ../dashboard.php?error=Please select a star rating");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO feedback (user_id, rating, comment, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $user_id, $rating, $comment);

    if ($stmt->execute()) {
        // Redirect back to DASHBOARD, not index
        header("Location: ../user/dashboard.php?msg=Thank you for your feedback!");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>