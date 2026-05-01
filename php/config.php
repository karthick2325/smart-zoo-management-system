<?php
$conn = mysqli_connect("localhost", "root", "", "smart_zoo");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
