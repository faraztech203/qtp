<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "studentportal";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected to StudentPortal successfully!";
?>
