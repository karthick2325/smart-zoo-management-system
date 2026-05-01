<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

if (!isset($_GET['id'])) {
    die("Invalid Area");
}

$area_id = (int)$_GET['id'];

/* ===================== FETCH AREA ===================== */
$areaStmt = $conn->prepare("
    SELECT area_name, image
    FROM zoo_areas
    WHERE id = ?
");
$areaStmt->bind_param("i", $area_id);
$areaStmt->execute();
$area = $areaStmt->get_result()->fetch_assoc();

if (!$area) {
    die("Area not found");
}

$areaImage = !empty($area['image'])
    ? $area['image']
    : "../images/areas/default_area.jpg";

/* ===================== FETCH CAGES ===================== */
$cages = $conn->query("
    SELECT cage_number, capacity, status
    FROM zoo_cages
    WHERE area_id = $area_id
    ORDER BY id DESC
");

/* ===================== STATUS COUNTS ===================== */
$counts = [
    'AVAILABLE' => 0,
    'OCCUPIED' => 0,
    'MAINTENANCE' => 0
];

$countRes = $conn->query("
    SELECT status, COUNT(*) total
    FROM zoo_cages
    WHERE area_id = $area_id
    GROUP BY status
");

while ($c = $countRes->fetch_assoc()) {
    $counts[$c['status']] = $c['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($area['area_name']); ?> - Area Details</title>
<link rel="stylesheet" href="../css/area-details.css">
</head>
<body>

<div class="dashboard">

<!-- HEADER -->
<div class="header">
    <h2><?= htmlspecialchars($area['area_name']); ?> – Cage Details</h2>
</div>

<!-- AREA IMAGE -->
<div class="area-hero">
    <img src="<?= htmlspecialchars($areaImage); ?>">
</div>

<!-- STATUS SUMMARY -->
<div class="status-row">
    <div class="status-box green">
        <p>Available</p>
        <h1><?= $counts['AVAILABLE']; ?></h1>
    </div>
    <div class="status-box yellow">
        <p>Occupied</p>
        <h1><?= $counts['OCCUPIED']; ?></h1>
    </div>
    <div class="status-box red">
        <p>Maintenance</p>
        <h1><?= $counts['MAINTENANCE']; ?></h1>
    </div>
</div>

<!-- CAGES TABLE -->
<h3 class="section-title">Cages in this Area</h3>

<table class="cage-table">
<thead>
<tr>
    <th>Cage No</th>
    <th>Capacity</th>
    <th>Status</th>
</tr>
</thead>
<tbody>

<?php if ($cages->num_rows == 0): ?>
<tr>
    <td colspan="3">No cages added for this area</td>
</tr>
<?php endif; ?>

<?php while ($c = $cages->fetch_assoc()): 
    $cls = strtolower($c['status']);
?>
<tr>
    <td><?= htmlspecialchars($c['cage_number']); ?></td>
    <td><?= $c['capacity']; ?></td>
    <td>
        <span class="badge <?= $cls; ?>">
            <?= htmlspecialchars($c['status']); ?>
        </span>
    </td>
</tr>
<?php endwhile; ?>

</tbody>
</table>

<!-- ACTIONS -->
<div class="actions">
    <button onclick="location.href='add-cage.php'">➕ Add Cage</button>
    <button class="back" onclick="location.href='zoo-area-cage-dashboard.php'">
        ← Back
    </button>
</div>

</div>

</body>
</html>
