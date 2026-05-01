<?php
session_start();
require_once("config/db.php");   // ✅ FIXED (DB CONNECTION ADDED)

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ZOO_KEEPER'){
    header("Location: login.php");
    exit();
}

$zookeeperId = (int) $_SESSION['user_id'];

/* ================== DYNAMIC COUNTS ================== */

/* DAILY TASKS - ONLY DAILY CATEGORY */
$dailyTasks = 0;
$res = $conn->query("SELECT COUNT(*) AS total 
                     FROM zookeeper_tasks 
                     WHERE zookeeper_id = $zookeeperId 
                     AND assigned_date = CURDATE()
                     AND category = 'DAILY'
                     AND status = 'PENDING'");
if($res){ $dailyTasks = $res->fetch_assoc()['total'] ?? 0; }

/* FEEDING TASKS */
$feedingCount = 0;
$res = $conn->query("SELECT COUNT(*) AS total 
                     FROM zookeeper_tasks 
                     WHERE zookeeper_id = $zookeeperId 
                     AND assigned_date = CURDATE()
                     AND category = 'FEEDING'
                     AND status = 'PENDING'");
if($res){ $feedingCount = $res->fetch_assoc()['total'] ?? 0; }

/* CLEANING TASKS */
$cleaningCount = 0;
$res = $conn->query("SELECT COUNT(*) AS total 
                     FROM zookeeper_tasks 
                     WHERE zookeeper_id = $zookeeperId 
                     AND assigned_date = CURDATE()
                     AND category = 'CLEANING'
                     AND status = 'PENDING'");
if($res){ $cleaningCount = $res->fetch_assoc()['total'] ?? 0; }

/* MEDICAL REPORTS - ACTIVE ONLY */
$medicalReports = 0;
$res = $conn->query("SELECT COUNT(*) AS total 
                     FROM animal_medical_updates
                     WHERE status != 'RECOVERED'");
if($res){ $medicalReports = $res->fetch_assoc()['total'] ?? 0; }

/* FOOD REQUEST PENDING */
$foodNeeded = 0;
$res = $conn->query("SELECT SUM(quantity) AS total 
                     FROM food_requests 
                     WHERE zookeeper_id = $zookeeperId 
                     AND status='PENDING'");
if($res){ $foodNeeded = $res->fetch_assoc()['total'] ?? 0; }

/* UNREAD MESSAGES */
$messageCount = 0;
$res = $conn->query("SELECT COUNT(*) AS total 
                     FROM zookeeper_messages 
                     WHERE zookeeper_id = $zookeeperId 
                     AND status='UNREAD'");
if($res){ $messageCount = $res->fetch_assoc()['total'] ?? 0; }

/* HEALTH STATUS */
$good = 0;
$moderate = 0;
$critical = 0;

$res = $conn->query("SELECT status, COUNT(*) AS total 
                     FROM animal_medical_updates 
                     GROUP BY status");

if($res){
    while($row = $res->fetch_assoc()){
        if($row['status'] == 'GOOD') $good = $row['total'];
        if($row['status'] == 'MODERATE') $moderate = $row['total'];
        if($row['status'] == 'CRITICAL') $critical = $row['total'];
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zoo Keeper Dashboard</title>
<link rel="stylesheet" href="css/zoo-keeper.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="dashboard">

    <!-- HEADER -->
    <div class="header">
        <div class="user-info">
            <img src="images/icons/user.png" class="avatar">
            <div>
                <h3>Welcome, <?= htmlspecialchars($_SESSION['name']); ?></h3>
                <span><?= strtoupper($_SESSION['role']); ?></span>
            </div>
        </div>
        <h1>ZOO KEEPER DASHBOARD</h1>
    </div>

    <!-- TOP CARDS -->
    <div class="top-cards">

        <div class="card">
            <h3>DAILY TASKS ASSIGNED</h3>
            <img src="images/icons/task.png">
            <p><b><?= $dailyTasks ?> Tasks</b></p>
            <button onclick="location.href='zoo-keeper/zoo-keeper-tasks.php'">
                VIEW TASKS
            </button>
        </div>

        <div class="card">
            <h3>FEEDING SCHEDULE</h3>
            <img src="images/icons/feed.png">
            <p><b><?= $feedingCount ?> Feedings</b></p>
            <button onclick="location.href='zoo-keeper/zoo-keeper-feeding.php'">
                VIEW SCHEDULE
            </button>
        </div>

        <div class="card">
            <h3>CLEANLINESS SCHEDULE</h3>
            <img src="images/icons/clean.png">
            <p><b><?= $cleaningCount ?> Cleanings</b></p>
            <button onclick="location.href='zoo-keeper/zoo-keeper-cleaning.php'">
                VIEW SCHEDULE
            </button>
        </div>

        <div class="card">
            <h3>ANIMAL HEALTH UPDATES</h3>
            <img src="images/icons/heart.png">
            <p><b><?= $medicalReports ?> Reports</b></p>
            <button onclick="location.href='zoo-keeper/zoo-keeper-medical-view.php'">
                UPDATE STATUS
            </button>
        </div>

    </div>

    <!-- MID CARDS -->
    <div class="mid-cards">

        <div class="card alert-card">
            <h3>SEND ALERT</h3>
            <img src="images/icons/bell.png">
            <button class="danger" onclick="location.href='zoo-keeper/zoo-keeper-emergency.php'">
                SEND ALERT
            </button>
        </div>

        <div class="card">
            <h3>REQUEST MEDICAL CHECK-UP</h3>
            <img src="images/icons/doctor.png">
            <button onclick="location.href='zoo-keeper/zoo-keeper-medical.php'">
                MEDICAL REQUEST
            </button>
        </div>

        <div class="card">
            <h3>FOOD REQUEST (STOCK)</h3>
            <img src="images/icons/food.png">
            <p><b><?= $foodNeeded ?> kg Needed</b></p>
            <button onclick="location.href='zoo-keeper/zoo-keeper-food-request.php'">
                REQUEST FOOD
            </button>
        </div>

        <div class="card">
            <h3>MESSAGE TO ADMIN</h3>
            <img src="images/icons/mail.png">
            <p><b><?= $messageCount ?> New Messages</b></p>
            <button onclick="location.href='zoo-keeper/zoo-keeper-message-admin.php'">
                VIEW MESSAGES
            </button>
        </div>

    </div>

    <!-- HEALTH STATUS -->
    <div class="health-status">
        <h3>ANIMAL HEALTH STATUS</h3>
        <div class="legend">
            <span class="good-text">● Good <?= $good ?></span>
            <span class="moderate-text">● Moderate <?= $moderate ?></span>
            <span class="critical-text">● Critical <?= $critical ?></span>
        </div>
    </div>

    <!-- BOTTOM NAV -->
    <div class="bottom-nav">
        <a href="zoo-keeper.php">
            <img src="images/icons/home.png">
            <p>HOME</p>
        </a>
        <a href="zoo-keeper/zoo-keeper-tasks.php">
            <img src="images/icons/tasks.png">
            <p>TASKS</p>
        </a>
        <a href="login.php">
            <img src="images/icons/logout.png">
            <p>LOGOUT</p>
        </a>
    </div>

</div>

</body>
</html>
