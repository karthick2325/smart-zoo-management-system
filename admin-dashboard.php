<?php
session_start();
require_once("config/db.php");

/* ======================
   AUTH CHECK
====================== */
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'ADMIN') {
    header("Location: login.html");
    exit();
}

/* ======================
   TOTAL ANIMALS FROM animals.php
====================== */

/* ======================
   TOTAL ANIMALS (CORRECT METHOD)
====================== */

include('animals-data.php');   // Shared animal arrays

$totalAnimals =
    count($mammals) +
    count($aquatic) +
    count($birds) +
    count($reptiles) +
    count($amphibians) +
    count($insects);

/* ======================
   STAFF COUNTS (DATABASE)
====================== */

// Zookeepers
$zookeeperCount = $conn->query(
    "SELECT COUNT(*) c FROM zookeepers"
)->fetch_assoc()['c'] ?? 0;

// Veterinary Doctors
$vetDoctorCount = $conn->query(
    "SELECT COUNT(*) c FROM veterinary_doctors"
)->fetch_assoc()['c'] ?? 0;

// TOTAL STAFF
$totalZookeepers = $zookeeperCount + $vetDoctorCount;

// Visitors
$totalVisitors = $conn->query(
    "SELECT COUNT(*) c FROM ticket_bookings"
)->fetch_assoc()['c'] ?? 0;

// Tickets Sold
$ticketsSold = $totalVisitors;

// Health Alerts
$healthAlerts = $conn->query(
    "SELECT COUNT(*) c
     FROM animal_medical_updates
     WHERE status IN ('CRITICAL','MODERATE')"
)->fetch_assoc()['c'] ?? 0;

// Food Low Stock
$foodAlerts = $conn->query(
    "SELECT COUNT(*) c
     FROM food_stock
     WHERE quantity <= threshold"
)->fetch_assoc()['c'] ?? 0;

// System Alerts
$systemAlerts = $conn->query(
    "SELECT COUNT(*) c
     FROM emergency_alerts"
)->fetch_assoc()['c'] ?? 0;

// Daily Reports
$dailyReports = 0;

/* ======================
   SAFE SESSION VALUES
====================== */
$adminName = htmlspecialchars($_SESSION['name'] ?? 'Admin');
$adminRole = strtoupper($_SESSION['role'] ?? 'ADMIN');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Smart Zoo Admin Dashboard</title>

<link rel="stylesheet" href="css/admin-dashboard.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>

<div class="dashboard">

<!-- ================= HEADER ================= -->
<div class="header">
    <div class="user">
        <img src="images/icons/admin.png">
        <div>
            <h3>Welcome, <?= $adminName ?></h3>
            <span><?= $adminRole ?></span>
        </div>
    </div>
    <h2>SMART ZOO ADMIN DASHBOARD</h2>
</div>

<!-- ================= STATS ================= -->
<div class="grid stats">

<div class="box">
    <img src="images/icons/paw.png">
    <b><?= $totalAnimals ?></b>
    <small>Total Animals</small>
    <button class="view-btn" onclick="location.href='animals.php'">
        View Details
    </button>
</div>

<div class="box">
    <img src="images/icons/zookeeper.png">
    <b><?= $totalZookeepers ?></b>
    <small>Total Zoo Staffs</small>
    <button class="view-btn" onclick="location.href='admin/zoo-keepers-dashboard.php'">
        View Details
    </button>
</div>

<div class="box">
    <img src="images/icons/visitors.png">
    <b><?= $totalVisitors ?></b>
    <small>Total Visitors</small>
    <button class="view-btn" onclick="location.href='admin/today-visitors-dashboard.php'">
        View Details
    </button>
</div>

<div class="box">
    <img src="images/icons/tickets.png">
    <b><?= $ticketsSold ?></b>
    <small>Tickets Sold</small>
    <button class="view-btn" onclick="location.href='admin/ticket-sales.php'">
        View Details
    </button>
</div>

</div>

<!-- ================= ALERTS ================= -->
<div class="grid alerts">

<div class="box">
    <img src="images/icons/heart.png">
    <small>Health<br><?= $healthAlerts ?> Alerts</small>
    <button class="view-btn" onclick="location.href='admin/animal-medical-reports.php'">
        View Details
    </button>
</div>

<div class="box">
    <img src="images/icons/food.png">
    <small>Food<br><?= $foodAlerts ?> Low</small>
    <button class="view-btn" onclick="location.href='admin/food-stock-alerts.php'">
        View Details
    </button>
</div>

<div class="box">
    <img src="images/icons/bell.png">
    <small>System<br><?= $systemAlerts ?> Alerts</small>
    <button class="view-btn" onclick="location.href='admin/emergency-alerts.php'">
        View Details
    </button>
</div>

<div class="box">
    <img src="images/icons/report.png">
    <small>Daily Reports<br><?= $dailyReports ?></small>
    <button class="view-btn" onclick="location.href='admin/daily-reports.php'">
        View Details
    </button>
</div>

</div>

<!-- ================= HEALTH BAR ================= -->
<div class="health">
    <span>ANIMAL HEALTH STATUS</span>
    <div class="bar">
        <div class="good"></div>
        <div class="moderate"></div>
        <div class="critical"></div>
    </div>
</div>

<!-- ================= MANAGEMENT ================= -->
<div class="grid manage">

<div class="box">
    <img src="images/icons/animal.png">
    <small>Animals Management</small>
    <button class="view-btn" onclick="location.href='admin/animals-management-dashboard.php'">
        View Details
    </button>
</div>

<div class="box">
    <img src="images/icons/zookeeper.png">
    <small>Zookeepers Management</small>
    <button class="view-btn" onclick="location.href='admin/zookeepers-management-dashboard.php'">
        View Details
    </button>
</div>

<div class="box">
    <img src="images/icons/ticket.png">
    <small>Ticket Booking Management</small>
    <button class="view-btn" onclick="location.href='admin/ticket-booking-management-dashboard.php'">
        View Details
    </button>
</div>

<div class="box">
    <img src="images/icons/food.png">
    <small>Food Stock Management</small>
    <button class="view-btn" onclick="location.href='admin/food-stock-management-dashboard.php'">
        View Details
    </button>
</div>

<div class="box">
    <img src="images/icons/message.png">
    <small>Notify</small>
    <button class="view-btn" onclick="location.href='admin/notify-dashboard.php'">
        View Details
    </button>
</div>

<div class="box">
    <img src="images/icons/cage.png">
    <small>Zoo Area Cages Details</small>
    <button class="view-btn" onclick="location.href='admin/zoo-area-cage-dashboard.php'">
        View Details
    </button>
</div>

<div class="box">
    <img src="images/icons/settings.png">
    <small>Users Permission</small>
    <button class="view-btn" onclick="location.href='admin/user-permission-dashboard.php'">
        View Details
    </button>
</div>

</div>

<!-- ================= BOTTOM NAV ================= -->
<div class="bottom">
    <button class="nav-item">
        <img src="images/icons/home.png">
        <small>HOME</small>
    </button>

    <button class="nav-item" onclick="window.location.href='logout.php'">
        <img src="images/icons/logout.png">
        <small>LOGOUT</small>
    </button>
</div>

</div>

</body>
</html>