<?php
session_start();
include 'db_connection.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT driver_id, name, email, password FROM drivers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($driver_id, $driver_name, $driver_email, $hashed_password);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            $_SESSION['driver_id'] = $driver_id;
            $_SESSION['driver_name'] = $driver_name;
            $_SESSION['driver_email'] = $driver_email;
            header("Location: driver_dashboard.php"); // Redirect after login
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No account found with this email.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Driver Login - TaxiGunj</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to right, #00c6ff, #0072ff);
        margin: 0;
        padding: 0;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .page-wrapper {
        width: 100%;
        min-height: 100vh;
        overflow-y: auto;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 0;
        box-sizing: border-box;
    }
    .login-container {
        background: #fff;
        padding: 30px 40px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        width: 100%;
        max-width: 400px;
        animation: fadeIn 1s ease-in-out;
        text-align: center;
    }
    .logo {
        display: block;
        margin: 0 auto 20px auto;
        width: 120px;
    }
    h2 {
        color: #0072ff;
        margin-bottom: 20px;
    }
    form label {
        display: block;
        margin: 12px 0 5px;
        font-weight: 600;
        color: #333;
        text-align: left;
    }
    form input[type="email"],
    form input[type="password"] {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        box-sizing: border-box;
    }
    .password-wrapper {
        position: relative;
    }
    .toggle-password {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        font-size: 14px;
        color: #0072ff;
        user-select: none;
    }
    form button {
        width: 100%;
        background: #0072ff;
        color: #fff;
        padding: 12px;
        margin-top: 20px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }
    form button:hover {
        background: #005bb5;
    }
    .error {
        background: #f8d7da;
        color: #721c24;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        text-align: center;
    }
    p {
        margin-top: 15px;
    }
    p a {
        color: #0072ff;
        text-decoration: none;
        font-weight: 600;
    }
    p a:hover {
        text-decoration: underline;
    }
    @keyframes fadeIn {
        0% {opacity: 0; transform: translateY(-20px);}
        100% {opacity: 1; transform: translateY(0);}
    }
</style>
</head>
<body>
<div class="page-wrapper">
    <div class="login-container">
        <img src="logo.png" alt="TaxiGunj Logo" class="logo">
        <h2>Driver Login</h2>

        <?php if($error) echo "<div class='error'>$error</div>"; ?>

        <form method="POST">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Password:</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" required>
                <span class="toggle-password" onclick="togglePassword('password', this)">Show</span>
            </div>

            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="driver_register.php">Register here</a></p>
    </div>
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
