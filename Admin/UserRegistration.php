<?php

session_start();

require '../AuditHelper.php'; // Include the audit logger


// Include database connection file
include '../DbConnection/DataBaseConnection.php';

// Initialize message
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $usertype = $_POST['usertype'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepare SQL query
    $sql = "INSERT INTO UserTable (Name, SurnName, User_Type, User_Name, Password) 
            VALUES ('$name', '$surname', '$usertype', '$username', '$hashedPassword')";

    if ($conn->query($sql) === TRUE) {
        // Use JavaScript alert + reset form
        echo "<script>
                alert('Registration successful!');
                window.location.href = 'UserRegistration.php'; 
              </script>";
        exit();
    } else {
        $message = "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Registration</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f8fc;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .container {
      background: #fff;
      padding: 25px 30px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      width: 420px;
    }
    .container h2 {
      text-align: center;
      color: #0056b3;
      margin-bottom: 20px;
    }
    .form-group {
      margin-bottom: 18px;
    }
    .form-group label {
      display: block;
      font-weight: bold;
      margin-bottom: 6px;
      color: #333;
    }
    .form-group input,
    .form-group select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }
    .button-group {
      display: flex;
      justify-content: space-between;
    }
    button {
      width: 32%;
      padding: 10px;
      font-size: 15px;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }
    button[type="submit"] {
      background-color: #007bff;
      color: white;
    }
    button[type="submit"]:hover {
      background-color: #0056b3;
    }
    button[type="reset"] {
      background-color: #dc3545;
      color: white;
    }
    button[type="reset"]:hover {
      background-color: #a71d2a;
    }
    .close-btn {
      background-color: #6c757d;
      color: white;
    }
    .close-btn:hover {
      background-color: #4b5257;
    }
    .message {
      text-align: center;
      color: red;
      font-weight: bold;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>User Registration</h2>

    <!-- Show error message if exists -->
    <?php if (!empty($message)): ?>
      <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <form action="" method="POST"> 
      <div class="form-group">
        <label for="name">First Name</label>
        <input type="text" id="name" name="name" placeholder="Enter first name" required>
      </div>

      <div class="form-group">
        <label for="surname">Surname</label>
        <input type="text" id="surname" name="surname" placeholder="Enter surname" required>
      </div>

      <div class="form-group">
        <label for="usertype">User Type</label>
        <select id="usertype" name="usertype" required>
          <option value="">-- Select User Type --</option>
          <option value="Admin">Admin</option>
          <option value="Police_Officer">Police Officer</option>
        </select>
      </div>

      <div class="form-group">
        <label for="username">User Name</label>
        <input type="text" id="username" name="username" placeholder="Enter username" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter password" required>
      </div>

      <div class="button-group">
        <button type="submit">Submit</button>
        <button type="reset">Reset</button>
        <button type="button" class="close-btn" onclick="location.href='../LogIn.php'">Close</button>
      </div>
    </form>
  </div>
</body>
</html>
