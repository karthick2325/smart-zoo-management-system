<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

/* ===================== DASHBOARD COUNTS ===================== */

// Total Areas
$totalAreas = $conn->query("SELECT COUNT(*) AS total FROM zoo_areas")
                   ->fetch_assoc()['total'] ?? 0;

// Occupied Cages
$occupied = $conn->query("
    SELECT COUNT(*) AS total FROM zoo_cages WHERE status='OCCUPIED'
")->fetch_assoc()['total'] ?? 0;

// Available Cages
$available = $conn->query("
    SELECT COUNT(*) AS total FROM zoo_cages WHERE status='AVAILABLE'
")->fetch_assoc()['total'] ?? 0;

// Maintenance Cages
$maintenance = $conn->query("
    SELECT COUNT(*) AS total FROM zoo_cages WHERE status='MAINTENANCE'
")->fetch_assoc()['total'] ?? 0;

/* ===================== AREA DETAILS ===================== */

$areas = $conn->query("
    SELECT 
        a.id,
        a.area_name,
        a.image,
        COUNT(c.id) AS total_cages,
        SUM(c.status='MAINTENANCE') AS maintenance_count
    FROM zoo_areas a
    LEFT JOIN zoo_cages c ON a.id = c.area_id
    GROUP BY a.id
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zoo Area & Cage Details Dashboard</title>
<link rel="stylesheet" href="../css/zoo-area-cage-dashboard.css">
</head>
<body>

<div class="dashboard">

<!-- HEADER -->
<div class="header">
    <div class="user">
        <img src="../images/icons/admin.png">
        <div>
            <h4>Welcome, <?= htmlspecialchars($_SESSION['name']); ?></h4>
            <span><?= $_SESSION['role']; ?></span>
        </div>
    </div>
    <h2>ZOO AREA & CAGE DETAILS DASHBOARD</h2>
</div>

<!-- STATUS ROW -->
<div class="status-row">
    <div class="status-box">
        <img src="../images/icons/map.png">
        <div>
            <p>Total Areas</p>
            <h1><?= $totalAreas; ?></h1>
        </div>
    </div>

    <div class="status-box">
        <img src="../images/icons/paw.png">
        <div>
            <p>Occupied Cages</p>
            <h1><?= $occupied; ?></h1>
        </div>
    </div>

    <div class="status-box">
        <img src="../images/icons/calendar.png">
        <div>
            <p>Available Cages</p>
            <h1><?= $available; ?></h1>
        </div>
    </div>

    <div class="status-box">
        <img src="../images/icons/tools.png">
        <div>
            <p>Maintenance</p>
            <h1><?= $maintenance; ?></h1>
        </div>
    </div>
</div>

<!-- ACTIONS -->
<div class="actions">
    <button onclick="location.href='add-area.php'">
        <img src="../images/icons/add.png"> Add Area
    </button>

    <button onclick="location.href='add-cage.php'">
        <img src="../images/icons/cage.png"> Add Cage
    </button>

    <button onclick="location.href='maintenance-logs.php'">
        <img src="../images/icons/logs.png"> Maintenance Logs
    </button>
</div>

<!-- ZOO AREAS -->
<h3 class="section-title">Zoo Areas</h3>

<div class="areas-grid">

<?php if($areas->num_rows == 0): ?>
    <p style="color:white;">No zoo areas added yet.</p>
<?php endif; ?>

<?php while($a = $areas->fetch_assoc()): 
    $img = !empty($a['image']) ? $a['image'] : '../images/areas/default_area.jpg';
?>
    <div class="area-card">
        <img src="<?= htmlspecialchars($img); ?>">
        <h4><?= htmlspecialchars($a['area_name']); ?></h4>
        <p>Cages: <b><?= $a['total_cages']; ?></b></p>
        <p>Maintenance: <b><?= $a['maintenance_count']; ?></b></p>

        <button onclick="location.href='area-details.php?id=<?= $a['id']; ?>'">
            VIEW DETAILS
        </button>
    </div>
<?php endwhile; ?>

</div>

<!-- BOTTOM BAR -->
<div class="bottom-bar">
    <div onclick="location.href='../admin-dashboard.php'">
        <img src="../images/icons/home.png">
        <p>HOME</p>
    </div>
    <div class="active">
        <img src="../images/icons/area.png">
        <p>AREAS</p>
    </div>
</div>

</div>

</body>
</html>
