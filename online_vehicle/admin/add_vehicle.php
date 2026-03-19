<?php require_once '../config/db.php'; include 'includes/header.php'; ?>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="glass-card mx-auto" style="max-width: 850px;">
            <h3 class="fw-800 mb-4">Register New Vehicle</h3>
            <form action="../api/add_vehicle_logic.php" method="POST" enctype="multipart/form-data">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Vehicle Model</label>
                        <input type="text" name="model" class="form-control" placeholder="e.g. Tata Nexon EV" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Vehicle Category</label>
                        <select name="vehicle_type" class="form-select" required>
                            <option value="">-- Select Category --</option>
                            <option value="Car">Car</option>
                            <option value="Bike">Bike</option>
                            <option value="Bus">Bus</option>
                            <option value="Scooter">Scooter</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Body Style</label>
                        <select name="body_type" class="form-select">
                            <option value="Sedan">Sedan</option>
                            <option value="SUV">SUV</option>
                            <option value="Hatchback">Hatchback</option>
                            <option value="Luxury">Luxury</option>
                            <option value="Sport">Sport</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Seats</label>
                        <select name="seating" class="form-select">
                            <option value="2 Seater">2 Seater</option>
                            <option value="5 Seater" selected>5 Seater</option>
                            <option value="7 Seater">7 Seater</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Daily Amount (₹)</label>
                        <input type="number" name="price_per_day" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">City Hub</label>
                        <select name="hub_city" class="form-select" required>
                            <?php 
                            $hubs = $conn->query("SELECT city_name FROM hubs ORDER BY city_name");
                            while($h = $hubs->fetch_assoc()) echo "<option value='{$h['city_name']}'>{$h['city_name']}</option>";
                            ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Upload Vehicle Photo</label>
                        <input type="file" name="car_img" class="form-control" accept="image/*" required>
                    </div>
                    <div class="col-12 mt-4 text-center">
                        <button type="submit" class="btn-green w-50 shadow-lg py-3">REGISTER VEHICLE</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>