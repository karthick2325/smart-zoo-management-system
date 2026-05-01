<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

$today = date('Y-m-d');

/* =========================
   DASHBOARD COUNTS
========================= */

// Tickets Sold Today (Adults + Children + Seniors)
$sqlTickets = $conn->query("
    SELECT IFNULL(SUM(adults + children + seniors),0) AS total
    FROM ticket_bookings
    WHERE visit_date = '$today'
");
$ticketsToday = $sqlTickets->fetch_assoc()['total'] ?? 0;

// Current Visitors (same logic)
$currentVisitors = $ticketsToday;

// Advanced Bookings (future visit date)
$sqlAdvance = $conn->query("
    SELECT COUNT(*) AS total
    FROM ticket_bookings
    WHERE visit_date > '$today'
");
$advancedBookings = $sqlAdvance->fetch_assoc()['total'] ?? 0;

// Revenue Today (by booking date)
$sqlRevenue = $conn->query("
    SELECT IFNULL(SUM(total_amount),0) AS total
    FROM ticket_bookings
    WHERE DATE(created_at) = '$today'
");
$revenueToday = $sqlRevenue->fetch_assoc()['total'] ?? 0;

// Latest Visitors
$visitorList = $conn->query("
    SELECT u.name AS visitor_name, t.visit_date
    FROM ticket_bookings t
    JOIN users u ON t.visitor_id = u.id
    ORDER BY t.id DESC
    LIMIT 5
");

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ticket Booking Management Dashboard</title>
<link rel="stylesheet" href="../css/ticket-booking-management-dashboard.css">
</head>
<body>

<div class="dashboard">

<!-- HEADER -->
<div class="header">
    <div class="user">
        <img src="../images/icons/admin.png">
        <div>
            <h4>Welcome, <?= $_SESSION['name']; ?></h4>
            <span><?= $_SESSION['role']; ?></span>
        </div>
    </div>
    <h2>TICKET BOOKING MANAGEMENT DASHBOARD</h2>
</div>

<!-- STATUS BOXES -->
<div class="status-row">

    <div class="status-box">
        <img src="../images/icons/ticket.png">
        <div>
            <p>Tickets Sold Today</p>
            <h1><?= $ticketsToday; ?></h1>
        </div>
    </div>

    <div class="status-box">
        <img src="../images/icons/visitors.png">
        <div>
            <p>Current Visitors</p>
            <h1><?= $currentVisitors; ?></h1>
        </div>
    </div>

    <div class="status-box">
        <img src="../images/icons/calendar.png">
        <div>
            <p>Advanced Bookings</p>
            <h1><?= $advancedBookings; ?></h1>
        </div>
    </div>

    <div class="status-box">
        <img src="../images/icons/money.png">
        <div>
            <p>Revenue Today</p>
            <h1>₹<?= number_format($revenueToday, 2); ?></h1>
        </div>
    </div>

</div>

<!-- ACTION BUTTONS -->
<div class="actions">
    <button onclick="location.href='manual-booking.php'">
    <img src="../images/icons/add.png"> Manual Booking
    </button>

    <button onclick="location.href='manage-reservations.php'">
    <img src="../images/icons/manage.png"> Manage Reservations
</button>

    <button onclick="location.href='view-reports.php'">
    <img src="../images/icons/report.png"> View Reports
</button>

</div>

<!-- CONTENT -->
<div class="content">

<!-- LEFT -->
<div class="chart-box">
    <h3>Ticket Sales Breakdown</h3>
    <div class="pie-container">
        <img src="../images/icons/pie-chart.png" class="pie">
        <div class="legend">
            <p><span class="dot green"></span> VIP</p>
            <p><span class="dot blue"></span> Standard</p>
        </div>
    </div>
</div>

<!-- RIGHT -->
<div class="visitor-list">
    <h3>Visitor Statistics</h3>

    <?php while($row = $visitorList->fetch_assoc()): ?>
        <div class="visitor-row">
            <span><?= htmlspecialchars($row['visitor_name']); ?></span>
            <span><?= date("M d", strtotime($row['visit_date'])); ?></span>
            <button>▶</button>
        </div>
    <?php endwhile; ?>

</div>
</div>

<!-- BOTTOM BAR -->
<div class="bottom-bar">
    <div onclick="location.href='../admin-dashboard.php'" style="cursor:pointer;">
    <img src="../images/icons/home.png">
    <p>HOME</p>
</div>

    <div>
        <img src="../images/icons/ticket.png">
        <p>TICKETING</p>
    </div>
    <div>
        <img src="../images/icons/report.png">
        <p>REPORTS</p>
    </div>
</div>

</div>
</body>
</html>
