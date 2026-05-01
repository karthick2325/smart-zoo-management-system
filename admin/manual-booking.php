<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

// Fetch visitors
$users = $conn->query("SELECT id, name FROM users ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $visitor_id = $_POST['visitor_id'];
    $visit_date = $_POST['visit_date'];
    $adults     = $_POST['adults'];
    $children   = $_POST['children'];
    $seniors    = $_POST['seniors'];
    $tier       = $_POST['tier'];
    $total      = $_POST['total_amount'];

    $stmt = $conn->prepare("
        INSERT INTO ticket_bookings 
        (visitor_id, visit_date, adults, children, seniors, tier, total_amount, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->bind_param(
        "isiiisd",
        $visitor_id,
        $visit_date,
        $adults,
        $children,
        $seniors,
        $tier,
        $total
    );

    $stmt->execute();

    // ✅ Get booking ID
    $bookingId = $conn->insert_id;

    // ✅ Redirect to ticket generation page
    header("Location: generate-manual-ticket.php?booking_id=" . $bookingId);
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manual Ticket Booking</title>
<link rel="stylesheet" href="../css/manual-booking.css">
</head>
<body>

<div class="booking-container">

<h2>Manual Ticket Booking</h2>

<form method="post">

    <label>Visitor Name</label>
    <select name="visitor_id" required>
        <option value="">Select Visitor</option>
        <?php while($u = $users->fetch_assoc()): ?>
            <option value="<?= $u['id']; ?>">
                <?= htmlspecialchars($u['name']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Visit Date</label>
    <input type="date" name="visit_date" required>

    <div class="row">
        <div>
            <label>Adults</label>
            <input type="number" name="adults" value="0" min="0" onchange="calculateTotal()">
        </div>

        <div>
            <label>Children</label>
            <input type="number" name="children" value="0" min="0" onchange="calculateTotal()">
        </div>

        <div>
            <label>Seniors</label>
            <input type="number" name="seniors" value="0" min="0" onchange="calculateTotal()">
        </div>
    </div>

    <label>Ticket Tier</label>
    <select name="tier" onchange="calculateTotal()">
        <option value="standard">Standard</option>
        <option value="vip">VIP</option>
    </select>

    <label>Total Amount (₹)</label>
    <input type="text" name="total_amount" id="total" readonly>

    <button type="submit">Confirm Booking</button>

<button type="button" class="back-btn"
        onclick="location.href='ticket-booking-management-dashboard.php'">
    ← Back to Dashboard
</button>


</form>

</div>

<script>
function calculateTotal() {

    let adults   = parseInt(document.querySelector("[name='adults']").value) || 0;
    let children = parseInt(document.querySelector("[name='children']").value) || 0;
    let seniors  = parseInt(document.querySelector("[name='seniors']").value) || 0;
    let tier     = document.querySelector("[name='tier']").value;

    let adultPrice   = tier === "vip" ? 500 : 250;
    let childPrice   = tier === "vip" ? 300 : 150;
    let seniorPrice  = tier === "vip" ? 400 : 200;

    let total = (adults * adultPrice) +
                (children * childPrice) +
                (seniors * seniorPrice);

    document.getElementById("total").value = total.toFixed(2);
}
</script>

</body>
</html>
