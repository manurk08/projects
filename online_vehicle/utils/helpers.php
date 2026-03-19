<?php
function generateBookingNo() {
    return "BK" . time() . rand(100,999);
}
