<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

$message = "";

/* FETCH AREAS */
$areas = $conn->query("SELECT id, area_name FROM zoo_areas ORDER BY area_name");

/* HANDLE FORM */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $area_id  = (int)($_POST['area_id'] ?? 0);
    $cage_no  = trim($_POST['cage_no'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 0);
    $status   = $_POST['status'] ?? 'AVAILABLE';

    if ($area_id === 0 || $cage_no === '' || $capacity <= 0) {
        $message = "All fields are required.";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO zoo_cages (area_id, cage_number, capacity, status)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("isis", $area_id, $cage_no, $capacity, $status);

        if ($stmt->execute()) {
            header("Location: zoo-area-cage-dashboard.php");
            exit();
        } else {
            $message = "Failed to add cage.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Cage</title>
<link rel="stylesheet" href="../css/add-cage.css">
</head>
<body>

<div class="container">
<h2>Add Cage</h2>

<?php if ($message): ?>
<p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post">

<label>Zoo Area</label>
<select name="area_id" required>
    <option value="">-- Select Area --</option>
    <?php while($a = $areas->fetch_assoc()): ?>
        <option value="<?= $a['id'] ?>">
            <?= htmlspecialchars($a['area_name']) ?>
        </option>
    <?php endwhile; ?>
</select>

<label>Cage Number</label>
<input type="text" name="cage_no" placeholder="CAGE-01" required>

<label>Animal Capacity</label>
<input type="number" name="capacity" min="1" required>

<label>Status</label>
<select name="status">
    <option value="AVAILABLE">Available</option>
    <option value="OCCUPIED">Occupied</option>
    <option value="MAINTENANCE">Maintenance</option>
</select>

<button type="submit">Add Cage</button>

<button type="button" class="back"
onclick="location.href='zoo-area-cage-dashboard.php'">
← Back
</button>

</form>
</div>

</body>
</html>
