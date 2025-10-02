<?php
include 'db.php';

$receipt_no = $_POST['receipt_no'];

$stmt = $conn->prepare("UPDATE vehicle_receipts SET check_out=NOW(), status='OUT' WHERE receipt_no=?");
$stmt->bind_param("s", $receipt_no);
$stmt->execute();

echo "Vehicle checked out successfully. Receipt No: <strong>$receipt_no</strong><br><a href='index.php'>Back</a>";
?>
