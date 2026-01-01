<?php
session_start();
include "db_connection.php";

// Redirect if admin not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}

// Delete driver
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM drivers WHERE driver_id = $id");
    $_SESSION['success'] = "Driver deleted successfully.";
    header("Location: manage_drivers.php");
    exit;
}

// Fetch drivers with optional search
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $query = "SELECT * FROM drivers WHERE name LIKE ? OR email LIKE ? OR license_number LIKE ?";
    $stmt = $conn->prepare($query);
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);
} else {
    $query = "SELECT * FROM drivers";
    $stmt = $conn->prepare($query);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Drivers | TaxiGunj Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { font-family: "Poppins", sans-serif; margin:0; background:#f5f6fa; }
.container { max-width:1100px; margin:50px auto; background:#fff; padding:20px 30px; border-radius:12px; box-shadow:0 3px 10px rgba(0,0,0,0.1);}
h2 { text-align:center; color:#333; }
.top-bar { display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; }
input[type="text"] { padding:8px 10px; width:250px; border:1px solid #ccc; border-radius:6px; }
button, .btn { background:#007bff; color:#fff; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; text-decoration:none; transition:0.2s; }
button:hover, .btn:hover { background:#0056b3; }
table { width:100%; border-collapse:collapse; margin-top:10px; }
table th, table td { padding:10px 12px; border-bottom:1px solid #ddd; text-align:left; }
table th { background:#007bff; color:white; }
.actions a { color:#007bff; margin-right:10px; text-decoration:none; }
.actions a:hover { text-decoration:underline; }
.success { background:#d4edda; color:#155724; padding:10px; border-radius:6px; margin-bottom:10px; text-align:center; }
.export-buttons { margin-top:15px; text-align:right; }
.export-buttons button { background:#28a745; margin-left:5px; }
.export-buttons button:hover { background:#218838; }
.photo { width:50px; height:50px; border-radius:50%; object-fit:cover; }
</style>
</head>
<body>
<div class="container">
    <h2>Manage Drivers</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="top-bar">
        <form method="get">
            <input type="text" name="search" placeholder="Search by name, email, license" value="<?= htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
        <a href="admindashboard.php" class="btn">← Back to Dashboard</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>License Number</th>
            <th>Photo</th>
            <th>Actions</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($driver = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $driver['driver_id']; ?></td>
                    <td><?= htmlspecialchars($driver['name']); ?></td>
                    <td><?= htmlspecialchars($driver['email']); ?></td>
                    <td><?= htmlspecialchars($driver['phone']); ?></td>
                    <td><?= htmlspecialchars($driver['license_number']); ?></td>
                    <td>
                        <?php if (!empty($driver['photo'])): ?>
                            <img src="uploads/<?= htmlspecialchars($driver['photo']); ?>" class="photo">
                        <?php else: ?>
                            <img src="uploads/default.png" class="photo">
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <a href="edit_drivers.php?id=<?= $driver['driver_id']; ?>">Edit</a>
                        <a href="manage_drivers.php?delete=<?= $driver['driver_id']; ?>" onclick="return confirm('Are you sure you want to delete this driver?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" style="text-align:center;">No drivers found</td></tr>
        <?php endif; ?>
    </table>

    <div class="export-buttons">
        <button onclick="exportTable('csv')">Export CSV</button>
        <button onclick="exportTable('excel')">Export Excel</button>
        <button onclick="window.print()">Export PDF</button>
    </div>
</div>

<script>
function exportTable(type) {
    let table = document.querySelector("table");
    let rows = Array.from(table.querySelectorAll("tr"));
    let data = rows.map(row => Array.from(row.querySelectorAll("th,td")).map(cell => cell.innerText));
    let csv = data.map(row => row.join(",")).join("\n");
    let blob = new Blob([csv], { type: "text/csv" });
    let a = document.createElement("a");
    a.href = URL.createObjectURL(blob);
    a.download = "drivers." + (type === "excel" ? "xls" : "csv");
    a.click();
}
</script>
</body>
</html>
