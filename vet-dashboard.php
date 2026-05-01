<?php
session_start();
require_once("config/db.php");

/* ================= LOGIN PROTECTION ================= */
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== "VET_DOCTOR"
) {
    header("Location: login.php");
    exit();
}

$vetId   = $_SESSION['user_id'];
$vetName = $_SESSION['name'];
$role    = "VETERINARY DOCTOR";

/* ================= ASSIGNED CHECKUPS ================= */
$q1 = $conn->prepare("
    SELECT COUNT(DISTINCT animal_name)
    FROM vet_tasks
    WHERE vet_id=?
");
$q1->bind_param("i", $vetId);
$q1->execute();
$q1->bind_result($assignedCheckups);
$q1->fetch();
$q1->close();

/* ================= TREATMENT SCHEDULE ================= */
$q2 = $conn->prepare("
    SELECT COUNT(*)
    FROM vet_tasks
    WHERE vet_id=? AND status!='RECOVERED'
");
$q2->bind_param("i", $vetId);
$q2->execute();
$q2->bind_result($treatmentCount);
$q2->fetch();
$q2->close();

/* ================= EMERGENCY CASES ================= */
$q3 = $conn->prepare("
    SELECT COUNT(DISTINCT vt.animal_name)
    FROM vet_tasks vt
    INNER JOIN animal_medical_updates amu
        ON vt.animal_name = amu.animal_name
        AND vt.issue = amu.issue
    WHERE vt.vet_id=? AND amu.status='CRITICAL'
");
$q3->bind_param("i", $vetId);
$q3->execute();
$q3->bind_result($emergencyCount);
$q3->fetch();
$q3->close();

/* ================= HEALTH REPORTS ================= */
$q4 = $conn->prepare("
    SELECT COUNT(*)
    FROM animal_medical_updates amu
    INNER JOIN vet_tasks vt
        ON vt.animal_name = amu.animal_name
        AND vt.issue = amu.issue
    WHERE vt.vet_id=?
");
$q4->bind_param("i", $vetId);
$q4->execute();
$q4->bind_result($reportCount);
$q4->fetch();
$q4->close();

/* ================= PRESCRIPTIONS ================= */
$q5 = $conn->prepare("
    SELECT COUNT(*)
    FROM vet_prescriptions
    WHERE vet_id=?
");
$q5->bind_param("i", $vetId);
$q5->execute();
$q5->bind_result($pendingPrescriptions);
$q5->fetch();
$q5->close();

/* ================= MEDICAL REQUESTS ================= */
$q6 = $conn->prepare("
    SELECT COUNT(*)
    FROM vet_tasks
    WHERE vet_id=? AND status='PENDING'
");
$q6->bind_param("i", $vetId);
$q6->execute();
$q6->bind_result($medicalRequests);
$q6->fetch();
$q6->close();

/* ================= MESSAGES (ONLY UNREAD / CRITICAL) ================= */
$q7 = $conn->prepare("
    SELECT COUNT(DISTINCT vt.animal_name)
    FROM vet_tasks vt
    INNER JOIN animal_medical_updates amu
        ON vt.animal_name = amu.animal_name
        AND vt.issue = amu.issue
    WHERE vt.vet_id=? AND amu.status='CRITICAL'
");
$q7->bind_param("i", $vetId);
$q7->execute();
$q7->bind_result($messages);
$q7->fetch();
$q7->close();

/* ================= HEALTH SUMMARY ================= */
$q8 = $conn->prepare("
    SELECT
        COALESCE(SUM(amu.status='GOOD'),0),
        COALESCE(SUM(amu.status='MODERATE'),0),
        COALESCE(SUM(amu.status='CRITICAL'),0)
    FROM animal_medical_updates amu
    INNER JOIN vet_tasks vt
        ON vt.animal_name = amu.animal_name
        AND vt.issue = amu.issue
    WHERE vt.vet_id=?
");
$q8->bind_param("i", $vetId);
$q8->execute();
$q8->bind_result($goodCount, $moderateCount, $criticalCount);
$q8->fetch();
$q8->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Veterinary Doctor Dashboard</title>

<link rel="stylesheet" href="css/vet-dashboard.css">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="header-left">
        <i class="fa-solid fa-user-doctor"></i>
        <div>
            <h2>Welcome, <?= htmlspecialchars($vetName); ?></h2>
            <p><?= $role; ?></p>
        </div>
    </div>
    <div class="header-right">
        <h2>VETERINARY DOCTOR DASHBOARD</h2>
    </div>
</div>

<!-- DASHBOARD GRID -->
<div class="dashboard">

    <div class="card">
        <h3>ASSIGNED CHECK-UPS</h3>
        <i class="fa-solid fa-stethoscope icon"></i>
        <p class="count"><?= $assignedCheckups; ?> Animals</p>
        <button onclick="window.location.href='vet-medical-reports.php'">VIEW LIST</button>
    </div>

    <div class="card">
        <h3>TREATMENT SCHEDULE</h3>
        <i class="fa-solid fa-calendar-check icon"></i>
        <p class="count"><?= $treatmentCount; ?> Pending</p>
        <button onclick="window.location.href='vet-doctor/vet-treatment-schedule.php'">
            VIEW SCHEDULE
        </button>
    </div>

    <div class="card danger">
        <h3>EMERGENCY CASES</h3>
        <i class="fa-solid fa-triangle-exclamation icon"></i>
        <p class="count"><?= $emergencyCount; ?> Critical</p>
        <button class="danger-btn"
            onclick="window.location.href='vet-doctor/emergency-alerts.php'">
            VIEW ALERTS
        </button>
    </div>

    <div class="card">
        <h3>ANIMAL HEALTH REPORTS</h3>
        <i class="fa-solid fa-file-medical icon"></i>
        <p class="count"><?= $reportCount; ?> Reports</p>
        <button onclick="window.location.href='vet-doctor/vet-animal-health-reports.php'">
            VIEW REPORTS
        </button>
    </div>

    <div class="card">
        <h3>PRESCRIPTIONS</h3>
        <i class="fa-solid fa-pills icon"></i>
        <p class="count"><?= $pendingPrescriptions; ?> Total</p>
        <button onclick="window.location.href='vet-doctor/vet-prescriptions.php'">
            WRITE PRESCRIPTION
        </button>
    </div>

    <div class="card">
        <h3>MEDICAL REQUESTS</h3>
        <i class="fa-solid fa-hand-holding-medical icon"></i>
        <p class="count"><?= $medicalRequests; ?> Requests</p>
        <button onclick="window.location.href='vet-doctor/vet-medical-requests.php'">
            VIEW REQUESTS
        </button>
    </div>

    <div class="card">
        <h3>MESSAGES</h3>
        <i class="fa-solid fa-envelope icon"></i>
        <p class="count"><?= $messages; ?> New</p>
        <button onclick="window.location.href='vet-doctor/vet-messages.php'">
            OPEN INBOX
        </button>
    </div>

    <div class="card">
        <h3>LOGOUT</h3>
        <i class="fa-solid fa-right-from-bracket icon"></i>
        <p class="count">End Session</p>
        <button onclick="window.location.href='logout.php'">LOGOUT</button>
    </div>

</div>

<!-- HEALTH SUMMARY -->
<div class="health-summary">
    <h3>ANIMAL HEALTH STATUS</h3>
    <p>
        <span class="good">● Good <?= $goodCount; ?></span>
        <span class="moderate">● Moderate <?= $moderateCount; ?></span>
        <span class="critical">● Critical <?= $criticalCount; ?></span>
    </p>
</div>

</body>
</html>