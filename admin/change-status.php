<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

if (!isset($_POST['id'])) {
    die("Invalid Request");
}

$id = (int)$_POST['id'];

/* FETCH CURRENT STATUS */
$q = $conn->prepare("SELECT status FROM zookeepers WHERE id = ?");
$q->bind_param("i", $id);
$q->execute();
$r = $q->get_result();

if ($r->num_rows === 0) {
    die("Zookeeper not found");
}

$row = $r->fetch_assoc();

/* NORMALIZE STATUS */
$current = strtoupper(trim($row['status']));

/* TOGGLE */
switch ($current) {
    case 'ON DUTY':
        $new = 'OFF DUTY';
        break;

    case 'OFF DUTY':
        $new = 'ON DUTY';
        break;

    default:
        // ON LEAVE or unknown → keep same
        $new = $current;
}

/* UPDATE */
$u = $conn->prepare("UPDATE zookeepers SET status = ? WHERE id = ?");
$u->bind_param("si", $new, $id);
$u->execute();

/* HARD REDIRECT (NO CACHE) */
header("Location: zookeeper-profile.php?id=".$id."&updated=1");
exit();
