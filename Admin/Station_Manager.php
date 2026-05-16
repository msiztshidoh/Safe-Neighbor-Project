<?php
session_start();
require '../AuditHelper.php'; // Include the audit logger

// Check if user is logged in and is Admin
if (!isset($_SESSION['userId']) || $_SESSION['userType'] !== 'Admin') {
    // Redirect to login if not logged in or not an Admin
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
  <title>Admin Dashboard</title>
  <style>
    
    :root {
      --primary: #2c3e50;      /* Header background */
      --secondary: #3498db;    /* Buttons, badges, hover */
      --accent: #e74c3c;       /* Alerts or important actions */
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
      color: var(--secondary); /* Hover matches buttons */
    }

    .user-type {
      background: var(--secondary); /* Badge uses secondary blue */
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
      background: var(--secondary); /* Buttons use secondary blue */
      border: none;
      border-radius: 5px;
      padding: 12px 20px;
      font-size: 16px;
      color: white;
      cursor: pointer;
      transition: background 0.2s;
    }

    .hero button:hover {
      background: #217dbb; /* Hover matches Police dashboard */
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">SafeNeighbour</div>
    <nav>
      <a href="#add-user">Manage User</a>
      <a href="#view-reports">View Reports</a>
      <a href="#assign-officer">Assign Officer</a>
      <a href="#audit-logs">Audit Logs</a>
	  <a href="#log-out">Log Out</a>
      <div class="user-type">Admin</div>
    </nav>
  </header>

  <section class="hero">
    <h1>Manage Community Safety Effectively</h1>
    <p>Oversee Users, Assign Officers, Monitor Reports, and Audit Logs to Ensure Community Safety.</p>
    <div class="actions">
	<button type="button" class="close-btn" onclick="location.href='../Admin/ManageUsers.php'">Manage User</button>
      <button onclick="location.href='ViewReports.php'">View Reports</button>
	  <button type="button" class="close-btn" onclick="location.href='../Admin/AssignPoliceOfficer.php'">Assign Officer</button>
      <button onclick="location.href='ViewAuditLogs.php'">Audit Logs</button>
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
