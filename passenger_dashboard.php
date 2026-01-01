<?php
session_start();
include "db_connection.php";

if (!isset($_SESSION['passenger_id'])) {
    header("Location: index.php");
    exit;
}

$passengerId = $_SESSION['passenger_id'];

// Fetch passenger details
$query = "SELECT name, email, phone, address, photo FROM passengers WHERE passenger_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $passengerId);
$stmt->execute();
$result = $stmt->get_result();
$passenger = $result->fetch_assoc();

$passengerName    = $passenger['name'] ?? $_SESSION['passenger_name'];
$passengerEmail   = $passenger['email'] ?? $_SESSION['passenger_email'];
$passengerMobile  = $passenger['phone'] ?? ($_SESSION['passenger_contact'] ?? "Not provided");
$passengerAddress = $passenger['address'] ?? "Not provided";
$passengerPhoto   = !empty($passenger['photo']) ? $passenger['photo'] : "default_avatar.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Passenger Dashboard | TaxiGunj</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { font-family: "Poppins", sans-serif; margin:0; background:#f7f9fc; color:#333; }
header { background:#007bff; color:#fff; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
header h1 { margin:0; font-size:22px; font-weight:600; }
header a { color:#fff; text-decoration:none; background:#dc3545; padding:8px 15px; border-radius:6px; font-size:14px; transition:0.3s; }
header a:hover { background:#bb2d3b; }

.container { max-width:1200px; margin:40px auto; display:flex; flex-wrap:wrap; gap:25px; padding:0 20px; }
.profile { flex:1 1 100%; background:#fff; border-radius:16px; padding:30px; text-align:center; box-shadow:0 6px 16px rgba(0,0,0,0.08); }
.profile img { width:130px; height:130px; border-radius:50%; border:4px solid #007bff; object-fit:cover; margin-bottom:15px; }
.profile h3 { margin:10px 0 5px; font-size:20px; font-weight:600; color:#007bff; }
.profile p { margin:6px 0; color:#555; font-size:14px; }
.edit-btn { display:inline-block; margin-top:15px; background:#28a745; color:#fff; padding:10px 18px; border-radius:6px; text-decoration:none; font-size:14px; font-weight:600; transition:0.3s; }
.edit-btn:hover { background:#218838; }

.btn-container { display:flex; flex-wrap:wrap; gap:15px; margin-top:30px; justify-content:center; }
.btn { background:#007bff; color:#fff; padding:12px 22px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:600; transition:0.3s; }
.btn:hover { background:#0056b3; transform:translateY(-2px); }
.pay-btn { background:#facc15; color:#111827; font-weight:700; }
.pay-btn:hover { background:#eab308; }

@media(max-width:768px){ .container { flex-direction:column; } .profile { flex:1 1 100%; } }
</style>
</head>
<body>

<header>
    <h1>Welcome, <?= htmlspecialchars($passengerName) ?></h1>
    <a href="passenger_logout.php">Logout</a>
</header>

<div class="container">
    <div class="profile">
        <img src="uploads/<?= htmlspecialchars($passengerPhoto); ?>" alt="Passenger Photo">
        <h3><?= htmlspecialchars($passengerName); ?></h3>
        <p><strong>Email:</strong> <?= htmlspecialchars($passengerEmail); ?></p>
        <p><strong>Mobile:</strong> <?= htmlspecialchars($passengerMobile); ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($passengerAddress); ?></p>
        <a href="edit_passenger.php?id=<?= $passengerId ?>" class="edit-btn">Edit Details</a>

        <div class="btn-container">
            <a href="booking.php" class="btn">Book a Taxi</a>
            <a href="view_bookings.php" class="btn">Booked Rides</a>
            <a href="view_complete_ride.php" class="btn">Completed Rides</a>
            <a href="fare_calculation.php" class="btn pay-btn">Pay Now</a>
        </div>
    </div>
</div>

</body>
</html>
