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

/* ===================== MARK TASK COMPLETED ===================== */
if(isset($_GET['complete'])){
    $taskId = (int) $_GET['complete'];

    $update = $conn->query("
        UPDATE zookeeper_tasks 
        SET status='COMPLETED'
        WHERE id=$taskId 
          AND zookeeper_id=$zookeeperId
    ");

    if($update){
        $message = "Task completed successfully!";
    }
}

/* ===================== COUNTS ===================== */

$totalTasks = 0;
$completedTasks = 0;

$countRes = $conn->query("
    SELECT 
        COUNT(*) AS total,
        SUM(status='COMPLETED') AS completed
    FROM zookeeper_tasks 
    WHERE zookeeper_id = $zookeeperId
      AND category = 'DAILY'
");

if($countRes){
    $row = $countRes->fetch_assoc();
    $totalTasks = (int) $row['total'];
    $completedTasks = (int) $row['completed'];
}

$progressPercent = ($totalTasks > 0) 
    ? ($completedTasks / $totalTasks) * 100 
    : 0;

/* ===================== TODAY TASKS ===================== */

$tasks = $conn->query("
    SELECT id, task, assigned_date, status
    FROM zookeeper_tasks
    WHERE zookeeper_id = $zookeeperId
      AND category = 'DAILY'
      AND assigned_date = CURDATE()
    ORDER BY id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zoo Keeper Tasks</title>
<link rel="stylesheet" href="../css/zoo-keeper-tasks.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="dashboard">

    <!-- HEADER -->
    <div class="header">
        <div class="user">
            <img src="../images/icons/user.png" class="icon">
            <div>
                <h3>Welcome, <?= htmlspecialchars($zookeeperName); ?></h3>
                <p>ZOOKEEPER</p>
            </div>
        </div>
        <h1>ZOO KEEPER DAILY TASKS DASHBOARD</h1>
    </div>

    <!-- SUCCESS MESSAGE -->
    <?php if($message!=""): ?>
        <div style="background:#28a745;color:white;padding:10px;text-align:center;">
            <?= $message; ?>
        </div>
    <?php endif; ?>

    <!-- STATS -->
    <div class="stats">
        <div class="stat">
            <img src="../images/icons/task.png" class="icon">
            <span>Total Tasks</span>
            <b><?= $totalTasks; ?></b>
        </div>
        <div class="stat">
            <img src="../images/icons/check.png" class="icon">
            <span>Completed</span>
            <b><?= $completedTasks; ?></b>
        </div>
    </div>

    <h2 class="today">TODAY'S TASKS</h2>

    <!-- TASK LIST -->
    <div class="tasks">

<?php if(!$tasks || $tasks->num_rows == 0): ?>
    <p style="color:#fff;">No DAILY tasks assigned for today</p>
<?php endif; ?>

<?php while($t = $tasks->fetch_assoc()): ?>

        <div class="task">
            <div class="left">
                <img src="../images/icons/task.png" class="icon">
                <div>
                    <h4><?= htmlspecialchars($t['task']); ?></h4>
                    <p>Assigned Today</p>
                </div>
            </div>

            <div class="center">
                <p>Zoo Area</p>
                <div class="progress low"></div>
            </div>

            <?php if($t['status'] === 'COMPLETED'): ?>
                <button class="complete-btn" disabled>
                    COMPLETED
                </button>
            <?php else: ?>
                <button class="complete-btn"
                    onclick="location.href='?complete=<?= $t['id']; ?>'">
                    MARK AS COMPLETED
                </button>
            <?php endif; ?>

        </div>

<?php endwhile; ?>

    </div>

    <!-- TOTAL PROGRESS BAR -->
    <div class="total-progress">
        <p>Total Progress : <?= $completedTasks; ?> / <?= $totalTasks; ?> Completed</p>
        <div class="total-bar">
            <div class="total-fill" style="width:<?= $progressPercent; ?>%"></div>
        </div>
    </div>

    <!-- BOTTOM NAV -->
    <div class="bottom-nav">
        <a href="../zoo-keeper.php"><img src="../images/icons/home.png"><p>HOME</p></a>
        <a href="#"><img src="../images/icons/schedule.png"><p>SCHEDULE</p></a>
        <a href="#"><img src="../images/icons/alerts.png"><p>ALERTS</p></a>
        <a href="#"><img src="../images/icons/profile.png"><p>PROFILE</p></a>
    </div>

</div>

</body>
</html>
