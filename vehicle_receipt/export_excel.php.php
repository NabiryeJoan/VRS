<?php
include 'db.php';

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$end_date   = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
$status     = isset($_GET['status']) ? $_GET['status'] : 'all';

$where = "DATE(check_in) BETWEEN '$start_date' AND '$end_date'";
if ($status == 'in') {
    $where .= " AND status = 'IN'";
} elseif ($status == 'out') {
    $where .= " AND status = 'OUT'";
} elseif ($status == 'overdue') {
    $where .= " AND status = 'IN' AND TIMESTAMPDIFF(HOUR, check_in, NOW()) > 24";
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=manager_report_{$start_date}_to_{$end_date}_{$status}.xls");

// Query
$sql = "SELECT receipt_no, vehicle_number, purpose, cargo, check_in, check_out, status
        FROM vehicle_receipts
        WHERE $where
        ORDER BY check_in DESC";
$result = $conn->query($sql);

// Start HTML table
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr style='background-color:#3498db;color:white;'>
        <th>Receipt No</th>
        <th>Vehicle No</th>
        <th>Purpose</th>
        <th>Cargo</th>
        <th>Check In</th>
        <th>Check Out</th>
        <th>Status</th>
      </tr>";

// Populate rows
while ($row = $result->fetch_assoc()) {
    $overdue = false;
    if ($row['status'] == 'IN') {
        $checkInTime = strtotime($row['check_in']);
        if (time() - $checkInTime > 86400) { // More than 24h
            $overdue = true;
        }
    }

    // Row color for overdue
    $rowStyle = $overdue ? "style='background-color:#e74c3c;color:white;'" : "";

    echo "<tr $rowStyle>";
    echo "<td>" . htmlspecialchars($row['receipt_no']) . "</td>";
    echo "<td>" . htmlspecialchars($row['vehicle_number']) . "</td>";
    echo "<td>" . htmlspecialchars($row['purpose']) . "</td>";
    echo "<td>" . htmlspecialchars($row['cargo']) . "</td>";
    echo "<td>" . htmlspecialchars($row['check_in']) . "</td>";
    echo "<td>" . ($row['check_out'] ? htmlspecialchars($row['check_out']) : '-') . "</td>";
    echo "<td>" . htmlspecialchars($overdue ? 'Overdue' : $row['status']) . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
