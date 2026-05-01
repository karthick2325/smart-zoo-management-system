<?php
session_start();
require_once("../config/db.php");

/* ================= LOGIN PROTECTION ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "VET_DOCTOR") {
    header("Location: ../login.php");
    exit();
}

$vetId   = $_SESSION['user_id'];
$vetName = $_SESSION['name'];

/* ================= FETCH ALL MESSAGES ORDERED ================= */

$stmt = $conn->prepare("
    SELECT 
        vt.animal_name,
        vt.issue,
        vt.assigned_date,
        amu.status,
        amu.update_text
    FROM vet_tasks vt
    LEFT JOIN animal_medical_updates amu
        ON vt.animal_name = amu.animal_name
        AND vt.issue = amu.issue
    WHERE vt.vet_id = ?
    ORDER BY vt.assigned_date DESC
");

$stmt->bind_param("i", $vetId);
$stmt->execute();
$result = $stmt->get_result();

/* ================= FILTER: KEEP ONLY LATEST PER ANIMAL ================= */

$messages = [];
$seenAnimals = [];

while ($row = $result->fetch_assoc()) {

    $animal = $row['animal_name'];

    if (!in_array($animal, $seenAnimals)) {
        $messages[] = $row;
        $seenAnimals[] = $animal;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Messages Inbox</title>

<link rel="stylesheet" href="../css/vet-messages.css">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- ================= HEADER ================= -->
<div class="header">
    <div class="header-left">
        <i class="fa-solid fa-envelope"></i>
        <div>
            <h2>Messages Inbox</h2>
            <p><?= htmlspecialchars($vetName); ?></p>
        </div>
    </div>

    <div class="header-right">
        <button onclick="window.location.href='../vet-dashboard.php'">
            ⬅ Back to Dashboard
        </button>
    </div>
</div>

<!-- ================= INBOX ================= -->
<div class="inbox-container">

    <!-- MESSAGE LIST -->
    <div class="message-list">
        <h3>Inbox</h3>

        <?php if (count($messages) > 0): ?>
            <?php foreach ($messages as $index => $msg): 
                $isUnread = ($msg['status'] === 'CRITICAL') ? 'unread' : '';
                $time = date("d M, h:i A", strtotime($msg['assigned_date']));
            ?>
                <div class="message-item <?= $isUnread; ?>"
                     onclick="showMessage(<?= $index ?>)">
                    <h4>Zoo Keeper</h4>
                    <p>
                        <?= htmlspecialchars($msg['issue']); ?>
                        (<?= htmlspecialchars($msg['animal_name']); ?>)
                    </p>
                    <span><?= $time; ?></span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="opacity:0.7;">No messages available.</p>
        <?php endif; ?>
    </div>

    <!-- MESSAGE VIEW -->
    <div class="message-view">
        <h3>Message Details</h3>

        <div class="message-content" id="messageContent">
            <p style="opacity:0.7;">
                Select a message from the inbox to view full details.
            </p>
        </div>
    </div>

</div>

<!-- ================= JS ================= -->
<script>

const messages = <?= json_encode($messages); ?>;

function showMessage(index) {

    const msg = messages[index];

    const content = `
        <h4>From: Zoo Keeper</h4>
        <p><strong>Animal:</strong> ${msg.animal_name}</p>
        <p><strong>Issue:</strong> ${msg.issue}</p>
        <p><strong>Status:</strong> ${msg.status ?? 'Pending'}</p>
        <p><strong>Date:</strong> ${msg.assigned_date}</p>
        <p><strong>Update:</strong> ${msg.update_text ?? 'No additional notes.'}</p>
    `;

    document.getElementById("messageContent").innerHTML = content;
}

/* Show first message automatically */
<?php if (count($messages) > 0): ?>
showMessage(0);
<?php endif; ?>

</script>

</body>
</html>