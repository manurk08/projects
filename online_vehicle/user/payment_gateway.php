<?php
require_once '../config/db.php';
// session_start();

if(!isset($_SESSION['user_id'])) { header("Location: ../auth/auth.php"); exit(); }

// 1. Capture Data
$v_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$start = isset($_GET['start']) ? $_GET['start'] : date('Y-m-d');
$end   = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d', strtotime('+1 day'));

// 2. Fetch Vehicle
$veh = $conn->query("SELECT * FROM vehicles WHERE id = $v_id")->fetch_assoc();
if(!$veh) die("Vehicle not found.");

// 3. Server-Side Calc (With Taxes)
$rate = $veh['price_per_day'];
$date1 = new DateTime($start);
$date2 = new DateTime($end);
$days = $date1->diff($date2)->days;
if($days < 1) $days = 1;

$base_price = $days * $rate;
$tax_rate = 0.18; // 18% GST
$tax_amount = $base_price * $tax_rate;
$final_total = $base_price + $tax_amount;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout | Drive Green</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { background: #f8faf9; font-family: 'Plus Jakarta Sans', sans-serif; }
        .checkout-container { max-width: 1000px; margin: 50px auto; }
        .checkout-card { border: none; border-radius: 24px; box-shadow: 0 15px 40px rgba(0,0,0,0.05); overflow: hidden; background: white; }
        
        .summary-panel { background: #1b4332; color: white; padding: 40px; position: relative; }
        .vehicle-thumb { width: 100%; height: 180px; object-fit: cover; border-radius: 12px; margin-bottom: 20px; border: 1px solid rgba(255,255,255,0.2); }
        .price-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 0.95rem; opacity: 0.9; }
        .total-row { display: flex; justify-content: space-between; margin-top: 25px; padding-top: 25px; border-top: 1px solid rgba(255,255,255,0.2); font-weight: 800; font-size: 1.6rem; color: #52b788; }
        
        .payment-option { border: 2px solid #eee; border-radius: 12px; padding: 15px; margin-bottom: 15px; cursor: pointer; transition: 0.2s; }
        .payment-option:hover { border-color: #ccc; }
        .payment-option.active { border-color: #1b4332; background: #f1f8f5; }
        
        /* Spinner for Request Simulation */
        .spinner-overlay { display: none; margin-top: 10px; color: #1b4332; font-weight: bold; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="container checkout-container">
    <div class="checkout-card row g-0">
        
        <div class="col-md-5 summary-panel">
            <h4 class="fw-bold mb-4">Order Summary</h4>
            <img src="../assets/uploads/cars/<?= $veh['vehicle_image'] ?>" class="vehicle-thumb">
            <h5 class="fw-bold"><?= $veh['model'] ?></h5>
            <p class="small text-white-50 mb-4"><?= $veh['hub_city'] ?> Hub</p>

            <div class="price-row"><span>Rate</span><span>₹<?= number_format($rate) ?> x <span id="disp_days"><?= $days ?></span> Days</span></div>
            <div class="price-row"><span>Base Price</span><span id="disp_base">₹<?= number_format($base_price) ?></span></div>
            <div class="price-row text-warning"><span>GST (18%)</span><span id="disp_tax">₹<?= number_format($tax_amount) ?></span></div>
            
            <div class="total-row"><span>Payable</span><span id="disp_total">₹<?= number_format($final_total) ?></span></div>
        </div>

        <div class="col-md-7 p-5">
            <h4 class="fw-bold mb-4">Secure Checkout</h4>

            <form action="../api/process_booking.php" method="POST" id="payForm">
                <input type="hidden" name="vehicle_id" value="<?= $v_id ?>">
                
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <label class="small fw-bold text-muted mb-1">PICKUP</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="<?= $start ?>" required onchange="reCalc()">
                    </div>
                    <div class="col-6">
                        <label class="small fw-bold text-muted mb-1">DROP-OFF</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="<?= $end ?>" required onchange="reCalc()">
                    </div>
                </div>

                <div class="payment-option active" id="opt_upi" onclick="setPay('upi')">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" value="upi" id="pay_upi" checked>
                        <label class="form-check-label fw-bold" for="pay_upi">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/UPI-Logo-vector.svg/1280px-UPI-Logo-vector.svg.png" height="18" class="me-2"> UPI Request
                        </label>
                    </div>
                    <div id="details_upi" class="mt-3 ps-4 border-start border-3">
                        <label class="small text-muted fw-bold">ENTER VPA (UPI ID)</label>
                        <div class="input-group mb-2">
                            <input type="text" name="vpa_id" id="vpa_input" class="form-control" placeholder="e.g. mobile@oksbi">
                            <button class="btn btn-outline-success" type="button" onclick="simulateRequest()">Verify</button>
                        </div>
                        <div id="upi_status" class="spinner-overlay">
                            <div class="spinner-border spinner-border-sm text-success me-2" role="status"></div>
                            Sending Request to App...
                        </div>
                        <small class="text-muted" id="upi_hint">Enter VPA to request payment on your app.</small>
                    </div>
                </div>

                <div class="payment-option" id="opt_cod" onclick="setPay('cod')">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" value="cod" id="pay_cod">
                        <label class="form-check-label fw-bold" for="pay_cod">Pay on Arrival</label>
                    </div>
                </div>

                <button type="submit" id="btn_submit" class="btn btn-dark w-100 py-3 rounded-pill fw-bold shadow mt-2">
                    CONFIRM & PAY ₹<?= number_format($final_total) ?>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const rate = <?= $rate ?>;
    const taxRate = 0.18; // 18% Tax

    function setPay(method) {
        document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('active'));
        document.getElementById('opt_' + method).classList.add('active');
        document.getElementById('pay_' + method).checked = true;
        
        // Toggle Details
        document.getElementById('details_upi').style.display = (method === 'upi') ? 'block' : 'none';
        
        // Update Button Color
        const btn = document.getElementById('btn_submit');
        if(method === 'cod') btn.classList.replace('btn-dark', 'btn-success');
        else btn.classList.replace('btn-success', 'btn-dark');
    }

    function reCalc() {
        const s = new Date(document.getElementById('start_date').value);
        const e = new Date(document.getElementById('end_date').value);
        let days = (e - s) / (1000 * 60 * 60 * 24);
        if(days < 1) days = 1;

        // Math
        const base = days * rate;
        const tax = base * taxRate;
        const total = base + tax;

        // Update UI
        document.getElementById('disp_days').innerText = days;
        document.getElementById('disp_base').innerText = "₹" + base.toLocaleString();
        document.getElementById('disp_tax').innerText = "₹" + tax.toLocaleString();
        document.getElementById('disp_total').innerText = "₹" + total.toLocaleString();
        document.getElementById('btn_submit').innerText = "CONFIRM & PAY ₹" + total.toLocaleString();
    }

    // Simulate UPI Request Animation
    function simulateRequest() {
        const vpa = document.getElementById('vpa_input').value;
        if(vpa.length < 5) { alert("Please enter a valid VPA!"); return; }

        const statusDiv = document.getElementById('upi_status');
        const hint = document.getElementById('upi_hint');
        
        // 1. Show Spinner
        statusDiv.style.display = 'block';
        hint.style.display = 'none';

        // 2. Fake Delay (2 seconds)
        setTimeout(() => {
            statusDiv.innerHTML = '<i class="fa fa-check-circle text-success me-1"></i> Request Sent! Check your App.';
            statusDiv.classList.add('text-success');
        }, 2000);
    }
</script>

</body>
</html>