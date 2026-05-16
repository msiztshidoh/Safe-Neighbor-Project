<?php
// Include database connection
include '../DbConnection/DataBaseConnection.php';

// Set default status
$status = 'NEW';

// Handle status filter selection
if (isset($_GET['status'])) {
    $filter = $_GET['status'];
    if (in_array($filter, ['NEW', 'ASSIGNED', 'RESOLVED'])) {
        $status = $filter;
    }
}

// Fetch incidents based on selected status
$stmt = $conn->prepare("SELECT IncidentId, Category, Description, Incident_Place, IncidentDate, Status FROM Incident WHERE Status = ? ORDER BY IncidentDate DESC");
$stmt->bind_param("s", $status);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Incident Status</title>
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

    <h2>View Incident Status</h2>

    <!-- Status Filter Form -->
    <form method="GET" class="filter-form">
        Filter by Status:
        <select name="status">
            <option value="NEW" <?php if($status=='NEW') echo 'selected'; ?>>NEW</option>
            <option value="ASSIGNED" <?php if($status=='ASSIGNED') echo 'selected'; ?>>ASSIGNED</option>
            <option value="RESOLVED" <?php if($status=='RESOLVED') echo 'selected'; ?>>RESOLVED</option>
        </select>
        <button type="submit">Apply</button>
    </form>

    <!-- Incident Table -->
    <table>
        <thead>
            <tr>
                <th>Incident ID</th>
                <th>Category</th>
                <th>Description</th>
                <th>Place</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['IncidentId']; ?></td>
                    <td><?php echo htmlspecialchars($row['Category']); ?></td>
                    <td><?php echo htmlspecialchars($row['Description']); ?></td>
                    <td><?php echo htmlspecialchars($row['Incident_Place']); ?></td>
                    <td><?php echo $row['IncidentDate']; ?></td>
                    <td><?php echo $row['Status']; ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" class="no-data">No incidents found with status "<?php echo $status; ?>"</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
