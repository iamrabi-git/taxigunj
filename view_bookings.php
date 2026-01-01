<?php
include 'db_connection.php';
session_start();

// Redirect if passenger not logged in
if (!isset($_SESSION['passenger_id'])) {
    header("Location: passenger_login.php");
    exit();
}

$passenger_id = $_SESSION['passenger_id'];
$passenger_name = $_SESSION['passenger_name'];

// Fetch bookings
$stmt = $conn->prepare("SELECT booking_id, pickup_location, drop_location, booking_date, booking_time 
                        FROM taxi_booking WHERE passenger_id = ? ORDER BY booking_date DESC, booking_time DESC");
$stmt->bind_param("i", $passenger_id);
$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - TaxiGunj</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f8f8;
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
            border-radius: 10px;
        }
        h2 { text-align: center; margin-bottom: 20px; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th { background: #007bff; color: white; }
        tr:hover { background: #f1f1f1; }
        .back-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
        .back-btn:hover { background: #0056b3; }
    </style>
</head>
<body>

    <h2>My Bookings</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Booking ID</th>
                <th>Pickup Location</th>
                <th>Drop Location</th>
                <th>Date</th>
                <th>Time</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['booking_id']) ?></td>
                    <td><?= htmlspecialchars($row['pickup_location']) ?></td>
                    <td><?= htmlspecialchars($row['drop_location']) ?></td>
                    <td><?= htmlspecialchars($row['booking_date']) ?></td>
                    <td><?= htmlspecialchars($row['booking_time']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center;">You have no bookings yet.</p>
    <?php endif; ?>

    <a href="passenger_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

</body>
</html>
