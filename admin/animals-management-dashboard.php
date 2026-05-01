<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

/* COUNTS */
$totalAnimals = $conn->query("SELECT SUM(total_count) t FROM animals")->fetch_assoc()['t'] ?? 0;
$exhibit = $conn->query("SELECT SUM(total_count) t FROM animals WHERE status='EXHIBIT'")->fetch_assoc()['t'] ?? 0;
$quarantine = $conn->query("SELECT SUM(total_count) t FROM animals WHERE status='QUARANTINE'")->fetch_assoc()['t'] ?? 0;
$treatment = $conn->query("SELECT SUM(total_count) t FROM animals WHERE status='TREATMENT'")->fetch_assoc()['t'] ?? 0;

/* ANIMALS */
$animals = $conn->query("SELECT * FROM animals");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Animals Management Dashboard</title>
<link rel="stylesheet" href="../css/animals-management-dashboard.css">
</head>
<body>

<div class="dashboard">

<!-- HEADER -->
<div class="header">
    <div class="user">
        <img src="../images/icons/admin.png">
        <div>
            <h4>Welcome, <?= $_SESSION['name']; ?></h4>
            <span><?= $_SESSION['role']; ?></span>
        </div>
    </div>

    <h2>ANIMALS MANAGEMENT DASHBOARD</h2>

    <div class="top-buttons">
        <button onclick="location.href='add-animal.php'">
            <img src="../images/icons/add.png"> Add Animal
        </button>
        <button onclick="location.href='manage-enclosures.php'">
    <img src="../images/icons/enclosure.png"> Manage Enclosures
    </button>

        <button onclick="location.href='add-note.php'">
    <img src="../images/icons/note.png"> Add Notes
</button>

<button onclick="location.href='view-notes.php'">
    <img src="../images/icons/note.png"> View Notes
</button>


    </div>
</div>

<!-- STATUS ROW -->
<div class="status-row">

    <div class="status-box">
        <div class="status-icon">
            <img src="../images/icons/animal.png">
        </div>
        <div class="status-text">
            <p>Total Animals</p>
            <h1><?= $totalAnimals ?></h1>
        </div>
    </div>

    <div class="status-box blue">
        <div class="status-icon">
            <img src="../images/icons/exhibit.png">
        </div>
        <div class="status-text">
            <p>On Exhibit</p>
            <h1><?= $exhibit ?></h1>
        </div>
    </div>

    <div class="status-box yellow">
        <div class="status-icon">
            <img src="../images/icons/quarantine.png">
        </div>
        <div class="status-text">
            <p>In Quarantine</p>
            <h1><?= $quarantine ?></h1>
        </div>
    </div>

    <div class="status-box red">
        <div class="status-icon">
            <img src="../images/icons/treatment.png">
        </div>
        <div class="status-text">
            <p>Under Treatment</p>
            <h1><?= $treatment ?></h1>
        </div>
    </div>

</div>

<!-- ANIMALS GRID -->
<div class="animal-grid cards-container">

<?php while($a = $animals->fetch_assoc()): ?>
    <div class="animal-card">
        <img src="../images/animals/<?= $a['image'] ?>" alt="<?= $a['name'] ?>">
        <h2><?= strtoupper($a['name']) ?></h2>
    </div>
<?php endwhile; ?>

</div>

<!-- BOTTOM BAR -->
<div class="bottom-bar">
    <div onclick="location.href='../admin-dashboard.php'">
        <img src="../images/icons/home.png">
        <p>HOME</p>
    </div>
    <div>
        <img src="../images/icons/animals.png">
        <p>ANIMALS</p>
    </div>
    <div>
        <img src="../images/icons/health.png">
        <p>HEALTH</p>
    </div>
</div>

</div>
</body>
</html>
