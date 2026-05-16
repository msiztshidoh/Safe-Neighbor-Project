<?php
session_start();
include 'Admin/AuditHelper.php'; // 

if (isset($_SESSION['userName'])) {
    $userName = $_SESSION['userName'];
    $userId = $_SESSION['userId'] ?? 'N/A';
    $actionType = "Logout";
    $actionDescription = "$userName logged out";

    // Log the logout event
    logAction($userId, $userName, $actionType, $actionDescription);
}

// Destroy the session
session_unset();
session_destroy();

// Redirect to login
header("Location: LogIn.php"); // ✅ Adjusted if in same root folder
exit();
?>
