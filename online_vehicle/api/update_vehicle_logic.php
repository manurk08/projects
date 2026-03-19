<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $model = mysqli_real_escape_string($conn, $_POST['model']);
    $body_type = $_POST['body_type'];
    $seating = $_POST['seating'];
    $price = $_POST['price'];
    $city = $_POST['hub_city'];

    // Handle Image Logic
    if (!empty($_FILES["car_img"]["name"])) {
        $target_dir = "../../assets/uploads/cars/";
        $file_ext = pathinfo($_FILES["car_img"]["name"], PATHINFO_EXTENSION);
        $file_name = "car_" . time() . "." . $file_ext;
        move_uploaded_file($_FILES["car_img"]["tmp_name"], $target_dir . $file_name);
        
        // Update query with new image
        $sql = "UPDATE vehicles SET model=?, body_type=?, seating_capacity=?, price_per_day=?, vehicle_image=?, hub_city=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssdssi", $model, $body_type, $seating, $price, $file_name, $city, $id);
    } else {
        // Update query without changing image
        $sql = "UPDATE vehicles SET model=?, body_type=?, seating_capacity=?, price_per_day=?, hub_city=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssdsi", $model, $body_type, $seating, $price, $city, $id);
    }

    if ($stmt->execute()) {
        header("Location: ../admin/manage_vehicles.php?status=updated");
    }
}
?>