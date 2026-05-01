<?php
session_start();
require_once("../config/db.php");

/* ================= AUTH ================= */
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

/* ================= SAFE SESSION ================= */
$adminName = htmlspecialchars($_SESSION['name'] ?? 'Admin');
$adminRole = strtoupper($_SESSION['role'] ?? 'ADMIN');

/* ================= COUNTS ================= */

/* ZOOKEEPERS COUNTS */
$zkTotal   = $conn->query("SELECT COUNT(*) c FROM zookeepers")->fetch_assoc()['c'] ?? 0;
$onDuty   = $conn->query("SELECT COUNT(*) c FROM zookeepers WHERE status='ON DUTY'")->fetch_assoc()['c'] ?? 0;
$offDuty  = $conn->query("SELECT COUNT(*) c FROM zookeepers WHERE status='OFF DUTY'")->fetch_assoc()['c'] ?? 0;
$onLeave  = $conn->query("SELECT COUNT(*) c FROM zookeepers WHERE status='ON LEAVE'")->fetch_assoc()['c'] ?? 0;

/* VETERINARY DOCTORS COUNT */
$vetTotal = $conn->query("SELECT COUNT(*) c FROM veterinary_doctors")->fetch_assoc()['c'] ?? 0;

/* ================= FINAL TOTALS ================= */
$total = $zkTotal + $vetTotal;

/* Assume all vets are ON DUTY */
$onDuty = $onDuty + $vetTotal;

/* ================= DATA ================= */
$zookeepers = $conn->query("SELECT * FROM zookeepers ORDER BY id DESC");
$vets       = $conn->query("SELECT * FROM veterinary_doctors ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zoo Staff Dashboard</title>
<link rel="stylesheet" href="../css/zoo-keepers-dashboard.css">
</head>
<body>

<div class="dashboard">

<!-- ================= HEADER ================= -->
<div class="header">
    <div class="user">
        <img src="../images/icons/admin.png">
        <div>
            <h3>Welcome, <?= $adminName ?></h3>
            <span><?= $adminRole ?></span>
        </div>
    </div>
    <h2>ZOO STAFF DASHBOARD</h2>
</div>

<!-- ================= STATUS ================= -->
<div class="status-row">
    <div class="status-box">
        <p>Total Staff</p>
        <h1><?= $total ?></h1>
    </div>

    <div class="status-box green">
        <p>On Duty</p>
        <h1><?= $onDuty ?></h1>
    </div>

    <div class="status-box yellow">
        <p>Off Duty</p>
        <h1><?= $offDuty ?></h1>
    </div>

    <div class="status-box blue">
        <p>On Leave</p>
        <h1><?= $onLeave ?></h1>
    </div>
</div>

<!-- ================= ZOOKEEPERS ================= -->
<h3 class="section-title">Zookeepers</h3>

<div class="zookeeper-grid five-grid">
<?php while ($z = $zookeepers->fetch_assoc()):
    $badgeClass = ($z['status'] == 'ON DUTY') ? 'green' :
                  (($z['status'] == 'OFF DUTY') ? 'yellow' : 'blue');
?>
    <div class="zookeeper-card">
        <img src="<?= htmlspecialchars($z['image']); ?>">
        <h4><?= htmlspecialchars($z['name']); ?></h4>

        <span class="badge <?= $badgeClass; ?>">
            <?= $z['status']; ?>
        </span>

        <p><?= htmlspecialchars($z['section']); ?></p>

        <button onclick="location.href='zookeeper-profile.php?id=<?= $z['id']; ?>'">
            PROFILE
        </button>
    </div>
<?php endwhile; ?>
</div>

<!-- ================= VETERINARY DOCTORS ================= -->
<!-- ================= VETERINARY DOCTORS ================= -->
<h3 class="section-title">Veterinary Doctors</h3>

<div class="zookeeper-grid three-grid">
<?php while ($v = $vets->fetch_assoc()): 
    $vetBadgeClass = ($v['status'] == 'ON DUTY') ? 'green' :
                     (($v['status'] == 'OFF DUTY') ? 'yellow' : 'blue');
?>
    <div class="zookeeper-card">
        <img src="<?= htmlspecialchars($v['image']); ?>">
        <h4><?= htmlspecialchars($v['name']); ?></h4>

        <span class="badge <?= $vetBadgeClass ?>">
            <?= htmlspecialchars($v['status']); ?>
        </span>

        <p>Veterinary Doctor</p>

        <button onclick="location.href='../vet-doctor/vet-doctor-profile.php?id=<?= $v['id']; ?>'">
            PROFILE
        </button>
    </div>
<?php endwhile; ?>
</div>

<!-- ================= BOTTOM BAR ================= -->
<div class="bottom-bar">

    <div onclick="location.href='../admin-dashboard.php'">
        <img src="../images/icons/home.png">
        <p>HOME</p>
    </div>

    <div onclick="location.href='zoo-keepers-dashboard.php'">
        <img src="../images/icons/zookeeper.png">
        <p>ZOO STAFF</p>
    </div>

    <div onclick="location.href='message_zookeeper.php'">
        <img src="../images/icons/message.png">
        <p>MESSAGES</p>
    </div>

</div>

</div>
</body>
</html>