<?php
include 'db_connection.php';
session_start();

if (!isset($_SESSION['passenger_id'])) {
    header("Location: passenger_login.php");
    exit();
}

$passenger_id   = $_SESSION['passenger_id'];
$passenger_name = $_SESSION['passenger_name'];
$message = "";
$redirect = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pickup_location = trim($_POST['pickup_location']);
    $drop_location   = trim($_POST['drop_location']);

    // Insert booking
    $stmt = $conn->prepare("INSERT INTO taxi_booking (passenger_id, pickup_location, drop_location) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $passenger_id, $pickup_location, $drop_location);

    if ($stmt->execute()) {
        $booking_id = $stmt->insert_id;

        // ✅ Try to fetch driver with status, fallback to any driver if status column not found
        $driverQuery = $conn->query("SHOW COLUMNS FROM drivers LIKE 'status'");
        if ($driverQuery->num_rows > 0) {
            $driverQuery = $conn->query("SELECT driver_id FROM drivers WHERE status='available' LIMIT 1");
        } else {
            $driverQuery = $conn->query("SELECT driver_id FROM drivers LIMIT 1");
        }

        if ($driverQuery && $driverQuery->num_rows > 0) {
            $driver = $driverQuery->fetch_assoc();
            $driver_id = $driver['driver_id'];

            // Insert notification
            $notification_text = "New ride request from $passenger_name: $pickup_location ➝ $drop_location";
            $notifyStmt = $conn->prepare("INSERT INTO notifications (driver_id, booking_id, message, is_read) VALUES (?, ?, ?, 0)");
            $notifyStmt->bind_param("iis", $driver_id, $booking_id, $notification_text);
            $notifyStmt->execute();
        }

        $message = "✅ Booking successful! Redirecting to your dashboard...";
        $redirect = true;
    } else {
        $message = "❌ Booking failed: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Taxi - TaxiGunj</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 30px auto;
            background: #f8f8f8;
            padding: 20px;
            border-radius: 10px;
        }
        h2 { text-align: center; }
        form { display: flex; flex-direction: column; gap: 10px; }
        input, button {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover { background-color: #0056b3; }
        .message { text-align: center; font-weight: bold; margin-bottom: 10px; color: green; }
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

    <h2>Book Your Ride</h2>
    <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

    <form method="POST">
        <label>Passenger:</label>
        <input type="text" value="<?= htmlspecialchars($passenger_name) ?>" disabled>

        <label>Pickup Location:</label>
        <input type="text" name="pickup_location" required placeholder="Enter pickup point">

        <label>Drop Location:</label>
        <input type="text" name="drop_location" required placeholder="Enter drop point">

        <button type="submit">Book Now</button>
        <a href="passenger_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
    </form>

    <?php if ($redirect): ?>
    <script>
        setTimeout(function() {
            window.location.href = "passenger_dashboard.php";
        }, 2000);
    </script>
    <?php endif; ?>

</body>
</html>
