<?php
session_start();
require_once("../config/db.php");

/* ================= AUTH ================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$role = $_SESSION['role'] ?? '';

if ($role === 'ADMIN') {
    if (!isset($_GET['id'])) die("Invalid Request");
    $vetId = (int)$_GET['id'];
} elseif ($role === 'VET_DOCTOR') {
    $vetId = $_SESSION['user_id'];
} else {
    header("Location: ../login.php");
    exit();
}

/* ================= FETCH VET ================= */
$stmt = $conn->prepare("SELECT * FROM veterinary_doctors WHERE id=?");
$stmt->bind_param("i", $vetId);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) die("Veterinary Doctor not found");
$v = $result->fetch_assoc();

$name   = $v['name'];
$phone  = $v['phone'];
$email  = $v['email'];
$status = $v['status'];
$image  = !empty($v['image']) ? $v['image'] : "../images/staff/default.png";
$joined = $v['created_at'];

$statusClass =
    ($status === 'ON DUTY') ? 'on' :
    (($status === 'ON LEAVE') ? 'leave' : 'off');

/* ================= STATISTICS ================= */

$totalTasks = $conn->query("
    SELECT COUNT(*) c FROM vet_tasks WHERE vet_id=$vetId
")->fetch_assoc()['c'] ?? 0;

$activeCases = $conn->query("
    SELECT COUNT(*) c 
    FROM vet_tasks 
    WHERE vet_id=$vetId AND status!='RECOVERED'
")->fetch_assoc()['c'] ?? 0;

$recoveredCases = $conn->query("
    SELECT COUNT(*) c 
    FROM vet_tasks 
    WHERE vet_id=$vetId AND status='RECOVERED'
")->fetch_assoc()['c'] ?? 0;

$criticalCases = $conn->query("
    SELECT COUNT(*) c
    FROM animal_medical_updates amu
    INNER JOIN vet_tasks vt
        ON amu.animal_name = vt.animal_name
        AND amu.issue = vt.issue
    WHERE vt.vet_id=$vetId AND amu.status='CRITICAL'
")->fetch_assoc()['c'] ?? 0;

$totalPrescriptions = $conn->query("
    SELECT COUNT(*) c 
    FROM vet_prescriptions 
    WHERE vet_id=$vetId
")->fetch_assoc()['c'] ?? 0;

$emergencyRate = ($totalTasks > 0)
    ? round(($criticalCases / $totalTasks) * 100)
    : 0;

$yearsService = $joined ? (date("Y") - date("Y", strtotime($joined))) : 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Veterinary Doctor Profile</title>
<link rel="stylesheet" href="../css/zookeeper-profile.css">

<style>

/* ================= PERFORMANCE BOX FIX ================= */

.performance-box {
    margin-top:20px;
    padding:18px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(12px);
    border-radius:12px;
    border:1px solid rgba(0,255,255,0.4);
    color:#ffffff;
    box-shadow:0 0 15px rgba(0,255,255,0.2);
}

.performance-box h4 {
    margin-bottom:10px;
    color:#00e5ff;
    font-weight:600;
}

.performance-box p {
    margin:6px 0;
    color:#ffffff;
    font-weight:500;
}

.stat-highlight {
    font-weight:bold;
    color:#ff4d4d;
    font-size:16px;
}

/* Improve stat box visibility */
.profile-stats .stat-box {
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
    border-radius:10px;
    border:1px solid rgba(0,255,255,0.2);
}

</style>

</head>
<body>

<div class="page">

<div class="top-bar glass">
    <h2>VETERINARY DOCTOR PROFILE</h2>
    <div class="top-right">
        <span>ID : #<?= $vetId ?></span>
        <?php if ($role === 'ADMIN'): ?>
            <a href="../admin/zoo-keepers-dashboard.php">Back</a>
        <?php else: ?>
            <a href="../vet-dashboard.php">Back</a>
        <?php endif; ?>
    </div>
</div>

<div class="grid">

<div class="profile-card glass">

    <div class="profile-header">
        <img src="<?= htmlspecialchars($image) ?>" alt="Doctor Photo">
        <h3><?= htmlspecialchars($name) ?></h3>
        <span class="role-tag">Veterinary Doctor</span>
    </div>

    <div class="profile-info">
        <div><b>Phone</b><span><?= htmlspecialchars($phone) ?></span></div>
        <div><b>Email</b><span><?= htmlspecialchars($email) ?></span></div>
        <div><b>Joined</b>
            <span><?= $joined ? date("M d, Y", strtotime($joined)) : 'N/A' ?></span>
        </div>
        <div><b>Years of Service</b>
            <span><?= $yearsService ?> Years</span>
        </div>
    </div>

    <div class="status <?= $statusClass ?>">
        <?= htmlspecialchars($status) ?>
    </div>

    <div class="profile-stats">
        <div class="stat-box">
            <h4><?= $totalTasks ?></h4>
            <p>Total Cases</p>
        </div>
        <div class="stat-box">
            <h4><?= $activeCases ?></h4>
            <p>Active Cases</p>
        </div>
        <div class="stat-box">
            <h4><?= $recoveredCases ?></h4>
            <p>Recovered</p>
        </div>
        <div class="stat-box">
            <h4><?= $totalPrescriptions ?></h4>
            <p>Prescriptions</p>
        </div>
    </div>

    <div class="performance-box">
        <h4>Performance Summary</h4>
        <p>Emergency Handling Rate:
            <span class="stat-highlight"><?= $emergencyRate ?>%</span>
        </p>
        <p>Critical Cases Handled:
            <span class="stat-highlight"><?= $criticalCases ?></span>
        </p>
    </div>

</div>

<!-- RECENT PRESCRIPTIONS -->
<div class="box glass">
    <h3>Recent Prescriptions</h3>

    <?php
    $recentPres = $conn->query("
        SELECT animal_name, disease, prescription_date
        FROM vet_prescriptions
        WHERE vet_id=$vetId
        ORDER BY prescription_date DESC
        LIMIT 5
    ");

    if ($recentPres->num_rows > 0):
        while ($rp = $recentPres->fetch_assoc()):
    ?>
        <p>
            <strong><?= htmlspecialchars($rp['animal_name']) ?></strong>
            - <?= htmlspecialchars($rp['disease']) ?>
            (<?= date("d M Y", strtotime($rp['prescription_date'])) ?>)
        </p>
    <?php endwhile; else: ?>
        <p>No prescriptions yet.</p>
    <?php endif; ?>
</div>

</div>
</div>

</body>
</html>