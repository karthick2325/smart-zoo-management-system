<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ZOO_KEEPER'){
    header("Location: ../login.php");
    exit();
}

require_once("../config/db.php");

/* Animal Image Mapping */
$animalImages = [
    "zebra"    => "zebra.png",
    "elephant" => "elephant.png",
    "giraffe"  => "giraffe.png",
    "lion"     => "lion.png",
    "rhino"    => "rhino.png",
    "turtle"   => "turtle.png"
];

/* Latest Diagnostic Status Per Animal */
$reports = $conn->query("
SELECT a.*
FROM animal_medical_updates a
INNER JOIN (
    SELECT animal_name, MAX(created_at) AS max_date
    FROM animal_medical_updates
    GROUP BY animal_name
) b ON a.animal_name=b.animal_name AND a.created_at=b.max_date
ORDER BY a.animal_name
");

?>
<!DOCTYPE html>
<html>
<head>
<title>Zoo Keeper - Diagnostic Reports</title>
<link rel="stylesheet" href="../css/zoo-keeper-medical-view.css">
</head>
<body>

<div class="dashboard">

    <!-- HEADER -->
    <div class="header">
        <h2>ANIMAL DIAGNOSTIC REPORTS</h2>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></p>
    </div>

    <!-- REPORT CARDS -->
    <div class="cards">

<?php if($reports && $reports->num_rows > 0): ?>

<?php while($r = $reports->fetch_assoc()):

    $key = strtolower(trim($r['animal_name']));
    $image = $animalImages[$key] ?? "default.png";

    $statusClass = "moderate";
    if($r['status'] == "CRITICAL") $statusClass = "critical";
    if($r['status'] == "RECOVERED") $statusClass = "good";
?>

        <div class="animal-card">
            <img src="../images/animals/<?php echo $image; ?>">
            <div class="info">
                <h3><?php echo htmlspecialchars($r['animal_name']); ?></h3>
                <p><b>Issue:</b> <?php echo htmlspecialchars($r['issue']); ?></p>
                <p><b>Last Update:</b> <?php echo date("d M Y, h:i A", strtotime($r['created_at'])); ?></p>
                <span class="status <?php echo $statusClass; ?>">
                    <?php echo htmlspecialchars($r['status']); ?>
                </span>
            </div>
        </div>

<?php endwhile; ?>

<?php else: ?>
    <p style="color:white;">No medical reports available.</p>
<?php endif; ?>

    </div>

    <!-- BOTTOM NAV -->
    <div class="bottom-nav">
        <a href="../zoo-keeper.php">
            <img src="../images/icons/home.png">
            <p>HOME</p>
        </a>

        <a href="zoo-keeper-medical-view.php">
            <img src="../images/icons/heart.png">
            <p>REPORTS</p>
        </a>

        <a href="../login.php">
            <img src="../images/icons/logout.png">
            <p>LOGOUT</p>
        </a>
    </div>

</div>

</body>
</html>
