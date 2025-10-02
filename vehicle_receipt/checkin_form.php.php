<?php
include 'db.php';

//include 'sms_sender.php';

//$phone = "+256769004465"; // Your recipient
//$vehicle_number = "UBA477Y"; // Example
//$message = "Vehicle $vehicle_number has checked IN at " . date("Y-m-d H:i");

//sendSMSAlert($phone, $message);



$success = false;
$receipt = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicle_number = $_POST['vehicle_number'];
    $attendant_name = $_POST['attendant_name'];
    $purpose = $_POST['purpose'];
    $cargo = $_POST['cargo'];
    $receipt_no = 'RZ' . rand(1000, 9999);

    $sql = "INSERT INTO vehicle_receipts (receipt_no, vehicle_number, attendant_name, purpose, cargo, status)
            VALUES ('$receipt_no', '$vehicle_number', '$attendant_name', '$purpose', '$cargo', 'IN')";

    if ($conn->query($sql) === TRUE) {
        $inserted_id = $conn->insert_id;
        $success = true;
        $receipt = [
            'receipt_no' => $receipt_no,
            'vehicle_number' => $vehicle_number,
            'attendant_name' => $attendant_name,
            'purpose' => $purpose,
            'cargo' => $cargo,
            'check_in' => date("Y-m-d H:i:s")
        ];
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vehicle Check-In</title>
    <link rel="stylesheet" href="watermark.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            text-align: center;
            padding-top: 50px;
        }

        .form-box, .receipt-box {
            background: #F7FCF8;
            padding: 30px;
            width: 500px;
            margin: 20px auto;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        button, .btn {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            margin: 10px 5px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
        }

        button:hover, .btn:hover {
            background: #218838;
        }

        .print-btn {
            background: #007BFF;
        }

        .print-btn:hover {
            background: #0056b3;
        }

        .line {
            text-align: left;
            margin: 10px 0;
        }

        @media print {
            body * {
                visibility: hidden;
            }

            .receipt-box, .receipt-box * {
                visibility: visible;
            }

            .receipt-box {
                position: absolute;
                top: 0;
                left: 0;
            }
        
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

    <div class="form-box">
        <h2>🚚 RZ innovations Vehicle Check-In Form</h2>
        <form method="POST">
            <input type="text" name="vehicle_number" placeholder="Vehicle Number (e.g. UAX 123Z)" required>
            <input type="text" name="attendant_name" placeholder="Driver Name" required>
            <textarea name="purpose" placeholder="Purpose of Visit" required></textarea>
            <textarea name="cargo" placeholder="What is the vehicle carrying?" required></textarea>
            <button type="submit">Submit & Print</button>
<div class="back">
        <a href="index.php">← Back to Home</a>
    </div>

        </form>
    </div>

    <?php if ($success && $receipt): ?>
        <div class="receipt-box" id="receipt">
            <h2>Vehicle Check-In Receipt</h2>
            <div class="line"><strong>Receipt No:</strong> <?= $receipt['receipt_no'] ?></div>
            <div class="line"><strong>Vehicle Number:</strong> <?= $receipt['vehicle_number'] ?></div>
            <div class="line"><strong>Driver Name:</strong> <?= $receipt['attendant_name'] ?></div>
            <div class="line"><strong>Purpose:</strong> <?= $receipt['purpose'] ?></div>
            <div class="line"><strong>Carrying:</strong> <?= $receipt['cargo'] ?></div>
            <div class="line"><strong>Check-In Time:</strong> <?= $receipt['check_in'] ?></div>
            <button class="btn print-btn" onclick="window.print()">🖨️ Print Receipt</button>
    
	</div>


    

    <?php endif; ?>

</body>
</html>
