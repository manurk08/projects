<?php
require_once '../config/db.php';
$id = $_GET['id'];

// Get image name to delete file
$data = $conn->query("SELECT vehicle_image FROM vehicles WHERE id = $id")->fetch_assoc();
$path = "../../assets/uploads/cars/" . $data['vehicle_image'];
if(file_exists($path)) unlink($path);

if($conn->query("DELETE FROM vehicles WHERE id = $id")) {
    header("Location: ../admin/manage_vehicles.php?success=deleted");
}
?>