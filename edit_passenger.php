<?php
session_start();
include 'db_connection.php'; 

if (!isset($_SESSION['passenger_id'])) {
    header("Location: index.php");
    exit;
}

$passengerId = $_SESSION['passenger_id'];

// Fetch existing passenger data
$query = "SELECT * FROM passengers WHERE passenger_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $passengerId);
$stmt->execute();
$result = $stmt->get_result();
$passenger = $result->fetch_assoc();

if (!$passenger) {
    echo "Passenger not found.";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $photo = $passenger['photo']; // keep old photo unless replaced

    // Handle photo upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = basename($_FILES["photo"]["name"]);
        $targetFilePath = $targetDir . time() . "_" . $fileName;

        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ["jpg", "jpeg", "png"];

        if (in_array($fileType, $allowedTypes)) {
            move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFilePath);
            $photo = basename($targetFilePath);
        }
    }

    // Update query
    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $updateQuery = "UPDATE passengers SET name=?, email=?, password=?, photo=? WHERE passenger_id=?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("ssssi", $name, $email, $hashedPassword, $photo, $passengerId);
    } else {
        $updateQuery = "UPDATE passengers SET name=?, email=?, photo=? WHERE passenger_id=?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("sssi", $name, $email, $photo, $passengerId);
    }

    if ($updateStmt->execute()) {
        // Update session values
        $_SESSION['passenger_name'] = $name;
        $_SESSION['passenger_email'] = $email;
        $_SESSION['passenger_photo'] = $photo;

        echo "<script>alert('Profile updated successfully!'); window.location.href='passenger_dashboard.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error updating profile. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Passenger Details | TaxiGunj</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: #f4f6f9;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .edit-form {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 90%;
        max-width: 450px;
    }

    h2 {
        text-align: center;
        color: #007bff;
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #333;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="file"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .btn {
        display: block;
        width: 100%;
        background: #007bff;
        color: #fff;
        padding: 10px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn:hover {
        background: #0056b3;
    }

    .back-link {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: #007bff;
        text-decoration: none;
        font-size: 14px;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .profile-pic {
        display: block;
        margin: 0 auto 15px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 3px solid #007bff;
        object-fit: cover;
    }
</style>
</head>
<body>

<div class="edit-form">
    <h2>Edit Profile</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <img src="uploads/<?= htmlspecialchars($passenger['photo'] ?? 'default_avatar.png'); ?>" alt="Profile Photo" class="profile-pic">
        
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" value="<?= htmlspecialchars($passenger['name']); ?>" required>

        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($passenger['email']); ?>" required>

        <label for="password">New Password (leave blank to keep old one)</label>
        <input type="password" name="password" id="password" placeholder="Enter new password">

        <label for="photo">Profile Photo</label>
        <input type="file" name="photo" id="photo" accept="image/*">

        <button type="submit" class="btn">Update Profile</button>
    </form>
    <a href="passenger_dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

</body>
</html>
