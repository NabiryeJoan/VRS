<?php
include 'db.php';

if (!isset($_GET['id'])) {
    echo "Invalid request.";
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM vehicle_receipts WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo "Receipt not found.";
    exit;
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vehicle Check-In Receipt</title>
    <link rel="stylesheet" href="watermark.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background: #f7f7f7;
        }

        .receipt {
            background: white;
            padding: 30px;
            width: 500px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .line {
            margin: 15px 0;
            font-size: 16px;
        }

        .btn {
            margin-top: 20px;
            display: block;
            background: #007BFF;
            color: white;
            padding: 10px;
            text-align: center;
            width: 150px;
            text-decoration: none;
            border-radius: 5px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <h2>Vehicle Check-In Receipt</h2>
        <div class="line"><strong>Receipt No:</strong> <?php echo $row['receipt_no']; ?></div>
        <div class="line"><strong>Vehicle Number:</strong> <?php echo $row['vehicle_number']; ?></div>
        <div class="line"><strong>Driver Name:</strong> <?php echo $row['attendant_name']; ?></div>
        <div class="line"><strong>Purpose:</strong> <?php echo $row['purpose']; ?></div>
        <div class="line"><strong>Carrying:</strong> <?php echo $row['cargo']; ?></div>
        <div class="line"><strong>Check-In Time:</strong> <?php echo $row['check_in']; ?></div>
        <a href="#" class="btn" onclick="window.print(); return false;">🖨️ Print Receipt</a>
        <a href="checkin_form.php" class="btn">Check In Another</a>
    </div>
</body>
</html>
