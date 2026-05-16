<?php
session_start();
require 'DbConnection/DataBaseConnection.php'; // Path to the database connection
require 'AuditHelper.php'; // ✅ Include the audit logger File

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT UserId, User_Name, User_Type, Password FROM UserTable WHERE User_Name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($userId, $userName, $userType, $hashedPassword);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            session_regenerate_id(true);
            $_SESSION['userId'] = $userId;
            $_SESSION['userName'] = $userName; 
            $_SESSION['userType'] = $userType;

            // ✅ Log successful login
            logAction($userName, "logged in successfully as $userType");

            // Redirect based on user type
            if ($userType === 'Admin') {
                header("Location: Admin/Station_Manager.php");
                exit();
            } elseif ($userType === 'Police_Officer') {
                header("Location: Police/Police_Officer.php");
                exit();
            } else {
                header("Location: LogIn.php?error=invalid");
                exit();
            }
        } else {
            header("Location: LogIn.php?error=invalid");
            exit();
        }
    } else {
        header("Location: LogIn.php?error=invalid");
        exit();
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SafeNeighbour Login</title>
  <style>
    :root {
      --primary: #2c3e50;
      --secondary: #3498db;
      --accent: #e74c3c;
      --light: #ecf0f1;
      --dark: #2c3e50;
      --success: #27ae60;
    }

    body {
      font-family: Arial, sans-serif;
      background: var(--light);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      display: flex;
      width: 70%;
      max-width: 900px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
      overflow: hidden;
    }

    .left {
      flex: 1;
      background: var(--primary);
      color: var(--light);
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 2rem;
      font-weight: bold;
      padding: 40px;
    }

    .right {
      flex: 1;
      background: var(--light);
      padding: 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .right h2 {
      margin-bottom: 20px;
      color: var(--secondary);
    }

    .input-group {
      display: flex;
      align-items: center;
      background: var(--dark);
      border-radius: 8px;
      margin-bottom: 15px;
      padding: 10px;
      width: 100%;
      max-width: 300px;
    }

    .input-group i {
      margin-right: 10px;
      color: var(--secondary);
    }

    .input-group input {
      border: none;
      outline: none;
      background: transparent;
      flex: 1;
      color: var(--light);
      font-size: 14px;
    }

    .btn {
      display: block;
      width: 100%;
      max-width: 300px;
      padding: 12px;
      margin-top: 10px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
      text-align: center;
      text-decoration: none;
      box-sizing: border-box;
    }

    .btn-login {
      background: var(--secondary);
      color: white;
    }

    .btn-login:hover {
      background: #2980b9;
    }

    .btn-community {
      background: var(--accent);
      color: white;
    }

    .btn-community:hover {
      background: #c0392b;
    }

    .btn-signup {
      background: var(--success);
      color: white;
    }

    .btn-signup:hover {
      background: #219a52;
    }

    .button-group {
      width: 100%;
      max-width: 300px;
    }
    
    /* Ensure form takes full width of button container */
    form {
      width: 100%;
      max-width: 300px;
    }
    
    /* Make sure all buttons have the same dimensions */
    form .btn, .button-group .btn {
      width: 100%;
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

  <div class="container">
    <div class="left">
      SafeNeighbour
    </div>

    <div class="right">
      <h2>SafeNeighbour Login</h2>

      <form action="LogIn.php" method="POST">
        <div class="input-group">
          <i class="fas fa-user"></i>
          <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" placeholder="Password" required>
        </div>

        <button class="btn btn-login" type="submit">Login</button>
      </form>

      <div class="button-group">
        <a href="Community/Community_Member.php" class="btn btn-community">Community Member</a>
        <a href="Admin/UserRegistration.php" class="btn btn-signup">
          <i class="fas fa-user-plus"></i> Sign Up
        </a>
      </div>
    </div>
  </div>

  <script>
    // Show alert if login fails
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('error') === 'invalid') {
        alert("Invalid username or password.");
        // Remove the error parameter from URL after alert
        urlParams.delete('error');
        const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
        window.history.replaceState({}, '', newUrl);
    }
  </script>

</body>
</html>