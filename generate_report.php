<?php
session_start();
include "db_connection.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}

// Filters
$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';
$status = $_GET['status'] ?? '';

$query = "SELECT DISTINCT 
            b.booking_id,
            p.name AS passenger_name,
            b.pickup_location,
            b.drop_location,
            b.status AS booking_status,
            b.booking_date,
            b.booking_time,
            pay.amount AS total_fare,
            pay.payment_method,
            pay.status AS payment_status,
            pay.payment_date
          FROM taxi_booking b
          LEFT JOIN passengers p ON b.passenger_id = p.passenger_id
          LEFT JOIN payments pay ON b.booking_id = pay.booking_id
          WHERE 1=1";

// Apply filters
if (!empty($from_date) && !empty($to_date)) {
    $query .= " AND b.booking_date BETWEEN '$from_date' AND '$to_date'";
}

if (!empty($status)) {
    $query .= " AND b.status = '$status'";
}

$query .= " GROUP BY b.booking_id ORDER BY b.booking_date DESC";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Generate Report - TaxiGunj</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f6f8;
}
.container {
    width: 90%;
    margin: 40px auto;
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #333;
}
form {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}
input, select, button {
    padding: 8px 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-family: "Poppins", sans-serif;
}
button {
    background-color: #007bff;
    color: white;
    border: none;
    cursor: pointer;
}
button:hover {
    background-color: #0056b3;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
    font-size: 14px;
}
th {
    background-color: #007bff;
    color: white;
}
tr:nth-child(even) {
    background-color: #f2f2f2;
}
.export-btn {
    text-align: center;
    margin-top: 20px;
}
.export-btn button {
    background: green;
}
</style>
</head>
<body>
<div class="container">
    <h2>TaxiGunj Booking Report</h2>
    <form method="GET" action="">
        <label>From: <input type="date" name="from_date" value="<?= $from_date ?>"></label>
        <label>To: <input type="date" name="to_date" value="<?= $to_date ?>"></label>
        <label>Status:
            <select name="status">
                <option value="">All</option>
                <option value="Pending" <?= $status == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Completed" <?= $status == 'Completed' ? 'selected' : '' ?>>Completed</option>
                <option value="Cancelled" <?= $status == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </label>
        <button type="submit">Filter</button>
    </form>

    <table>
        <tr>
            <th>Booking ID</th>
            <th>Passenger</th>
            <th>Pickup</th>
            <th>Drop</th>
            <th>Booking Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Total Fare</th>
            <th>Payment Method</th>
            <th>Payment Status</th>
            <th>Payment Date</th>
        </tr>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['booking_id'] ?></td>
                    <td><?= htmlspecialchars($row['passenger_name']) ?></td>
                    <td><?= htmlspecialchars($row['pickup_location']) ?></td>
                    <td><?= htmlspecialchars($row['drop_location']) ?></td>
                    <td><?= $row['booking_date'] ?></td>
                    <td><?= $row['booking_time'] ?></td>
                    <td><?= $row['booking_status'] ?></td>
                    <td><?= $row['total_fare'] ? 'Rs. ' . $row['total_fare'] : '-' ?></td>
                    <td><?= $row['payment_method'] ?: '-' ?></td>
                    <td><?= $row['payment_status'] ?: '-' ?></td>
                    <td><?= $row['payment_date'] ?: '-' ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="11">No records found.</td></tr>
        <?php endif; ?>
    </table>

    <div class="export-btn">
        <form method="POST" action="export_report.php">
            <button type="submit" name="export">Export to CSV</button>
        </form>
    </div>
</div>
</body>
</html>
