<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$animalImages = [
    "zebra"    => "zebra.png",
    "elephant" => "elephant.png",
    "giraffe"  => "giraffe.png",
    "lion"     => "lion.png",
    "rhino"    => "rhino.png",
    "turtle"   => "turtle.png"
];

/* ================= CORRECTED QUERY ================= */
/* Latest record per animal ONLY */

$cards = $conn->query("
SELECT a.*
FROM animal_medical_updates a
INNER JOIN (
    SELECT animal_name, MAX(created_at) AS max_date
    FROM animal_medical_updates
    GROUP BY animal_name
) b 
ON a.animal_name = b.animal_name
AND a.created_at = b.max_date
ORDER BY a.animal_name
");

/* Recent 4 updates */
$recent = $conn->query("
SELECT animal_name, issue, status, update_text, created_at
FROM animal_medical_updates
ORDER BY created_at DESC
LIMIT 4
");

$resolved = $conn->query("
SELECT COUNT(*) AS total 
FROM animal_medical_updates 
WHERE status='RECOVERED'
")->fetch_assoc()['total'];

$critical = $conn->query("
SELECT COUNT(*) AS total 
FROM animal_medical_updates 
WHERE status='CRITICAL'
")->fetch_assoc()['total'];

$active = $cards->num_rows;
?>

<!DOCTYPE html>
<html>
<head>
<title>Animal Medical Reports Dashboard</title>
<link rel="stylesheet" href="../css/animal-medical-reports.css">
</head>
<body>

<div class="dashboard">

<div class="header">
    <h2>ANIMAL MEDICAL REPORTS DASHBOARD</h2>
</div>

<div class="status-row">
    <div class="status-box">
        Active Reports 
        <h1><?php echo $active; ?></h1>
    </div>

    <div class="status-box green">
        Cases Resolved 
        <h1><?php echo $resolved; ?></h1>
    </div>

    <div class="status-box yellow">
        Cases Escalated 
        <h1><?php echo $critical; ?></h1>
    </div>
</div>

<h3>Diagnostic Reports</h3>
<div class="cards">

<?php while($c = $cards->fetch_assoc()){ 

    $key = strtolower(trim($c['animal_name']));
    $image = $animalImages[$key] ?? "default.png";

    $statusClass = "yellow";
    if($c['status']=="CRITICAL") $statusClass="red";
    if($c['status']=="RECOVERED") $statusClass="green";
?>

<div class="animal-card">
    <img src="../images/animals/<?php echo $image; ?>">

    <div class="info">
        <h4><?php echo htmlspecialchars($c['animal_name']); ?></h4>
        <p><?php echo htmlspecialchars($c['issue']); ?></p>

        <span class="tag <?php echo $statusClass; ?>">
            <?php echo htmlspecialchars($c['status']); ?>
        </span>

        <button onclick="location.href='animal-medical-report.php?animal=<?php echo urlencode($c['animal_name']); ?>&issue=<?php echo urlencode($c['issue']); ?>&status=<?php echo urlencode($c['status']); ?>'">
            VIEW REPORT
        </button>

        <button onclick="location.href='call-vet.php?animal=<?php echo urlencode($c['animal_name']); ?>&issue=<?php echo urlencode($c['issue']); ?>'"
            style="background:#e74c3c;color:white;border:none;padding:6px 10px;border-radius:5px;cursor:pointer;margin-top:6px;">
            CALL VET
        </button>
    </div>
</div>

<?php } ?>
</div>

<h3>RECENT MEDICAL UPDATES</h3>
<table>
<tr>
<th>TIME</th>
<th>ANIMAL</th>
<th>UPDATE</th>
<th>ACTION</th>
</tr>

<?php while($r=$recent->fetch_assoc()){ ?>
<tr>
<td><?php echo date("h:i A",strtotime($r['created_at'])); ?></td>
<td><?php echo htmlspecialchars($r['animal_name']); ?></td>
<td>
<b><?php echo htmlspecialchars($r['status']); ?></b> - 
<?php echo htmlspecialchars($r['update_text']); ?>
</td>
<td>
<button class="update-btn"
onclick="location.href='animal-medical-report.php?animal=<?php echo urlencode($r['animal_name']); ?>&issue=<?php echo urlencode($r['issue']); ?>&status=<?php echo urlencode($r['status']); ?>'">
UPDATE
</button>
</td>
</tr>
<?php } ?>
</table>

<div class="bottom-bar">
    <div onclick="location.href='../admin-dashboard.php'">
        <img src="../images/icons/home.png">
        <p>HOME</p>
    </div>
</div>

</div>
</body>
</html>
