<?php
session_start();
include "db_connection.php";

// Redirect if driver not logged in
if (!isset($_SESSION['driver_id'])) {
    header("Location: index.php");
    exit;
}

$driver_id   = $_SESSION['driver_id'];
$driver_name = $_SESSION['driver_name'] ?? "Driver";

// Handle Accept/Reject action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['action'])) {
    $booking_id = intval($_POST['booking_id']);
    $action     = $_POST['action'] === 'accept' ? 'Accepted' : 'Rejected';

    $update = $conn->prepare("UPDATE taxi_booking SET status=? WHERE booking_id=?");
    $update->bind_param("si", $action, $booking_id);
    $update->execute();
    $update->close();

    $mark_read = $conn->prepare("UPDATE notifications SET is_read=1 WHERE booking_id=? AND driver_id=?");
    $mark_read->bind_param("ii", $booking_id, $driver_id);
    $mark_read->execute();
    $mark_read->close();

    header("Location: driver_dashboard.php");
    exit;
}

// Determine status filter from query param
$filter_status = $_GET['status'] ?? 'all';
$status_condition = ($filter_status === 'all') ? "" : "AND b.status='" . $conn->real_escape_string($filter_status) . "'";

// Fetch notifications with passenger details
$stmt = $conn->prepare("
    SELECT n.notification_id, n.message, n.is_read, n.created_at AS notification_time,
           b.booking_id, b.pickup_location, b.drop_location, b.booking_date, b.booking_time, b.status,
           p.name AS passenger_name, p.phone AS passenger_phone
    FROM notifications n
    JOIN taxi_booking b ON n.booking_id = b.booking_id
    JOIN passengers p ON b.passenger_id = p.passenger_id
    WHERE n.driver_id=? $status_condition
    ORDER BY n.notification_id DESC
");
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$result = $stmt->get_result();
$notifications = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Fetch driver profile
$profile_stmt = $conn->prepare("SELECT name, email, phone, address, photo FROM drivers WHERE driver_id=?");
$profile_stmt->bind_param("i", $driver_id);
$profile_stmt->execute();
$driver = $profile_stmt->get_result()->fetch_assoc();
$profile_stmt->close();

// Fetch driver taxis
$taxi_stmt = $conn->prepare("SELECT taxi_id, vehicle_no, model, owner_name, seat_capacity, last_renewal_year, created_at FROM taxis WHERE driver_id=?");
$taxi_stmt->bind_param("i", $driver_id);
$taxi_stmt->execute();
$taxi_result = $taxi_stmt->get_result();
$driver_taxis = $taxi_result->fetch_all(MYSQLI_ASSOC);
$taxi_stmt->close();

// Stats summary
$total      = count($notifications);
$accepted   = count(array_filter($notifications, fn($n) => $n['status'] === 'Accepted'));
$rejected   = count(array_filter($notifications, fn($n) => $n['status'] === 'Rejected'));
$pending    = count(array_filter($notifications, fn($n) => $n['status'] === 'Pending'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Driver Dashboard - TaxiGunj</title>
<link rel="stylesheet" href="css/style.css">
<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background: #f4f6f9; color: #333; }
header { background: #007bff; color: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
header h1 { margin: 0; font-size: 20px; }
header a { color: #fff; text-decoration: none; background: #dc3545; padding: 8px 15px; border-radius: 5px; font-size: 14px; }
.container { max-width: 1200px; margin: 30px auto; display: flex; gap: 20px; }
.profile, .notifications { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); }
.profile { width: 30%; text-align: center; }
.profile img { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; border: 3px solid #007bff; }
.profile h3 { margin: 10px 0 5px; }
.profile p { margin: 5px 0; color: #555; font-size: 14px; }
.profile a { display: inline-block; margin-top: 12px; padding: 8px 15px; background: #007bff; color: #fff; border-radius: 5px; text-decoration: none; font-size: 14px; }
.profile a:hover { background: #0056b3; }
.notifications { width: 70%; }
.notifications h2 { margin-bottom: 15px; }

/* Summary Cards */
.summary { display: flex; gap: 15px; margin-bottom: 20px; }
.card { flex: 1; padding: 15px; border-radius: 10px; color: #fff; text-align: center; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; }
.card:hover { opacity: 0.85; }
.total { background: #6c757d; }
.accepted { background: #28a745; }
.rejected { background: #dc3545; }
.pending { background: #ffc107; color: #000; }

.notification { background: #f9f9f9; border-left: 5px solid #007bff; margin-bottom: 15px; padding: 15px; border-radius: 8px; transition: 0.3s; }
.notification:hover { background: #eef5ff; }
.notification p { margin: 6px 0; font-size: 14px; }
.status { font-weight: bold; margin-top: 5px; }
.btn { padding: 6px 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 13px; }
.accept { background: #28a745; color: white; margin-right: 5px; }
.reject { background: #dc3545; color: white; }

/* Taxi Table */
.profile-taxis { margin-top: 20px; text-align: left; }
.profile-taxis table { width: 100%; border-collapse: collapse; }
.profile-taxis th, .profile-taxis td { padding: 8px; border: 1px solid #ddd; text-align: left; }
.profile-taxis th { background: #007bff; color: white; }
</style>
<script>
function filterStatus(status) {
    window.location.href = "driver_dashboard.php?status=" + status;
}
</script>
</head>
<body>
<header>
    <h1>Welcome, <?= htmlspecialchars($driver_name) ?></h1>
    <a href="driver_logout.php">Logout</a>
</header>

<div class="container">
    <!-- Driver Profile -->
    <div class="profile">
        <img src="uploads/<?= htmlspecialchars($driver['photo'] ?? 'default_avatar.png') ?>" alt="Driver Photo">
        <h3><?= htmlspecialchars($driver['name']) ?></h3>
        <p><strong>Email:</strong> <?= htmlspecialchars($driver['email']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($driver['phone']) ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($driver['address']) ?></p>
        <a href="edit_driver.php">Edit Profile</a>
        <a href="taxis_register.php">Register Your Taxi</a>

        <!-- Your Taxis Section -->
        <div class="profile-taxis">
            <h3>Your Taxis</h3>
            <?php if(empty($driver_taxis)): ?>
                <p>You have not registered any taxis yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Vehicle No</th>
                            <th>Model</th>
                            <th>Owner Name</th>
                            <th>Seats</th>
                            <th>Last Renewal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($driver_taxis as $taxi): ?>
                            <tr>
                                <td><?= htmlspecialchars($taxi['vehicle_no']) ?></td>
                                <td><?= htmlspecialchars($taxi['model']) ?></td>
                                <td><?= htmlspecialchars($taxi['owner_name']) ?></td>
                                <td><?= htmlspecialchars($taxi['seat_capacity']) ?></td>
                                <td><?= htmlspecialchars($taxi['last_renewal_year']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Notifications -->
    <div class="notifications">
        <h2>Booking Overview</h2>
        <!-- Summary Cards -->
        <div class="summary">
            <div class="card total" onclick="filterStatus('all')">Total: <?= $total ?></div>
            <div class="card accepted" onclick="filterStatus('Accepted')">Accepted: <?= $accepted ?></div>
            <div class="card rejected" onclick="filterStatus('Rejected')">Rejected: <?= $rejected ?></div>
            <div class="card pending" onclick="filterStatus('Pending')">Pending: <?= $pending ?></div>
        </div>

        <h2>Booking Notifications</h2>
        <?php if (empty($notifications)): ?>
            <p>No notifications available.</p>
        <?php else: ?>
            <?php foreach ($notifications as $row): ?>
                <div class="notification">
                    <p><strong>Passenger:</strong> <?= htmlspecialchars($row['passenger_name']) ?></p>
                    <p><strong>Contact:</strong> 
                        <a href="tel:<?= htmlspecialchars($row['passenger_phone']) ?>">
                            <?= htmlspecialchars($row['passenger_phone']) ?>
                        </a>
                    </p>
                    <p><strong>Pickup:</strong> <?= htmlspecialchars($row['pickup_location']) ?></p>
                    <p><strong>Drop:</strong> <?= htmlspecialchars($row['drop_location']) ?></p>
                    <p>
                        <small>
                            Date: <?= htmlspecialchars($row['booking_date']) ?> |
                            Time: <?= htmlspecialchars($row['booking_time']) ?> |
                            Notified: <?= htmlspecialchars($row['notification_time']) ?>
                        </small>
                    </p>
                    <p><strong>Message:</strong> <?= htmlspecialchars($row['message']) ?></p>
                    <p class="status">Status: <?= htmlspecialchars($row['status']) ?></p>
                    <?php if ($row['status'] === 'Pending'): ?>
                        <form method="post">
                            <input type="hidden" name="booking_id" value="<?= $row['booking_id'] ?>">
                            <button type="submit" name="action" value="accept" class="btn accept">Accept</button>
                            <button type="submit" name="action" value="reject" class="btn reject">Reject</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
