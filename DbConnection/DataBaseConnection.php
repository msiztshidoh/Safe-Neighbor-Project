<?php
$host = 'localhost';
$db = 'SafeNeighbourDb'; 
$user = 'root'; 
$pass = 'Msiz.Tshidoh@67';

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>