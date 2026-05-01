<?php
session_start();
include("../config/db.php");

/* ================= CHECK ANIMAL PARAM ================= */

if(!isset($_GET['animal']) || empty($_GET['animal'])){
    header("Location: animal-medical-reports.php");
    exit();
}

$animal = $_GET['animal'];

/* ================= SAVE UPDATE FIRST ================= */

if(isset($_POST['save_update'])){

    $animal  = $_POST['animal'];
    $issue   = trim($_POST['issue']);
    $status  = $_POST['new_status'];
    $msg     = $_POST['message'];

    // If issue is empty, fetch latest issue from database
    if(empty($issue)){
        $stmt = $conn->prepare("
            SELECT issue 
            FROM animal_medical_updates
            WHERE animal_name=?
            ORDER BY created_at DESC
            LIMIT 1
        ");
        $stmt->bind_param("s",$animal);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $issue = $row['issue'];
        }
    }

    $stmt = $conn->prepare("
        INSERT INTO animal_medical_updates
        (animal_name, issue, status, update_text)
        VALUES (?,?,?,?)
    ");
    $stmt->bind_param("ssss",$animal,$issue,$status,$msg);
    $stmt->execute();

    header("Location: animal-medical-report.php?animal=".urlencode($animal));
    exit();
}

/* ================= IMAGE MAP ================= */

$images = [
    "zebra"=>"zebra.png",
    "elephant"=>"elephant.png",
    "giraffe"=>"giraffe.png",
    "lion"=>"lion.png",
    "rhino"=>"rhino.png",
    "turtle"=>"turtle.png"
];

$key = strtolower(trim($animal));
$image = $images[$key] ?? "default.png";

/* ================= FETCH LATEST RECORD ================= */

$stmt = $conn->prepare("
    SELECT *
    FROM animal_medical_updates
    WHERE animal_name=?
    ORDER BY created_at DESC
    LIMIT 1
");
$stmt->bind_param("s",$animal);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    $latest = $result->fetch_assoc();
    $issue  = $latest['issue'];
    $status = $latest['status'];
}else{
    $issue  = "No issue recorded";
    $status = "No status";
}

/* ================= FETCH FULL HISTORY ================= */

$stmt = $conn->prepare("
    SELECT *
    FROM animal_medical_updates
    WHERE animal_name=?
    ORDER BY created_at DESC
");
$stmt->bind_param("s",$animal);
$stmt->execute();
$res = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($animal); ?> Medical Report</title>
<link rel="stylesheet" href="../css/animal-medical-report.css">
</head>
<body>

<div class="report-container glass">

<h2><?php echo strtoupper(htmlspecialchars($animal)); ?> MEDICAL REPORT</h2>

<!-- BACK BUTTON -->
<div style="margin-bottom:20px;">
    <a href="animal-medical-reports.php" 
       style="display:inline-block;
              padding:8px 16px;
              background:#444;
              color:white;
              text-decoration:none;
              border-radius:6px;
              font-size:14px;">
        ← Back to Reports
    </a>
</div>

<!-- ANIMAL INFO -->
<div class="animal-info">
    <img src="../images/animals/<?php echo $image; ?>">
    <div>
        <p><b>Current Issue:</b> <?php echo htmlspecialchars($issue); ?></p>
        <p><b>Current Status:</b> <?php echo htmlspecialchars($status); ?></p>
    </div>
</div>

<!-- MEDICAL HISTORY -->
<h3>Medical History</h3>
<ul class="timeline">
<?php while($row=$res->fetch_assoc()){ ?>
<li>
<?php echo date("d M Y h:i A",strtotime($row['created_at'])); ?> -
<b><?php echo htmlspecialchars($row['status']); ?></b> :
<?php echo htmlspecialchars($row['update_text']); ?>
</li>
<?php } ?>
</ul>

<!-- UPDATE FORM -->
<h3>Update Medical Status</h3>

<form method="post" class="update-form">

<input type="hidden" name="animal" value="<?php echo htmlspecialchars($animal); ?>">
<input type="hidden" name="issue" value="<?php echo htmlspecialchars($issue); ?>">

<select name="new_status" required>
    <option value="CRITICAL">CRITICAL</option>
    <option value="UNDER TREATMENT">UNDER TREATMENT</option>
    <option value="STABLE">STABLE</option>
    <option value="RECOVERED">RECOVERED</option>
</select>

<textarea name="message" placeholder="Enter treatment update..." required></textarea>

<button type="submit" name="save_update">SAVE UPDATE</button>

</form>

</div>

</body>
</html>
