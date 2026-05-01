<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.php");
    exit();
}

/* ============================
   FETCH TICKET COUNTS
============================ */

$countQuery = $conn->query("
    SELECT 
        SUM(adults)   AS total_adults,
        SUM(children) AS total_children,
        SUM(seniors)  AS total_seniors
    FROM ticket_bookings
");

$counts = $countQuery->fetch_assoc();

$totalAdults   = ($counts['total_adults'] ?? 0) + ($counts['total_seniors'] ?? 0);
$totalChildren = $counts['total_children'] ?? 0;

$totalVisitors   = $totalAdults + $totalChildren;
$enteredVisitors = $totalVisitors;   // same logic for now
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ticket Sales & Revenue Dashboard</title>
<link rel="stylesheet" href="../css/ticket-sales.css">
</head>
<body>

<div class="dashboard">

    <!-- HEADER -->
    <div class="header">
        <div class="user">
            <img src="../images/icons/admin.png">
            <div>
                <h3>Welcome, <?php echo $_SESSION['name']; ?></h3>
                <span><?php echo strtoupper($_SESSION['role']); ?></span>
            </div>
        </div>
        <h2>TICKET SALES & REVENUE DASHBOARD</h2>
    </div>

    <!-- STATUS -->
    <div class="status-row">

        <div class="status-box">
            <p>Total Visitors</p>
            <h1><?php echo $totalVisitors; ?></h1>
        </div>

        <div class="status-box green">
            <p>Entered</p>
            <h1><?php echo $enteredVisitors; ?></h1>
        </div>

        <div class="status-box yellow">
            <p>Adult</p>
            <h1><?php echo $totalAdults; ?></h1>
        </div>

        <div class="status-box blue">
            <p>Child</p>
            <h1><?php echo $totalChildren; ?></h1>
        </div>

    </div>

    <!-- CHART -->
    <div class="chart-container">
        <div class="chart-box">
            <h3>TICKET SALES OVER TIME</h3>
            <div class="chart">
                <img src="../images/icons/graph.png">
            </div>
        </div>

        <!-- RIGHT SUMMARY -->
        <div class="summary-box">
            <h3>DETAILED SALES REPORTS</h3>

            <?php
            $recent = $conn->query("
                SELECT tb.visit_date, u.name, tb.total_amount
                FROM ticket_bookings tb
                JOIN users u ON tb.visitor_id = u.id
                ORDER BY tb.id DESC
                LIMIT 4
            ");

            while($row = $recent->fetch_assoc()):
            ?>
                <div class="summary-row">
                    <span><?php echo date("d M", strtotime($row['visit_date'])); ?></span>
                    <span><?php echo $row['name']; ?></span>
                    <span>₹<?php echo number_format($row['total_amount'],2); ?></span>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-section">
        <h3>DETAILED SALES REPORTS</h3>

        <table>
            <thead>
                <tr>
                    <th>DATE</th>
                    <th>NAME</th>
                    <th>TICKETS</th>
                    <th>TOTAL PAID</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $table = $conn->query("
                    SELECT tb.visit_date, u.name,
                           tb.adults, tb.children, tb.seniors,
                           tb.total_amount
                    FROM ticket_bookings tb
                    JOIN users u ON tb.visitor_id = u.id
                    ORDER BY tb.id DESC
                    LIMIT 6
                ");

                while($row = $table->fetch_assoc()):
                    $adultTotal = $row['adults'] + $row['seniors'];
                ?>
                <tr>
                    <td><?php echo date("d M Y", strtotime($row['visit_date'])); ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td>
                        Adult: <?php echo $adultTotal; ?> |
                        Child: <?php echo $row['children']; ?>
                    </td>
                    <td>₹<?php echo number_format($row['total_amount'],2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- BOTTOM BAR -->
    <div class="bottom-bar">
        <div onclick="location.href='../admin-dashboard.php'">
            <img src="../images/icons/home.png">
            <p>HOME</p>
        </div>
        <div>
            <img src="../images/icons/tickets.png">
            <p>TICKETS</p>
        </div>
        <div>
            <img src="../images/icons/alerts.png">
            <p>ALERTS</p>
        </div>
    </div>

</div>

</body>
</html>
