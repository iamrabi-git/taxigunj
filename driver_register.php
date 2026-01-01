<?php
session_start();
include "db_connection.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);
    $license  = trim($_POST['license_number']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Handle file upload
    $photo_name = "";
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0755, true); }
        $photo_name = time() . "_" . basename($_FILES['photo']['name']);
        $target_file = $target_dir . $photo_name;
        move_uploaded_file($_FILES['photo']['tmp_name'], $target_file);
    }

    // Validate input
    if (!empty($name) && !empty($email) && !empty($password) && !empty($confirm) && !empty($license)) {
        if ($password === $confirm) {
            // Check duplicate email
            $check_stmt = $conn->prepare("SELECT driver_id FROM drivers WHERE email = ?");
            $check_stmt->bind_param("s", $email);
            $check_stmt->execute();
            $check_stmt->store_result();

            if ($check_stmt->num_rows > 0) {
                $message = "⚠️ Driver already registered. <a href='driver_login.php'>Login here</a>.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO drivers (name, email, password, phone, address, license_number, photo) 
                                        VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssssss", $name, $email, $hashed_password, $phone, $address, $license, $photo_name);

                if ($stmt->execute()) {
                    $message = "✅ Registration successful! You can now <a href='driver_login.php'>login</a>.";
                } else {
                    $message = "❌ Error: " . $stmt->error;
                }
                $stmt->close();
            }
            $check_stmt->close();
        } else {
            $message = "❌ Passwords do not match!";
        }
    } else {
        $message = "❌ Please fill in all required fields!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Driver Registration - TaxiGunj</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Inter', sans-serif;
        background: #f3f4f6;
        display: flex;
        justify-content: center;
        padding: 20px;
        margin: 0;
        min-height: 100vh;
    }
    .register-container {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 480px;
        text-align: center;
    }
    .logo {
        width: 100px;
        height: 100px;
        margin: 0 auto 15px;
        border-radius: 50%;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #e5e7eb;
    }
    .logo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    h2 { margin-bottom: 20px; color: #111827; }
    .form-group { margin-bottom: 15px; text-align: left; }
    label { font-weight: 600; font-size: 14px; }
    input, textarea {
        width: 100%; padding: 10px;
        border: 1px solid #d1d5db;
        border-radius: 8px; margin-top: 5px;
    }
    .password-wrapper { position: relative; }
    .toggle-password {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        font-size: 14px;
        color: #2563eb;
        user-select: none;
    }
    button {
        width: 100%;
        background-color: #2563eb;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
    }
    button:hover { background-color: #1d4ed8; }
    .message { text-align: center; margin-bottom: 10px; font-weight: 600; }
    .success { color: #16a34a; }
    .error { color: #dc2626; }
</style>
</head>
<body>

<div class="register-container">
    <!-- Logo -->
    <div class="logo">
        <img src="logo.png" alt="TaxiGunj Logo">
    </div>

    <h2>Driver Registration</h2>

    <?php if (!empty($message)): ?>
        <p class="message <?php echo (strpos($message, '✅') !== false || strpos($message, '⚠️') !== false) ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Full Name*</label>
            <input type="text" name="name" id="name" required placeholder="Enter full name">
        </div>

        <div class="form-group">
            <label for="email">Email*</label>
            <input type="email" name="email" id="email" required placeholder="Enter email">
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" name="phone" id="phone" placeholder="Enter phone number">
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <textarea name="address" id="address" placeholder="Enter address"></textarea>
        </div>

        <div class="form-group">
            <label for="license_number">License Number*</label>
            <input type="text" name="license_number" id="license_number" required placeholder="Enter license number">
        </div>

        <div class="form-group">
            <label for="photo">Photo</label>
            <input type="file" name="photo" id="photo" accept="image/*">
        </div>

        <div class="form-group">
            <label for="password">Password*</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" required placeholder="Enter password">
                <span class="toggle-password" onclick="togglePassword('password', this)">Show</span>
            </div>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password*</label>
            <div class="password-wrapper">
                <input type="password" name="confirm_password" id="confirm_password" required placeholder="Re-enter password">
                <span class="toggle-password" onclick="togglePassword('confirm_password', this)">Show</span>
            </div>
        </div>

        <button type="submit">Register</button>

        <p style="margin-top: 10px;">Already registered? <a href="driver_login.php">Login here</a></p>
    </form>
</div>

<script>
function togglePassword(fieldId, toggleSpan) {
    const field = document.getElementById(fieldId);
    if (field.type === "password") {
        field.type = "text";
        toggleSpan.textContent = "Hide";
    } else {
        field.type = "password";
        toggleSpan.textContent = "Show";
    }
}
</script>
</body>
</html>
