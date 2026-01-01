<?php
session_start();
include "db_connection.php";

if (!isset($_SESSION['passenger_id'])) {
    header("Location: index.php");
    exit;
}

// Get booking_id from URL
if (!isset($_GET['booking_id'])) {
    die("Invalid request.");
}

$passenger_id = $_SESSION['passenger_id'];
$booking_id   = intval($_GET['booking_id']);

// Fetch booking and payment details
$sql = "
    SELECT b.booking_id, b.fare, b.status AS booking_status, b.booking_date,
    p.payment_method, p.status AS payment_status, p.payment_date
    FROM taxi_booking b
    LEFT JOIN payments p ON b.booking_id = p.booking_id
    WHERE b.booking_id = $booking_id AND b.passenger_id = $passenger_id
    LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Booking not found.");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice | TaxiGunj</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { font-family: "Poppins", sans-serif; background: linear-gradient(135deg, #1a1a2e, #16213e); color:#fff; margin:0; display:flex; justify-content:center; align-items:center; min-height:100vh; }
.container { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); padding:30px; border-radius:20px; width:90%; max-width:500px; text-align:center; }
h2 { color: #00ffcc; margin-bottom:20px; }
.details { background: rgba(0,0,0,0.2); padding:15px; border-radius:15px; text-align:left; margin-top:20px; }
.details p { margin:8px 0; font-size:1rem; }
.success-msg { color:#0f0; font-weight:700; font-size:1.1rem; margin-top:15px; }
.btn { padding:10px 20px; border-radius:25px; border:none; background:#00ffcc; color:#1a1a2e; font-weight:600; cursor:pointer; margin-top:20px; }
.btn:hover { background:#00ccaa; }
</style>
</head>
<body>

<div class="container">
    <h2>Invoice</h2>
    <div class="success-msg">Payment successful. Thank you for choosing TaxiGunj!</div>

    <div class="details">
        <p><strong>Booking ID:</strong> <?php echo $row['booking_id']; ?></p>
        <p><strong>Fare Amount:</strong> Rs <?php echo number_format($row['fare'], 2); ?></p>
        <p><strong>Payment Method:</strong> <?php echo ucfirst($row['payment_method']); ?></p>
        <p><strong>Payment Status:</strong> <?php echo ucfirst($row['payment_status']); ?></p>
        <p><strong>Booking Status:</strong> <?php echo ucfirst($row['booking_status']); ?></p>
        <p><strong>Booking Date:</strong> <?php echo $row['booking_date']; ?></p>
        <p><strong>Payment Date:</strong> <?php echo $row['payment_date']; ?></p>
    </div>

    <button class="btn" onclick="window.location.href='fare_payment.php'">Back to Booking</button>
</div>

</body>
</html>
