<?php
session_start();
require_once("../config/db.php");

// Admin safety
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

if (!isset($_GET['booking_id'])) {
    die("Invalid Ticket Request");
}

$bookingId = intval($_GET['booking_id']);

/* --------------------------------
   FETCH BOOKING + VISITOR DETAILS
--------------------------------- */
$stmt = $conn->prepare("
    SELECT 
        t.id,
        t.visit_date,
        t.adults,
        t.children,
        t.seniors,
        t.tier,
        t.total_amount,
        t.created_at,
        u.name AS visitor_name
    FROM ticket_bookings t
    JOIN users u ON t.visitor_id = u.id
    WHERE t.id = ?
");

$stmt->bind_param("i", $bookingId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Ticket not found");
}

$ticket = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zoo Entry Ticket</title>
<link rel="stylesheet" href="../css/ticket-print.css">
</head>
<body>

<div class="ticket">

    <h2>SMART ZOO – ENTRY TICKET</h2>

    <div class="row"><span>Visitor Name</span><b><?= htmlspecialchars($ticket['visitor_name']); ?></b></div>
    <div class="row"><span>Visit Date</span><b><?= date("d M Y", strtotime($ticket['visit_date'])); ?></b></div>
    <div class="row"><span>Tier</span><b><?= strtoupper($ticket['tier']); ?></b></div>

    <hr>

    <div class="row"><span>Adults</span><b><?= $ticket['adults']; ?></b></div>
    <div class="row"><span>Children</span><b><?= $ticket['children']; ?></b></div>
    <div class="row"><span>Seniors</span><b><?= $ticket['seniors']; ?></b></div>

    <hr>

    <div class="row total">
        <span>Total Amount</span>
        <b>₹<?= number_format($ticket['total_amount'], 2); ?></b>
    </div>

    <div class="meta">
        Ticket No: #<?= $ticket['id']; ?><br>
        Booked On: <?= date("d M Y h:i A", strtotime($ticket['created_at'])); ?>
    </div>

    <button onclick="window.print()">Download / Print Ticket</button>

<button class="back-btn" onclick="location.href='ticket-booking-management-dashboard.php'">
    ← Back to Dashboard
</button>


</div>

</body>
</html>
