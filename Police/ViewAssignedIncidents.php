<?php
session_start();
require '../AuditHelper.php'; // Include the audit logger

// ✅ Ensure user is logged in and is a Police Officer
if (!isset($_SESSION['userId']) || $_SESSION['userType'] !== 'Police_Officer') {
    header("Location: ../LogIn.php?error=invalid");
    exit();
}

// ✅ Include DB connection
include '../DbConnection/DataBaseConnection.php';

// Logged-in officer ID
$loggedInUserId = $_SESSION['userId'];

// ✅ Handle Report Submission
if (isset($_POST['submitReport'])) {
    $incidentId = $_POST['incidentId'];
    $reportDescription = $_POST['reportDescription'];

    // Insert report into Report_Table
    $insertReport = "INSERT INTO Report_Table (Description, IncidentId, CreatedBy) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insertReport);
    $stmt->bind_param("sii", $reportDescription, $incidentId, $loggedInUserId);

    if ($stmt->execute()) {
        // Update Incident status to RESOLVED
        $updateIncident = "UPDATE Incident SET Status = 'RESOLVED' WHERE IncidentId = ?";
        $updateStmt = $conn->prepare($updateIncident);
        $updateStmt->bind_param("i", $incidentId);
        $updateStmt->execute();

        echo "<script>alert('✅ Report submitted successfully! Incident marked as RESOLVED.'); window.location.href='ViewAssignedIncidents.php';</script>";
    } else {
        echo "<script>alert('❌ Error submitting report. Please try again.');</script>";
    }
}

// ✅ Fetch incidents assigned to this police officer and not yet resolved
$query = "SELECT * FROM Incident WHERE UserId = ? AND Status = 'ASSIGNED'";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $loggedInUserId);
$stmt->execute();
$result = $stmt->get_result();

if (isset($_SESSION['userName'])) {
    logAction($_SESSION['userName'], "accessed " . basename($_SERVER['PHP_SELF']));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assigned Incidents</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            margin: 40px auto;
            background: #fff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #007bff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #007bff;
            color: #fff;
        }

        textarea {
            width: 100%;
            height: 80px;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            resize: none;
        }

        button {
            background: #28a745;
            color: white;
            padding: 7px 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 6px;
        }

        button:hover {
            background: #218838;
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
    <a href="Police_Officer.php" class="back-btn">← Back to Dashboard</a>
    <h2>Assigned Incidents</h2>

    <table>
        <thead>
            <tr>
                <th>Incident ID</th>
                <th>Category</th>
                <th>Description</th>
                <th>Location</th>
                <th>Date Reported</th>
                <th>Submit Report</th>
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
                    <td>
                        <form method="POST">
                            <textarea name="reportDescription" placeholder="Write report about this incident..." required></textarea>
                            <input type="hidden" name="incidentId" value="<?php echo $row['IncidentId']; ?>">
                            <button type="submit" name="submitReport">Submit Report</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" class="no-data">No incidents assigned to you currently.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
