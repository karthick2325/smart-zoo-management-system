<?php
session_start();
require_once("config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'VET_DOCTOR'){
    header("Location: login.php");
    exit();
}

$id     = intval($_POST['id']);
$status = $_POST['status'];

$stmt = $conn->prepare("
    UPDATE animal_medical_updates
    SET status=?
    WHERE id=?
");

$stmt->bind_param("si", $status, $id);
$stmt->execute();

header("Location: vet-medical-reports.php");
exit();
?>
