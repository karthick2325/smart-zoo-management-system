<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "VISITOR") {
    header("Location: ../login.php");
    exit();
}

$visitorId = $_SESSION['user_id'];
$visitorName = $_SESSION['name'];

/* ------------------------------
   CASE 1: OPEN FROM HISTORY (id)
--------------------------------*/
if (isset($_GET['id'])) {

    $ticketId  = intval($_GET['id']);
    $visitorId = $_SESSION['user_id'];

    $stmt = $conn->prepare("
        SELECT visit_date, adults, children, seniors, tier, total_amount
        FROM ticket_bookings
        WHERE id = ? AND visitor_id = ?
    ");
    $stmt->bind_param("ii", $ticketId, $visitorId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "Invalid Ticket";
        exit();
    }

    $row = $result->fetch_assoc();

    $date   = $row['visit_date'];
    $adult  = $row['adults'];
    $child  = $row['children'];
    $senior = $row['seniors'];
    $tier   = strtoupper($row['tier']);
    $total  = $row['total_amount'];

}
/* ------------------------------
   CASE 2: OPEN JUST AFTER BOOKING
--------------------------------*/
else {

    $date   = $_GET['date']   ?? "";
    $adult  = $_GET['adult']  ?? 0;
    $child  = $_GET['child']  ?? 0;
    $senior = $_GET['senior'] ?? 0;
    $tier   = strtoupper($_GET['tier'] ?? "");
    $total  = $_GET['total']  ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Zoo Ticket</title>
<link rel="stylesheet" href="../css/ticket.css">
</head>
<body>
<div class="ticket-bottom-bar">
    <img src="../images/icons/home.png"
         class="home-icon"
         title="Back to Dashboard"
         onclick="window.location.href='../zoo-visitor-dashboard.php'">

    <button class="download-btn" onclick="downloadTicket()">⬇ Download Ticket</button>
</div>




<div id="ticket-container">
    <img src="../images/ticket-template.png" id="ticket-bg">

    <div class="text name"><?php echo htmlspecialchars($visitorName); ?></div>
    <div class="text date"><?php echo htmlspecialchars($date); ?></div>

    <div class="text adult">Adults: <?php echo $adult; ?></div>
    <div class="text child">Children: <?php echo $child; ?></div>
    <div class="text senior">Seniors: <?php echo $senior; ?></div>

    <div class="text tier">Tier: <?php echo $tier; ?></div>
    <div class="text total">₹ <?php echo number_format($total, 2); ?></div>
</div>


<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script src="../js/ticket.js"></script>

</body>
</html>
