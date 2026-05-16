<?php
session_start();
require '../AuditHelper.php';  // Include the audit logger
include '../DbConnection/DataBaseConnection.php';

// Check if user is logged in and is Admin
if (!isset($_SESSION['userId']) || $_SESSION['userType'] !== 'Admin') {
    header("Location: ../LogIn.php?error=invalid");
    exit();
}

// Handle Delete Request
if (isset($_GET['delete'])) {
    $userId = $_GET['delete'];
    $deleteQuery = "DELETE FROM UserTable WHERE UserId = '$userId'";
    if ($conn->query($deleteQuery) === TRUE) {
        logAction($_SESSION['userName'], "Deleted user with ID $userId");
        echo "<script>alert('User deleted successfully!'); window.location.href='ManageUsers.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error deleting user: " . $conn->error . "');</script>";
    }
}

// Handle Update Request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['updateUser'])) {
    $userId = $_POST['userId'];
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $usertype = $_POST['usertype'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // If password is provided, hash it; otherwise, keep existing password
    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $updateQuery = "UPDATE UserTable SET 
                        Name='$name', 
                        SurnName='$surname', 
                        User_Type='$usertype', 
                        User_Name='$username',
                        Password='$hashedPassword'
                        WHERE UserId='$userId'";
    } else {
        $updateQuery = "UPDATE UserTable SET 
                        Name='$name', 
                        SurnName='$surname', 
                        User_Type='$usertype', 
                        User_Name='$username'
                        WHERE UserId='$userId'";
    }

    if ($conn->query($updateQuery) === TRUE) {
        logAction($_SESSION['userName'], "Updated user with ID $userId");
        echo "<script>alert('User updated successfully!'); window.location.href='ManageUsers.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error updating user: " . $conn->error . "');</script>";
    }
}

// Handle Registration
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registerUser'])) {
    $name = $_POST['reg_name'];
    $surname = $_POST['reg_surname'];
    $usertype = $_POST['reg_usertype'];
    $username = $_POST['reg_username'];
    $password = password_hash($_POST['reg_password'], PASSWORD_DEFAULT);

    $insertQuery = "INSERT INTO UserTable (Name, SurnName, User_Type, User_Name, Password) 
                    VALUES ('$name', '$surname', '$usertype', '$username', '$password')";

    if ($conn->query($insertQuery) === TRUE) {
        logAction($_SESSION['userName'], "Registered new user: $username");
        echo "<script>alert('User registered successfully!'); window.location.href='ManageUsers.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error registering user: " . $conn->error . "');</script>";
    }
}

// Handle Search and Records Per Page
$search = "";
$recordsPerPage = $_GET['recordsPerPage'] ?? 10; // default 10

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = trim($_GET['search']);
    $sql = "SELECT * FROM UserTable 
            WHERE Name LIKE '%$search%' 
            OR SurnName LIKE '%$search%'
            OR User_Name LIKE '%$search%'
            OR UserId LIKE '%$search%'
            OR User_Type LIKE '%$search%'
            ORDER BY UserId ASC";
} else {
    $sql = "SELECT * FROM UserTable ORDER BY UserId ASC";
}

// Apply records per page filter
if ($recordsPerPage !== 'All') {
    $recordsPerPage = intval($recordsPerPage);
    $sql .= " LIMIT $recordsPerPage";
}

$result = $conn->query($sql);

