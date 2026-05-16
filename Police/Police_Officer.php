<?php
session_start();
require '../AuditHelper.php'; // Include the audit logger

// Check if user is logged in and is Police Officer
if (!isset($_SESSION['userId']) || $_SESSION['userType'] !== 'Police_Officer') {
    // Redirect to login if not logged in or not a Police Officer
    header("Location: ../LogIn.php?error=invalid");
    exit();
}

if (isset($_SESSION['userName'])) {
    logAction($_SESSION['userName'], "accessed " . basename($_SERVER['PHP_SELF']));
}

?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Police Officer Dashboard</title>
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

    nav {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
    }

    nav a:hover {
      color: var(--secondary);
    }

    .user-type {
      background: var(--secondary);
      padding: 8px 14px;
      border-radius: 4px;
      font-size: 14px;
      font-weight: bold;
      color: white;
    }

    /* Hero Section with overlay and background image */
    .hero {
      background: linear-gradient(rgba(44, 62, 80, 0.8), rgba(44, 62, 80, 0.8)),
                  url('https://images.unsplash.com/photo-1579546929662-711aa81148cf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80');
      background-size: cover;
      background-position: center;
      color: white;
      padding: 80px 20px;
      text-align: center;
    }

    .hero h1 {
      font-size: 36px;
      margin-bottom: 15px;
      font-weight: bold;
    }

    .hero p {
      font-size: 18px;
      margin-bottom: 30px;
    }

    .hero .actions {
      display: flex;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
    }

    .hero button {
      background: var(--secondary);
      border: none;
      border-radius: 5px;
      padding: 12px 20px;
      font-size: 16px;
      color: white;
      cursor: pointer;
      transition: background 0.2s;
    }

    .hero button:hover {
      background: #217dbb;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">SafeNeighbour</div>
    <nav>
      <a href="#incidents">View Incidents</a>
      <a href="#alerts">Send Alerts</a>
	  <a href="#log out">Log Out</a>
      <div class="user-type">Police Officer</div>
    </nav>
  </header>

  <section class="hero">
    <h1>Committed To Serving The Community</h1>
    <p>View Incoming Incidents, Generate Incidents Report and Send Alerts To Keep The Community Safe.</p>
    <div class="actions">
	  <button onclick="location.href='ViewAssignedIncidents.php'">View Assigned Incidents</button>
	  <button onclick="location.href='Alerts.php'">Send Alerts</button>
	  <button type="button" class="close-btn" onclick="confirmLogout()">Log Out</button>
    
	<script>
    function confirmLogout() {
       if (confirm("Are you sure you want to log out?")) {
        // If user clicks "OK"
    location.href = '../LogIn.php';
     }
        // If user clicks "Cancel", do nothing (stay on the page)
}
     </script>
	
	</div>
  </section>
</body>
</html>
