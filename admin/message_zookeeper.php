<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

$msg = "";

/* ================= FETCH ZOOKEEPERS ================= */
$zookeepers = mysqli_query($conn, "SELECT id, name FROM zookeepers");

/* ================= SEND MESSAGE ================= */
if(isset($_POST['send_message'])){

    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $mode    = $_POST['send_mode'];

    if($mode === "all"){
        $all = mysqli_query($conn, "SELECT id FROM zookeepers");
        while($z = mysqli_fetch_assoc($all)){
            mysqli_query($conn, "
                INSERT INTO zookeeper_messages (zookeeper_id, message, sent_by)
                VALUES ('{$z['id']}', '$message', 'ADMIN')
            ");
        }
        $msg = "Message sent to all zookeepers successfully!";
    } else {
        $zid = intval($_POST['zookeeper_id']);
        mysqli_query($conn, "
            INSERT INTO zookeeper_messages (zookeeper_id, message, sent_by)
            VALUES ('$zid', '$message', 'ADMIN')
        ");
        $msg = "Message sent successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Message Zookeeper</title>
<link rel="stylesheet" href="../css/message_zookeeper.css">
</head>
<body>

<div class="message-container">

    <h2>💬 Message Zookeeper</h2>

    <?php if($msg!=""){ ?>
        <p class="msg"><?php echo $msg; ?></p>
    <?php } ?>

    <form method="post">

        <label>Send Mode</label>
        <select name="send_mode" id="sendMode" onchange="toggleZookeeper()" required>
            <option value="single">Single Zookeeper</option>
            <option value="all">All Zookeepers</option>
        </select>

        <div id="zookeeperSelect">
            <label>Select Zookeeper</label>
            <select name="zookeeper_id">
                <?php while($z = mysqli_fetch_assoc($zookeepers)){ ?>
                    <option value="<?php echo $z['id']; ?>">
                        <?php echo htmlspecialchars($z['name']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <label>Message</label>
        <textarea name="message" rows="4" placeholder="Type your message..." required></textarea>

        <button type="submit" name="send_message">
            Send Message
        </button>

        <a href="zookeepers-management-dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>

    </form>

</div>

<script>
function toggleZookeeper(){
    const mode = document.getElementById("sendMode").value;
    document.getElementById("zookeeperSelect").style.display =
        (mode === "single") ? "block" : "none";
}
</script>

</body>
</html>
