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

/* ===================== MARK AS COMPLETED ===================== */
if(isset($_GET['complete'])){
    $taskId = (int) $_GET['complete'];

    $update = $conn->query("
        UPDATE zookeeper_tasks 
        SET status='COMPLETED'
        WHERE id=$taskId 
          AND zookeeper_id=$zookeeperId
          AND category='CLEANING'
    ");

    if($update){
        $message = "Cleaning task completed successfully!";
    }
}

/* ===================== FETCH CLEANING TASKS ===================== */

$cleanings = $conn->query("
    SELECT id, task, assigned_date, status
    FROM zookeeper_tasks
    WHERE zookeeper_id = $zookeeperId
      AND category = 'CLEANING'
      AND assigned_date = CURDATE()
    ORDER BY id DESC
");

/* ===================== COUNTS ===================== */

$totalTasks = 0;
$completedTasks = 0;

$countRes = $conn->query("
    SELECT 
        COUNT(*) AS total,
        SUM(status='COMPLETED') AS completed
    FROM zookeeper_tasks
    WHERE zookeeper_id = $zookeeperId
      AND category = 'CLEANING'
      AND assigned_date = CURDATE()
");

if($countRes){
    $row = $countRes->fetch_assoc();
    $totalTasks = (int) $row['total'];
    $completedTasks = (int) $row['completed'];
}

$progressPercent = ($totalTasks > 0) 
    ? ($completedTasks / $totalTasks) * 100 
    : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zoo Keeper Cleanliness Schedule</title>
<link rel="stylesheet" href="../css/zoo-keeper-cleaning.css">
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
        <h1>ZOO KEEPER CLEANLINESS SCHEDULE DASHBOARD</h1>
    </div>

    <!-- SUCCESS MESSAGE -->
    <?php if($message!=""): ?>
        <div style="background:#28a745;color:white;padding:10px;text-align:center;">
            <?= $message; ?>
        </div>
    <?php endif; ?>

    <!-- TITLE -->
    <h2 class="section-title">TODAY'S CLEANING TASKS</h2>

    <!-- TABLE -->
    <div class="cleaning-table">

        <div class="table-header">
            <div>TASK</div>
            <div>DATE</div>
            <div>DETAILS</div>
            <div>ACTIONS</div>
        </div>

<?php if(!$cleanings || $cleanings->num_rows == 0): ?>
        <div class="table-row">
            <div colspan="4">No cleaning tasks assigned for today</div>
        </div>
<?php endif; ?>

<?php while($c = $cleanings->fetch_assoc()): ?>

        <div class="table-row">
            <div>
                <span class="dot"></span>
                <?= htmlspecialchars($c['task']); ?>
            </div>

            <div><?= htmlspecialchars($c['assigned_date']); ?></div>

            <div>Cleaning Task Assigned</div>

            <div>
                <button class="btn">VIEW DETAILS</button>

                <?php if($c['status'] === 'COMPLETED'): ?>
                    <button class="btn" disabled>COMPLETED</button>
                <?php else: ?>
                    <button class="btn glow"
                        onclick="location.href='?complete=<?= $c['id']; ?>'">
                        MARK AS DONE
                    </button>
                <?php endif; ?>
            </div>
        </div>

<?php endwhile; ?>

    </div>

    <!-- DAILY PROGRESS -->
    <div class="progress-area">
        <div class="progress-text">DAILY PROGRESS</div>

        <div class="progress-bar">
            <div class="progress-fill"
                style="width: <?= $progressPercent; ?>%;"></div>
        </div>

        <div class="completed-text">
            Tasks Completed: <?= $completedTasks; ?> / <?= $totalTasks; ?>
        </div>
    </div>

    <!-- BOTTOM NAV -->
    <div class="bottom-nav">
        <a href="../zoo-keeper.php">
            <img src="../images/icons/home.png">
            <p>HOME</p>
        </a>
        <a href="#">
            <img src="../images/icons/clean.png">
            <p>CLEAN</p>
        </a>
        <a href="#">
            <img src="../images/icons/alerts.png">
            <p>ALERTS</p>
        </a>
    </div>

</div>

</body>
</html>
