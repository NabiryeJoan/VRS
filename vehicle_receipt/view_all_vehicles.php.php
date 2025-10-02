<?php
include 'db.php';

// Handle deletion
if (isset($_GET['delete'])) {
    $delete_id = $conn->real_escape_string($_GET['delete']);
    // Delete record from database
    $conn->query("DELETE FROM vehicle_receipts WHERE receipt_no = '$delete_id'");
    // Optionally delete QR code image file if exists
    $qrFilePath = __DIR__ . '/temp_qr/qr_' . preg_replace('/[^A-Za-z0-9]/', '_', $delete_id) . '.png';
    if (file_exists($qrFilePath)) {
        unlink($qrFilePath);
    }
    // Redirect to avoid resubmission
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// Search/filter input
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

// Pagination setup
$limit = 10; // rows per page
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Count total results for pagination
$count_query = "SELECT COUNT(*) AS total FROM vehicle_receipts WHERE 1";
$search_filter = "";

if (!empty($search)) {
    $safe = "%{$conn->real_escape_string($search)}%";
    $search_filter .= " AND (vehicle_number LIKE '$safe' OR attendant_name LIKE '$safe' OR purpose LIKE '$safe')";
}

if (!empty($status)) {
    $safe_status = $conn->real_escape_string($status);
    $search_filter .= " AND status = '$safe_status'";
}

$count_result = $conn->query($count_query . $search_filter);
$total_rows = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

// Fetch paginated records
$query = "SELECT * FROM vehicle_receipts WHERE 1 $search_filter ORDER BY check_in DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($query);

// For link reuse
$query_string = http_build_query(['search' => $search, 'status' => $status]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Vehicles - Checked In & Out</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('images/logo_watermark.png') no-repeat top left fixed;
            background-size: 200px 200px;
            background-color: #CBF7D0;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 95%;
            max-width: 1100px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.08);
        }
        h2 {
            text-align: center;
            color: #2c3e50;
        }
        form {
            text-align: center;
            margin-bottom: 20px;
        }
        input[type="text"], select {
            padding: 8px;
            width: 250px;
            margin-right: 10px;
        }
        button[type="submit"] {
            padding: 8px 15px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 25px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background-color: #3498db;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .status-in {
            color: green;
            font-weight: bold;
        }
        .status-out {
            color: red;
            font-weight: bold;
        }
        .overdue {
            background-color: #fff3cd !important;
        }
        .back {
            text-align: center;
            margin-top: 20px;
        }
        .back a, .back button {
            margin: 10px;
            text-decoration: none;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .export-btn {
            background-color: #2ecc71;
        }
        .pagination {
            text-align: center;
            margin-top: 20px;
        }
        .pagination a {
            display: inline-block;
            padding: 8px 14px;
            margin: 0 5px;
            background-color: #eee;
            border-radius: 4px;
            text-decoration: none;
            color: #333;
        }
        .pagination a.active {
            background-color: #3498db;
            color: white;
            font-weight: bold;
        }
        a.delete-link {
            color: red;
            font-weight: bold;
            text-decoration: none;
        }
        a.delete-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🚛 RZ Innovations Vehicle Movements</h2>

    <form method="GET">
        <input type="text" name="search" placeholder="Search Vehicle No, Driver, Purpose..." value="<?= htmlspecialchars($search) ?>">
        <select name="status">
            <option value="">All Status</option>
            <option value="IN" <?= $status == 'IN' ? 'selected' : '' ?>>IN</option>
            <option value="OUT" <?= $status == 'OUT' ? 'selected' : '' ?>>OUT</option>
        </select>
        <button type="submit">🔍 Filter</button>
    </form>

    <table>
        <tr>
            <th>Receipt No</th>
            <th>Vehicle Number</th>
            <th>Driver Name</th>
            <th>Purpose</th>
            <th>What it's Carrying</th>
            <th>Check-In Time</th>
            <th>Check-Out Time</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()):
            $check_in_time = strtotime($row['check_in']);
            $is_overdue = ($row['status'] === 'IN' && (time() - $check_in_time) > 86400);
            ?>
            <tr class="<?= $is_overdue ? 'overdue' : '' ?>">
                <td><?= htmlspecialchars($row['receipt_no']) ?></td>
                <td><?= htmlspecialchars($row['vehicle_number']) ?></td>
                <td><?= htmlspecialchars($row['attendant_name']) ?></td>
                <td><?= htmlspecialchars($row['purpose']) ?></td>
                <td><?= htmlspecialchars($row['cargo']) ?></td>
                <td><?= htmlspecialchars($row['check_in']) ?></td>
                <td><?= $row['check_out'] ? htmlspecialchars($row['check_out']) : '-' ?></td>
                <td class="status-<?= strtolower($row['status']) ?>">
                    <?= htmlspecialchars($row['status']) ?>
                </td>
                <td>
                    <a href="?delete=<?= urlencode($row['receipt_no']) ?>" class="delete-link" onclick="return confirm('Are you sure you want to delete this record?');">🗑️ Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?<?= $query_string ?>&page=<?= $page - 1 ?>">← Prev</a>
        <?php endif; ?>
        <?php for ($p = 1; $p <= $total_pages; $p++): ?>
            <a href="?<?= $query_string ?>&page=<?= $p ?>" class="<?= $p == $page ? 'active' : '' ?>"><?= $p ?></a>
        <?php endfor; ?>
        <?php if ($page < $total_pages): ?>
            <a href="?<?= $query_string ?>&page=<?= $page + 1 ?>">Next →</a>
        <?php endif; ?>
    </div>

    <div class="back">
        <a href="index.php">← Back to Home</a>
        <a href="export_excel.php" class="export-btn">📁 Export to Excel</a>
        <button onclick="window.print()">🖨️ Print</button>
    </div>
</div>
</body>
</html>
