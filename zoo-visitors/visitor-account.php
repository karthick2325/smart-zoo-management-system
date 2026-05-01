<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "VISITOR") {
    header("Location: ../login.php");
    exit();
}

$visitorId   = $_SESSION['user_id'];
$visitorName = $_SESSION['name'];
$visitorEmail = $_SESSION['visitor_email'];


/* Fetch visitor ticket history */
$stmt = $conn->prepare("
    SELECT id, visit_date, adults, children, seniors, tier, total_amount
    FROM ticket_bookings
    WHERE visitor_id = ?
    ORDER BY id DESC
");
$stmt->bind_param("i", $visitorId);
$stmt->execute();
$tickets = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Visitor Account</title>
<link rel="stylesheet" href="../css/visitor-account.css">
</head>
<body>

<div class="dashboard">

    <!-- HEADER -->
    <div class="header">
        <div class="user">
            <img src="../images/icons/user.png">
            <div>
                <h3><?php echo htmlspecialchars($visitorName); ?></h3>
                <span>VISITOR</span>
            </div>
        </div>
        <h2>MY ACCOUNT</h2>
    </div>

    <!-- PROFILE DETAILS -->
    <div class="profile-card">
        <h3>Visitor Details</h3>
        <p><b>Name:</b> <?php echo htmlspecialchars($visitorName); ?></p>
        <p><b>Email:</b> <?php echo htmlspecialchars($visitorEmail); ?></p>
        <p><b>Total Tickets Booked:</b> <?php echo $tickets->num_rows; ?></p>
    </div>

    <!-- TICKET HISTORY -->
    <div class="ticket-history">
        <h3>My Ticket History</h3>

        <?php if ($tickets->num_rows > 0): ?>
            <?php while ($row = $tickets->fetch_assoc()): ?>
                <div class="ticket-row">
                    <div>
                        <h4><?php echo date("d M Y", strtotime($row['visit_date'])); ?></h4>
                        <p>
                            Adults: <?php echo $row['adults']; ?> |
                            Children: <?php echo $row['children']; ?> |
                            Seniors: <?php echo $row['seniors']; ?>
                        </p>
                        <p>Tier: <?php echo strtoupper($row['tier']); ?></p>
                    </div>
                    <div class="amount">
                        ₹<?php echo number_format($row['total_amount'], 2); ?>
                    </div>
                    <button onclick="location.href='ticket.php?id=<?php echo $row['id']; ?>'">
                        VIEW
                    </button>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-data">No tickets booked yet.</p>
        <?php endif; ?>
    </div>

    <!-- BOTTOM BAR -->
    <div class="bottom-bar">
        <div class="nav-item" onclick="location.href='../zoo-visitor-dashboard.php'">
            <img src="../images/icons/home.png">
            <p>HOME</p>
        </div>
        <div class="nav-item" onclick="location.href='../zoo-visitors/book-tickets-online.php'">
            <img src="../images/icons/tickets.png">
            <p>TICKETS</p>
        </div>
        <div class="nav-item active" onclick="location.href='../zoo-visitors/visitor-account.php'">
            <img src="../images/icons/account.png">
            <p>ACCOUNT</p>
        </div>
    </div>

</div>

</body>
</html>
