<?php
session_start();
include "db_connection.php";

// Redirect if admin not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}

// Delete passenger
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM passengers WHERE passenger_id = $id");
    $_SESSION['success'] = "Passenger deleted successfully.";
    header("Location: manage_passengers.php");
    exit;
}

// Fetch passengers with optional search
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $query = "SELECT * FROM passengers WHERE name LIKE ? OR email LIKE ?";
    $stmt = $conn->prepare($query);
    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
} else {
    $query = "SELECT * FROM passengers";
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
<title>Manage Passengers | TaxiGunj Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    background: #f5f6fa;
}
.container {
    max-width: 1100px;
    margin: 50px auto;
    background: #fff;
    padding: 20px 30px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #2563eb;
}
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}
input[type="text"] {
    padding: 8px 10px;
    width: 250px;
    border: 1px solid #ccc;
    border-radius: 6px;
}
button, .btn {
    background: #2563eb;
    color: #fff;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    transition: 0.2s;
}
button:hover, .btn:hover {
    background: #1d4ed8;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
table th, table td {
    padding: 10px 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}
table th {
    background: #2563eb;
    color: white;
}
td img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #ccc;
}
.actions a {
    color: #2563eb;
    margin-right: 10px;
    text-decoration: none;
    font-weight: 500;
}
.actions a:hover {
    text-decoration: underline;
}
.success {
    background: #d4edda;
    color: #155724;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 10px;
    text-align: center;
}
.export-buttons {
    margin-top: 15px;
    text-align: right;
}
.export-buttons button {
    background: #16a34a;
    margin-left: 5px;
}
.export-buttons button:hover {
    background: #15803d;
}
</style>
</head>
<body>
<div class="container">
    <h2>Manage Passengers</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="top-bar">
        <form method="get">
            <input type="text" name="search" placeholder="Search by name or email" value="<?= htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
        <a href="admindashboard.php" class="btn">← Back to Dashboard</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Photo</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Actions</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['passenger_id']; ?></td>
                    <td>
                        <?php if (!empty($row['photo'])): ?>
                            <img src="uploads/<?= htmlspecialchars($row['photo']); ?>" alt="Photo">
                        <?php else: ?>
                            <img src="uploads/default.png" alt="No Photo">
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['name']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td><?= htmlspecialchars($row['phone']); ?></td>
                    <td><?= htmlspecialchars($row['address']); ?></td>
                    <td class="actions">
                        <a href="edit_passengers.php?id=<?= $row['passenger_id']; ?>">Edit</a>
                        <a href="manage_passengers.php?delete=<?= $row['passenger_id']; ?>" onclick="return confirm('Are you sure you want to delete this passenger?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" style="text-align:center;">No passengers found</td></tr>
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
    const rows = Array.from(document.querySelectorAll("table tr"));
    const data = rows.map(row => Array.from(row.querySelectorAll("th,td")).map(cell => cell.innerText));
    const csv = data.map(row => row.join(",")).join("\n");

    const blob = new Blob([csv], { type: "text/csv" });
    const a = document.createElement("a");
    a.href = URL.createObjectURL(blob);
    a.download = "passengers." + (type === "excel" ? "xls" : "csv");
    a.click();
}
</script>
</body>
</html>
