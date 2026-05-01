<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

$today = date('Y-m-d');
$month = date('Y-m');

/* TODAY REPORT */
$todayReport = $conn->query("
    SELECT 
        COUNT(*) AS bookings,
        IFNULL(SUM(adults + children + seniors),0) AS tickets,
        IFNULL(SUM(total_amount),0) AS revenue
    FROM ticket_bookings
    WHERE DATE(created_at) = '$today'
")->fetch_assoc();

/* MONTH REPORT */
$monthReport = $conn->query("
    SELECT 
        COUNT(*) AS bookings,
        IFNULL(SUM(adults + children + seniors),0) AS tickets,
        IFNULL(SUM(total_amount),0) AS revenue
    FROM ticket_bookings
    WHERE DATE_FORMAT(created_at, '%Y-%m') = '$month'
")->fetch_assoc();

/* ALL TIME REPORT */
$allReport = $conn->query("
    SELECT 
        COUNT(*) AS bookings,
        IFNULL(SUM(adults + children + seniors),0) AS tickets,
        IFNULL(SUM(total_amount),0) AS revenue
    FROM ticket_bookings
")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ticket Reports</title>
<link rel="stylesheet" href="../css/view-reports.css">
</head>
<body>

<div class="reports-page">

<h2>Ticket Booking Reports</h2>

<div class="report-grid">

    <div class="report-card">
        <h3>Today</h3>
        <p>Bookings: <b><?= $todayReport['bookings']; ?></b></p>
        <p>Tickets: <b><?= $todayReport['tickets']; ?></b></p>
        <p>Revenue: <b>₹<?= number_format($todayReport['revenue'],2); ?></b></p>
    </div>

    <div class="report-card">
        <h3>This Month</h3>
        <p>Bookings: <b><?= $monthReport['bookings']; ?></b></p>
        <p>Tickets: <b><?= $monthReport['tickets']; ?></b></p>
        <p>Revenue: <b>₹<?= number_format($monthReport['revenue'],2); ?></b></p>
    </div>

    <div class="report-card">
        <h3>Overall</h3>
        <p>Bookings: <b><?= $allReport['bookings']; ?></b></p>
        <p>Tickets: <b><?= $allReport['tickets']; ?></b></p>
        <p>Revenue: <b>₹<?= number_format($allReport['revenue'],2); ?></b></p>
    </div>

</div>

<div class="back">
    <button onclick="location.href='ticket-booking-management-dashboard.php'">
        ← Back to Dashboard
    </button>
</div>

</div>

</body>
</html>
