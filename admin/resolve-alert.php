<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_POST['id'])) {
    header("Location: emergency-alerts.php");
    exit();
}

$id = intval($_POST['id']);

/* Mark alert as RESOLVED */
$stmt = $conn->prepare("UPDATE emergency_alerts SET status='RESOLVED' WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

/* Get resolved alert info */
$get = $conn->prepare("SELECT * FROM emergency_alerts WHERE id=?");
$get->bind_param("i", $id);
$get->execute();
$result = $get->get_result();
$alert = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Resolve Emergency Alert</title>
<link rel="stylesheet" href="../css/resolve-alert.css">
</head>
<body>

<div class="resolve-container">

    <div class="card">
        <h2>EMERGENCY ALERT RESOLVED</h2>

        <div class="info">
            <p><b>Zookeeper:</b> <?php echo $alert['zookeeper_name']; ?></p>
            <p><b>Location:</b> <?php echo $alert['location']; ?></p>
            <p><b>Type:</b> <?php echo $alert['alert_type']; ?></p>
            <p><b>Details:</b> <?php echo $alert['details']; ?></p>
            <p><b>Status:</b> <span class="resolved">RESOLVED</span></p>
            <p><b>Time:</b> <?php echo date("d M Y h:i A", strtotime($alert['created_at'])); ?></p>
        </div>

        <div class="buttons">
            <a href="emergency-alerts.php" class="btn back">BACK TO DASHBOARD</a>
            <a href="../admin-dashboard.php" class="btn home">ADMIN HOME</a>
        </div>
    </div>

</div>

</body>
</html>
