<?php
session_start();
include "db_connection.php";

if (!isset($_SESSION['driver_id'])) {
    header("Location: driver_login.php");
    exit;
}

$driver_id = $_SESSION['driver_id'];
$message = "";

// Fetch existing driver data
$stmt = $conn->prepare("SELECT name, email, phone, address, photo FROM drivers WHERE driver_id = ?");
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$stmt->bind_result($name, $email, $phone, $address, $photo);
$stmt->fetch();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_name    = trim($_POST['name']);
    $new_email   = trim($_POST['email']);
    $new_phone   = trim($_POST['phone']);
    $new_address = trim($_POST['address']);
    $new_photo   = $photo; // keep old photo by default

    // Handle photo upload
    if (!empty($_FILES['photo']['name'])) {
        $target_dir = "uploads/";
        $file_name  = time() . "_" . basename($_FILES['photo']['name']);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
            $new_photo = $file_name;

            // Optionally delete old photo (if not default)
            if ($photo && file_exists("uploads/" . $photo)) {
                unlink("uploads/" . $photo);
            }
        }
    }

    // Update driver record
    $stmt = $conn->prepare("UPDATE drivers SET name=?, email=?, phone=?, address=?, photo=? WHERE driver_id=?");
    $stmt->bind_param("sssssi", $new_name, $new_email, $new_phone, $new_address, $new_photo, $driver_id);

    if ($stmt->execute()) {
        $_SESSION['driver_name'] = $new_name; // update session name
        header("Location: driver_dashboard.php?msg=profile_updated");
        exit;
    } else {
        $message = "Error updating profile. Please try again.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Driver Profile - TaxiGunj</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Inter', sans-serif;
    background: #f3f4f6;
    margin: 0;
    padding: 20px;
}
.container {
    max-width: 600px;
    margin: auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
h2 { color: #2563eb; text-align:center; }
form { display: flex; flex-direction: column; gap: 12px; }
label { font-weight: 600; }
input, textarea {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
}
button {
    background: #2563eb;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}
button:hover { background: #1d4ed8; }
.message {
    text-align: center;
    color: red;
    margin-bottom: 10px;
}
.current-photo {
    text-align: center;
    margin-bottom: 10px;
}
.current-photo img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
}
.back-link {
    display: inline-block;
    margin-top: 10px;
    text-align: center;
    color: #2563eb;
    text-decoration: none;
}
.back-link:hover { text-decoration: underline; }
</style>
</head>
<body>

<div class="container">
    <h2>Edit Profile</h2>

    <?php if ($message): ?>
    <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <div class="current-photo">
        <img src="uploads/<?php echo $photo ?: 'default_driver.png'; ?>" alt="Driver Photo">
    </div>

    <form action="" method="POST" enctype="multipart/form-data">
        <label for="name">Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

        <label for="email">Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

        <label for="phone">Phone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>">

        <label for="address">Address</label>
        <textarea name="address"><?php echo htmlspecialchars($address); ?></textarea>

        <label for="photo">Change Photo</label>
        <input type="file" name="photo" accept="image/*">

        <button type="submit">Save Changes</button>
    </form>

    <div style="text-align:center;">
        <a href="driver_dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>
