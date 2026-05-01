<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

$msg = "";

/* ================= FETCH ZOOKEEPERS ================= */
$zookeepers = mysqli_query($conn,"
SELECT id, name, phone 
FROM zookeepers
");


/* ================= ASSIGN TASK ================= */
if(isset($_POST['assign_task'])){

    $task = mysqli_real_escape_string($conn, $_POST['task']);
    $category = $_POST['category'];
    $mode = $_POST['assign_mode'];

    // Decide Zookeeper
    if($mode === "random"){
        $row = mysqli_fetch_assoc(
            mysqli_query($conn,"SELECT id FROM zookeepers ORDER BY RAND() LIMIT 1")
        );

        if($row){
            $zid = $row['id'];
        } else {
            $msg = "No zookeepers available.";
        }

    } else {
        $zid = intval($_POST['zookeeper_id']);
    }

    // Insert only if zookeeper selected
    if(isset($zid)){

        $insert = mysqli_query($conn,"
            INSERT INTO zookeeper_tasks 
            (zookeeper_id, task, category, assigned_date)
            VALUES 
            ('$zid','$task','$category',CURDATE())
        ");

        if($insert){

            /* ===== GET ZOOKEEPER DETAILS ===== */
            $phoneQuery = mysqli_query($conn,"SELECT phone, name FROM zookeepers WHERE id='$zid'");
            $zooData = mysqli_fetch_assoc($phoneQuery);

            if($zooData && !empty($zooData['phone'])){

                $zooPhone = str_replace("+","",$zooData['phone']);
                $zooName  = $zooData['name'];

                $message = "Hello $zooName, New Task Assigned: $task (Category: $category)";

                // Include WhatsApp Sender
                include(__DIR__ . "/../php/send_whatsapp.php");

                $role = "ZOOKEEPER";
                sendWhatsAppMessage($zooPhone, $message, $role);

            }

            $msg = "Task assigned and WhatsApp alert sent!";
        } 
        else {
            $msg = "Failed to assign task.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assign Task</title>
<link rel="stylesheet" href="../css/assign-task.css">
</head>
<body>

<div class="assign-container">

    <h2>📝 Assign Task</h2>

    <?php if($msg!=""){ ?>
        <p class="msg"><?= $msg ?></p>
    <?php } ?>

    <form method="post">

        <label>Task Description</label>
        <input type="text" name="task" placeholder="Eg: Clean Lion Enclosure" required>

        <label>Task Category</label>
        <select name="category" required>
            <option value="DAILY">Daily Task</option>
            <option value="FEEDING">Feeding Schedule</option>
            <option value="CLEANING">Cleanliness Schedule</option>
        </select>

        <label>Assign Mode</label>
        <select name="assign_mode" id="assignMode" onchange="toggleSelect()" required>
            <option value="random">Random Zookeeper</option>
            <option value="manual">Select Zookeeper</option>
        </select>

        <div id="zookeeperSelect" style="display:none;">
            <label>Select Zookeeper</label>
            <select name="zookeeper_id">
                <?php 
                mysqli_data_seek($zookeepers, 0);
                while($z = mysqli_fetch_assoc($zookeepers)){ ?>
                    <option value="<?= $z['id'] ?>">
                        <?= htmlspecialchars($z['name']) ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <button type="submit" name="assign_task">
            Assign Task
        </button>

        <a href="zookeepers-management-dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>

    </form>

</div>

<script>
function toggleSelect(){
    const mode = document.getElementById("assignMode").value;
    document.getElementById("zookeeperSelect").style.display =
        (mode === "manual") ? "block" : "none";
}
</script>

</body>
</html>
