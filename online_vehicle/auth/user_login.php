<?php
require_once __DIR__ . "/../config/db.php";

$stmt = $conn->prepare("SELECT id,password FROM users WHERE email=?");
$stmt->bind_param("s", $_POST['email']);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

if ($res && password_verify($_POST['password'], $res['password'])) {
    $_SESSION['user_id'] = $res['id'];
    header("Location: /vehicle_booking_system/php/user/dashboard.php");
} else {
    echo "Invalid login";
}
