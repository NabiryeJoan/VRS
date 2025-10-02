<?php
include 'db.php';
include 'phpqrcode/qrlib.php';  // Include the local QR code library

$message = '';
$vehicle = null;
$updated_cargo = '';

// Folder for QR codes
$qrTempDir = __DIR__ . '/temp_qr/';
if (!file_exists($qrTempDir)) {
    mkdir($qrTempDir, 0777, true);
}

// Step 1: Get vehicle details
if (isset($_POST['preview']) || isset($_POST['update_cargo']) || isset($_POST['checkout'])) {
    $receipt_no = $_POST['receipt_no'];

    $stmt = $conn->prepare("SELECT * FROM vehicle_receipts WHERE receipt_no = ?");
    $stmt->bind_param("s", $receipt_no);
    $stmt->execute();
    $result = $stmt->get_result();
    $vehicle = $result->fetch_assoc();

    if (!$vehicle) {
        $message = "❌ Receipt not found.";
    }
}

// Step 2: Update cargo preview only
if (isset($_POST['update_cargo'])) {
    $updated_cargo = trim($_POST['cargo']);
    $vehicle['cargo'] = $updated_cargo;
    $message = "📝 Cargo updated. Confirm before check-out.";
}

// Step 3: Finalize check-out
if (isset($_POST['checkout'])) {
    $cargo = trim($_POST['cargo']);
    $stmt = $conn->prepare("UPDATE vehicle_receipts SET cargo = ?, status = 'OUT', check_out = NOW() WHERE receipt_no = ?");
    $stmt->bind_param("ss", $cargo, $receipt_no);



    if ($stmt->execute()) {
    $vehicle['cargo'] = $cargo;
    $message = "✅ Vehicle successfully checked out.";
}


 else {
        $message = "❌ Error during check-out.";
    }
}

