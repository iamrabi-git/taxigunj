<?php
session_start();
include "db_connection.php";

// Redirect if admin not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}

// Get passenger ID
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

if ($result->num_rows == 0) {
    $_SESSION['success'] = "Passenger not found.";
    header("Location: manage_passengers.php");
    exit;
}

$passenger = $result->fetch_assoc();
$message = "";

// Update passenger details
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = trim($_POST["name"]);
    $email   = trim($_POST["email"]);
    $phone   = trim($_POST["phone"]);
    $address = trim($_POST["address"]);
    $photo   = $passenger["photo"];

    // Handle photo upload
    if (!empty($_FILES["photo"]["name"])) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
            $photo = $fileName;
        }
    }

    // Update database
    $update = $conn->prepare("UPDATE passengers SET name=?, email=?, phone=?, address=?, photo=? WHERE passenger_id=?");
    $update->bind_param("sssssi", $name, $email, $phone, $address, $photo, $id);

    if ($update->execute()) {
        $_SESSION['success'] = "Passenger details updated successfully.";
        header("Location: manage_passengers.php");
        exit;
    } else {
        $message = "Error updating passenger.";
    }
}

// Set photo path (use default if empty)
$photoPath = !empty($passenger['photo']) ? "../uploads/" . $passenger['photo'] : "../uploads/default.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Passenger | TaxiGunj Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { font-family: "Poppins", sans-serif; background: #f5f6fa; margin:0; }
.container { max-width:600px; margin:60px auto; background:#fff; padding:25px 30px; border-radius:12px; box-shadow:0 3px 10px rgba(0,0,0,0.1);}
h2 { text-align:center; color:#333; }
form { display:flex; flex-direction:column; }
label { font-weight:500; margin-top:10px; }
input[type="text"], input[type="email"], textarea { padding:10px; border:1px solid #ccc; border-radius:6px; margin-top:5px; }
input[type="file"] { margin-top:8px; }
button { background:#007bff; color:#fff; border:none; margin-top:15px; padding:10px; border-radius:6px; cursor:pointer; transition:0.2s; }
button:hover { background:#0056b3; }
.success { background:#d4edda; color:#155724; padding:10px; border-radius:6px; text-align:center; margin-bottom:10px; }
.error { background:#f8d7da; color:#721c24; padding:10px; border-radius:6px; text-align:center; margin-bottom:10px; }
.photo-preview { display:flex; justify-content:center; margin-top:10px; }
.photo-preview img { width:120px; height:120px; border-radius:50%; object-fit:cover; border:3px solid #007bff; }
.back-link { display:inline-block; margin-top:15px; text-decoration:none; background:#6c757d; color:#fff; padding:8px 12px; border-radius:6px; transition:0.2s; }
.back-link:hover { background:#5a6268; }
</style>
<script>
// Live preview for new photo
function previewPhoto(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('photoPreview');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
</head>
<body>
<div class="container">
    <h2>Edit Passenger</h2>

    <?php if (!empty($message)): ?>
        <div class="error"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($passenger['name']); ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($passenger['email']); ?>" required>

        <label>Phone:</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($passenger['phone']); ?>" required>

        <label>Address:</label>
        <textarea name="address" rows="3" required><?= htmlspecialchars($passenger['address']); ?></textarea>

        <label>Current Photo:</label>
        <div class="photo-preview">
            <img id="photoPreview" src="<?= htmlspecialchars($photoPath); ?>" alt="Passenger Photo">
        </div>

        <label>Upload New Photo:</label>
        <input type="file" name="photo" accept="image/*" onchange="previewPhoto(event)">

        <button type="submit">Update Passenger</button>
    </form>

    <a href="manage_passengers.php" class="back-link">← Back to Manage Passengers</a>
</div>
</body>
</html>
