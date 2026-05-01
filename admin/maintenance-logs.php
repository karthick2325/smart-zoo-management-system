<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

/* ===================== FETCH MAINTENANCE CAGES ===================== */
$logs = $conn->query("
    SELECT 
        c.id,
        c.cage_number,
        c.capacity,
        c.status,
        a.area_name
    FROM zoo_cages c
    JOIN zoo_areas a ON c.area_id = a.id
    WHERE c.status = 'MAINTENANCE'
    ORDER BY c.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Maintenance Logs</title>
<link rel="stylesheet" href="../css/maintenance-logs.css">
</head>
<body>

<div class="dashboard">

<!-- HEADER -->
<div class="header">
    <h2>MAINTENANCE LOGS</h2>
    <p>Cages currently under maintenance</p>
</div>

<!-- TABLE -->
<div class="table-box">
<table>
<thead>
<tr>
    <th>#</th>
    <th>Area Name</th>
    <th>Cage Number</th>
    <th>Capacity</th>
    <th>Status</th>
</tr>
</thead>
<tbody>

<?php if ($logs->num_rows === 0): ?>
<tr>
    <td colspan="5">No cages under maintenance</td>
</tr>
<?php endif; ?>

<?php $i=1; while ($m = $logs->fetch_assoc()): ?>
<tr>
    <td><?= $i++; ?></td>
    <td><?= htmlspecialchars($m['area_name']); ?></td>
    <td><?= htmlspecialchars($m['cage_number']); ?></td>
    <td><?= $m['capacity']; ?></td>
    <td>
        <span class="badge maintenance">MAINTENANCE</span>
    </td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>

<!-- ACTIONS -->
<div class="actions">
    <button onclick="location.href='zoo-area-cage-dashboard.php'">
        ← Back to Dashboard
    </button>
</div>

</div>

</body>
</html>