// Generate QR code image locally if vehicle is selected
$qrFile = '';
if ($vehicle) {
    $qrData = "Receipt: {$vehicle['receipt_no']}\nVehicle: {$vehicle['vehicle_number']}\nDriver: {$vehicle['attendant_name']}\nPurpose: {$vehicle['purpose']}\nCargo: {$vehicle['cargo']}\nChecked Out: {$vehicle['check_out']}";

    $qrFileName = 'qr_' . preg_replace('/[^A-Za-z0-9]/', '_', $vehicle['receipt_no']) . '.png';
    $qrFile = $qrTempDir . $qrFileName;

    // Generate QR code PNG if it doesn't already exist or you want to regenerate every time, you can always generate:
    QRcode::png($qrData, $qrFile, QR_ECLEVEL_L, 4);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vehicle Check-Out</title>
    <style>
        /* (styles same as previous example, omitted here for brevity) */
        body {
            font-family: Arial, sans-serif;
            background: #d8f8e1;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 750px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        label {
            font-weight: bold;
            margin-top: 15px;
            display: block;
        }
        select, input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        input[type="submit"], button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 128, 0, 0.3);
            margin-top: 12px;
            font-weight: 600;
            letter-spacing: 0.03em;
        }
        input[type="submit"]:hover, button:hover {
            background-color: #1e7e34;
            box-shadow: 0 6px 12px rgba(28, 107, 46, 0.5);
        }
        .msg {
            margin: 20px 0;
            padding: 10px;
            background: #e0f7fa;
            border-left: 4px solid #00796b;
            font-weight: bold;
        }
        .receipt {
            margin-top: 25px;
            border: 1px solid #ccc;
            padding: 20px;
            background: #fdfdfd;
            font-size: 16px;
        }
        .receipt img.logo {
            max-width: 120px;
            height: auto;
            opacity: 0.7;
            display: block;
            margin: 0 auto 15px auto;
        }
        .qr {
            text-align: center;
            margin-top: 15px;
        }
        .qr img {
            height: 150px;
        }
        .signature-block {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .signature-block div {
            text-align: center;
            width: 45%;
        }
        .signature-block p:first-child {
            border-bottom: 1px solid #000;
            margin-bottom: 5px;
            padding-bottom: 3px;
            font-size: 20px;
            letter-spacing: 3px;
            min-height: 30px;
        }
        .signature-block p em {
            font-style: italic;
            font-size: 14px;
            color: #555;
        }
        /* Smaller cargo input and inline button */
        input[name="cargo"] {
            width: 60%;
            max-width: 400px;
            box-sizing: border-box;
            display: inline-block;
            margin-right: 10px;
            vertical-align: middle;
        }
        input[name="update_cargo"] {
            width: auto;
            min-width: 140px;
            display: inline-block;
            vertical-align: middle;
            margin-top: 0;
        }
        .print-only {
            display: none;
        }
        @media print {
            .no-print { display: none; }
            .print-only { display: block; }
            body * {
                visibility: hidden;
            }
            #print-section, #print-section * {
                visibility: visible;
            }
            #print-section {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                box-sizing: border-box;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🚗 RZ innovations Vehicle Check-Out</h2>

    <?php if (!empty($message)): ?>
        <div class="msg"><?= $message ?></div>
    <?php endif; ?>

    <!-- Step 1: Select vehicle -->
    <form method="POST" class="no-print">
        <label for="receipt_no">Select Receipt Number:</label>
        <select name="receipt_no" required>
            <option value="">-- Choose Vehicle --</option>
            <?php
            $result = $conn->query("SELECT receipt_no, vehicle_number, attendant_name FROM vehicle_receipts WHERE status = 'IN'");
            while ($row = $result->fetch_assoc()) {
                $sel = (isset($_POST['receipt_no']) && $_POST['receipt_no'] == $row['receipt_no']) ? 'selected' : '';
                echo "<option value='{$row['receipt_no']}' $sel>[{$row['receipt_no']}] {$row['vehicle_number']} - {$row['attendant_name']}</option>";
            }
            ?>
        </select>
        <input type="submit" name="preview" value="🔍 Preview">
    </form>

    <!-- Step 2 & 3: Show preview or updated data -->
    <?php if ($vehicle): ?>
        <div class="receipt" id="print-section">
            <img src="images/logo_watermark.png" alt="Company Logo" class="logo" />
            <h2>RZ Innovations Limited</h2>
            <h3>Vehicle Movement Receipt</h3>
            <hr>
            <p><strong>Date:</strong> <?= date('Y-m-d H:i:s') ?></p>
            <p><strong>Receipt No:</strong> <?= $vehicle['receipt_no'] ?></p>
            <p><strong>Vehicle:</strong> <?= $vehicle['vehicle_number'] ?></p>
            <p><strong>Driver:</strong> <?= $vehicle['attendant_name'] ?></p>
            <p><strong>Purpose:</strong> <?= $vehicle['purpose'] ?></p>
            <p><strong>Cargo:</strong> <?= htmlspecialchars($vehicle['cargo']) ?></p>

            <div class="qr">
                <img src="<?= 'temp_qr/' . basename($qrFile) ?>" alt="QR Code">
                <p><small>Scan for details</small></p>
            </div>

            <div class="signature-block">
                <div>
                    <p> </p>
                    <p><em>Authorized Signature</em></p>
                </div>
                <div>
                    <p> </p>
                    <p><em>Driver's Signature</em></p>
                </div>
            </div>
        </div>

        <!-- Step 2: Update cargo -->
        <form method="POST" class="no-print" style="text-align:center;margin-top:20px;">
            <input type="hidden" name="receipt_no" value="<?= $vehicle['receipt_no'] ?>">
            <label for="cargo">Edit Cargo:</label><br>
            <input type="text" name="cargo" value="<?= htmlspecialchars($vehicle['cargo']) ?>" required>
            <input type="submit" name="update_cargo" value="✏️ Update Cargo">
        </form>

        <!-- Step 3: Final checkout -->
        <form method="POST" class="no-print" style="text-align:center;margin-top:15px;">
            <input type="hidden" name="receipt_no" value="<?= $vehicle['receipt_no'] ?>">
            <input type="hidden" name="cargo" value="<?= htmlspecialchars($vehicle['cargo']) ?>">
            <input type="submit" name="checkout" value="✅ Final Check-Out">
        </form>

        <!-- Print Button -->
        <div class="no-print" style="text-align:center; margin-top: 15px;">
            <button onclick="window.print()">🖨️ Print</button>
        </div>
    <?php endif; ?>

    <div style="text-align:center; margin-top: 20px;" class="no-print">
        <a href="index.php">← Back to Home</a>
    </div>
</div>
</body>
</html>
