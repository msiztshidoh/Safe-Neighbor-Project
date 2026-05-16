<?php
// Include database connection
include '../DbConnection/DataBaseConnection.php';

// ✅ Handle rating submission
if (isset($_POST['submitRating'])) {
    $incidentId = $_POST['incidentId'];
    $ratingValue = $_POST['ratingValue'];
    $comment = $_POST['comment'];

    // Get the police officer assigned to this incident
    $getOfficer = $conn->prepare("SELECT UserId FROM Incident WHERE IncidentId = ?");
    $getOfficer->bind_param("i", $incidentId);
    $getOfficer->execute();
    $officerResult = $getOfficer->get_result();

    if ($officerResult->num_rows > 0) {
        $row = $officerResult->fetch_assoc();
        $policeOfficerId = $row['UserId']; // this will go into Rating_Table as UserId

        // Insert the rating
        $insert = $conn->prepare("INSERT INTO Rating_Table (RatingValue, Comment, IncidentId, UserId) VALUES (?, ?, ?, ?)");
        $insert->bind_param("isii", $ratingValue, $comment, $incidentId, $policeOfficerId);

        if ($insert->execute()) {
            echo "<script>alert('✅ Thank you! Your rating has been submitted successfully.'); window.location.href='Ratings.php';</script>";
        } else {
            echo "<script>alert('❌ Failed to submit rating. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('❌ Incident not found.');</script>";
    }
}

// ✅ Fetch resolved incidents
$query = "SELECT IncidentId, Category, Description, Incident_Place, Status FROM Incident WHERE Status = 'RESOLVED' ORDER BY IncidentDate DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rate Resolved Incidents</title>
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
            margin-top: 25px;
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
        select, textarea {
            width: 100%;
            padding: 6px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background: #28a745;
            color: white;
            padding: 6px 12px;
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
    <!-- Back to Community Member Dashboard -->
    <a href="Community_Member.php" class="back-btn">← Back to Dashboard</a>

    <h2>Rate Resolved Incidents</h2>

    <table>
        <thead>
            <tr>
                <th>Incident ID</th>
                <th>Category</th>
                <th>Description</th>
                <th>Place</th>
                <th>Status</th>
                <th>Rate</th>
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
                    <td><?php echo $row['Status']; ?></td>
                    <td>
                        <form method="POST">
                            <label for="ratingValue">Stars:</label>
                            <select name="ratingValue" required>
                                <option value="">--Select--</option>
                                <option value="1">⭐ (1 - Poor)</option>
                                <option value="2">⭐⭐ (2 - Fair)</option>
                                <option value="3">⭐⭐⭐ (3 - Good)</option>
                                <option value="4">⭐⭐⭐⭐ (4 - Very Good)</option>
                                <option value="5">⭐⭐⭐⭐⭐ (5 - Excellent)</option>
                            </select>
                            <textarea name="comment" placeholder="Write your comment (optional)..."></textarea>
                            <input type="hidden" name="incidentId" value="<?php echo $row['IncidentId']; ?>">
                            <button type="submit" name="submitRating">Submit Rating</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" class="no-data">No resolved incidents available for rating.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
