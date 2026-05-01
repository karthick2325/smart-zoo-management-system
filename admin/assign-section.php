<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

/* ================= GET ID ================= */
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_GET['id'])) {
        die("Invalid Request");
    }
    $id = (int)$_GET['id'];
}

/* ================= POST SUBMIT ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['id']) || !isset($_POST['section']) || trim($_POST['section']) === '') {
        die("Section cannot be empty");
    }

    $id = (int)$_POST['id'];
    $section = trim($_POST['section']);

    $upd = $conn->prepare("UPDATE zookeepers SET section=? WHERE id=?");
    $upd->bind_param("si", $section, $id);
    $upd->execute();

    header("Location: zookeeper-profile.php?id=".$id);
    exit();
}

/* ================= FETCH DATA ================= */
$stmt = $conn->prepare("SELECT name, section FROM zookeepers WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("Zookeeper not found");
}

$z = $res->fetch_assoc();
$currentSection = $z['section'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
<title>Assign Section</title>
<link rel="stylesheet" href="../css/assign-section.css">
</head>
<body>

<div class="assign-box glass">
    <h2>Assign Section</h2>

    <p>Zookeeper: <b><?= htmlspecialchars($z['name']) ?></b></p>

    <form method="post">
        <input type="hidden" name="id" value="<?= $id ?>">

        <label>Select Section</label>
        <select name="section" required>
            <option value="">-- Select Section --</option>
            <option value="Reptile House" <?= $currentSection=='Reptile House'?'selected':'' ?>>Reptile House</option>
            <option value="Bird Zone" <?= $currentSection=='Bird Zone'?'selected':'' ?>>Bird Zone</option>
            <option value="Mammal Zone" <?= $currentSection=='Mammal Zone'?'selected':'' ?>>Mammal Zone</option>
            <option value="Aquatic Zone" <?= $currentSection=='Aquatic Zone'?'selected':'' ?>>Aquatic Zone</option>
            <option value="Safari Area" <?= $currentSection=='Safari Area'?'selected':'' ?>>Safari Area</option>
        </select>

        <button type="submit">Assign</button>
    </form>
</div>

</body>
</html>
