<?php
session_start();
require '../AuditHelper.php'; // Include the audit logger

// ✅ Check if user is logged in
if (!isset($_SESSION['userId'])) {
    header("Location: ../LogIn.php?error=notloggedin");
    exit();
}

// ✅  DB connection
require_once "../DbConnection/DataBaseConnection.php";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string(trim($_POST['title']));
    $description = $conn->real_escape_string(trim($_POST['description']));
    $createdBy = $_SESSION['userName']; 

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO Alerts_Table (Title, Description, CreatedBy) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $description, $createdBy);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>alert('Alert created successfully!'); window.location.href='Alerts.php';</script>";
    } else {
        echo "<script>alert('Error: " . htmlspecialchars($stmt->error) . "');</script>";
    }

    $stmt->close();
}

$conn->close();

if (isset($_SESSION['userName'])) {
    logAction($_SESSION['userName'], "accessed " . basename($_SERVER['PHP_SELF']));
}

?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Create Alert</title>
  <style>
    :root {
      --primary: #2c3e50;
      --secondary: #3498db;
      --accent: #e74c3c;
      --light: #ecf0f1;
      --dark: #2c3e50;
      --success: #2ecc71;
      --warning: #f39c12;
      --danger: #e74c3c;
      --gray: #95a5a6;
      --light-gray: #f5f5f5;
    }

    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f8f9fa; 
      color: #333;
      line-height: 1.6;
    }

    header {
      background: var(--primary);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
    }

    header .logo {
      font-size: 20px;
      font-weight: bold;
      color: white;
    }

    .hero {
      background: linear-gradient(rgba(44, 62, 80, 0.8), rgba(44, 62, 80, 0.8)),
                  url('https://images.unsplash.com/photo-1579546929662-711aa81148cf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80');
      background-size: cover;
      background-position: center;
      color: white;
      padding: 60px 20px;
      text-align: center;
    }

    .hero h1 {
      font-size: 32px;
      margin-bottom: 10px;
      font-weight: bold;
    }

    .hero p {
      font-size: 16px;
      margin-bottom: 20px;
    }

    .form-container {
      max-width: 600px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: var(--primary);
    }

    label {
      display: block;
      margin: 10px 0 5px;
      font-weight: bold;
      color: var(--dark);
    }

    input[type="text"], textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid var(--gray);
      border-radius: 5px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    textarea {
      resize: none;
      height: 120px;
    }

    .form-buttons {
      display: flex;
      justify-content: space-between;
      gap: 10px;
    }

    .form-buttons button {
      flex: 1;
      padding: 12px;
      border: none;
      border-radius: 5px;
      font-size: 15px;
      cursor: pointer;
      transition: background 0.2s;
      color: white;
    }

    .send-btn {
      background: var(--secondary);
    }
    .send-btn:hover {
      background: #217dbb;
    }

    .reset-btn {
      background: var(--gray);
    }
    .reset-btn:hover {
      background: #7f8c8d;
    }

    .exit-btn {
      background: var(--accent);
    }
    .exit-btn:hover {
      background: #c0392b;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">SafeNeighbour</div>
  </header>

  <section class="hero">
    <h1>Create Community Alert</h1>
    <p>Send alerts to notify the community about important events or incidents.</p>
  </section>

  <div class="form-container">
    <h2>New Alert</h2>
    <form action="Alerts.php" method="POST">
      <label for="title">Title</label>
      <input type="text" id="title" name="title" maxlength="50" required>

      <label for="description">Description</label>
      <textarea id="description" name="description" maxlength="255" required></textarea>

      <div class="form-buttons">
        <button type="submit" class="send-btn">Send Alert</button>
        <button type="reset" class="reset-btn">Reset</button>
        <button type="button" class="exit-btn" onclick="location.href='Police_Officer.php'">Exit</button>
      </div>
    </form>
  </div>
</body>
</html>