<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ZOO_KEEPER'){
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

$zookeeperId   = (int) $_SESSION['user_id'];
$zookeeperName = $_SESSION['name'];

$messageStatus = "";

/* ===================== SEND MESSAGE ===================== */
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if($subject !== "" && $message !== ""){
        $stmt = $conn->prepare("
            INSERT INTO zookeeper_messages (zookeeper_id, subject, message)
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param("iss", $zookeeperId, $subject, $message);
        $stmt->execute();
        $messageStatus = "Message sent successfully";
    }
}

/* ===================== RECENT FOOD REQUESTS ===================== */
$requests = $conn->query("
    SELECT *
    FROM food_requests
    WHERE zookeeper_id = $zookeeperId
    ORDER BY created_at DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zoo Keeper - Message to Admin</title>
<link rel="stylesheet" href="../css/zoo-keeper-message-admin.css">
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
        <h1>ZOO KEEPER MESSAGE TO ADMIN DASHBOARD</h1>
    </div>

    <!-- FORM -->
    <form class="form-area" method="post">

        <div class="field">
            <label>Subject:</label>
            <input type="text" name="subject" required>
        </div>

        <div class="field textarea-field">
            <label>Message to Admin:</label>
            <textarea name="message" rows="6" required></textarea>
        </div>

        <?php if($messageStatus): ?>
            <p style="color:#6ff;"><?= $messageStatus; ?></p>
        <?php endif; ?>

        <div class="send-btn-area">
            <button class="send-btn" type="submit">
                <img src="../images/icons/mail.png">
                SEND MESSAGE
            </button>
        </div>

    </form>

    <!-- RECENT REQUESTS -->
    <div class="recent-requests">
        <h3>RECENT FOOD REQUESTS</h3>

        <div class="table-header">
            <div>Date</div>
            <div>Icon</div>
            <div>Item</div>
            <div>Quantity</div>
            <div>Priority</div>
            <div>Status</div>
        </div>

<?php if(!$requests || $requests->num_rows === 0): ?>
        <div class="table-row">
            <div colspan="6">No food requests found</div>
        </div>
<?php endif; ?>

<?php while($r = $requests->fetch_assoc()): 

    $priorityClass = strtolower($r['priority']);
    $statusClass   = ($r['status'] === 'COMPLETED') ? 'done' : 'progress';
?>
        <div class="table-row">
            <div><?= date("M d, Y", strtotime($r['created_at'])); ?></div>
            <div>🥬</div>
            <div><?= htmlspecialchars($r['item']); ?></div>
            <div><?= $r['quantity']; ?> kg</div>
            <div class="<?= $priorityClass; ?>"><?= ucfirst($r['priority']); ?></div>
            <div class="<?= $statusClass; ?>"><?= ucfirst($r['status']); ?></div>
        </div>
<?php endwhile; ?>

    </div>

    <!-- BOTTOM NAV -->
    <div class="bottom-nav">
        <a href="../zoo-keeper.php">
            <img src="../images/icons/home.png">
            <p>HOME</p>
        </a>
        <a href="#">
            <img src="../images/icons/message.png">
            <p>MESSAGES</p>
        </a>
        <a href="#">
            <img src="../images/icons/alerts.png">
            <p>ALERTS</p>
        </a>
    </div>

</div>

</body>
</html>
