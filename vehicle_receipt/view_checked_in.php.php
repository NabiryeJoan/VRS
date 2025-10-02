<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checked-In Vehicles</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.08);
        }
        h2 {
            text-align: center;
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            padding: 12px 14px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }
        th {
            background-color: #3498db;
            color: white;
        }
        tr:hover {
            background-color: #D3F2D8;
        }
        .back {
            margin-top: 20px;
            text-align: center;
        }
        .back a {
            color: #3498db;
            text-decoration: none;
        }
body {
    background: url('images/logo_watermark.png') no-repeat center center fixed;
    background-size: 200px 200px;
    background-repeat: no-repeat;
    background-position: Top Left;
    background-color: #CBF7D0;
    opacity: 10;
}

    </style>
</head>
<body>
<div class="container">
    <h2>🚚 RZ innovations Vehicles Currently Checked In</h2>

    <?php
    $sql = "SELECT receipt_no, vehicle_number, purpose, cargo, attendant_name, check_in 
            FROM vehicle_receipts 
            WHERE status = 'IN' 
            ORDER BY check_in DESC";

    $result = $conn->query($sql);

    if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Receipt No</th>
                <th>Vehicle Number</th>
                <th>Purpose</th>
                <th>Cargo</th>
                <th>Driver</th>
                <th>Check-In Time</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['receipt_no']) ?></td>
                    <td><?= htmlspecialchars($row['vehicle_number']) ?></td>
                    <td><?= htmlspecialchars($row['purpose']) ?></td>
                    <td><?= htmlspecialchars($row['cargo']) ?></td>
                    <td><?= htmlspecialchars($row['attendant_name']) ?></td>
                    <td><?= htmlspecialchars($row['check_in']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No vehicles are currently checked in.</p>
    <?php endif; ?>

    <div class="back">
        <a href="index.php">← Back to Home</a>
    </div>
</div>
</body>
</html>
