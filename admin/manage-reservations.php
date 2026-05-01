<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

$reservations = $conn->query("
    SELECT 
        t.id,
        u.name AS visitor_name,
        t.visit_date,
        t.adults,
        t.children,
        t.seniors,
        t.tier,
        t.total_amount,
        t.created_at
    FROM ticket_bookings t
    JOIN users u ON t.visitor_id = u.id
    ORDER BY t.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Reservations</title>
<link rel="stylesheet" href="../css/manage-reservations.css">
</head>
<body>

<div class="page">

<h2>Manage Reservations</h2>

<table>
    <thead>
        <tr>
            <th>Ticket No</th>
            <th>Visitor</th>
            <th>Visit Date</th>
            <th>Total Tickets</th>
            <th>Tier</th>
            <th>Amount</th>
            <th>Booked On</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>

    <?php if ($reservations->num_rows == 0): ?>
        <tr><td colspan="8">No reservations found</td></tr>
    <?php endif; ?>

    <?php while($r = $reservations->fetch_assoc()): ?>
        <tr>
            <td>#<?= $r['id']; ?></td>
            <td><?= htmlspecialchars($r['visitor_name']); ?></td>
            <td><?= date("d M Y", strtotime($r['visit_date'])); ?></td>
            <td><?= $r['adults'] + $r['children'] + $r['seniors']; ?></td>
            <td><?= strtoupper($r['tier']); ?></td>
            <td>₹<?= number_format($r['total_amount'], 2); ?></td>
            <td><?= date("d M Y", strtotime($r['created_at'])); ?></td>
            <td>
                <a class="btn"
                   href="generate-manual-ticket.php?booking_id=<?= $r['id']; ?>">
                   View / Print
                </a>
            </td>
        </tr>
    <?php endwhile; ?>

    </tbody>
</table>

<div class="back">
    <button onclick="location.href='ticket-booking-management-dashboard.php'">
        ← Back to Dashboard
    </button>
</div>

</div>

</body>
</html>
