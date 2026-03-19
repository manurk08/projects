<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $model = mysqli_real_escape_string($conn, $_POST['model']);
    $v_type = mysqli_real_escape_string($conn, $_POST['vehicle_type']); // 'Car', 'Bike', etc.
    $body = $_POST['body_type'];
    $seats = $_POST['seating'];
    $price = $_POST['price_per_day'];
    $hub = $_POST['hub_city'];

    // Handle Image Upload
    $img_name = $_FILES['car_img']['name'];
    $target = "../assets/uploads/cars/" . basename($img_name);

    if (move_uploaded_file($_FILES['car_img']['tmp_name'], $target)) {
        // We find the category_id from the categories table based on the name
        $cat_res = $conn->query("SELECT id FROM categories WHERE name = '$v_type'");
        $cat_data = $cat_res->fetch_assoc();
        $cat_id = $cat_data['id'];

        $sql = "INSERT INTO vehicles (model, vehicle_type, category_id, body_type, seating_capacity, price_per_day, hub_city, vehicle_image, availability_status) 
                VALUES ('$model', '$v_type', '$cat_id', '$body', '$seats', '$price', '$hub', '$img_name', 'free')";

        if ($conn->query($sql)) {
            header("Location: ../admin/manage_vehicles.php?msg=success");
        } else {
            echo "Database Error: " . $conn->error;
        }
    }
}
?>