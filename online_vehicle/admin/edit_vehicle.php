<?php 
require_once '../config/db.php'; 
include 'includes/header.php'; 

// Fetch the existing vehicle data
$id = intval($_GET['id']);
$v = $conn->query("SELECT * FROM vehicles WHERE id = $id")->fetch_assoc();

if(!$v) { die("Vehicle not found."); }
?>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <header class="top-nav">
            <h5 class="fw-bold mb-0">Edit Vehicle: <?= htmlspecialchars($v['model']) ?></h5>
        </header>

        <div class="glass-card mx-auto" style="max-width: 800px;">
            <form action="../api/update_vehicle_logic.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $v['id'] ?>">
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Vehicle Model</label>
                        <input type="text" name="model" class="form-control" value="<?= htmlspecialchars($v['model']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Vehicle Category</label>
                        <select name="vehicle_type" class="form-select" required>
                            <option value="Car" <?= $v['vehicle_type'] == 'Car' ? 'selected' : '' ?>>Car</option>
                            <option value="Bike" <?= $v['vehicle_type'] == 'Bike' ? 'selected' : '' ?>>Bike</option>
                            <option value="Bus" <?= $v['vehicle_type'] == 'Bus' ? 'selected' : '' ?>>Bus</option>
                            <option value="Scooter" <?= $v['vehicle_type'] == 'Scooter' ? 'selected' : '' ?>>Scooter</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Body Style</label>
                        <select name="body_type" class="form-select">
                            <option value="Sedan" <?= $v['body_type'] == 'Sedan' ? 'selected' : '' ?>>Sedan</option>
                            <option value="SUV" <?= $v['body_type'] == 'SUV' ? 'selected' : '' ?>>SUV</option>
                            <option value="Hatchback" <?= $v['body_type'] == 'Hatchback' ? 'selected' : '' ?>>Hatchback</option>
                            <option value="Luxury" <?= $v['body_type'] == 'Luxury' ? 'selected' : '' ?>>Luxury</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Seating</label>
                        <select name="seating" class="form-select">
                            <option value="2 Seater" <?= $v['seating_capacity'] == '2 Seater' ? 'selected' : '' ?>>2 Seater</option>
                            <option value="5 Seater" <?= $v['seating_capacity'] == '5 Seater' ? 'selected' : '' ?>>5 Seater</option>
                            <option value="7 Seater" <?= $v['seating_capacity'] == '7 Seater' ? 'selected' : '' ?>>7 Seater</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Daily Amount (₹)</label>
                        <input type="number" name="price" class="form-control" value="<?= $v['price_per_day'] ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">City Hub</label>
                        <select name="hub_city" class="form-select" required>
                            <?php 
                            $hubs = $conn->query("SELECT city_name FROM hubs ORDER BY city_name");
                            while($h = $hubs->fetch_assoc()): ?>
                                <option value="<?= $h['city_name'] ?>" <?= $v['hub_city'] == $h['city_name'] ? 'selected' : '' ?>>
                                    <?= $h['city_name'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold">Vehicle Image (Leave blank to keep current)</label>
                        <div class="mb-2">
                            <img src="../assets/uploads/cars/<?= $v['vehicle_image'] ?>" width="120" class="rounded border shadow-sm">
                        </div>
                        <input type="file" name="car_img" class="form-control" accept="image/*">
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn-green w-100 shadow-lg py-3 fw-bold">UPDATE VEHICLE DETAILS</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>