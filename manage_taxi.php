<?php
session_start();
include "db_connection.php";

// Redirect if admin not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}

// Delete taxi if requested
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $del_stmt = $conn->prepare("DELETE FROM taxis WHERE taxi_id=?");
    $del_stmt->bind_param("i", $delete_id);
    $del_stmt->execute();
    $_SESSION['success'] = "Taxi deleted successfully.";
    header("Location: manage_taxi.php");
    exit;
}

// Fetch all taxis
$result = $conn->query("SELECT * FROM taxis ORDER BY taxi_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Taxis | TaxiGunj Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { font-family: "Poppins", sans-serif; background: #f5f6fa; margin:0; padding:20px; }
.container { max-width: 1000px; margin: auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#333; }
table { width: 100%; border-collapse: collapse; margin-top:20px; }
th, td { padding: 12px; border:1px solid #ccc; text-align:center; }
th { background: #007bff; color: #fff; }
img { width:80px; height:50px; object-fit:cover; border-radius:6px; }
a.button { text-decoration:none; padding:6px 10px; border-radius:6px; color:#fff; transition:0.2s; }
a.edit { background:#28a745; }
a.edit:hover { background:#218838; }
a.delete { background:#dc3545; }
a.delete:hover { background:#c82333; }
.success { background:#d4edda; color:#155724; padding:10px; border-radius:6px; text-align:center; margin-bottom:10px; }
</style>
</head>
<body>
<div class="container">
    <h2>Manage Taxis</h2>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="success"><?= htmlspecialchars($_SESSION['success']); ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <a href="add_taxis.php" class="button edit" style="margin-bottom:10px;">+ Add New Taxi</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Vehicle Number</th>
                <th>Driver ID</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($taxi = $result->fetch_assoc()): ?>
                    <?php 
                        $photoPath = !empty($taxi['photo']) ? "uploads/" . $taxi['photo'] : "uploads/default.png";
                    ?>
                    <tr>
                        <td><?= $taxi['taxi_id']; ?></td>
                        <td><?= htmlspecialchars($taxi['vehicle_no']); ?></td>
                        <td><?= htmlspecialchars($taxi['driver_id']); ?></td>
                        <td>
                            <a href="edit_taxi.php?id=<?= $taxi['taxi_id']; ?>" class="button edit">Edit</a>
                            <a href="manage_taxi.php?delete=<?= $taxi['taxi_id']; ?>" class="button delete" onclick="return confirm('Are you sure you want to delete this taxi?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No taxis found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
