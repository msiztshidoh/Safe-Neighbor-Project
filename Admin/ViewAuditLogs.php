<?php
session_start();
require '../AuditHelper.php'; // Include the audit logger

// ✅ Only Admin can view logs
if (!isset($_SESSION['userId']) || $_SESSION['userType'] !== 'Admin') {
    header("Location: ../LogIn.php?error=invalid");
    exit();
}

// ✅ Path to LogFile (root folder)
$logFilePath = __DIR__ . '/../LogFile.txt';

// ✅ Default limit is now 5
$limit = $_GET['limit'] ?? '5';

// ✅ Read file content
$logs = [];
if (file_exists($logFilePath)) {
    $logs = file($logFilePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $logs = array_reverse($logs); // Show latest first
}

// ✅ Apply limit
if ($limit !== 'All' && is_numeric($limit)) {
    $logs = array_slice($logs, 0, (int)$limit);
}

if (isset($_SESSION['userName'])) {
    logAction($_SESSION['userName'], "accessed " . basename($_SERVER['PHP_SELF']));
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Audit Logs Viewer</title>
<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background-color: #e8f1ff;
        margin: 0;
        padding: 20px;
    }
    h2 {
        text-align: center;
        color: #0056b3;
    }
    .container {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        border-top: 5px solid #007bff;
    }
    select {
        padding: 8px 10px;
        font-size: 15px;
        border-radius: 5px;
        border: 1px solid #007bff;
        background-color: white;
        color: #0056b3;
    }
    pre {
        background: #f0f8ff;
        border: 1px solid #cce0ff;
        padding: 15px;
        border-radius: 8px;
        white-space: pre-wrap;
        max-height: 500px;
        overflow-y: auto;
    }
    .log-line {
        border-bottom: 1px solid #e0ecff;
        padding: 6px 0;
        color: #003366;
    }
    .buttons {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        align-items: center;
    }
    .back-btn {
        background-color: #007bff;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 5px;
        font-size: 15px;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.3s;
    }
    .back-btn:hover {
        background-color: #0056b3;
    }
    .filter-form {
        text-align: right;
    }
</style>
</head>
<body>
<div class="container">
    <h2>System Audit Logs</h2>

    <div class="buttons">
        <!-- ✅ Back Button -->
        <a href="Station_Manager.php" class="back-btn">← Back to Dashboard</a>

        <!-- ✅ Filter Form -->
        <form method="get" class="filter-form">
            <label for="limit"><b>Show last:</b></label>
            <select name="limit" id="limit" onchange="this.form.submit()">
                <option value="All" <?= ($limit==='All'?'selected':'') ?>>All</option>
                <option value="5" <?= ($limit==='5'?'selected':'') ?>>5</option>
                <option value="10" <?= ($limit==='10'?'selected':'') ?>>10</option>
                <option value="15" <?= ($limit==='15'?'selected':'') ?>>15</option>
                <option value="20" <?= ($limit==='20'?'selected':'') ?>>20</option>
                <option value="25" <?= ($limit==='25'?'selected':'') ?>>25</option>
            </select>
        </form>
    </div>

    <!-- ✅ Logs Display -->
    <?php if (!empty($logs)): ?>
        <pre>
<?php foreach ($logs as $line): ?>
<span class="log-line"><?= htmlspecialchars($line) ?></span>
<?php endforeach; ?>
        </pre>
    <?php else: ?>
        <p style="text-align:center; color:#666;">No logs available yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
