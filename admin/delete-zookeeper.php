<?php
session_start();
require_once("../config/db.php");

/* ================= SECURITY CHECK ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

/* ================= VALIDATE REQUEST ================= */
if (!isset($_POST['id'])) {
    die("Invalid Request");
}

$id = (int)$_POST['id'];

/* ================= FETCH IMAGE BEFORE DELETE ================= */
$stmt = $conn->prepare("SELECT image FROM zookeepers WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("Zookeeper not found");
}

$row = $res->fetch_assoc();
$image = $row['image'] ?? '';

/* ================= DELETE IMAGE FILE ================= */
if ($image && $image !== 'default.png') {
    $imagePath = "../images/staff/" . $image;
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}

/* ================= DELETE ZOOKEEPER ================= */
$del = $conn->prepare("DELETE FROM zookeepers WHERE id=?");
$del->bind_param("i", $id);
$del->execute();

/* ================= REDIRECT ================= */
header("Location: zoo-keepers-dashboard.php?msg=deleted");
exit();
