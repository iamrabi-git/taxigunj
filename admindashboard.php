<?php
session_start();
include "db_connection.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}

$admin_name = $_SESSION['admin_name'] ?? "Admin";

if (isset($_GET['logout']) && $_GET['logout'] === '1') {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Stats
$passenger_count = $conn->query("SELECT COUNT(*) AS total FROM passengers")->fetch_assoc()['total'];
$driver_count    = $conn->query("SELECT COUNT(*) AS total FROM drivers")->fetch_assoc()['total'];
$taxi_count      = $conn->query("SELECT COUNT(*) AS total FROM taxis")->fetch_assoc()['total'];
$booking_count   = $conn->query("SELECT COUNT(*) AS total FROM taxi_booking")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - TaxiGunj</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<style>
:root {
    --bg: #f0f4ff;
    --card-bg: #fff;
    --text: #1f2937;
    --accent: #2563eb;
    --hover: #1d4ed8;
    --shadow: rgba(0,0,0,0.1);
}

body.dark {
    --bg: #1e293b;
    --card-bg: #334155;
    --text: #f1f5f9;
    --accent: #60a5fa;
    --hover: #3b82f6;
    --shadow: rgba(255,255,255,0.1);
}

body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    background: var(--bg);
    color: var(--text);
    transition: 0.3s;
}

/* Navbar */
.navbar {
    background: var(--accent);
    color: #fff;
    padding: 14px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 12px var(--shadow);
}
.navbar h1 { font-size: 22px; margin: 0; }
.nav-actions { display: flex; align-items: center; gap: 12px; }
.navbar button { background:#ef4444; border:none; padding:8px 16px; border-radius:6px; cursor:pointer; color:#fff; transition:0.3s; }
.navbar button:hover { background:#dc2626; }
.toggle-btn { background:#fff; color: var(--accent); border:none; border-radius:6px; padding:8px 14px; cursor:pointer; font-weight:600; }
.toggle-btn:hover { background:#e0e7ff; }

/* Dashboard container */
.dashboard-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 20px;
}
h2 { color: var(--accent); text-align:center; margin-bottom:30px; }

/* Cards */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 22px;
}
.card {
    background: linear-gradient(135deg, #2563eb 0%, #60a5fa 100%);
    border-radius: 14px;
    padding: 25px 18px;
    color: #fff;
    text-align: center;
    box-shadow: 0 6px 20px var(--shadow);
    transition: transform 0.3s, box-shadow 0.3s;
}
.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px var(--shadow);
}
.card h3 { display:flex; justify-content:center; align-items:center; gap:10px; font-size:18px; margin-bottom:12px; }
.card p { font-size:32px; font-weight:bold; margin-bottom:15px; }
.card .btn { background:#fff; color:var(--accent); font-weight:600; padding:8px 16px; border-radius:8px; text-decoration:none; display:inline-block; transition:0.3s; }
.card .btn:hover { background:#f0f4ff; color:#2563eb; }

/* Chart section */
.chart-container { margin-top:50px; background: var(--card-bg); border-radius:14px; padding:20px; box-shadow:0 6px 18px var(--shadow); }
.filter { text-align:center; margin-bottom:20px; }
.filter select { padding:8px 14px; border-radius:6px; border:1px solid #cbd5e1; font-size:14px; }

/* Actions */
.actions { text-align:center; margin-top:25px; }
.actions .btn { background: var(--accent); color:#fff; padding:10px 18px; border-radius:8px; text-decoration:none; margin:0 8px; transition:0.3s; }
.actions .btn:hover { background: var(--hover); }
.logout-btn { background:#dc2626 !important; }
.logout-btn:hover { background:#b91c1c !important; }
</style>
</head>
<body>

<div class="navbar">
    <h1>🚖 TaxiGunj Admin</h1>
    <div class="nav-actions">
        <button class="toggle-btn" id="themeToggle">🌙 Dark Mode</button>
        <span>👋 <strong><?= htmlspecialchars($admin_name); ?></strong></span>
        <button onclick="confirmLogout()">Logout</button>
    </div>
</div>

<div class="dashboard-container">
    <h2>📊 Dashboard Overview</h2>

    <div class="cards">
        <div class="card">
            <h3><i data-lucide="users"></i> Passengers</h3>
            <p><?= $passenger_count; ?></p>
            <a href="manage_passengers.php" class="btn">Manage</a>
        </div>
        <div class="card">
            <h3><i data-lucide="user"></i> Drivers</h3>
            <p><?= $driver_count; ?></p>
            <a href="manage_drivers.php" class="btn">Manage</a>
        </div>
        <div class="card">
            <h3><i data-lucide="car"></i> Taxis</h3>
            <p><?= $taxi_count; ?></p>
            <a href="manage_taxi.php" class="btn">Manage</a>
        </div>
        <div class="card">
            <h3><i data-lucide="clipboard-list"></i> Bookings</h3>
            <p><?= $booking_count; ?></p>
            <a href="generate_report.php" class="btn">View</a>
        </div>
    </div>

    <div class="chart-container">
        <div class="filter">
            <label for="chartFilter"><strong>View Data:</strong></label>
            <select id="chartFilter">
                <option value="monthly" selected>Monthly</option>
                <option value="weekly">Weekly</option>
                <option value="yearly">Yearly</option>
            </select>
        </div>
        <canvas id="bookingChart" style="max-height: 400px;"></canvas>
    </div>

    <div class="actions">
        <a href="generate_report.php" class="btn">📈 Generate Report</a>
    </div>
</div>

<script>
// Chart.js setup
let bookingChart;
async function fetchChartData(type) {
    try {
        const response = await fetch(`get_booking_stats.php?type=${type}`);
        const data = await response.json();

        if (bookingChart) bookingChart.destroy();

        const ctx = document.getElementById('bookingChart').getContext('2d');
        bookingChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Total Bookings',
                    data: data.values,
                    backgroundColor: 'rgba(37, 99, 235, 0.8)',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
                plugins: { legend: { display: false }, tooltip: { backgroundColor:'#1e3a8a', titleColor:'#fff', bodyColor:'#fff' } }
            }
        });
    } catch (err) { console.error(err); }
}
document.getElementById('chartFilter').addEventListener('change', (e)=> fetchChartData(e.target.value));
fetchChartData('monthly');

// Logout
function confirmLogout() { if(confirm("Logout?")) window.location.href="?logout=1"; }

// Dark mode
const themeToggle = document.getElementById('themeToggle');
const body = document.body;
function setTheme(mode) {
    if(mode==='dark'){body.classList.add('dark'); themeToggle.textContent='☀️ Light Mode'; localStorage.setItem('theme','dark');}
    else{body.classList.remove('dark'); themeToggle.textContent='🌙 Dark Mode'; localStorage.setItem('theme','light');}
}
setTheme(localStorage.getItem('theme')||'light');
themeToggle.addEventListener('click',()=>setTheme(body.classList.contains('dark')?'light':'dark'));

// Lucide icons
lucide.createIcons();
</script>
</body>
</html>