// Log Access
if (isset($_SESSION['userName'])) {
    logAction($_SESSION['userName'], "accessed ManageUsers.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users</title>
<style>
    body { font-family: Arial, sans-serif; background-color: #f0f6ff; margin: 0; padding: 20px; }
    .container { background-color: white; border-radius: 10px; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 950px; margin: auto; }
    h2 { text-align: center; color: #0056b3; margin-bottom: 20px; }
    .search-bar { text-align: center; margin-bottom: 20px; }
    .search-bar input[type="text"] { width: 50%; padding: 8px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; }
    .search-bar select { padding: 8px; border-radius: 6px; margin-left: 5px; }
    .search-bar button { background-color: #007bff; color: white; border: none; padding: 8px 12px; border-radius: 6px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-left: 5px; }
    .search-bar button:hover { background-color: #0056b3; }
    .reset-btn { background-color: #6c757d; color: white; border: none; padding: 8px 12px; border-radius: 6px; margin-left: 5px; font-weight: bold; cursor: pointer; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
    th { background-color: #007bff; color: white; }
    tr:nth-child(even) { background-color: #f9f9f9; }
    .action-btn { padding: 6px 10px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; color: white; text-decoration: none; }
    .edit-btn { background-color: #007bff; }
    .delete-btn { background-color: #dc3545; }
    .back-btn { display: inline-block; margin-top: 20px; padding: 10px 16px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; transition: 0.3s; }
    .back-btn:hover { background-color: #495057; }
    /* Modal Form */
    .edit-form { display: block; position: fixed; z-index: 999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5); }
    .edit-form-content { background: #f9f9f9; padding: 20px; border-radius: 8px; margin: 10% auto; width: 400px; box-shadow: 0 2px 6px rgba(0,0,0,0.2); }
    .edit-form-content input, .edit-form-content select { width: 100%; padding: 8px; margin-bottom: 10px; border-radius: 5px; border: 1px solid #ccc; }
    .save-btn { background-color: #007bff; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; }
    .close-btn { background-color: #6c757d; }
</style>
</head>
<body>

<div class="container">
    <h2>Manage Users</h2>

    <!-- Search & Records Filter + Add User -->
    <div class="search-bar">
        <form method="GET" action="">
            <input type="text" name="search" placeholder="Enter username or name..." value="<?= htmlspecialchars($search) ?>">
            <select name="recordsPerPage" onchange="this.form.submit()">
                <?php
                $options = [5, 10, 15, 20, 25, 'All'];
                $selected = $_GET['recordsPerPage'] ?? 10;
                foreach ($options as $option) {
                    $sel = ($selected == $option) ? 'selected' : '';
                    echo "<option value='$option' $sel>$option</option>";
                }
                ?>
            </select>
            <button type="submit">Search</button>
            <button type="button" class="reset-btn" onclick="window.location.href='ManageUsers.php'">Reset</button>
            <button type="button" class="save-btn" onclick="openRegisterFormModal()">+ Add New User</button>
        </form>
    </div>

    <!-- User Table -->
    <table>
        <tr>
            <th>User ID</th>
            <th>First Name</th>
            <th>Surname</th>
            <th>User Type</th>
            <th>Username</th>
            <th>Actions</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['UserId'] ?></td>
                <td><?= htmlspecialchars($row['Name']) ?></td>
                <td><?= htmlspecialchars($row['SurnName']) ?></td>
                <td><?= htmlspecialchars($row['User_Type']) ?></td>
                <td><?= htmlspecialchars($row['User_Name']) ?></td>
                <td>
                    <a href="ManageUsers.php?edit=<?= $row['UserId'] ?>" class="action-btn edit-btn">Edit</a>
                    <a href="ManageUsers.php?delete=<?= $row['UserId'] ?>" class="action-btn delete-btn" 
                       onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No users found.</td></tr>
        <?php endif; ?>
    </table>

    <!-- Back Button -->
    <a href="../Admin/Station_Manager.php" class="back-btn">← Back to Dashboard</a>

    <!-- Edit Modal -->
    <?php
    if (isset($_GET['edit'])) {
        $editId = $_GET['edit'];
        $editResult = $conn->query("SELECT * FROM UserTable WHERE UserId = '$editId'");
        $user = $editResult->fetch_assoc();
    ?>
    <div class="edit-form" id="editFormModal">
        <div class="edit-form-content">
            <h3>Edit User (ID: <?= $user['UserId'] ?>)</h3>
            <form action="" method="POST">
                <input type="hidden" name="userId" value="<?= $user['UserId'] ?>">
                <label>First Name:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['Name']) ?>" required>
                <label>Surname:</label>
                <input type="text" name="surname" value="<?= htmlspecialchars($user['SurnName']) ?>" required>
                <label>User Type:</label>
                <select name="usertype" required>
                    <option value="Admin" <?= ($user['User_Type'] == 'Admin') ? 'selected' : '' ?>>Admin</option>
                    <option value="Police_Officer" <?= ($user['User_Type'] == 'Police_Officer') ? 'selected' : '' ?>>Police Officer</option>
                </select>
                <label>Username:</label>
                <input type="text" name="username" value="<?= htmlspecialchars($user['User_Name']) ?>" required>
                <label>Password (leave blank to keep existing):</label>
                <input type="password" name="password" placeholder="Enter new password (optional)">
                <div style="display:flex; gap:10px;">
                    <button type="submit" name="updateUser" class="save-btn">Save Changes</button>
                    <button type="button" class="save-btn close-btn" onclick="closeEditFormModal()">Close</button>
                </div>
            </form>
        </div>
    </div>
    <script>
    function closeEditFormModal() {
        document.getElementById('editFormModal').style.display = 'none';
    }
    </script>
    <?php } ?>

    <!-- Registration Modal -->
    <div class="edit-form" id="registerFormModal" style="display:none;">
        <div class="edit-form-content">
            <h3>Register New User</h3>
            <form action="" method="POST">
                <label>First Name:</label>
                <input type="text" name="reg_name" placeholder="Enter first name" required>
                <label>Surname:</label>
                <input type="text" name="reg_surname" placeholder="Enter surname" required>
                <label>User Type:</label>
                <select name="reg_usertype" required>
                    <option value="">-- Select User Type --</option>
                    <option value="Admin">Admin</option>
                    <option value="Police_Officer">Police Officer</option>
                </select>
                <label>Username:</label>
                <input type="text" name="reg_username" placeholder="Enter username" required>
                <label>Password:</label>
                <input type="password" name="reg_password" placeholder="Enter password" required>
                <div style="display:flex; gap:10px;">
                    <button type="submit" name="registerUser" class="save-btn">Register</button>
                    <button type="button" class="save-btn close-btn" onclick="closeRegisterFormModal()">Close</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openRegisterFormModal() {
        document.getElementById('registerFormModal').style.display = 'block';
    }
    function closeRegisterFormModal() {
        document.getElementById('registerFormModal').style.display = 'none';
    }
    </script>

</div>
</body>
</html>
