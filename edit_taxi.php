<?php
session_start();
include "db_connection.php";

// Redirect if driver not logged in
if (!isset($_SESSION['driver_id'])) {
    header("Location: driver_login.php");
    exit;
}

$driver_id = $_SESSION['driver_id'];

// Fetch driver name
$stmt = $conn->prepare("SELECT name FROM drivers WHERE driver_id = ?");
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$stmt->bind_result($driver_name);
$stmt->fetch();
$stmt->close();

// Get taxi ID from query string
if (!isset($_GET['taxi_id'])) {
    header("Location: driver_dashboard.php");
    exit;
}
$taxi_id = intval($_GET['taxi_id']);

$message = "";

// Fetch taxi details
$stmt = $conn->prepare("SELECT vehicle_no, model, seat_capacity, last_renewal_year FROM taxis WHERE taxi_id = ? AND owner_name = ?");
$stmt->bind_param("is", $taxi_id, $driver_name);
$stmt->execute();
$stmt->bind_result($vehicle_no, $model, $seat_capacity, $last_renewal_year);
if (!$stmt->fetch()) {
    $stmt->close();
    header("Location: driver_dashboard.php");
    exit;
}
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $vehicle_no_new = trim($_POST['vehicle_no']);
    $model_new = trim($_POST['model']);
    $seat_capacity_new = intval($_POST['seat_capacity']);
    $last_renewal_year_new = intval($_POST['last_renewal_year']);

    if (!empty($vehicle_no_new) && !empty($model_new) && $seat_capacity_new > 0 && $last_renewal_year_new > 1990) {
        $stmt = $conn->prepare("UPDATE taxis SET vehicle_no = ?, model = ?, seat_capacity = ?, last_renewal_year = ? WHERE taxi_id = ? AND owner_name = ?");
        $stmt->bind_param("ssiiis", $vehicle_no_new, $model_new, $seat_capacity_new, $last_renewal_year_new, $taxi_id, $driver_name);

        if ($stmt->execute()) {
            $message = "<p class='success'>✅ Taxi updated successfully! Redirecting...</p>";
            echo "<script>
                setTimeout(function(){ window.location.href = 'driver_dashboard.php'; }, 2000);
            </script>";
        } else {
            $message = "<p class='error'>❌ Error: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        $message = "<p class='error'>⚠️ Please fill all fields correctly.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Taxi - TaxiGunj</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Inter', sans-serif;
    background: #f3f4f6;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.container {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    width: 90%;
    max-width: 500px;
}
h2 { text-align: center; margin-bottom: 20px; color: #2563eb; }
.form-group { margin-bottom: 15px; }
label { display: block; font-weight: 600; margin-bottom: 5px; }
input {
    width: 100%;
    padding: 10px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 16px;
}
.btn {
    display: block;
    width: 100%;
    background: #2563eb;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
}
.btn:hover { background: #1d4ed8; }
.success { color: green; text-align: center; font-weight: 600; }
.error { color: red; text-align: center; font-weight: 600; }
</style>
</head>
<body>

<div class="container">
    <h2>Edit Taxi Details</h2>
    <?php echo $message; ?>
    <form method="POST">
        <div class="form-group">
            <label>Vehicle Number</label>
            <input type="text" name="vehicle_no" value="<?php echo htmlspecialchars($vehicle_no); ?>" required>
        </div>
        <div class="form-group">
            <label>Model</label>
            <input type="text" name="model" value="<?php echo htmlspecialchars($model); ?>" required>
        </div>
        <div class="form-group">
            <label>Seat Capacity</label>
            <input type="number" name="seat_capacity" min="2" max="10" value="<?php echo htmlspecialchars($seat_capacity); ?>" required>
        </div>
        <div class="form-group">
            <label>Last Renewal Year</label>
            <input type="number" name="last_renewal_year" min="2000" max="<?php echo date('Y'); ?>" value="<?php echo htmlspecialchars($last_renewal_year); ?>" required>
        </div>
        <button type="submit" class="btn">Update Taxi</button>
    </form>
    <div style="text-align:center; margin-top:10px;">
        <a href="driver_dashboard.php" class="btn" style="background:#6b7280;">Cancel</a>
    </div>
</div>

</body>
</html>
