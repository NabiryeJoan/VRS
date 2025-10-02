<?php
session_start();

// If not logged in, redirect to login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Vehicle Receipt System</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f0f2f5;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 600px;
        margin: 80px auto;
        background: white;
        padding: 40px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        border-radius: 10px;
        text-align: center;
    }
    h2 {
        color: #2c3e50;
    }
    .button {
        display: block;
        width: 100%;
        padding: 15px;
        margin: 10px 0;
        background: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 16px;
        transition: background 0.3s ease;
    }
    .button:hover {
        background: #2980b9;
    }
    .footer {
        text-align: center;
        margin-top: 20px;
        font-size: 13px;
        color: #999;
    }
    .logout {
        background: #e74c3c;
    }
    .logout:hover {
        background: #c0392b;
    }
</style>
</head>
<body>
<div class="container">
    <h2>🚚 RZ Innovations Vehicle Receipt System</h2>
    <p>Welcome, <b><?php echo htmlspecialchars($username); ?></b> (Role: <b><?php echo ucfirst($role); ?></b>)</p>

    <!-- Common for all roles -->
    <a href="checkin_form.php" class="button">Check In a Vehicle</a>
    <a href="checkout_form.php" class="button">Check Out a Vehicle</a>
    <a href="view_checked_in.php" class="button">View Vehicles Currently Checked In</a>
    <a href="view_all_vehicles.php" class="button">View All Vehicles</a>

    <!-- Only for Admin -->
    <?php if ($role === 'admin'): ?>
        <a href="manage_users.php" class="button">👥 Manage Users</a>
    <?php endif; ?>

    <!-- Only for Manager & Admin -->
    <?php if ($role === 'manager' || $role === 'admin'): ?>
        <a href="manager_reports.php" class="button">📊 Manager Reports</a>
    <?php endif; ?>

    <!-- Logout -->
    <a href="logout.php" class="button logout">Logout</a>

    <div class="footer">
        &copy; <?php echo date("Y"); ?> Rz Vehicle Entry System | Edworks
    </div>
</div>
</body>
</html>
