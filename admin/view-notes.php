<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

/* READ NOTES + ANIMAL IMAGE */
$notes = $conn->query("
    SELECT 
        animal_notes.note,
        animal_notes.created_at,
        animals.name,
        animals.image
    FROM animal_notes
    JOIN animals ON animal_notes.animal_name = animals.name
    ORDER BY animal_notes.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Animal Notes</title>
<link rel="stylesheet" href="../css/animals-management-dashboard.css">
</head>
<body>

<div class="dashboard">

    <!-- HEADER -->
    <div class="header">
        <h2 style="text-align:center;width:100%;">ANIMAL NOTES</h2>
    </div>

    <!-- NOTES WITH IMAGE -->
    <div class="animal-grid cards-container">

    <?php while($n = $notes->fetch_assoc()): ?>
        <div class="animal-card">

            <img src="../images/animals/<?= $n['image'] ?>" 
                 alt="<?= $n['name'] ?>">

            <h2><?= strtoupper($n['name']) ?></h2>

            <p style="font-size:14px;margin-top:6px;">
                <?= $n['note'] ?>
            </p>

            <p style="font-size:12px;color:#9ff;margin-top:8px;">
                <?= date("d M Y, h:i A", strtotime($n['created_at'])) ?>
            </p>

        </div>
    <?php endwhile; ?>

    </div>

    <!-- BACK BUTTON -->
    <div style="text-align:center;margin-top:20px;">
        <button onclick="location.href='animals-management-dashboard.php'"
        style="padding:10px 22px;background:transparent;border:1px solid #66ffff;
        color:white;border-radius:10px;cursor:pointer;">
            ← Back to Dashboard
        </button>
    </div>

</div>

</body>
</html>
