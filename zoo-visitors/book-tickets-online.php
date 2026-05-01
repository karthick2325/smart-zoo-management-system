<?php
session_start();
require_once("../config/db.php");

/* ================= SESSION CHECK ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "VISITOR") {
    header("Location: ../login.php");
    exit();
}

$visitorId   = $_SESSION['user_id'];
$visitorName = $_SESSION['name'];

/* ================= TOTAL TICKETS ================= */
$totalTickets = 0;
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM ticket_bookings WHERE visitor_id = ?");
$stmt->bind_param("i", $visitorId);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $totalTickets = $row['total'];
}
$stmt->close();

/* ================= UPCOMING VISITS ================= */
$upcomingVisits = 0;
$stmt = $conn->prepare("SELECT COUNT(*) AS upcoming FROM ticket_bookings WHERE visitor_id = ? AND visit_date > CURDATE()");
$stmt->bind_param("i", $visitorId);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $upcomingVisits = $row['upcoming'];
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Tickets Online</title>
<link rel="stylesheet" href="../css/book-tickets-online.css">
</head>
<body>

<div class="dashboard">

    <!-- HEADER -->
    <div class="header">
        <div class="user">
            <img src="../images/icons/visitor.png">
            <div>
               <h3>Welcome, <?php echo htmlspecialchars($visitorName); ?></h3>
            </div>
        </div>
        <h2>BOOK TICKETS ONLINE</h2>
    </div>

    <!-- STATUS -->
    <div class="status-row">
        <div class="status-box">
            <img src="../images/icons/tickets.png">
            <div>
                <p>Tickets Booked</p>
                <h1><?php echo $totalTickets; ?></h1>
            </div>
        </div>

        <div class="status-box">
            <img src="../images/icons/calendar.png">
            <div>
                <p>Upcoming Visits</p>
                <h1><?php echo $upcomingVisits; ?></h1>
            </div>
        </div>

        <div class="status-box">
            <img src="../images/icons/membership.png">
            <div>
                <p>Membership Active</p>
                <h1 class="ok">✔</h1>
            </div>
        </div>
    </div>

    <!-- MAIN -->
   <form action="confirm-booking.php" method="POST">

<div class="main-grid">

    <!-- LEFT -->
    <div class="panel">
        <h3>Check and Ticketing</h3>

        <div class="ticket-grid">

            <div class="calendar-box">
                <p>Select Visit Date</p>
                <input type="date" name="visit_date" required>
            </div>

            <div class="count-box">
                <div class="count-row">
                    <span>Adults</span>
                    <input type="number" name="adults" id="adults" min="0" value="0">
                </div>
                <div class="count-row">
                    <span>Children</span>
                    <input type="number" name="children" id="children" min="0" value="0">
                </div>
                <div class="count-row">
                    <span>Seniors</span>
                    <input type="number" name="seniors" id="seniors" min="0" value="0">
                </div>
                <div class="total">
                 Total Cost : <b id="totalCost">₹0.00</b>
                </div>
            </div>
        </div>

        <div class="proceed-wrap">
            <button type="submit" class="proceed-btn">
                PROCEED
            </button>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="panel">
        <h3>Tier Options</h3>

        <div class="tiers">

            <label class="tier">
                <input type="radio" name="tier" value="standard" class="tier-radio" checked>
                <img src="../images/tickets/standard.png">
                <div>
                    <h4>Standard Admission</h4>
                    <p>Access to all zoo areas</p>
                    <span>₹500</span>
                </div>
            </label>

            <label class="tier">
                <input type="radio" name="tier" value="vip" class="tier-radio">
                <img src="../images/tickets/vip.png">
                <div>
                    <h4>VIP Experience</h4>
                    <p>Includes guided tour</p>
                    <span>₹1000</span>
                </div>
            </label>

        </div>
    </div>

</div>
</form>


    <!-- BOTTOM BAR -->
    <div class="bottom-bar">
        <div class="nav-item" onclick="location.href='../zoo-visitor-dashboard.php'">
            <img src="../images/icons/home.png">
            <p>HOME</p>
        </div>
         <div class="nav-item active" onclick="location.href='book-tickets-online.php'">
            <img src="../images/icons/tickets.png">
            <p>TICKETS</p>
        </div>
        <div class="nav-item" onclick="location.href='visitor-account.php'">
            <img src="../images/icons/account.png">
            <p>ACCOUNT</p>
        </div>
    </div>

</div>

<script src="../js/book-tickets.js"></script>
</body>
</html>
