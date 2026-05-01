<?php
session_start();
require_once("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

/* GET ZOOKEEPER ID */
$zid = intval($_GET['id'] ?? 0);
if($zid === 0){
    header("Location: zookeeper-profile.php");
    exit();
}

/* FETCH ZOOKEEPER */
$z = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM zookeepers WHERE id=$zid")
);

if(!$z){
    header("Location: zookeeper-profile.php");
    exit();
}

/* UPDATE STATUS */
if(isset($_POST['update_status'])){
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    mysqli_query($conn,"
        UPDATE zookeepers SET status='$status' WHERE id=$zid
    ");

    header("Location: zookeeper-profile.php?id=$zid");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Change Zookeeper Status</title>
<link rel="stylesheet" href="../css/zookeeper-change-status.css">
</head>
<body>

<div class="status-page glass">

    <h2>Change Status</h2>

    <div class="profile-mini">
        <img src="<?= $z['image'] ?? '../images/staff/default.png'; ?>">
        <h3><?= htmlspecialchars($z['name']); ?></h3>
        <p>Current Status: <b><?= $z['status']; ?></b></p>
    </div>

    <form method="post">
        <label>Select New Status</label>

        <select name="status" required>
            <option value="ON DUTY"  <?= $z['status']=="ON DUTY" ? "selected" : "" ?>>ON DUTY</option>
            <option value="OFF DUTY" <?= $z['status']=="OFF DUTY" ? "selected" : "" ?>>OFF DUTY</option>
            <option value="ON LEAVE" <?= $z['status']=="ON LEAVE" ? "selected" : "" ?>>ON LEAVE</option>
        </select>

        <button type="submit" name="update_status">Update Status</button>

        <a href="zookeeper-profile.php?id=<?= $zid ?>" class="cancel">
            Cancel
        </a>
    </form>

</div>

</body>
</html>
