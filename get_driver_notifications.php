<?php
include 'db_connection.php';
session_start();

if (!isset($_SESSION['driver_id'])) {
    echo json_encode([]);
    exit;
}

$driver_id = $_SESSION['driver_id'];
$result = $conn->query("SELECT id, message FROM notifications WHERE driver_id=$driver_id AND is_read=0 ORDER BY created_at DESC");
$notifications = [];

while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

// Optionally mark as read after sending
$conn->query("UPDATE notifications SET is_read=1 WHERE driver_id=$driver_id");

echo json_encode($notifications);
?>
