<?php
require 'dompdf/autoload.inc.php';
include 'db.php';
use Dompdf\Dompdf;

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

$sql = "SELECT receipt_no, vehicle_number, purpose, cargo, check_in, check_out, status
        FROM vehicle_receipts
        WHERE $where
        ORDER BY check_in DESC";
$result = $conn->query($sql);

$html = "
<h2 style='text-align:center;'>Manager Vehicle Report</h2>
<p>Date Range: <b>$start_date</b> to <b>$end_date</b> | Status: <b>$status</b></p>
<table border='1' cellpadding='5' cellspacing='0' width='100%' style='border-collapse:collapse;'>
<tr style='background-color:#3498db;color:white;'>
<th>Receipt No</th>
<th>Vehicle No</th>
<th>Purpose</th>
<th>Cargo</th>
<th>Check In</th>
<th>Check Out</th>
<th>Status</th>
</tr>";

while ($row = $result->fetch_assoc()) {
    $overdue = false;
    if ($row['status'] == 'IN') {
        $checkInTime = strtotime($row['check_in']);
        if (time() - $checkInTime > 86400) {
            $overdue = true;
        }
    }

    $rowStyle = $overdue ? "background-color:#e74c3c;color:white;" : "";

    $html .= "<tr style='$rowStyle'>
        <td>" . htmlspecialchars($row['receipt_no']) . "</td>
        <td>" . htmlspecialchars($row['vehicle_number']) . "</td>
        <td>" . htmlspecialchars($row['purpose']) . "</td>
        <td>" . htmlspecialchars($row['cargo']) . "</td>
        <td>" . htmlspecialchars($row['check_in']) . "</td>
        <td>" . ($row['check_out'] ? htmlspecialchars($row['check_out']) : '-') . "</td>
        <td>" . htmlspecialchars($overdue ? 'Overdue' : $row['status']) . "</td>
    </tr>";
}
$html .= "</table>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("manager_report_{$start_date}_to_{$end_date}_{$status}.pdf", ["Attachment" => 1]);
?>
