<?php
session_start();
require_once("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

/* ================= MARK AS READ FIRST ================= */
if(isset($_GET['read'])){
    $id = (int) $_GET['read'];

    $stmt = $conn->prepare("UPDATE zookeeper_messages SET status='READ' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: notify-dashboard.php");
    exit();
}

/* ================= FETCH MESSAGES ================= */
$messages = $conn->query("
    SELECT zm.id, zm.subject, zm.message, zm.status, zm.created_at,
           z.name AS zookeeper_name
    FROM zookeeper_messages zm
    LEFT JOIN zookeepers z ON zm.zookeeper_id = z.id
    ORDER BY zm.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Notification Dashboard</title>
<link rel="stylesheet" href="../css/notify-dashboard.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="dashboard">

    <!-- HEADER -->
    <div class="header">
        <div class="user">
            <img src="../images/icons/admin.png">
            <div>
                <h3>Welcome, <?= htmlspecialchars($_SESSION['name']); ?></h3>
                <p>ADMIN</p>
            </div>
        </div>
        <h1>ZOO KEEPER MESSAGES</h1>
    </div>

    <!-- MESSAGE LIST -->
    <div class="messages">

<?php if(!$messages || $messages->num_rows == 0): ?>
    <p style="color:#fff;">No messages received</p>
<?php else: ?>

<?php while($m = $messages->fetch_assoc()): 
    $statusClass = ($m['status'] === 'READ') ? 'read' : 'unread';
?>

    <div class="message-card <?= $statusClass; ?>">

        <div class="top">
            <h3><?= htmlspecialchars($m['subject']); ?></h3>
            <span><?= date("M d, Y h:i A", strtotime($m['created_at'])); ?></span>
        </div>

        <p class="sender">
            From: <?= htmlspecialchars($m['zookeeper_name'] ?? 'Unknown'); ?>
        </p>

        <div class="body">
            <?= nl2br(htmlspecialchars($m['message'])); ?>
        </div>

        <?php if($m['status'] !== 'READ'): ?>
            <a href="?read=<?= $m['id']; ?>" class="mark-btn">
                Mark as Read
            </a>
        <?php else: ?>
            <span class="read-label">READ</span>
        <?php endif; ?>

    </div>

<?php endwhile; ?>

<?php endif; ?>

    </div>

    <!-- BOTTOM NAV -->
    <div class="bottom-nav">
        <a href="../admin-dashboard.php">
            <img src="../images/icons/home.png">
            <p>HOME</p>
        </a>
        <a href="#">
            <img src="../images/icons/message.png">
            <p>MESSAGES</p>
        </a>
    </div>

</div>

</body>
</html>
