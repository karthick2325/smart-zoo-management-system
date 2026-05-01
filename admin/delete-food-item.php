<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

if (!isset($_GET['id'])) {
    header("Location: food-stock-management-dashboard.php");
    exit();
}

$foodId = (int)$_GET['id'];

/* OPTIONAL: DELETE IMAGE FILE */
$stmt = $conn->prepare("SELECT image FROM food_stock WHERE id = ?");
$stmt->bind_param("i", $foodId);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (!empty($row['image']) && file_exists($row['image'])) {
        unlink($row['image']); // remove image file
    }
}

/* DELETE RECORD */
$delete = $conn->prepare("DELETE FROM food_stock WHERE id = ?");
$delete->bind_param("i", $foodId);
$delete->execute();

/* REDIRECT BACK */
header("Location: food-stock-management-dashboard.php");
exit();
