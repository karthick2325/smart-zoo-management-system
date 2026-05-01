<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

$animals = $conn->query("SELECT name FROM animals");

if(isset($_POST['save'])){
    $animal = $_POST['animal'];
    $note   = $_POST['note'];

    $conn->query("INSERT INTO animal_notes (animal_name, note)
                  VALUES ('$animal','$note')");

    header("Location: view-notes.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Note</title>
<link rel="stylesheet" href="../css/add-animal.css">
</head>
<body>

<div class="add-animal-container">

    <h2>Add Animal Note</h2>

    <form method="post">

        <label>Select Animal</label>
        <select name="animal" required>
            <?php while($a = $animals->fetch_assoc()): ?>
                <option value="<?= $a['name'] ?>"><?= $a['name'] ?></option>
            <?php endwhile; ?>
        </select>

        <label>Note</label>
        <textarea name="note" rows="5"
        style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);
        color:#fff;border-radius:8px;padding:10px;" required></textarea>

        <button name="save">SAVE NOTE</button>
    </form>

    <div class="back-link">
        <a href="animals-management-dashboard.php">← Back to Dashboard</a>
    </div>

</div>

</body>
</html>
