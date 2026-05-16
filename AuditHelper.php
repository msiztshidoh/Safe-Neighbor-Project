<?php
// AuditHelper.php

function logAction($userName, $actionDescription) {
    $logFile = __DIR__ . '/LogFile.txt';  // File to store logs
    $timestamp = date("Y-m-d H:i:s");     // Current time

    // Log format: [time] User: X did Y
    $logEntry = "[$timestamp] User: $userName - $actionDescription" . PHP_EOL;

    // Write to file (append new line each time)
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}
?>
