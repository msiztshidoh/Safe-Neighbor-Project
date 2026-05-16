<?php

session_start();
require '../AuditHelper.php'; // Include the audit logger

// Include database connection
include '../DbConnection/DataBaseConnection.php';

// Set default limit
$limit = 5;

// Handle filter selection
if (isset($_GET['filter'])) {
    $filter = $_GET['filter'];
    if ($filter === "all") {
        $limit = null;
    } else if (in_array((int)$filter, [5, 10, 15, 20])) {
        $limit = (int)$filter;
    }
}

// Fetch reports with optional limit
$query = "
    SELECT r.ReportId, r.Description AS ReportDesc, r.IncidentId, i.Category AS IncidentCategory, u.User_Name AS CreatedBy
    FROM Report_Table r
    LEFT JOIN Incident i ON r.IncidentId = i.IncidentId
    LEFT JOIN UserTable u ON r.CreatedBy = u.UserId
    ORDER BY r.ReportId DESC
";
if ($limit) {
    $query .= " LIMIT $limit";
}

$result = $conn->query($query);

if (isset($_SESSION['userName'])) {
    logAction($_SESSION['userName'], "accessed " . basename($_SERVER['PHP_SELF']));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Reports</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef3f8;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 95%;
            margin: 40px auto;
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #007bff;
            color: white;
        }
        .filter-form {
            margin-bottom: 15px;
            text-align: center;
        }
        select, button {
            padding: 6px 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-left: 5px;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .no-data {
            text-align: center;
            color: #666;
        }
        .back-btn {
            display: inline-block;
            background: #6c757d;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 15px;
        }
        .back-btn:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Back to Admin Dashboard -->
    <a href="Station_Manager.php" class="back-btn">← Back to Dashboard</a>

    <h2>View Reports</h2>

    <!-- Filter Form -->
    <form method="GET" class="filter-form">
        Show:
        <select name="filter">
            <option value="5" <?php if($limit==5) echo "selected"; ?>>5</option>
            <option value="10" <?php if($limit==10) echo "selected"; ?>>10</option>
            <option value="15" <?php if($limit==15) echo "selected"; ?>>15</option>
            <option value="20" <?php if($limit==20) echo "selected"; ?>>20</option>
            <option value="all" <?php if(!$limit) echo "selected"; ?>>All</option>
        </select>
        <button type="submit">Apply</button>
    </form>

    <!-- Reports Table -->
    <table>
        <thead>
            <tr>
                <th>Report ID</th>
                <th>Description</th>
                <th>Incident ID</th>
                <th>Incident Category</th>
                <th>Created By</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['ReportId']; ?></td>
                    <td><?php echo htmlspecialchars($row['ReportDesc']); ?></td>
                    <td><?php echo $row['IncidentId']; ?></td>
                    <td><?php echo htmlspecialchars($row['IncidentCategory']); ?></td>
                    <td><?php echo htmlspecialchars($row['CreatedBy']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" class="no-data">No reports available.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
