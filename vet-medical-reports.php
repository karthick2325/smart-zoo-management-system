<?php
session_start();
require_once("config/db.php");

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'VET_DOCTOR') {
    header("Location: login.php");
    exit();
}

$vetId = $_SESSION['user_id'];
$msg   = "";

/* ================= UPDATE STATUS ================= */
if (isset($_POST['update_case'])) {

    $id     = intval($_POST['case_id']);
    $status = $_POST['status'];
    $note   = mysqli_real_escape_string($conn, $_POST['note']);

    $stmt = $conn->prepare("
        UPDATE animal_medical_updates amu
        INNER JOIN vet_tasks vt
            ON amu.animal_name = vt.animal_name
            AND amu.issue = vt.issue
        SET 
            amu.status = ?,
            amu.update_text = ?,
            amu.updated_by = ?,
            amu.updated_at = NOW(),
            vt.status = ?
        WHERE amu.id = ?
          AND vt.vet_id = ?
    ");
    $stmt->bind_param(
        "ssisii",
        $status,
        $note,
        $vetId,
        $status,
        $id,
        $vetId
    );

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $msg = "Case updated successfully!";
    } else {
        $msg = "You are not authorized to update this case.";
    }

    $stmt->close();
}

/* ================= FETCH ONLY LATEST RECORD PER CASE ================= */
$cases = $conn->prepare("
    SELECT 
        amu.id,
        amu.animal_name,
        amu.issue,
        amu.status,
        amu.update_text
    FROM animal_medical_updates amu
    INNER JOIN vet_tasks vt
        ON amu.animal_name = vt.animal_name
        AND amu.issue = vt.issue
    WHERE vt.vet_id = ?
      AND amu.id = (
            SELECT MAX(id)
            FROM animal_medical_updates
            WHERE animal_name = amu.animal_name
              AND issue = amu.issue
        )
    ORDER BY amu.updated_at DESC
");

$cases->bind_param("i", $vetId);
$cases->execute();
$result = $cases->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Vet Medical Reports</title>
<link rel="stylesheet" href="css/vet-medical-reports.css">
</head>
<body>

<div class="dashboard">

<h2>🩺 Assigned Medical Cases</h2>

<?php if ($msg != "") { ?>
    <p class="success"><?= htmlspecialchars($msg); ?></p>
<?php } ?>

<table>
<tr>
    <th>Animal</th>
    <th>Issue</th>
    <th>Status</th>
    <th>Last Update</th>
    <th>Action</th>
</tr>

<?php if ($result->num_rows > 0) { ?>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= htmlspecialchars($row['animal_name']); ?></td>
        <td><?= htmlspecialchars($row['issue']); ?></td>
        <td class="<?= strtolower($row['status']); ?>">
            <?= htmlspecialchars($row['status']); ?>
        </td>
        <td><?= htmlspecialchars($row['update_text']); ?></td>
        <td>
            <form method="POST">
                <input type="hidden" name="case_id" value="<?= $row['id']; ?>">

                <select name="status" required>
                    <option value="CRITICAL" <?= $row['status']=="CRITICAL"?"selected":""; ?>>CRITICAL</option>
                    <option value="MODERATE" <?= $row['status']=="MODERATE"?"selected":""; ?>>MODERATE</option>
                    <option value="RECOVERED" <?= $row['status']=="RECOVERED"?"selected":""; ?>>RECOVERED</option>
                </select>

                <input type="text"
                       name="note"
                       placeholder="Treatment note"
                       required>

                <button type="submit" name="update_case">
                    UPDATE
                </button>
            </form>
        </td>
    </tr>
    <?php } ?>
<?php } else { ?>
    <tr>
        <td colspan="5">No medical cases assigned to you.</td>
    </tr>
<?php } ?>

</table>

<a href="vet-dashboard.php" class="back">⬅ Back</a>

</div>

</body>
</html>