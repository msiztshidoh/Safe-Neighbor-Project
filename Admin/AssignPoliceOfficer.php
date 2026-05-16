<?php
session_start();

require '../AuditHelper.php'; // Include the audit logger

// Include DB connection
include '../DbConnection/DataBaseConnection.php';

// ✅ Handle assignment form submission
if (isset($_POST['assign'])) {
    $incidentId = $_POST['incidentId'];
    $officerId = $_POST['officerId'];

    // Update Incident table
    $updateQuery = "UPDATE Incident 
                    SET UserId = ?, Status = 'ASSIGNED' 
                    WHERE IncidentId = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("ii", $officerId, $incidentId);

    if ($stmt->execute()) {
        echo "<script>alert('Police officer successfully assigned to the incident!');</script>";
    } else {
        echo "<script>alert('Error assigning officer. Please try again.');</script>";
    }
}

// ✅ Fetch unassigned incidents
$incidentQuery = "SELECT * FROM Incident WHERE Status = 'NEW'";
$incidentResult = $conn->query($incidentQuery);

// ✅ Fetch police officers
$officerQuery = "SELECT * FROM UserTable WHERE User_Type = 'Police_Officer'";
$officerResult = $conn->query($officerQuery);

if (isset($_SESSION['userName'])) {
    logAction($_SESSION['userName'], "accessed " . basename($_SERVER['PHP_SELF']));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assign Police Officers</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f9fb;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            margin: 40px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background: #007bff;
            color: white;
        }

        select, button {
            padding: 6px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            background-color: #28a745;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background-color: #218838;
        }

        /* Back button style */
        .back-btn {
            background-color: #007bff;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 15px;
        }

        .back-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<div class="container">

    <!-- ✅ Back to Dashboard Button -->
    <a href="Station_Manager.php" class="back-btn">← Back to Dashboard</a>

    <h2>Assign Police Officers to Incidents</h2>

    <table>
        <thead>
            <tr>
                <th>Incident ID</th>
                <th>Category</th>
                <th>Description</th>
                <th>Place</th>
                <th>Date</th>
                <th>Assign To</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($incidentResult->num_rows > 0): ?>
            <?php while ($row = $incidentResult->fetch_assoc()): ?>
                <tr>
                    <form method="POST">
                        <td><?php echo $row['IncidentId']; ?></td>
                        <td><?php echo htmlspecialchars($row['Category']); ?></td>
                        <td><?php echo htmlspecialchars($row['Description']); ?></td>
                        <td><?php echo htmlspecialchars($row['Incident_Place']); ?></td>
                        <td><?php echo $row['IncidentDate']; ?></td>
                        <td>
                            <select name="officerId" required>
                                <option value="">Select Officer</option>
                                <?php
                                // Reset officer result pointer to reuse it
                                $officerResult->data_seek(0);
                                while ($officer = $officerResult->fetch_assoc()) {
                                    echo "<option value='{$officer['UserId']}'>{$officer['Name']} {$officer['SurnName']}</option>";
                                }
                                ?>
                            </select>
                        </td>
                        <td>
                            <input type="hidden" name="incidentId" value="<?php echo $row['IncidentId']; ?>">
                            <button type="submit" name="assign">Assign</button>
                        </td>
                    </form>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">✅ All incidents have been assigned or there are no new incidents.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
