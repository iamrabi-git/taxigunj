<?php
session_start();
include "db_connection.php";

if (!isset($_SESSION['passenger_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $passengerId   = $_SESSION['passenger_id'];
    $passengerName = $_POST['passenger_name'] ?? '';
    $passengerEmail= $_POST['passenger_email'] ?? '';
    $passengerPhone= $_POST['passenger_contact'] ?? '';
    $bookingId     = $_POST['booking_id'] ?? '';
    $fare          = $_POST['fare'] ?? 0;
    $paymentMethod = $_POST['payment_method'] ?? '';
    $status        = 'Completed';
    $paymentDate   = date('Y-m-d H:i:s');

    if (empty($bookingId) || empty($paymentMethod) || $fare <= 0) {
        die("Invalid payment data.");
    }

    // Insert payment record
    $insertQuery = "INSERT INTO payments (booking_id, passenger_id, amount, payment_method, status, payment_date)
                    VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("iissss", $bookingId, $passengerId, $fare, $paymentMethod, $status, $paymentDate);

    if ($stmt->execute()) {
        // Update booking status to 'Paid'
        $updateQuery = "UPDATE taxi_booking SET status='Paid' WHERE booking_id=?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("i", $bookingId);
        $updateStmt->execute();
        $updateStmt->close();

        $message = "Payment successful!";
    } else {
        $message = "Payment failed. Please try again.";
    }

    $stmt->close();
} else {
    die("Invalid request.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment Status | TaxiGunj</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: "Poppins", sans-serif;
    background: #1a1a2e;
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
}
.container {
    background: rgba(255,255,255,0.1);
    padding: 30px;
    border-radius: 20px;
    max-width: 600px;
    width: 90%;
    text-align: center;
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
}
h2 { color: #00ffcc; margin-bottom: 15px; }
p.message { font-size: 1.1rem; color: #ffc107; margin: 10px 0; }

.invoice {
    background: rgba(0,0,0,0.2);
    padding: 25px 30px;
    border-radius: 15px;
    border: 2px solid #00ffcc;
    margin-top: 20px;
    text-align: left;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
.invoice h3 {
    color: #00ffcc;
    text-align: center;
    margin-bottom: 20px;
    font-size: 1.5rem;
}
.invoice img {
    display: block;
    margin: 0 auto 20px auto;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #00ffcc;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}
.invoice p {
    color: #cbd5e1;
    margin: 6px 0;
    font-size: 0.95rem;
}
.invoice p strong { color: #fff; }

.btn {
    padding: 10px 20px;
    border-radius: 25px;
    border: none;
    background: #00ffcc;
    color: #1a1a2e;
    font-weight: 600;
    cursor: pointer;
    margin-top: 15px;
    transition: 0.3s;
}
.btn:hover { background: #00ccaa; }

.print-btn {
    background: #facc15;
    color: #111827;
    margin-left: 10px;
}
.print-btn:hover { background: #eab308; }

/* Print Styles */
@media print {
    body { background: #fff; color: #000; }
    .container { background: #fff; box-shadow: none; border-radius: 0; padding: 0; width: 100%; }
    .btn, .print-btn { display: none; }
    .invoice { border: 2px solid #000; background: #fff; padding: 20px; box-shadow: none; }
    .invoice h3 { color: #000; }
    .invoice p { color: #000; }
    .invoice img { border: 2px solid #000; box-shadow: none; }
}
</style>
<script>
function printInvoice() {
    window.print();
}
</script>
</head>
<body>
<div class="container">
    <h2>Payment Status</h2>
    <p class="message"><?= htmlspecialchars($message); ?></p>

    <div class="invoice" id="invoice">
        <img src="logo.png" alt="TaxiGunj Logo">
        <h3>Invoice</h3>
        <p><strong>Passenger Name:</strong> <?= htmlspecialchars($passengerName); ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($passengerEmail); ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($passengerPhone); ?></p>
        <p><strong>Booking ID:</strong> <?= htmlspecialchars($bookingId); ?></p>
        <p><strong>Amount Paid:</strong> Rs <?= number_format($fare, 2); ?></p>
        <p><strong>Payment Method:</strong> <?= htmlspecialchars($paymentMethod); ?></p>
        <p><strong>Payment Date:</strong> <?= $paymentDate; ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($status); ?></p>
    </div>

    <div style="margin-top:20px;">
        <a href="fare_calculation.php"><button class="btn">Back to Fare Calculation</button></a>
        <a href="passenger_dashboard.php"><button class="btn">Back Dashboard</button></a>
        <button class="btn print-btn" onclick="printInvoice()">Print Invoice</button>
    </div>
</div>
</body>
</html>
