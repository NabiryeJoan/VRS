<?php
session_start();
include 'db.php';

// Only managers and admins allowed
if (!isset($_SESSION['username']) || ($_SESSION['role'] != 'manager' && $_SESSION['role'] != 'admin')) {
    header("Location: index.php");
    exit();
}

// Default filters
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$end_date   = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
$status     = isset($_GET['status']) ? $_GET['status'] : 'all';

// Build SQL WHERE clause
$where = "DATE(check_in) BETWEEN '$start_date' AND '$end_date'";
if ($status == 'in') {
    $where .= " AND status = 'IN'";
} elseif ($status == 'out') {
    $where .= " AND status = 'OUT'";
} elseif ($status == 'overdue') {
    $where .= " AND status = 'IN' AND TIMESTAMPDIFF(HOUR, check_in, NOW()) > 24";
}

// Fetch data
$sql = "SELECT id, receipt_no, vehicle_number, purpose, cargo, check_in, check_out, status
        FROM vehicle_receipts
        WHERE $where
        ORDER BY check_in DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manager Reports</title>
<style>
    body { font-family: Arial, sans-serif; background: #f0f2f5; margin: 0; padding: 0; }
    .container { max-width: 1100px; margin: 30px auto; background: white; padding: 20px; border-radius: 8px; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { padding: 8px; border: 1px solid #ccc; text-align: left; }
    th { background: #3498db; color: white; }
    .status-in { background: #f39c12; color: white; padding: 4px 8px; border-radius: 4px; }
    .status-out { background: #27ae60; color: white; padding: 4px 8px; border-radius: 4px; }
    .overdue { background: #e74c3c; color: white; padding: 4px 8px; border-radius: 4px; }
    a.button { display: inline-block; padding: 8px 12px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 10px; }
    a.button:hover { background: #2980b9; }
    form { margin-bottom: 15px; }
    input[type="date"], select { padding: 5px; }
    button { padding: 5px 10px; }
</style>
</head>
<body>
<div class="container">
    <h2>📊 Manager Reports</h2>
    <a href="index.php" class="button">⬅ Back to Dashboard</a>

    <!-- Filters -->
    <form method="GET" action="">
        <label>Start Date:</label>
        <input type="date" name="start_date" value="<?php echo $start_date; ?>">

        <label>End Date:</label>
        <input type="date" name="end_date" value="<?php echo $end_date; ?>">

        <label>Status:</label>
        <select name="status">
            <option value="all" <?php if ($status=='all') echo 'selected'; ?>>All</option>
            <option value="in" <?php if ($status=='in') echo 'selected'; ?>>In</option>
            <option value="out" <?php if ($status=='out') echo 'selected'; ?>>Out</option>
            <option value="overdue" <?php if ($status=='overdue') echo 'selected'; ?>>Overdue</option>
        </select>

        <button type="submit">Filter</button>
    </form>

    <!-- Export Buttons -->
    <a href="export_excel.php?start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>&status=<?php echo $status; ?>" class="button" style="background:green;">📗 Export to Excel</a>
    <a href="export_pdf.php?start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>&status=<?php echo $status; ?>" class="button" style="background:red;">📄 Export to PDF</a>

    <!-- Table -->
    <table>
        <tr>
            <th>Receipt No</th>
            <th>Vehicle No</th>
            <th>Purpose</th>
            <th>Cargo</th>
            <th>Check In</th>
            <th>Check Out</th>
            <th>Status</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $overdue = false;
                if ($row['status'] == 'IN') {
                    $checkInTime = strtotime($row['check_in']);
                    if (time() - $checkInTime > 86400) {
                        $overdue = true;
                    }
                }

                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['receipt_no']) . "</td>";
                echo "<td>" . htmlspecialchars($row['vehicle_number']) . "</td>";
                echo "<td>" . htmlspecialchars($row['purpose']) . "</td>";
                echo "<td>" . htmlspecialchars($row['cargo']) . "</td>";
                echo "<td>" . htmlspecialchars($row['check_in']) . "</td>";
                echo "<td>" . ($row['check_out'] ? htmlspecialchars($row['check_out']) : '-') . "</td>";

                if ($row['status'] == 'IN') {
                    if ($overdue) {
                        echo "<td><span class='overdue'>Overdue</span></td>";
                    } else {
                        echo "<td><span class='status-in'>In</span></td>";
                    }
                } else {
                    echo "<td><span class='status-out'>Out</span></td>";
                }

                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No vehicle records found for selected filter.</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
