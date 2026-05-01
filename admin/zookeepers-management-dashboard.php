<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

/* ===================== COUNTS ===================== */
$total = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM zookeepers"));
$onDuty = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM zookeepers WHERE status='ON DUTY'"));
$offDuty = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM zookeepers WHERE status='OFF DUTY'"));
$onLeave = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM zookeepers WHERE status='ON LEAVE'"));

/* ===================== FETCH ZOOKEEPERS ===================== */
$zookeepers = mysqli_query($conn, "SELECT * FROM zookeepers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zookeepers Management Dashboard</title>
<link rel="stylesheet" href="../css/zookeepers-management-dashboard.css">
</head>
<body>

<div class="dashboard">

<!-- HEADER -->
<div class="header">
    <div class="user">
        <img src="../images/icons/admin.png">
        <div>
            <h4>Welcome, <?php echo $_SESSION['name']; ?></h4>
            <span><?php echo $_SESSION['role']; ?></span>
        </div>
    </div>
    <h2>ZOOKEEPERS MANAGEMENT DASHBOARD</h2>
</div>

<!-- STATUS ROW (DATABASE VALUES) -->
<div class="status-row">
    <div class="status-box">
        <img src="../images/icons/zookeeper.png">
        <div>
            <p>Total Zookeepers</p>
            <h1><?php echo $total; ?></h1>
        </div>
    </div>

    <div class="status-box green">
        <img src="../images/icons/on-duty.png">
        <div>
            <p>On Duty</p>
            <h1><?php echo $onDuty; ?></h1>
        </div>
    </div>

    <div class="status-box yellow">
        <img src="../images/icons/off-duty.png">
        <div>
            <p>Off Duty</p>
            <h1><?php echo $offDuty; ?></h1>
        </div>
    </div>

    <div class="status-box blue">
        <img src="../images/icons/on-leave.png">
        <div>
            <p>On Leave</p>
            <h1><?php echo $onLeave; ?></h1>
        </div>
    </div>
</div>

<!-- ACTION BUTTONS -->
<div class="actions">
    <a href="add-zookeeper.php">
        <button><img src="../images/icons/add.png"> Add Zookeeper</button>
    </a>
    <a href="assign-task.php">
    <button><img src="../images/icons/task.png"> Assign Tasks</button>
    </a>
    <a href="message_zookeeper.php">
    <button><img src="../images/icons/message.png"> Message Zookeepers</button>
    </a>


</div>

<!-- ZOOKEEPER CARDS (DATABASE ONLY) -->
<div class="zookeeper-grid">

<?php
if(mysqli_num_rows($zookeepers) == 0){
    echo "<p style='color:white;text-align:center;width:100%'>
            No zookeepers added yet.
          </p>";
}

while($z = mysqli_fetch_assoc($zookeepers)){
    $badge = ($z['status']=="ON DUTY") ? "green" :
             (($z['status']=="OFF DUTY") ? "yellow" : "blue");
?>
    <div class="zookeeper-card">
        <img src="<?php echo $z['image']; ?>">
        <h3><?php echo htmlspecialchars($z['name']); ?></h3>
        <span class="badge <?php echo $badge; ?>">
            <?php echo $z['status']; ?>
        </span>
        <p>Section: <?php echo htmlspecialchars($z['section']); ?></p>
        <p>Phone: <?php echo htmlspecialchars($z['phone']); ?></p>
        <button>VIEW DETAILS</button>
    </div>
<?php } ?>

</div>

<!-- BOTTOM BAR -->
<div class="bottom-bar">

    <a href="../admin-dashboard.php" style="text-decoration:none; color:inherit;">
        <div>
            <img src="../images/icons/home.png">
            <p>HOME</p>
        </div>
    </a>

    <a href="../admin/zookeepers-management-dashboard.php" style="text-decoration:none; color:inherit;">
        <div>
            <img src="../images/icons/zookeeper.png">
            <p>ZOOKEEPERS</p>
        </div>
    </a>

    <a href="../admin/assign-task.php" style="text-decoration:none; color:inherit;">
        <div>
            <img src="../images/icons/task.png">
            <p>TASKS</p>
        </div>
    </a>

</div>


</div>
</body>
</html>
