<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.php");
    exit();
}

require_once("../config/db.php");
require_once(__DIR__ . "/../php/send_whatsapp.php");

/* ================= GET PARAMETERS ================= */
$animal = $_GET['animal'] ?? '';
$issue  = $_GET['issue'] ?? '';

if(empty($animal) || empty($issue)){
    header("Location: animal-medical-reports.php");
    exit();
}

$msg   = "";
$error = "";

/* ================= FETCH VETS ================= */
$vets = $conn->query("SELECT id,name FROM veterinary_doctors");

/* ================= ASSIGN VET ================= */
if(isset($_POST['assign_vet'])){

    $animal = trim($_POST['animal']);
    $issue  = trim($_POST['issue']);
    $vetId  = intval($_POST['vet_id']);

    if($vetId <= 0){
        $error = "Please select a valid doctor.";
    } else {

        $stmt = $conn->prepare("SELECT id,name,phone FROM veterinary_doctors WHERE id=?");
        $stmt->bind_param("i",$vetId);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){

            $vetRow   = $result->fetch_assoc();
            $vetName  = $vetRow['name'];
            $vetPhone = preg_replace('/[^0-9]/', '', $vetRow['phone']);

            /* ===== Duplicate Check ===== */
            $check = $conn->prepare("
                SELECT id FROM vet_tasks 
                WHERE vet_id=? AND animal_name=? AND issue=? AND status='PENDING'
            ");
            $check->bind_param("iss",$vetId,$animal,$issue);
            $check->execute();
            $checkResult = $check->get_result();

            if($checkResult->num_rows > 0){

                $error = "This task is already assigned and pending.";

            } else {

                /* ===== Insert Task ===== */
                $insert = $conn->prepare("
                    INSERT INTO vet_tasks
                    (vet_id,animal_name,issue,assigned_date,status)
                    VALUES (?,?,?,CURDATE(),'PENDING')
                ");
                $insert->bind_param("iss",$vetId,$animal,$issue);

                if($insert->execute()){

                    $message = "🚨 Emergency Alert!\n\nAnimal: $animal\nIssue: $issue\n\nPlease check immediately.";

                    // ✅ FIXED HERE
                    sendWhatsAppMessage($vetPhone,$message,"VET_DOCTOR");

                    $msg = "Doctor $vetName assigned successfully and alert sent!";
                } else {
                    $error = "Failed to assign task.";
                }

                $insert->close();
            }

            $check->close();
        } else {
            $error = "Doctor not found.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Assign Veterinary Doctor</title>
<link rel="stylesheet" href="../css/call-vet.css">
</head>
<body>

<div class="dashboard">

<h2>Assign Veterinary Doctor</h2>

<?php if(!empty($msg)){ ?>
<p style="color:limegreen;font-weight:bold;">
    <?= htmlspecialchars($msg); ?>
</p>
<?php } ?>

<?php if(!empty($error)){ ?>
<p style="color:red;font-weight:bold;">
    <?= htmlspecialchars($error); ?>
</p>
<?php } ?>

<form method="post">

    <p><strong>Animal:</strong> <?= htmlspecialchars($animal); ?></p>
    <p><strong>Issue:</strong> <?= htmlspecialchars($issue); ?></p>

    <input type="hidden" name="animal" value="<?= htmlspecialchars($animal); ?>">
    <input type="hidden" name="issue" value="<?= htmlspecialchars($issue); ?>">

    <label>Select Veterinary Doctor</label>
    <select name="vet_id" required>
        <option value="">Select Doctor</option>
        <?php while($v = $vets->fetch_assoc()){ ?>
            <option value="<?= $v['id']; ?>">
                <?= htmlspecialchars($v['name']); ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <button type="submit" name="assign_vet">
        ASSIGN & SEND ALERT
    </button>

</form>

<br>
<a href="animal-medical-reports.php">← Back</a>

</div>

</body>
</html>
