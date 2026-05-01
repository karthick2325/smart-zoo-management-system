<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "smart_zoo";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

/* SYSTEM CONFIG */
$SYSTEM_THRESHOLD = 5; // default minimum stock level
?>
