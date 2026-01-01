<?php
session_start();
include "db_connection.php";

// Check if admin logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}

// Check passenger ID
if (!isset($_GET['id'])) {
    header("Location: manage_passengers.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch passenger details
$stmt = $conn->prepare("SELECT * FROM passengers WHERE passenger_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['success'] = "Passenger not found.";
    header("Location: manage_passengers.php");
    exit;
}

$passenger = $result->fetch_assoc();

// Fetch booking history
$bookStmt = $conn->prepare("
    SELECT booking_id, pickup_location, drop_location, status, booking_date, booking_time 
    FROM taxi_booking 
    WHERE passenger_id = ? 
    ORDER BY booking_date DESC, booking_time DESC
");
$bookStmt->bind_param("i", $id);
$bookStmt->execute();
$bookings = $bookStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Passenger | TaxiGunj Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: "Poppins", sans-serif;
    background: #f5f6fa;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 900px;
    margin: 50px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    padding: 25px 30px;
}
h2 {
    text-align: center;
    color: #2563eb;
    margin-bottom: 20px;
}
.profile {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}
.profile img {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #2563eb;
}
.info {
    flex: 1;
}
.info h3 {
    margin: 0;
    color: #111;
}
.info p {
    margin: 4px 0;
    color: #555;
}
.table-container {
    margin-top: 30px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
th, td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
    font-size: 14px;
}
th {
    background: #2563eb;
    color: white;
}
td.status {
    font-weight: bold;
}
.status.Completed { color: green; }
.status.Pending { color: orange; }
.status.Cancelled { color: red; }
td img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}
.back-btn {
    display: inline-block;
    text-decoration: none;
    background: #6c757d;
    color: white;
    padding: 8px 15px;
    border-radius: 6px;
    transition: 0.2s;
    margin-top: 20px;
}
.back-btn:hover {
    background: #5a6268;
}
</style>
</head>
<body>
<div class="container">
    <h2>Passenger Details</h2>

    <div class="profile">
        <img src="uploads/<?= htmlspecialchars($passenger['photo'] ?: 'default.png'); ?>" alt="Profile">
        <div class="info">
            <h3><?= htmlspecialchars($passenger['name']); ?></h3>
            <p><strong>Email:</strong> <?= htmlspecialchars($passenger['email']); ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($passenger['phone']); ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($passenger['address']); ?></p>
        </div>
    </div>

    <div class="table-container">
        <h3 style="text-align:center; color:#111;">Booking History</h3>
        <?php if ($bookings->num_rows > 0): ?>
        <table>
            <tr>
                <th>Photo</th>
                <th>Booking ID</th>
                <th>Pickup</th>
                <th>Drop</th>
                <th>Status</th>
                <th>Date & Time</th>
            </tr>
            <?php while ($row = $bookings->fetch_assoc()): ?>
            <tr>
                <td><img src="uploads/<?= htmlspecialchars($passenger['photo'] ?: 'default.png'); ?>" alt="Passenger"></td>
                <td><?= htmlspecialchars($row['booking_id']); ?></td>
                <td><?= htmlspecialchars($row['pickup_location']); ?></td>
                <td><?= htmlspecialchars($row['drop_location']); ?></td>
                <td class="status <?= ucfirst($row['status']); ?>"><?= ucfirst($row['status']); ?></td>
                <td><?= date("d M Y", strtotime($row['booking_date'])); ?> <?= htmlspecialchars($row['booking_time']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
            <p style="text-align:center; color:#555;">No booking records found.</p>
        <?php endif; ?>
    </div>

    <a href="manage_passengers.php" class="back-btn">← Back to Manage Passengers</a>
</div>
</body>
</html>
