<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ZOO_KEEPER'){
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

$zookeeperId   = (int) $_SESSION['user_id'];
$zookeeperName = $_SESSION['name'];

$message = "";

/* ===================== MARK AS FED ===================== */
if(isset($_GET['complete'])){
    $taskId = (int) $_GET['complete'];

    $update = $conn->query("
        UPDATE zookeeper_tasks 
        SET status='COMPLETED'
        WHERE id=$taskId 
          AND zookeeper_id=$zookeeperId
          AND category='FEEDING'
    ");

    if($update){
        $message = "Feeding task completed successfully!";
    }
}

/* ===================== FETCH FEEDING TASKS ===================== */

$feedings = $conn->query("
    SELECT id, task, assigned_date, status
    FROM zookeeper_tasks
    WHERE zookeeper_id = $zookeeperId
      AND category = 'FEEDING'
      AND assigned_date = CURDATE()
    ORDER BY id DESC
");

/* ===================== TOTAL FEEDING TASKS ===================== */

$totalFeedings = 0;
$completedFeedings = 0;

$res = $conn->query("
    SELECT 
        COUNT(*) AS total,
        SUM(status='COMPLETED') AS completed
    FROM zookeeper_tasks
    WHERE zookeeper_id = $zookeeperId
      AND category = 'FEEDING'
      AND assigned_date = CURDATE()
");

if($res){
    $row = $res->fetch_assoc();
    $totalFeedings = (int) $row['total'];
    $completedFeedings = (int) $row['completed'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zoo Keeper Feeding Schedule</title>
<link rel="stylesheet" href="../css/zoo-keeper-feeding.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="dashboard">

    <!-- HEADER -->
    <div class="header">
        <div class="user">
            <img src="../images/icons/profile.png" class="icon">
            <div>
                <h3>Welcome, <?= htmlspecialchars($zookeeperName); ?></h3>
                <p>ZOOKEEPER</p>
            </div>
        </div>
        <h1>ZOO KEEPER FEEDING SCHEDULE DASHBOARD</h1>
    </div>

    <!-- SUCCESS MESSAGE -->
    <?php if($message!=""): ?>
        <div style="background:#28a745;color:white;padding:10px;text-align:center;">
            <?= $message; ?>
        </div>
    <?php endif; ?>

    <!-- SECTION TITLE -->
    <h2 class="section-title">TODAY'S FEEDING TASKS</h2>

    <!-- TABLE -->
    <div class="feeding-table">
        <div class="table-header">
            <div>TASK</div>
            <div>DATE</div>
            <div>DETAILS</div>
            <div>ACTIONS</div>
        </div>

<?php if(!$feedings || $feedings->num_rows == 0): ?>
        <div class="table-row">
            <div colspan="4">No feeding tasks for today</div>
        </div>
<?php endif; ?>

<?php while($f = $feedings->fetch_assoc()): ?>

        <div class="table-row">
            <div><?= htmlspecialchars($f['task']); ?></div>

            <div><?= htmlspecialchars($f['assigned_date']); ?></div>

            <div>Feeding Task Assigned</div>

            <div>
                <button class="btn">VIEW DETAILS</button>

                <?php if($f['status'] === 'COMPLETED'): ?>
                    <button class="btn" disabled>FED</button>
                <?php else: ?>
                    <button class="btn glow"
                        onclick="location.href='?complete=<?= $f['id']; ?>'">
                        MARK AS FED
                    </button>
                <?php endif; ?>
            </div>
        </div>

<?php endwhile; ?>

    </div>

    <!-- TOTALS -->
    <div class="totals">
        <div>Completed: <?= $completedFeedings; ?> / <?= $totalFeedings; ?></div>
        <div>Total Tasks Today : <?= $totalFeedings; ?></div>
    </div>

    <!-- BOTTOM NAV -->
    <div class="bottom-nav">
        <a href="../zoo-keeper.php"><img src="../images/icons/home.png"><p>HOME</p></a>
        <a href="#"><img src="../images/icons/schedule.png"><p>SCHEDULE</p></a>
        <a href="#"><img src="../images/icons/alerts.png"><p>ALERTS</p></a>
    </div>

</div>

</body>
</html>
