<?php
session_start();
include "db_connection.php";

// Redirect if admin not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}

// Get driver ID
if (!isset($_GET['id'])) {
    header("Location: manage_drivers.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch driver details
$stmt = $conn->prepare("SELECT * FROM drivers WHERE driver_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $_SESSION['success'] = "Driver not found.";
    header("Location: manage_drivers.php");
    exit;
}

$driver = $result->fetch_assoc();
$message = "";

// Update driver details
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = trim($_POST["name"]);
    $email   = trim($_POST["email"]);
    $phone   = trim($_POST["phone"]);
    $license = trim($_POST["license_number"]);
    $photo   = $driver["photo"];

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
    $update = $conn->prepare("UPDATE drivers SET name=?, email=?, phone=?, license_number=?, photo=? WHERE driver_id=?");
    $update->bind_param("sssssi", $name, $email, $phone, $license, $photo, $id);

    if ($update->execute()) {
        $_SESSION['success'] = "Driver details updated successfully.";
        header("Location: manage_drivers.php");
        exit;
    } else {
        $message = "Error updating driver.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Driver | TaxiGunj Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { font-family: "Poppins", sans-serif; background:#f5f6fa; margin:0; }
.container { max-width:600px; margin:60px auto; background:#fff; padding:25px 30px; border-radius:12px; box-shadow:0 3px 10px rgba(0,0,0,0.1);}
h2 { text-align:center; color:#333; }
form { display:flex; flex-direction:column; }
label { font-weight:500; margin-top:10px; }
input[type="text"], input[type="email"] { padding:10px; border:1px solid #ccc; border-radius:6px; margin-top:5px; }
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
    <h2>Edit Driver</h2>

    <?php if (!empty($message)): ?>
        <div class="error"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($driver['name']); ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($driver['email']); ?>" required>

        <label>Phone:</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($driver['phone']); ?>" required>

        <label>License Number:</label>
        <input type="text" name="license_number" value="<?= htmlspecialchars($driver['license_number']); ?>" required>

        <label>Current Photo:</label>
        <div class="photo-preview">
            <?php if (!empty($driver['photo'])): ?>
                <img src="uploads/<?= htmlspecialchars($driver['photo']); ?>" alt="Driver Photo">
            <?php else: ?>
                <img src="uploads/default.png" alt="Default Photo">
            <?php endif; ?>
        </div>

        <label>Upload New Photo:</label>
        <input type="file" name="photo" accept="image/*">

        <button type="submit">Update Driver</button>
    </form>

    <a href="manage_drivers.php" class="back-link">← Back to Manage Drivers</a>
</div>
</body>
</html>
