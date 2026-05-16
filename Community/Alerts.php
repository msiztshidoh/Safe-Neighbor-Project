<?php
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

// Fetch alerts with optional limit
$query = "SELECT * FROM Alerts_Table ORDER BY AlertDate DESC";
if ($limit) {
    $query .= " LIMIT $limit";
}

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Alerts</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef3f8;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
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
    <!-- Back to Community Member Dashboard -->
    <a href="Community_Member.php" class="back-btn">← Back to Dashboard</a>

    <h2>View Alerts</h2>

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

    <!-- Alerts Table -->
    <table>
        <thead>
            <tr>
                <th>Alert ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Date</th>
                <th>Created By</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['AlertId']; ?></td>
                    <td><?php echo htmlspecialchars($row['Title']); ?></td>
                    <td><?php echo htmlspecialchars($row['Description']); ?></td>
                    <td><?php echo $row['AlertDate']; ?></td>
                    <td><?php echo htmlspecialchars($row['CreatedBy']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" class="no-data">No alerts available.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
