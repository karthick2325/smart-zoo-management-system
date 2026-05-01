<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== "VISITOR"){
    header("Location: ../login.php");
    exit();
}

$visitorId = $_SESSION['user_id'];

/* FETCH LAST 3 TICKETS OF LOGGED-IN VISITOR */
$stmt = $conn->prepare("
    SELECT id, visit_date, adults, children, seniors, tier, total_amount
    FROM ticket_bookings
    WHERE visitor_id = ?
    ORDER BY id DESC
    LIMIT 3
");
$stmt->bind_param("i", $visitorId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zoo Visitor Dashboard</title>
<link rel="stylesheet" href="css/zoo-visitor-dashboard.css">
</head>
<body>

<div class="dashboard">

    <!-- HEADER -->
    <div class="header">
        <div class="user">
            <img src="images/icons/user.png">
            <div>
                <h3>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h3>
                <span><?php echo strtoupper($_SESSION['role']); ?></span>
            </div>
        </div>
        <h2>ZOO VISITOR DASHBOARD</h2>
    </div>

    <!-- TOP OPTIONS -->
    <div class="top-options">

        <div class="option-box">
            <img src="images/icons/ticket.png">
            <h4>BUY TICKETS ONLINE</h4>
            <p>Secure your tickets now</p>
            <button onclick="location.href='zoo-visitors/book-tickets-online.php'">BOOK NOW</button>
        </div>

        <div class="option-box">
            <img src="images/icons/map.png">
            <h4>ZOO MAP</h4>
            <p>Interactive zoo map</p>
            <button onclick="location.href='zoo-map.html'">VIEW MAP</button>
        </div>

        <div class="option-box">
            <img src="images/icons/animal.png">
            <h4>ANIMAL INFO & GALLERY</h4>
            <p>Explore animals</p>
            <button onclick="location.href='zoo-visitors/zoo_animals.php'">BROWSE INFO</button>
        </div>

        <div class="option-box">
            <img src="images/icons/help.png">
            <h4>HELP & CONTACT</h4>
            <p>Get assistance anytime</p>
            <button onclick="location.href='contact-support.html'">CONTACT US</button>
        </div>

    </div>

    <!-- TICKET HISTORY -->
    <div class="ticket-history">
        <h3>TICKET HISTORY (Last 3)</h3>

        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="ticket-row">
                    <div>
                        <h4><?php echo date("d M Y", strtotime($row['visit_date'])); ?></h4>
                        <p>
                            Adults: <?php echo $row['adults']; ?>,
                            Children: <?php echo $row['children']; ?>,
                            Seniors: <?php echo $row['seniors']; ?>
                        </p>
                        <p>Tier: <?php echo strtoupper($row['tier']); ?></p>
                    </div>
                    <div>Total: ₹<?php echo number_format($row['total_amount'], 2); ?></div>
                    <button onclick="location.href='zoo-visitors/ticket.php?id=<?php echo $row['id']; ?>'">
                        VIEW TICKET
                    </button>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="padding:10px;">No ticket history found.</p>
        <?php endif; ?>
    </div>

    <!-- BOTTOM BAR -->
    <div class="bottom-bar">
        <div onclick="location.href='zoo-visitors/book-tickets-online.php'">
            <img src="images/icons/ticket.png">
            <p>BOOK TICKET</p>
        </div>

        <div onclick="location.href='zoo-visitors/zoo_animals.php'">
            <img src="images/icons/animal.png">
            <p>ANIMALS</p>
        </div>

        <div onclick="location.href='zoo-map.html'">
            <img src="images/icons/map.png">
            <p>ZOO MAP</p>
        </div>

        <div onclick="location.href='login.php'">
            <img src="images/icons/logout.png">
            <p>LOGOUT</p>
        </div>
    </div>

</div>

</body>
</html>