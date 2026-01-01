<?php
session_start();
include "db_connection.php";

// Redirect if passenger not logged in
if (!isset($_SESSION['passenger_id'])) {
    header("Location: index.php");
    exit;
}

$passengerId   = $_SESSION['passenger_id'];
$passengerName = $_SESSION['passenger_name'];
$passengerEmail= $_SESSION['passenger_email'];
$passengerPhone= $_SESSION['passenger_contact'] ?? 'N/A';

// Fetch all completed bookings with latest payment, no repeated booking IDs
$rides = [];
$query = "
    SELECT b.booking_id, b.pickup_location AS pickup, b.drop_location AS destination,
           p.amount, p.payment_method, p.payment_date, p.status
    FROM taxi_booking b
    INNER JOIN payments p ON b.booking_id = p.booking_id
    INNER JOIN (
        SELECT booking_id, MAX(payment_date) AS latest_payment
        FROM payments
        WHERE status='Completed'
        GROUP BY booking_id
    ) lp ON p.booking_id = lp.booking_id AND p.payment_date = lp.latest_payment
    WHERE b.passenger_id = ?
    ORDER BY p.payment_date DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $passengerId);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $rides[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Completed Rides | TaxiGunj</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { font-family: "Poppins", sans-serif; background: #1a1a2e; color: #fff; margin: 0; padding: 20px; }
.container { max-width: 1000px; margin: auto; }
h2 { color: #00ffcc; text-align: center; margin-bottom: 25px; }
.passenger-info { background: rgba(255,255,255,0.1); padding: 20px; border-radius: 15px; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); }
.passenger-info p { margin: 5px 0; color: #cbd5e1; font-weight: 500; }
.rides-table { width: 100%; border-collapse: collapse; }
.rides-table th, .rides-table td { padding: 12px; text-align: left; }
.rides-table th { background: #00ffcc; color: #1a1a2e; border-radius: 5px; }
.rides-table tr:nth-child(even) { background: rgba(255,255,255,0.05); }
.rides-table td { color: #cbd5e1; }
.status-completed { color: #4ade80; font-weight: 600; }
.btn { padding: 10px 25px; border-radius: 25px; border: none; background: #00ffcc; color: #1a1a2e; font-weight: 600; cursor: pointer; margin-top: 20px; text-decoration: none; display: inline-block; }
.btn:hover { background: #00ccaa; }
@media screen and (max-width: 768px) {
    .rides-table th, .rides-table td { padding: 8px; font-size: 14px; }
}
</style>
</head>
<body>
<div class="container">
    <h2>My Completed Rides</h2>

    <div class="passenger-info">
        <p><strong>Name:</strong> <?= htmlspecialchars($passengerName); ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($passengerEmail); ?></p>
        <p><strong>Mobile:</strong> <?= htmlspecialchars($passengerPhone); ?></p>
    </div>

    <?php if (!empty($rides)): ?>
        <table class="rides-table">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Pickup</th>
                    <th>Destination</th>
                    <th>Fare (Rs)</th>
                    <th>Payment Method</th>
                    <th>Payment Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rides as $ride): ?>
                    <tr>
                        <td><?= htmlspecialchars($ride['booking_id']); ?></td>
                        <td><?= htmlspecialchars($ride['pickup']); ?></td>
                        <td><?= htmlspecialchars($ride['destination']); ?></td>
                        <td><?= number_format($ride['amount'], 2); ?></td>
                        <td><?= htmlspecialchars($ride['payment_method']); ?></td>
                        <td><?= htmlspecialchars($ride['payment_date']); ?></td>
                        <td class="status-completed"><?= htmlspecialchars($ride['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center; margin-top:20px; color:#ffc107;">No completed rides found.</p>
    <?php endif; ?>

    <div style="text-align:center;">
        <a href="passenger_dashboard.php" class="btn">Back to Dashboard</a>
    </div>
</div>
</body>
</html>
