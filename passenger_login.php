<?php
session_start();
include "db_connection.php"; // adjust path if needed

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT passenger_id, name, email, password, photo FROM passengers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {
                // Successful login → create session
                $_SESSION['passenger_id'] = $row['passenger_id'];
                $_SESSION['passenger_name'] = $row['name'];
                $_SESSION['passenger_email'] = $row['email'];
                $_SESSION['passenger_photo'] = $row['photo'];

                header("Location: passenger_dashboard.php"); // ✅ Redirect here now
                exit;
            } else {
                $message = "❌ Invalid password!";
            }
        } else {
            $message = "❌ No account found with that email!";
        }
    } else {
        $message = "❌ Please fill in both fields!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Passenger Login - TaxiGunj</title>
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
    .login-container {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 400px;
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
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .logo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    h2 { margin-bottom: 20px; color: #111827; }
    .form-group { margin-bottom: 15px; text-align: left; }
    label { font-weight: 600; font-size: 14px; }
    input {
        width: 100%;
        padding: 10px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        margin-top: 5px;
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
    .message {
        text-align: center;
        margin-bottom: 10px;
        font-weight: 600;
    }
    .success { color: #16a34a; }
    .error { color: #dc2626; }
    .link {
        text-align: center;
        margin-top: 10px;
        font-size: 14px;
    }
</style>
</head>
<body>

<div class="login-container">
    <!-- Circle Logo -->
    <div class="logo">
        <img src="logo.png" alt="TaxiGunj Logo">
    </div>

    <h2>Passenger Login</h2>

    <?php if (!empty($message)): ?>
        <p class="message <?php echo strpos($message, '❌') === false ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="email">Email*</label>
            <input type="email" name="email" id="email" required placeholder="Enter your email">
        </div>

        <div class="form-group">
            <label for="password">Password*</label>
            <input type="password" name="password" id="password" required placeholder="Enter your password">
        </div>

        <button type="submit">Login</button>
    </form>

    <p class="link">Don't have an account? <a href="passenger_register.php">Register</a></p>
</div>

</body>
</html>
