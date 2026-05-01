<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../config/db.php");


if (!isset($_SESSION['visitor_id'])) {
    echo "SESSION_EXPIRED";
    exit();
}

$visitorId = $_SESSION['visitor_id'];

$date    = $_POST['date'];
$adult   = $_POST['adult'];
$child   = $_POST['child'];
$senior  = $_POST['senior'];
$tier    = $_POST['tier'];
$total   = $_POST['total'];

$stmt = $conn->prepare("
    INSERT INTO ticket_bookings
    (visitor_id, visit_date, adults, children, seniors, tier, total_amount)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "isiiisd",
    $visitorId,
    $date,
    $adult,
    $child,
    $senior,
    $tier,
    $total
);

$stmt->execute();

echo "SUCCESS";
