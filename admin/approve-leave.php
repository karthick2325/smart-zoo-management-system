<?php
session_start();
require_once("../config/db.php");

/* SECURITY */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

/* ================= GET REQUEST ================= */
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    if (!isset($_GET['id'])) {
        die("Invalid Request");
    }

    $id = (int)$_GET['id'];

    $stmt = $conn->prepare("
        SELECT name, leave_from, leave_to, status
        FROM zookeepers
        WHERE id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        die("Zookeeper not found");
    }

    $z = $res->fetch_assoc();
}

/* ================= POST REQUEST ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['id'], $_POST['action'])) {
        die("Invalid Request");
    }

    $id = (int)$_POST['id'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        $newStatus = 'ON LEAVE';
    } elseif ($action === 'reject') {
        $newStatus = 'OFF DUTY';
    } else {
        die("Invalid Action");
    }

    $upd = $conn->prepare("UPDATE zookeepers SET status=? WHERE id=?");
    $upd->bind_param("si", $newStatus, $id);
    $upd->execute();

    header("Location: zookeeper-profile.php?id=".$id);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Approve Leave</title>
<link rel="stylesheet" href="../css/approve-leave.css">
</head>
<body>

<div class="leave-box glass">

    <h2>Approve Leave</h2>

    <p class="name">
        Zookeeper: <b><?= htmlspecialchars($z['name']) ?></b>
    </p>

    <div class="leave-info">
        <p><b>From:</b>
            <?= $z['leave_from'] ? date("M d, Y", strtotime($z['leave_from'])) : 'N/A' ?>
        </p>
        <p><b>To:</b>
            <?= $z['leave_to'] ? date("M d, Y", strtotime($z['leave_to'])) : 'N/A' ?>
        </p>
        <p><b>Current Status:</b> <?= htmlspecialchars($z['status']) ?></p>
    </div>

    <form method="post">
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="buttons">
            <button name="action" value="approve" class="approve">Approve</button>
            <button name="action" value="reject" class="reject">Reject</button>
            <a href="zookeeper-profile.php?id=<?= $id ?>">Cancel</a>
        </div>
    </form>

</div>

</body>
</html>
