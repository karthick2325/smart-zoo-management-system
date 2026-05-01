<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

/* READ ENCLOSURE DATA FROM ANIMALS TABLE */
$animals = $conn->query("SELECT name, image, total_count, empty_enclosures FROM animals");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Enclosures</title>
<link rel="stylesheet" href="../css/animals-management-dashboard.css">
</head>
<body>

<div class="dashboard">

    <!-- HEADER -->
    <div class="header">
        <h2 style="text-align:center;width:100%;">MANAGE ENCLOSURES</h2>
    </div>

    <!-- ENCLOSURE CARDS -->
    <div class="animal-grid cards-container">

    <?php while($a = $animals->fetch_assoc()): 
        $occupied = $a['total_count'] - $a['empty_enclosures'];
    ?>

        <div class="animal-card">
            <img src="../images/animals/<?= $a['image'] ?>" alt="<?= $a['name'] ?>">

            <h2><?= strtoupper($a['name']) ?> ENCLOSURE</h2>

            <p style="font-size:14px;margin-top:6px;">
                Total Animals: <?= $a['total_count'] ?>
            </p>

            <p style="font-size:14px;">
                Occupied Enclosures: <?= $occupied ?>
            </p>

            <p style="font-size:14px;">
                Empty Enclosures: <?= $a['empty_enclosures'] ?>
            </p>
        </div>

    <?php endwhile; ?>

    </div>

    <!-- BACK BUTTON -->
    <div style="text-align:center;margin-top:20px;">
        <button onclick="location.href='animals-management-dashboard.php'"
        style="padding:10px 22px;background:transparent;border:1px solid #66ffff;color:white;border-radius:10px;cursor:pointer;">
            ← Back to Animals Dashboard
        </button>
    </div>

</div>

</body>
</html>
