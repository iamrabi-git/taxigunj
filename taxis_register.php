<?php
session_start();
include "db_connection.php";

// Make sure driver is logged in
if (!isset($_SESSION['driver_id'])) {
    header("Location: index.php");
    exit;
}

$driver_id = $_SESSION['driver_id']; // Logged-in driver's ID
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $vehicle_no = trim($_POST['vehicle_no']);
    $model = trim($_POST['model']);
    $owner_name = trim($_POST['owner_name']);
    $seat_capacity = intval($_POST['seat_capacity']);
    $last_renewal_year = intval($_POST['last_renewal_year']);

    if (!empty($vehicle_no) && !empty($model) && !empty($owner_name) && $seat_capacity > 0 && $last_renewal_year > 1990) {
        // Include driver_id in the insert query
        $stmt = $conn->prepare("INSERT INTO taxis (vehicle_no, model, owner_name, seat_capacity, last_renewal_year, driver_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiii", $vehicle_no, $model, $owner_name, $seat_capacity, $last_renewal_year, $driver_id);

        if ($stmt->execute()) {
            $taxi_id = $stmt->insert_id;

            $_SESSION['taxi_id'] = $taxi_id;
            $_SESSION['vehicle_no'] = $vehicle_no;
            $_SESSION['model'] = $model;
            $_SESSION['owner_name'] = $owner_name;
            $_SESSION['seat_capacity'] = $seat_capacity;
            $_SESSION['last_renewal_year'] = $last_renewal_year;

            $message = "<p class='success'>✅ Taxi registered successfully! Redirecting to your dashboard...</p>";
            echo "<script>
                setTimeout(function(){
                    window.location.href = 'driver_dashboard.php';
                }, 2000);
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
<title>Taxi Registration - TaxiGunj</title>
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
h2 { text-align: center; margin-bottom: 20px; color: #111827; }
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
<h2>Taxi Registration</h2>
<?php echo $message; ?>
<form method="POST">
    <div class="form-group">
        <label>Vehicle Number</label>
        <input type="text" name="vehicle_no" placeholder="BA 2 CHA 1234" required>
    </div>
    <div class="form-group">
        <label>Model</label>
        <input type="text" name="model" placeholder="Suzuki Alto" required>
    </div>
    <div class="form-group">
        <label>Owner Name</label>
        <input type="text" name="owner_name" placeholder="Owner Full Name" required>
    </div>
    <div class="form-group">
        <label>Seat Capacity</label>
        <input type="number" name="seat_capacity" min="2" max="10" required>
    </div>
    <div class="form-group">
        <label>Last Renewal Year</label>
        <input type="number" name="last_renewal_year" min="2000" max="<?php echo date('Y'); ?>" required>
    </div>
    <button type="submit" class="btn">Register Taxi</button>
</form>
</div>

</body>
</html>
