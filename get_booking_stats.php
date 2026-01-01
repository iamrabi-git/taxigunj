<?php
include "db_connection.php";

$type = $_GET['type'] ?? 'monthly';
$labels = [];
$values = [];

if ($type === "monthly") {
    $labels = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
    for ($i=1; $i<=12; $i++) {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE MONTH(created_at) = ? AND YEAR(created_at) = YEAR(CURDATE())");
        $stmt->bind_param("i", $i);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $values[] = $count;
        $stmt->close();
    }
} elseif ($type === "weekly") {
    $labels = ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"];
    for ($i=1; $i<=7; $i++) {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE WEEKDAY(created_at)+1 = ?");
        $stmt->bind_param("i", $i);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $values[] = $count;
        $stmt->close();
    }
} elseif ($type === "yearly") {
    $current_year = date("Y");
    for ($i=0; $i<5; $i++) {
        $year = $current_year - $i;
        $labels[] = $year;
        $stmt = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE YEAR(created_at) = ?");
        $stmt->bind_param("i", $year);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $values[] = $count;
        $stmt->close();
    }
    $labels = array_reverse($labels);
    $values = array_reverse($values);
}

echo json_encode(["labels" => $labels, "values" => $values]);
