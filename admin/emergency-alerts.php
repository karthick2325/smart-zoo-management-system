<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.php");
    exit();
}

/* COUNTS */
$activeCount   = $conn->query("SELECT COUNT(*) AS total FROM emergency_alerts WHERE status='ACTIVE'")->fetch_assoc()['total'];
$resolvedCount = $conn->query("SELECT COUNT(*) AS total FROM emergency_alerts WHERE status='RESOLVED'")->fetch_assoc()['total'];
$highPriority  = $conn->query("SELECT COUNT(*) AS total FROM emergency_alerts WHERE alert_type='Animal Injury'")->fetch_assoc()['total'];
$notifiedCount = $conn->query("SELECT COUNT(*) AS total FROM emergency_alerts")->fetch_assoc()['total'];

/* ALERTS LIST */
$alerts = $conn->query("SELECT * FROM emergency_alerts ORDER BY created_at DESC");

/* HISTORY */
$history = $conn->query("SELECT * FROM emergency_alerts WHERE status='RESOLVED' ORDER BY created_at DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Emergency Alerts Dashboard</title>

<link rel="stylesheet" href="../css/emergency-alerts.css">

<!-- FONT AWESOME ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ===== BOTTOM ICON BAR ===== */
.bottom-nav{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    height:60px;
    background:#0c1b2a;
    display:flex;
    justify-content:space-around;
    align-items:center;
    z-index:999;
    box-shadow:0 -2px 10px rgba(0,0,0,0.4);
}

.bottom-nav a{
    color:#cfe9ff;
    text-align:center;
    text-decoration:none;
    font-size:12px;
}

.bottom-nav a i{
    display:block;
    font-size:20px;
    margin-bottom:3px;
}

.bottom-nav a.active{
    color:#00ffcc;
}
</style>
</head>

<body>

<div class="dashboard">

<!-- HEADER -->
<div class="header">
    <div class="user">
        <img src="../images/icons/admin.png">
        <div>
            <h3>Welcome, <?php echo $_SESSION['name']; ?></h3>
            <span><?php echo strtoupper($_SESSION['role']); ?></span>
        </div>
    </div>
    <h2>EMERGENCY ALERTS MONITORING DASHBOARD</h2>
</div>

<!-- STATUS ROW -->
<div class="status-row">
    <div class="status-box red">
        <p>Active Alerts</p>
        <h1><?php echo $activeCount; ?></h1>
    </div>
    <div class="status-box green">
        <p>Resolved Alerts</p>
        <h1><?php echo $resolvedCount; ?></h1>
    </div>
    <div class="status-box yellow">
        <p>High Priority</p>
        <h1><?php echo $highPriority; ?></h1>
    </div>
    <div class="status-box blue">
        <p>Zookeeper Notified</p>
        <h1><?php echo $notifiedCount; ?></h1>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="content">

<!-- EMERGENCY LIST -->
<div class="alerts-list">
<h3>EMERGENCY ALERTS</h3>

<?php while($a = $alerts->fetch_assoc()){ ?>
<div class="alert-item <?php echo ($a['status']=='ACTIVE')?'active':''; ?>">
    <div>
        <h4><?php echo $a['alert_type']; ?></h4>
        <span><?php echo $a['location']; ?></span>
        <p><b>By:</b> <?php echo $a['zookeeper_name']; ?></p>
        <p><?php echo $a['details']; ?></p>
        <small><?php echo date("d M Y h:i A", strtotime($a['created_at'])); ?></small>
    </div>

    <div class="alert-actions">
        <?php if($a['status']=='ACTIVE'){ ?>
        <form method="POST" action="resolve-alert.php">
            <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
            <button class="resolve">Resolve</button>
        </form>
        <?php } else { ?>
            <span class="badge green">Resolved</span>
        <?php } ?>
    </div>
</div>
<?php } ?>

</div>

</div>

<!-- HISTORY -->
<div class="history">
<h3>ALERT RESOLUTION HISTORY</h3>
<table>
<thead>
<tr>
    <th>TIME</th>
    <th>ALERT</th>
    <th>LOCATION</th>
    <th>STATUS</th>
</tr>
</thead>
<tbody>

<?php while($h = $history->fetch_assoc()){ ?>
<tr>
    <td><?php echo date("h:i A", strtotime($h['created_at'])); ?></td>
    <td><?php echo $h['alert_type']; ?></td>
    <td><?php echo $h['location']; ?></td>
    <td><span class="badge blue">Resolved</span></td>
</tr>
<?php } ?>

</tbody>
</table>
</div>

</div>

<!-- ===== BOTTOM ICON NAVIGATION ===== -->
<div class="bottom-nav">
    <a href="../admin-dashboard.php">
        <i class="fas fa-home"></i>
        Home
    </a>

    <a href="../login.php">
        <i class="fas fa-right-from-bracket"></i>
        Logout
    </a>
</div>

</body>
</html>
