<?php
session_start();
include "db_connection.php";

// Redirect if admin not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}

// Get taxi ID
if (!isset($_GET['id'])) {
    header("Location: manage_taxi.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch taxi details
$stmt = $conn->prepare("SELECT * FROM taxi WHERE taxi_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $_SESSION['success'] = "Taxi not found.";
    header("Location: manage_taxi.php");
    exit;
}

$taxi = $result->fetch_assoc();
$message = "";

// Update taxi details
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $vehicle_no = trim($_POST["vehicle_no"]);
    $taxi_type  = trim($_POST["taxi_type"]);
    $driver_id  = trim($_POST["driver_id"]);
    $photo      = $taxi["photo"];

    // Handle photo upload
    if (!empty($_FILES["photo"]["name"])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
            $photo = $fileName;
        }
    }

    // Update database
    $update = $conn->prepare("UPDATE taxi SET vehicle_no=?, taxi_type=?, driver_id=?, photo=? WHERE taxi_id=?");
    $update->bind_param("ssssi", $vehicle_no, $taxi_type, $driver_id, $photo, $id);

    if ($update->execute()) {
        $_SESSION['success'] = "Taxi details updated successfully.";
        header("Location: manage_taxi.php");
        exit;
    } else {
        $message = "Error updating taxi.";
    }
}

// Set photo path (default if empty)
$photoPath = !empty($taxi['photo']) ? "uploads/" . $taxi['photo'] : "uploads/default.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Taxi | TaxiGunj Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { font-family: "Poppins", sans-serif; background: #f5f6fa; margin:0; }
.container { max-width: 600px; margin: 60px auto; background: #fff; padding: 25px 30px; border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.1);}
h2 { text-align:center; color:#333; }
form { display:flex; flex-direction:column; }
label { font-weight:500; margin-top:10px; }
input[type="text"], input[type="number"], select { padding:10px; border:1px solid #ccc; border-radius:6px; margin-top:5px; }
input[type="file"] { margin-top:8px; }
button { background:#007bff; color:#fff; border:none; margin-top:15px; padding:10px; border-radius:6px; cursor:pointer; transition:0.2s; }
button:hover { background:#0056b3; }
.success { background:#d4edda; color:#155724; padding:10px; border-radius:6px; text-align:center; margin-bottom:10px; }
.error { background:#f8d7da; color:#721c24; padding:10px; border-radius:6px; text-align:center; margin-bottom:10px; }
.photo-preview { display:flex; justify-content:center; margin-top:10px; }
.photo-preview img { width:100px; height:100px; border-radius:50%; object-fit:cover; border:3px solid #007bff; }
.back-link { display:inline-block; margin-top:15px; text-decoration:none; background:#6c757d; color:#fff; padding:8px 12px; border-radius:6px; transition:0.2s; }
.back-link:hover { background:#5a6268; }
</style>
</head>
<body>
<div class="container">
    <h2>Edit Taxi</h2>

    <?php if (!empty($message)): ?>
        <div class="error"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <label>Vehicle Number:</label>
        <input type="text" name="vehicle_no" value="<?= htmlspecialchars($taxi['vehicle_no']); ?>" required>

        <label>Taxi Type:</label>
        <input type="text" name="taxi_type" value="<?= htmlspecialchars($taxi['taxi_type']); ?>" required>

        <label>Driver ID:</label>
        <input type="number" name="driver_id" value="<?= htmlspecialchars($taxi['driver_id']); ?>" required>

        <label>Current Photo:</label>
        <div class="photo-preview">
            <img src="<?= htmlspecialchars($photoPath); ?>" alt="Taxi Photo">
        </div>

        <label>Upload New Photo:</label>
        <input type="file" name="photo" accept="image/*">

        <button type="submit">Update Taxi</button>
    </form>

    <a href="manage_taxi.php" class="back-link">← Back to Manage Taxis</a>
</div>
</body>
</html>
