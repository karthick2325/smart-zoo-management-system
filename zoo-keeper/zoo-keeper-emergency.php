<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ZOO_KEEPER'){
    header("Location: ../login.php");
    exit();
}

/* ===============================
   FETCH ZOO AREAS (DYNAMIC)
=================================*/
$areas = [];
$tableCheck = $conn->query("SHOW TABLES LIKE 'zoo_areas'");

if($tableCheck && $tableCheck->num_rows > 0){
    $areaRes = $conn->query("SELECT area_name FROM zoo_areas ORDER BY area_name ASC");
    if($areaRes){
        while($row = $areaRes->fetch_assoc()){
            $areas[] = $row['area_name'];
        }
    }
}

/* ===============================
   SEND EMERGENCY ALERT
=================================*/
if(isset($_POST['send_alert'])){

    $location = $_POST['location'];
    $type     = $_POST['type'];
    $details  = $_POST['details'];

    $zookeeper_id   = $_SESSION['user_id'];
    $zookeeper_name = $_SESSION['name'];

    $stmt = $conn->prepare("
        INSERT INTO emergency_alerts 
        (zookeeper_id, zookeeper_name, location, alert_type, details, status, created_at)
        VALUES (?,?,?,?,?, 'ACTIVE', NOW())
    ");
    $stmt->bind_param("issss", $zookeeper_id, $zookeeper_name, $location, $type, $details);
    $stmt->execute();

    echo "<script>alert('Emergency Alert Sent Successfully to Admin!');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Send Emergency Alert</title>
<link rel="stylesheet" href="../css/zoo-keeper-emergency.css">
</head>
<body>

<div class="dashboard">

<div class="header">
    <div class="user">
        <img src="../images/icons/profile.png">
        <div>
            <h3>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h3>
            <p><?php echo strtoupper($_SESSION['role']); ?></p>
        </div>
    </div>
    <h1>SEND EMERGENCY ALERT</h1>
</div>

<form method="POST" class="form-area">

    <!-- DYNAMIC LOCATION -->
    <div class="field">
        <label>Alert Location</label>
        <select name="location" required>
            <option value="">Select Location</option>

            <?php if(empty($areas)){ ?>
                <option disabled>No Areas Available</option>
            <?php } else { 
                foreach($areas as $area){ ?>
                    <option value="<?= htmlspecialchars($area); ?>">
                        <?= htmlspecialchars($area); ?>
                    </option>
            <?php }} ?>

        </select>
    </div>

    <!-- ALERT TYPE -->
    <div class="field">
        <label>Alert Type</label>
        <select name="type" required>
            <option value="">Select Type</option>
            <option>Animal Injury</option>
            <option>Fire</option>
            <option>Medical Emergency</option>
            <option>Escape Risk</option>
        </select>
    </div>

    <!-- DETAILS -->
    <div class="field">
        <label>Additional Details</label>
        <textarea name="details" rows="4" required></textarea>
    </div>

    <div class="send-btn-area">
        <button type="submit" name="send_alert" class="send-btn">
            ⚠ SEND ALERT
        </button>
    </div>

</form>

</div>
</body>
</html>