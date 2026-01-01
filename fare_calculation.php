<?php
session_start();
include "db_connection.php";

// Redirect if passenger not logged in
if (!isset($_SESSION['passenger_id'])) {
    header("Location: index.php");
    exit;
}

$passengerId    = $_SESSION['passenger_id'];
$passengerName  = $_SESSION['passenger_name'];
$passengerEmail = $_SESSION['passenger_email'];

// Get passenger phone
if (!empty($_SESSION['passenger_contact'])) {
    $passengerPhone = $_SESSION['passenger_contact'];
} else {
    $stmt = $conn->prepare("SELECT phone FROM passengers WHERE passenger_id = ?");
    $stmt->bind_param("i", $passengerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $passengerPhone = $row['phone'] ?? 'N/A';
    $_SESSION['passenger_contact'] = $passengerPhone;
    $stmt->close();
}

// ✅ Fetch bookings with pending payment (only existing columns)
$bookings = [];
$query = "
    SELECT b.booking_id
    FROM taxi_booking b
    LEFT JOIN payments p ON b.booking_id = p.booking_id
    WHERE b.passenger_id = ?
      AND (p.status IS NULL OR p.status != 'completed')
    ORDER BY b.booking_id DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $passengerId);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fare Calculation | TaxiGunj</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #1a1a2e, #16213e);
    color: #fff;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
.fare-form {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    padding: 30px;
    border-radius: 20px;
    width: 90%;
    max-width: 480px;
    text-align: center;
}
h2 { color: #00ffcc; margin-bottom: 20px; }
select, input[type="number"] {
    width: 80%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 10px;
    border: none;
    outline: none;
}
.btn {
    padding: 10px 20px;
    border-radius: 25px;
    border: none;
    background: #00ffcc;
    color: #1a1a2e;
    font-weight: 600;
    cursor: pointer;
    margin-top: 15px;
}
.btn:hover { background: #00ccaa; }
.result {
    margin-top: 20px;
    font-size: 1.1rem;
    color: #ffc107;
    text-align: left;
    padding: 10px;
    background: rgba(0,0,0,0.2);
    border-radius: 10px;
}
.pay-methods {
    margin-top: 20px;
    display: none;
    flex-direction: column;
    gap: 10px;
}
.pay-methods button {
    background: #facc15;
    color: #111827;
    font-weight: 700;
    padding: 10px 0;
    border-radius: 25px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
}
.pay-methods button:hover { background: #eab308; }
.info {
    margin-bottom: 15px;
    text-align: left;
    font-size: 14px;
    color: #cbd5e1;
}
</style>

<script>
function calculateFare() {
    const distance = parseFloat(document.getElementById("distance").value);
    const minCharge = parseFloat(document.getElementById("min_charge").value);
    const perKm = parseFloat(document.getElementById("per_km").value);
    const bookingSelect = document.getElementById("booking_id");
    const selectedBooking = bookingSelect.value;

    const passengerName = "<?= addslashes($passengerName); ?>";
    const passengerEmail = "<?= addslashes($passengerEmail); ?>";
    const passengerPhone = "<?= addslashes($passengerPhone); ?>";

    if (!selectedBooking) {
        alert("Please select a booking ID.");
        return;
    }
    if (isNaN(distance) || isNaN(minCharge) || isNaN(perKm)) {
        alert("Please enter valid numbers for all fields.");
        return;
    }

    const fareByRate = distance * perKm;
    const totalFare = fareByRate + minCharge;

    document.getElementById("fare_result").innerHTML = `
        <strong>Passenger Name:</strong> ${passengerName}<br>
        <strong>Email:</strong> ${passengerEmail}<br>
        <strong>Mobile:</strong> ${passengerPhone}<br>
        <strong>Booking ID:</strong> ${selectedBooking}<br>
        Distance: ${distance.toFixed(2)} km<br>
        Rate per km: Rs ${perKm.toFixed(2)}<br>
        Amount by rate: Rs ${fareByRate.toFixed(2)}<br>
        Minimum charge: Rs ${minCharge.toFixed(2)}<br>
        <strong>Total Fare: Rs ${totalFare.toFixed(2)}</strong>
    `;
    document.getElementById("fare_value").value = totalFare.toFixed(2);
    document.getElementById("selected_booking").value = selectedBooking;
    document.getElementById("pay_with_btn").style.display = "inline-block";
}

function showPaymentOptions() {
    document.getElementById("pay_with_btn").style.display = "none";
    document.getElementById("pay_methods").style.display = "flex";
}
</script>
</head>
<body>

<div class="fare-form">
    <h2>Fare Calculation</h2>

    <div class="info">
        <p><strong>Passenger:</strong> <?= htmlspecialchars($passengerName); ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($passengerEmail); ?></p>
        <p><strong>Mobile:</strong> <?= htmlspecialchars($passengerPhone); ?></p>
    </div>

    <label for="booking_id"><strong>Select Pending Booking:</strong></label><br>
    <select id="booking_id">
        <option value="">-- Select Booking ID --</option>
        <?php if (!empty($bookings)): ?>
            <?php foreach ($bookings as $b): ?>
                <option value="<?= htmlspecialchars($b['booking_id']); ?>">
                    Booking #<?= htmlspecialchars($b['booking_id']); ?>
                </option>
            <?php endforeach; ?>
        <?php else: ?>
            <option disabled>No pending bookings</option>
        <?php endif; ?>
    </select>

    <input type="number" id="distance" placeholder="Distance (km)" step="0.01" min="0"><br>
    <input type="number" id="min_charge" placeholder="Minimum Charge (Rs)" step="0.01" min="0"><br>
    <input type="number" id="per_km" placeholder="Rate per km (Rs)" step="0.01" min="0"><br>

    <button type="button" class="btn" onclick="calculateFare()">Calculate Fare</button>

    <div class="result" id="fare_result"></div>

    <form action="payment_success.php" method="post">
        <input type="hidden" name="fare" id="fare_value">
        <input type="hidden" name="booking_id" id="selected_booking">
        <input type="hidden" name="passenger_name" value="<?= htmlspecialchars($passengerName); ?>">
        <input type="hidden" name="passenger_email" value="<?= htmlspecialchars($passengerEmail); ?>">
        <input type="hidden" name="passenger_contact" value="<?= htmlspecialchars($passengerPhone); ?>">

        <button type="button" id="pay_with_btn" class="btn" style="display:none;" onclick="showPaymentOptions()">Pay With</button>

        <div id="pay_methods" class="pay-methods">
            <button type="submit" name="payment_method" value="cash">Pay with Cash</button>
            <button type="button" onclick="window.location.href='https://rc-epay.esewa.com.np/auth'">Pay with eSewa</button>
        </div>
    </form>
</div>

</body>
</html>
