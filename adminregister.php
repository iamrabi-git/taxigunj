<?php
session_start();
include "db_connection.php"; // adjust path if needed

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate required fields
    if (!empty($name) && !empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password === $confirm_password) {
            // Hash password before saving
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $role = "Admin"; // Default role

            $stmt = $conn->prepare("INSERT INTO admins (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $email, $hashed_password, $phone, $role);

            if ($stmt->execute()) {
                $message = "✅ Admin registered successfully!";
            } else {
                $message = "❌ Error: " . $stmt->error;
            }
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
    <title>Register Admin - TaxiGunj</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #f3f4f6;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 20px;
        }
        .register-container {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 420px;
            text-align: center;
            margin: auto;
        }
        /* Logo Circle */
        .logo {
            width: 100px;
            height: 100px;
            margin: 0 auto 15px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid #2563eb;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        h2 {
            margin: 10px 0 20px;
            color: #111827;
            font-size: 22px;
        }
        .form-group {
            text-align: left;
            margin-bottom: 15px;
        }
        label {
            font-weight: 600;
            font-size: 14px;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            margin-top: 5px;
            font-size: 15px;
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
            margin-top: 10px;
        }
        button:hover {
            background-color: #1d4ed8;
        }
        .message {
            margin-bottom: 10px;
            font-weight: 600;
            font-size: 14px;
        }
        .success { color: #16a34a; }
        .error { color: #dc2626; }
        .login-link {
            margin-top: 15px;
            font-size: 14px;
        }
        .login-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        @media (max-height: 600px) {
            body {
                align-items: flex-start;
                overflow-y: auto;
            }
            .register-container {
                margin-top: 20px;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <!-- Logo Circle -->
        <div class="logo">
            <img src="logo.png" alt="TaxiGunj Logo">
        </div>

        <h2>Register Admin</h2>

        <?php if (!empty($message)): ?>
            <p class="message <?php echo strpos($message, '✅') !== false ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">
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
                <label for="password">Password*</label>
                <input type="password" name="password" id="password" required placeholder="Enter password">
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password*</label>
                <input type="password" name="confirm_password" id="confirm_password" required placeholder="Re-enter password">
            </div>

            <button type="submit">Register</button>
        </form>

        <div class="login-link">
            <p>Already registered? <a href="adminlogin.php">Login here</a></p>
        </div>
    </div>
</body>
</html>
